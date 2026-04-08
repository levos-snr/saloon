<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\CampaignRule;
use App\Models\LoyaltyLedger;
use App\Models\Offer;
use App\Models\OfferSendLog;
use App\Models\Purchase;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PromotionEngineService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function runDailyGeneration(): int
    {
        $this->seedDefaultRules();

        $created = 0;
        foreach (CampaignRule::where('is_active', 1)->orderBy('priority')->get() as $rule) {
            if ($rule->type === 'inactive_30_days') {
                $created += $this->generateInactivityOffers($rule);
            } elseif ($rule->type === 'birthday_discount') {
                $created += $this->generateBirthdayOffers($rule);
            } elseif ($rule->type === 'loyalty_reward') {
                $created += $this->generateLoyaltyOffers($rule);
            }
        }

        return $created;
    }

    private function seedDefaultRules(): void
    {
        CampaignRule::firstOrCreate(['type' => 'inactive_30_days'], [
            'name' => '10% off braids after 30 days inactivity',
            'conditions_json' => json_encode(['days' => 30]),
            'benefit_json' => json_encode(['discount_percent' => 10, 'title' => '10% off braids']),
            'priority' => 10,
            'validity_days' => 7,
            'cooldown_days' => 30,
        ]);

        CampaignRule::firstOrCreate(['type' => 'birthday_discount'], [
            'name' => 'Birthday reward',
            'conditions_json' => json_encode(['window' => 'same_day']),
            'benefit_json' => json_encode(['discount_percent' => 15, 'title' => 'Happy Birthday! 15% off']),
            'priority' => 20,
            'validity_days' => 10,
            'cooldown_days' => 365,
        ]);

        CampaignRule::firstOrCreate(['type' => 'loyalty_reward'], [
            'name' => 'Loyalty reward',
            'conditions_json' => json_encode(['spend_threshold' => 10000]),
            'benefit_json' => json_encode(['discount_amount' => 500, 'title' => 'Loyalty Reward KSh 500']),
            'priority' => 30,
            'validity_days' => 14,
            'cooldown_days' => 45,
        ]);
    }

    private function generateInactivityOffers(CampaignRule $rule): int
    {
        $days = (int) (json_decode($rule->conditions_json, true)['days'] ?? 30);
        $created = 0;
        $users = User::all();
        foreach ($users as $user) {
            if (!$this->canGenerateForUser($rule, $user->Reg_id)) {
                continue;
            }
            $lastPurchase = Purchase::where('Reg_id', $user->Reg_id)->max('Date');
            $lastAppointment = Appointment::where('Reg_no', $user->Reg_id)->max('Date');
            $lastSeen = optional($user->last_seen_at)->format('Y-m-d');
            $latest = max($lastPurchase ?: '1900-01-01', $lastAppointment ?: '1900-01-01', $lastSeen ?: '1900-01-01');

            if (Carbon::parse($latest)->lte(now()->subDays($days))) {
                $this->createOffer($rule, $user->Reg_id);
                $created++;
            }
        }
        return $created;
    }

    private function generateBirthdayOffers(CampaignRule $rule): int
    {
        $created = 0;
        $users = User::whereNotNull('DOB')->get();
        foreach ($users as $user) {
            if (!$this->canGenerateForUser($rule, $user->Reg_id)) {
                continue;
            }
            if ($user->DOB && Carbon::parse($user->DOB)->format('m-d') === now()->format('m-d')) {
                $this->createOffer($rule, $user->Reg_id);
                $created++;
            }
        }
        return $created;
    }

    private function generateLoyaltyOffers(CampaignRule $rule): int
    {
        $threshold = (float) (json_decode($rule->conditions_json, true)['spend_threshold'] ?? 10000);
        $created = 0;
        foreach (User::all() as $user) {
            if (!$this->canGenerateForUser($rule, $user->Reg_id)) {
                continue;
            }
            $totalSpend = (float) Purchase::where('Reg_id', $user->Reg_id)->sum('Total');
            if ($totalSpend >= $threshold) {
                $this->createOffer($rule, $user->Reg_id);
                $balance = (int) LoyaltyLedger::where('reg_id', $user->Reg_id)->latest('Ledger_id')->value('balance_after');
                LoyaltyLedger::create([
                    'reg_id' => $user->Reg_id,
                    'source_type' => 'promo_generation',
                    'source_id' => null,
                    'points_delta' => 50,
                    'balance_after' => $balance + 50,
                    'meta_json' => json_encode(['rule' => $rule->name]),
                ]);
                $created++;
            }
        }
        return $created;
    }

    private function canGenerateForUser(CampaignRule $rule, int $regId): bool
    {
        $recent = Offer::where('rule_id', $rule->Rule_id)
            ->where('reg_id', $regId)
            ->where('generated_at', '>=', now()->subDays($rule->cooldown_days))
            ->exists();
        return !$recent;
    }

    private function createOffer(CampaignRule $rule, int $regId): void
    {
        $benefit = json_decode($rule->benefit_json, true) ?? [];
        $offer = Offer::create([
            'rule_id' => $rule->Rule_id,
            'reg_id' => $regId,
            'code' => strtoupper(Str::random(8)),
            'title' => $benefit['title'] ?? $rule->name,
            'description' => 'Automatically generated personalized offer.',
            'discount_percent' => $benefit['discount_percent'] ?? null,
            'discount_amount' => $benefit['discount_amount'] ?? null,
            'status' => 'sent',
            'offer_payload_json' => $rule->benefit_json,
            'generated_at' => now(),
            'expires_at' => now()->addDays($rule->validity_days),
        ]);

        OfferSendLog::create([
            'offer_id' => $offer->Offer_id,
            'channel' => 'in_app',
            'status' => 'sent',
            'details' => 'Auto-generated and shown in app inbox',
            'sent_at' => now(),
        ]);

        $this->notifications->notify(
            $regId,
            'New personalized offer',
            $offer->title . ' (' . $offer->code . ') is now available in your account.',
            'offer',
            route('customer.profile.view')
        );
    }
}
