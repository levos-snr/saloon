<?php
// FILE PATH: app/Http/Controllers/StaffController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use App\Models\Appointment;
use App\Models\ServiceCategory;
use App\Models\Leave;
use App\Models\Feedback;
use App\Models\Item;
use App\Models\Login;
use App\Models\BeforeAfterGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function home()
    {
        $staffId = session('user_id');

        $todayAppointments = Appointment::where('Staff_id', $staffId)
            ->where('Date', now()->format('Y-m-d'))
            ->count();

        $totalAppointments = Appointment::where('Staff_id', $staffId)->count();

        $pendingLeaves = Leave::where('Reg_id', $staffId)
            ->where('Status', 'pending')
            ->count();

        return view('staff.home', compact('todayAppointments', 'totalAppointments', 'pendingLeaves'));
    }

    // ─── Profile ──────────────────────────────────────────────────────────────

    public function viewProfile()
    {
        $user = User::with('staffDetails.category')->find(session('user_id'));
        return view('staff.profile.view', compact('user'));
    }

    public function editProfileForm()
    {
        $user = User::with('staffDetails.category')->find(session('user_id'));
        return view('staff.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'fname'  => 'required|string|max:50',
            'lname'  => 'required|string|max:50',
            'mobile' => 'required|string|max:15',
        ]);

        User::find(session('user_id'))->update([
            'F_name' => $request->fname,
            'L_name' => $request->lname,
            'Mobile' => $request->mobile,
        ]);

        return redirect()->route('staff.profile.view')->with('success', 'Profile updated successfully.');
    }

    // ─── Password ─────────────────────────────────────────────────────────────

    public function changePasswordForm()
    {
        return view('staff.password.change');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password'     => 'required|min:6|confirmed',
        ]);

        $login = Login::where('Reg_id', session('user_id'))->first();

        if (!$login || !Hash::check($request->old_password, $login->Password)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $login->update(['Password' => Hash::make($request->password)]);

        return redirect()->route('staff.password.form')->with('success', 'Password updated successfully.');
    }

    // ─── Appointments ─────────────────────────────────────────────────────────

    public function viewAppointments()
    {
        $staffId = session('user_id');

        $appointments = Appointment::where('Staff_id', $staffId)
            ->with('customer', 'serviceCategory', 'serviceSubcategory')
            ->orderBy('Date', 'asc')
            ->orderBy('Time', 'asc')
            ->paginate(15);

        return view('staff.appointment.view', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|integer|between:1,5']);

        $appointment = Appointment::find($id);

        if (!$appointment || $appointment->Staff_id != session('user_id')) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $appointment->update(['Status' => $request->status]);

        $statusLabel = [1 => 'Pending', 2 => 'Confirmed', 3 => 'Completed', 4 => 'Cancelled', 5 => 'No Show'][$request->status] ?? 'Updated';
        app(\App\Services\NotificationService::class)->notify(
            (int) $appointment->Reg_no,
            'Appointment status updated',
            'Your appointment status is now: ' . $statusLabel . '.',
            'appointment',
            route('customer.appointments.view')
        );

        return redirect()->back()->with('success', 'Appointment status updated.');
    }

    public function storeTransformation(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ((int) $appointment->Staff_id !== (int) session('user_id')) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        if ((int) $appointment->Status !== 3) {
            return redirect()->back()->with('error', 'Only completed appointments can be added to gallery.');
        }

        $request->validate([
            'before_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'after_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'visibility' => 'required|in:private,customer_only,showcase',
            'notes' => 'nullable|string|max:500',
        ]);

        $beforePath = $request->file('before_image')->store('transformations/before', 'public');
        $afterPath = $request->file('after_image')->store('transformations/after', 'public');

        BeforeAfterGallery::create([
            'customer_reg_id' => $appointment->Reg_no,
            'staff_reg_id' => session('user_id'),
            'appointment_id' => $appointment->App_id,
            'service_subcategory_id' => $appointment->ser_cat_id,
            'before_image_path' => $beforePath,
            'after_image_path' => $afterPath,
            'visibility' => $request->visibility,
            'notes' => $request->notes,
            'captured_at' => now(),
        ]);

        app(\App\Services\NotificationService::class)->notify(
            (int) $appointment->Reg_no,
            'New before/after transformation',
            'Your stylist uploaded a new transformation to your gallery.',
            'gallery',
            route('customer.profile.gallery')
        );

        return redirect()->back()->with('success', 'Transformation saved to customer gallery.');
    }

    // ─── Services ─────────────────────────────────────────────────────────────

    public function viewServices()
    {
        $staffRecord = User::find(session('user_id'))->staffDetails()->with('category')->first();
        $services    = ServiceCategory::with('serviceSubcategories')->get();

        return view('staff.service.view', [
            'services' => $services,
            'staff'    => $staffRecord,
        ]);
    }

    // ─── Leaves ───────────────────────────────────────────────────────────────

    public function viewLeaves()
    {
        $leaves = Leave::where('Reg_id', session('user_id'))
            ->orderBy('Date', 'desc')
            ->paginate(10);

        return view('staff.leave.view', compact('leaves'));
    }

    public function applyLeaveForm()
    {
        return view('staff.leave.apply');
    }

    public function storeLeave(Request $request)
    {
        $request->validate([
            'date'   => 'required|date|after:today',
            'reason' => 'required|string|max:70',
        ]);

        Leave::create([
            'Reg_id'  => session('user_id'),
            'Section' => 'Staff',
            'Date'    => $request->date,
            'Reason'  => $request->reason,
            'Status'  => 'pending',
        ]);

        return redirect()->route('staff.leaves.view')->with('success', 'Leave request submitted successfully.');
    }

    public function deleteLeave($id)
    {
        $leave = Leave::find($id);

        if (!$leave || $leave->Reg_id != session('user_id') || strtolower($leave->Status) !== 'pending') {
            return redirect()->back()->with('error', 'Cannot delete this leave request.');
        }

        $leave->delete();

        return redirect()->back()->with('success', 'Leave request deleted.');
    }

    // ─── Feedback ─────────────────────────────────────────────────────────────

    public function viewFeedback()
    {
        $feedback = Feedback::where('Reg_id', session('user_id'))
            ->orderBy('Date', 'desc')
            ->paginate(10);

        return view('staff.feedback.view', compact('feedback'));
    }

    public function createFeedbackForm()
    {
        return view('staff.feedback.create');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate(['message' => 'required|string|max:100']);

        Feedback::create([
            'Reg_id'   => session('user_id'),
            'Date'     => now()->format('Y-m-d'),
            'Feed_msg' => $request->message,
            'status'   => 0,
        ]);

        return redirect()->route('staff.feedback.view')->with('success', 'Feedback submitted.');
    }

    public function editFeedbackForm($id)
    {
        $feedback = Feedback::where('Feed_id', $id)
            ->where('Reg_id', session('user_id'))
            ->firstOrFail();

        return view('staff.feedback.edit', compact('feedback'));
    }

    public function updateFeedback(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:100']);

        $feedback = Feedback::where('Feed_id', $id)
            ->where('Reg_id', session('user_id'))
            ->firstOrFail();

        $feedback->update(['Feed_msg' => $request->message]);

        return redirect()->route('staff.feedback.view')->with('success', 'Feedback updated.');
    }

    public function deleteFeedback($id)
    {
        $feedback = Feedback::where('Feed_id', $id)
            ->where('Reg_id', session('user_id'))
            ->firstOrFail();

        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback deleted.');
    }

    // ─── Items ────────────────────────────────────────────────────────────────

    public function viewItems()
    {
        $items = Item::with('brand', 'category')->paginate(12);
        return view('staff.item.view', compact('items'));
    }
}
