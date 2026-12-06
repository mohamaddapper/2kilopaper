<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\OtpService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SmsSettingsController extends Controller
{
    public function index()
    {
        $credit = OtpService::getCredit();
        $events = SmsService::EVENTS;
        $settings = [
            'sms_enabled' => Setting::get('sms_enabled', '1'),
            'sms_username' => Setting::get('sms_username', ''),
            'sms_password' => Setting::get('sms_password', ''),
            'sms_from' => Setting::get('sms_from', ''),
        ];
        foreach ($events as $key => $label) {
            $settings['sms_event_' . $key] = Setting::get('sms_event_' . $key, '1');
        }

        return view('admin.sms', compact('credit', 'events', 'settings'));
    }

    public function update(Request $request)
    {
        Setting::set('sms_enabled', $request->boolean('sms_enabled') ? '1' : '0');
        Setting::set('sms_username', trim((string) $request->input('sms_username', '')));
        if ($request->filled('sms_password')) {
            Setting::set('sms_password', trim((string) $request->input('sms_password')));
        }
        Setting::set('sms_from', trim((string) $request->input('sms_from', '')));

        foreach (SmsService::EVENTS as $key => $label) {
            Setting::set('sms_event_' . $key, $request->boolean('sms_event_' . $key) ? '1' : '0');
        }

        Cache::forget('melipayamak_credit');

        return back()->with('ok', 'تنظیمات سرویس پیامک با موفقیت ذخیره شد.');
    }

    public function sendTest(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:500',
        ]);

        $sent = SmsService::send($validated['phone'], $validated['message']);
        Cache::forget('melipayamak_credit');

        return $sent
            ? back()->with('ok', 'پیامک با موفقیت به شماره ' . $validated['phone'] . ' ارسال شد.')
            : back()->with('err', 'ارسال پیامک ناموفق بود. لطفاً تنظیمات و اعتبار پنل پیامک را بررسی کنید.');
    }
}
