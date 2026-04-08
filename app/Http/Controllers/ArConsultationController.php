<?php
// FILE PATH: app/Http/Controllers/ArConsultationController.php

namespace App\Http\Controllers;

use App\Models\ArConsultation;
use App\Models\Appointment;
use App\Models\Purchase;
use App\Models\User;
use App\Models\ServiceSubcategory;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ArConsultationController extends Controller
{
    // ── Customer ──────────────────────────────────────────────────────

    public function customerIndex()
    {
        $consultations = ArConsultation::where('customer_reg_id', session('user_id'))
            ->with('staff', 'serviceSubcategory')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $services = ServiceSubcategory::where('status', 1)
            ->orderBy('ser_cat_name')
            ->get();

        return view('customer.ar.index', compact('consultations', 'services'));
    }

    public function customerStore(Request $request)
    {
        if (!$this->arEnabled()) {
            return redirect()->back()
                ->with('error', 'AR consultations are currently disabled.');
        }

        $request->validate([
            'before_image'           => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'reference_image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'service_subcategory_id' => 'nullable|exists:tbl_category,ser_cat_id',
            'prompt'                 => 'required|string|min:10|max:500',
            'skin_tone'              => 'nullable|string|max:40',
            'preferred_style_notes'  => 'nullable|string|max:500',
            'trending_style'         => 'nullable|boolean',
        ], [
            'before_image.required' => 'Please upload a photo of yourself.',
            'before_image.max'      => 'Your photo must be under 3 MB.',
            'prompt.min'            => 'Please describe your goal in at least 10 characters.',
        ]);

        $beforePath = $request->file('before_image')
            ->store('ar-consultations/before', 'public');

        $referencePath = $request->hasFile('reference_image')
            ? $request->file('reference_image')->store('ar-consultations/reference', 'public')
            : null;

        ArConsultation::create([
            'customer_reg_id'        => session('user_id'),
            'service_subcategory_id' => $request->service_subcategory_id,
            'before_image_path'      => $beforePath,
            'reference_image_path'   => $referencePath,
            'prompt'                 => $request->prompt,
            'skin_tone'              => $request->skin_tone,
            'preferred_style_notes'  => $request->preferred_style_notes,
            'trending_style'         => $request->boolean('trending_style'),
            'status'                 => 'pending',
        ]);

        return redirect()->route('customer.ar.index')
            ->with('success', 'Consultation submitted! Click "Generate My Style Preview" to see your AI recommendations and style inspiration.');
    }

    public function customerGenerate(GeminiService $gemini, int $id)
    {
        if (!$this->arEnabled()) {
            return redirect()->back()->with('error', 'AR consultations are currently disabled.');
        }

        $consultation = ArConsultation::where('Ar_id', $id)
            ->where('customer_reg_id', session('user_id'))
            ->firstOrFail();

        if ($consultation->status === 'processing') {
            return redirect()->back()
                ->with('error', 'Already processing — please refresh the page in a moment.');
        }

        if ($consultation->status === 'completed') {
            return redirect()->route('customer.ar.index')
                ->with('success', 'Your result is ready — scroll down to view it!');
        }

        try {
            $this->processConsultation($consultation, $gemini);
            return redirect()->route('customer.ar.index')
                ->with('success', 'Your AI style consultation is ready! See your recommendations and style inspiration below.');
        } catch (\Throwable $e) {
            Log::error('Customer AR generate failed', [
                'customer_id'     => session('user_id'),
                'consultation_id' => $consultation->Ar_id,
                'error'           => $e->getMessage(),
            ]);

            $consultation->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Generation failed: ' . $e->getMessage() . '. Please try again.');
        }
    }

    public function customerUseForBooking(int $id)
    {
        $consultation = ArConsultation::where('Ar_id', $id)
            ->where('customer_reg_id', session('user_id'))
            ->where('status', 'completed')
            ->firstOrFail();

        session(['ar_booking_prefill' => [
            'service_subcategory_id' => $consultation->service_subcategory_id,
        ]]);

        return redirect()->route('customer.appointments.create')
            ->with('success', 'Booking form pre-filled from your AR consultation.');
    }

    // ── Staff ──────────────────────────────────────────────────────────

    public function staffIndex()
    {
        $staffId = session('user_id');

        $consultations = ArConsultation::with('customer', 'serviceSubcategory')
            ->where(function ($q) use ($staffId) {
                $q->whereNull('staff_reg_id')->orWhere('staff_reg_id', $staffId);
            })
            ->whereIn('status', ['pending', 'processing'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('staff.ar.index', compact('consultations'));
    }

    public function staffProcess(Request $request, GeminiService $gemini, int $id)
    {
        if (!$this->arEnabled()) {
            return redirect()->back()->with('error', 'AR feature is disabled by admin.');
        }

        $request->validate([
            'staff_notes'  => 'nullable|string|max:500',
            'result_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $consultation = ArConsultation::with('customer', 'serviceSubcategory')->findOrFail($id);

        if (!is_null($consultation->staff_reg_id)
            && (int) $consultation->staff_reg_id !== (int) session('user_id')
        ) {
            return redirect()->back()->with('error', 'Assigned to another staff member.');
        }

        try {
            $this->processConsultation(
                $consultation, $gemini,
                $request->input('staff_notes'), false,
                $request->file('result_image')
            );
            return redirect()->route('staff.ar.index')
                ->with('success', 'Consultation processed and sent to customer.');
        } catch (\Throwable $e) {
            Log::error('Staff AR process failed', ['error' => $e->getMessage()]);
            $consultation->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Processing failed: ' . $e->getMessage());
        }
    }

    // ── Admin ──────────────────────────────────────────────────────────

    public function adminIndex(Request $request)
    {
        $query = ArConsultation::with('customer', 'staff', 'serviceSubcategory')
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $consultations    = $query->paginate(15);
        $arFeatureEnabled = $this->arEnabled();

        return view('admin.ar.index', compact('consultations', 'arFeatureEnabled'));
    }

    public function adminToggleFeature(Request $request)
    {
        $request->validate(['enabled' => 'required|boolean']);
        $enabled = $request->boolean('enabled');
        Cache::forever('ar_feature_enabled', $enabled);
        return redirect()->back()
            ->with('success', 'AR feature ' . ($enabled ? 'enabled' : 'disabled') . '.');
    }

    public function adminDelete(int $id)
    {
        $consultation = ArConsultation::findOrFail($id);
        foreach (['before_image_path', 'reference_image_path', 'result_image_path'] as $f) {
            if ($consultation->$f && Storage::disk('public')->exists($consultation->$f)) {
                Storage::disk('public')->delete($consultation->$f);
            }
        }
        $consultation->delete();
        return redirect()->back()->with('success', 'Consultation deleted.');
    }

    // ── Media proxy ───────────────────────────────────────────────────

    public function media(string $path)
    {
        abort_unless(Storage::disk('public')->exists($path), 404);
        return Storage::disk('public')->response($path);
    }

    // ── Core processing ───────────────────────────────────────────────

    protected function processConsultation(
        ArConsultation $consultation,
        GeminiService  $gemini,
        ?string        $staffNotes        = null,
        bool           $customerInitiated = true,
        $manualResultImage                = null
    ): void {
        $consultation->update([
            'staff_reg_id'  => $customerInitiated ? $consultation->staff_reg_id : session('user_id'),
            'status'        => 'processing',
            'error_message' => null,
        ]);

        $serviceName  = optional($consultation->serviceSubcategory)->ser_cat_name ?? 'general styling';
        $hasReference = !empty($consultation->reference_image_path);

        $contextPrompt = $this->buildContextPrompt($consultation, $serviceName, $hasReference);

        $package = $gemini->generateArPackage(
            $contextPrompt,
            $consultation->before_image_path,
            $consultation->reference_image_path
        );

        // ── Determine result image path ───────────────────────────────
        if ($manualResultImage) {
            $resultImagePath = $manualResultImage->store('ar-consultations/result', 'public');

        } elseif ($package['image_generated'] && !empty($package['result_image'])) {
            $ext             = $this->extFromMime($package['result_mime']);
            $resultImagePath = sprintf(
                'ar-consultations/result/ar-%d-%d.%s',
                $consultation->Ar_id, now()->timestamp, $ext
            );
            Storage::disk('public')->put($resultImagePath, $package['result_image']);
            Log::info('Saved Pollinations style inspiration', ['path' => $resultImagePath]);

        } else {
            $resultImagePath = sprintf(
                'ar-consultations/result/ar-%d-%d.svg',
                $consultation->Ar_id, now()->timestamp
            );
            Storage::disk('public')->put($resultImagePath, $package['banner_svg']);
            Log::info('Saved SVG fallback', ['path' => $resultImagePath]);
        }

        $aiResponse = trim($package['insight']);
        if (!empty(trim((string) $staffNotes))) {
            $aiResponse .= "\n\n**Stylist note:** " . trim($staffNotes);
        }

        $consultation->update([
            'result_image_path' => $resultImagePath,
            'ai_response'       => $aiResponse,
            'status'            => 'completed',
            'error_message'     => null,
        ]);

        app(\App\Services\NotificationService::class)->notify(
            (int) $consultation->customer_reg_id,
            'AR consultation ready',
            'Your AI style consultation is complete and ready to view.',
            'ar',
            route('customer.ar.index')
        );
    }

    private function arEnabled(): bool
    {
        return (bool) Cache::get('ar_feature_enabled', config('services.gemini.enabled', true));
    }

    private function extFromMime(string $mime): string
    {
        return match ($mime) {
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
    }

    private function buildContextPrompt(ArConsultation $consultation, string $serviceName, bool $hasReference): string
    {
        $customer = User::with('district')->find($consultation->customer_reg_id);

        $recentAppointments = Appointment::where('Reg_no', $consultation->customer_reg_id)
            ->with('serviceSubcategory')
            ->orderByDesc('Date')
            ->limit(5)
            ->get()
            ->map(fn ($a) => ($a->serviceSubcategory->ser_cat_name ?? 'Unknown') . ' on ' . $a->Date)
            ->implode('; ');

        $totalSpend = Purchase::where('Reg_id', $consultation->customer_reg_id)->sum('Total');
        $recentArGoals = ArConsultation::where('customer_reg_id', $consultation->customer_reg_id)
            ->where('Ar_id', '!=', $consultation->Ar_id)
            ->orderByDesc('created_at')
            ->limit(3)
            ->pluck('prompt')
            ->implode(' | ');

        return sprintf(
            "Profile-first recommendation.\nCustomer profile: %s, gender: %s, city: %s, county: %s.\nService focus: %s.\nCustomer goal: \"%s\".\nSkin tone: %s.\nPreferred notes: %s.\nTrending styles requested: %s.\nRecent services history: %s.\nPrevious AR requests: %s.\nTotal historical spend: %.2f.\n%s",
            trim(($customer->F_name ?? 'Customer') . ' ' . ($customer->L_name ?? '')),
            $customer->Gender ?? 'unknown',
            $customer->City ?? 'unknown',
            $customer->district->Dis_name ?? 'unknown',
            $serviceName,
            $consultation->prompt,
            $consultation->skin_tone ?? 'not provided',
            $consultation->preferred_style_notes ?? 'none',
            $consultation->trending_style ? 'yes' : 'no',
            $recentAppointments ?: 'none',
            $recentArGoals ?: 'none',
            (float) $totalSpend,
            $hasReference
                ? 'A reference/inspiration photo was provided — factor it into the recommendation.'
                : 'No reference photo provided; infer style from profile and history first.'
        );
    }
}
