<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Payment;
use App\Services\ZarinpalService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request, ZarinpalService $zarinpal)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'plan_key' => 'required|in:' . implode(',', array_keys(Payment::PLANS)),
            'duration_months' => 'nullable|integer|in:1,3,6,12',
        ]);

        $company = Company::where('id', $validated['company_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $plans = Payment::getPlans();
        $plan = $plans[$validated['plan_key']];
        $amount = $plan['amount'];
        $months = (int) ($validated['duration_months'] ?? 1);
        $durationLabel = '';

        if ($plan['type'] === 'tier') {
            $discount = match ($months) {
                3 => 0.9,
                6 => 0.8,
                12 => 0.7,
                default => 1.0,
            };
            $amount = (int) round($plan['amount'] * $months * $discount);
            $durationLabel = " ({$months} ماهه)";
        }

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'company_id' => $company->id,
            'type' => $plan['type'],
            'plan_key' => $validated['plan_key'],
            'amount' => $amount,
            'status' => 'pending',
        ]);

        $desc = $plan['label'] . $durationLabel . ' - ' . $company->name;
        $res = $zarinpal->request($amount, $desc, route('payment.callback'), auth()->user()?->phone);

        if (!$res['ok']) {
            $payment->update(['status' => 'failed']);
            return back()->with('error', $res['message']);
        }

        $payment->update(['authority' => $res['authority']]);

        return redirect()->away($zarinpal->startPayUrl($res['authority']));
    }

    public function callback(Request $request, ZarinpalService $zarinpal)
    {
        $authority = (string) $request->query('Authority', '');
        $status = (string) $request->query('Status', '');

        $payment = Payment::where('authority', $authority)->first();
        if (!$payment) {
            return redirect(route('dashboard') . '#subscription')->with('error', 'تراکنش یافت نشد.');
        }

        if ($payment->status === 'paid') {
            return redirect(route('dashboard') . '#subscription')->with('ok', 'این پرداخت قبلاً تأیید و فعال شده است.');
        }

        if ($status !== 'OK') {
            $payment->update(['status' => 'failed']);
            return redirect(route('dashboard') . '#subscription')->with('error', 'پرداخت توسط شما لغو شد یا ناموفق بود.');
        }

        $verify = $zarinpal->verify($payment->amount, $authority);
        if (!$verify['ok']) {
            $payment->update(['status' => 'failed']);
            return redirect(route('dashboard') . '#subscription')->with('error', $verify['message']);
        }

        $payment->update([
            'status' => 'paid',
            'ref_id' => $verify['ref_id'],
        ]);

        $company = $payment->company;
        $plans = Payment::getPlans();
        $plan = $plans[$payment->plan_key] ?? null;

        if ($company && $plan) {
            if ($plan['type'] === 'subscription') {
                $baseDate = ($company->subscription_expires_at && $company->subscription_expires_at->isFuture())
                    ? $company->subscription_expires_at->copy()
                    : now();
                $company->update([
                    'subscription_plan' => $payment->plan_key,
                    'subscription_expires_at' => $baseDate->addMonths($plan['months']),
                ]);
            } elseif ($plan['type'] === 'tier') {
                $baseDate = ($company->tier_expires_at && $company->tier_expires_at->isFuture())
                    ? $company->tier_expires_at->copy()
                    : now();
                $baseAmount = max(1, (int) $plan['amount']);
                $months = 1;
                foreach ([12 => 0.7, 6 => 0.8, 3 => 0.9] as $m => $disc) {
                    if (abs($payment->amount - (int) round($baseAmount * $m * $disc)) <= 10) {
                        $months = $m;
                        break;
                    }
                }
                $company->update([
                    'tier' => $payment->plan_key,
                    'tier_expires_at' => $baseDate->addDays($months * 30),
                ]);
            }
        }

        return redirect(route('dashboard') . '#subscription')->with('ok', 'پرداخت با موفقیت انجام شد و پکیج به‌صورت خودکار فعال گردید. کد پیگیری: ' . $verify['ref_id']);
    }
}
