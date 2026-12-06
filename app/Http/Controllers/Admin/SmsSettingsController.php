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
        $templates = SmsService::TEMPLATES;
        $settings = [
            'sms_enabled' => Setting::getValue('sms_enabled', '1'),
            'sms_username' => Setting::getValue('sms_username', ''),
            'sms_password' => Setting::getValue('sms_password', ''),
            'sms_from' => Setting::getValue('sms_from', ''),
        ];
        foreach ($events as $key => $label) {
            $settings['sms_event_' . $key] = Setting::getValue('sms_event_' . $key, '1');
        }
        foreach ($templates as $key => $tpl) {
            $settings['sms_tpl_' . $key] = Setting::getValue('sms_tpl_' . $key, $tpl['default']);
        }

        $cronKey = Setting::getValue('sms_cron_key');
        if (!$cronKey) {
            $cronKey = \Illuminate\Support\Str::random(24);
            Setting::setValue('sms_cron_key', $cronKey);
        }
        $cronUrl = route('cron.sms_reminders', ['key' => $cronKey]);

        $logs = \Illuminate\Support\Facades\Schema::hasTable('sms_logs')
            ? \Illuminate\Support\Facades\DB::table('sms_logs')->latest('id')->limit(30)->get()
            : collect();

        return view('admin.sms', compact('credit', 'events', 'templates', 'settings', 'logs', 'cronUrl'));
    }

    public function update(Request $request)
    {
        Setting::setValue('sms_enabled', $request->boolean('sms_enabled') ? '1' : '0');
        Setting::setValue('sms_username', trim((string) $request->input('sms_username', '')));
        if ($request->filled('sms_password')) {
            Setting::setValue('sms_password', trim((string) $request->input('sms_password')));
        }
        Setting::setValue('sms_from', trim((string) $request->input('sms_from', '')));

        foreach (SmsService::EVENTS as $key => $label) {
            Setting::setValue('sms_event_' . $key, $request->boolean('sms_event_' . $key) ? '1' : '0');
        }
        foreach (SmsService::TEMPLATES as $key => $tpl) {
            $val = trim((string) $request->input('sms_tpl_' . $key, ''));
            Setting::setValue('sms_tpl_' . $key, $val !== '' ? $val : $tpl['default']);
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
