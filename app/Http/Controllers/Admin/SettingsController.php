<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $plans = Payment::getPlans();
        $paymentMerchantId = Setting::getValue('payment_merchant_id', env('ZARINPAL_MERCHANT_ID', ''));
        $paymentSandbox = filter_var(Setting::getValue('payment_sandbox', env('ZARINPAL_SANDBOX', true)), FILTER_VALIDATE_BOOLEAN);
        $supportPhone = Setting::getValue('support_phone', '');
        $supportEmail = Setting::getValue('support_email', '');

        return view('admin.settings', compact('plans', 'paymentMerchantId', 'paymentSandbox', 'supportPhone', 'supportEmail'));
    }

    public function update(Request $request)
    {
        foreach (['3m', '6m', '12m', 'bronze', 'silver', 'gold'] as $key) {
            $raw = (string) $request->input("price_{$key}", '');
            $request->merge(["price_{$key}" => (int) preg_replace('/[^0-9]/', '', $raw)]);
        }

        $validated = $request->validate([
            'price_3m' => 'required|integer|min:1000',
            'price_6m' => 'required|integer|min:1000',
            'price_12m' => 'required|integer|min:1000',
            'price_bronze' => 'required|integer|min:1000',
            'price_silver' => 'required|integer|min:1000',
            'price_gold' => 'required|integer|min:1000',
            'payment_merchant_id' => 'nullable|string|max:191',
            'support_phone' => 'nullable|string|max:50',
            'support_email' => 'nullable|email|max:120',
        ]);

        foreach (['3m', '6m', '12m', 'bronze', 'silver', 'gold'] as $key) {
            Setting::setValue("price_{$key}", $validated["price_{$key}"]);
        }

        Setting::setValue('payment_merchant_id', $validated['payment_merchant_id'] ?? '');
        Setting::setValue('payment_sandbox', $request->boolean('payment_sandbox') ? '1' : '0');
        Setting::setValue('support_phone', $validated['support_phone'] ?? '');
        Setting::setValue('support_email', $validated['support_email'] ?? '');

        return back()->with('success', 'تنظیمات سایت با موفقیت ذخیره شد.');
    }
}
