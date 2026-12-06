<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobPosting;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public const EVENTS = [
        'company_status' => 'تأیید یا رد شرکت توسط مدیریت',
        'job_status' => 'تأیید یا رد آگهی استخدام',
        'subscription_activated' => 'فعال‌سازی اشتراک و پرداخت موفق',
        'new_application' => 'ارسال رزومه جدید برای کارفرما',
        'job_alert' => 'اطلاع‌رسانی گوش‌به‌زنگ آگهی جدید',
        'expiry_7d' => 'یادآوری ۷ روز مانده به پایان اشتراک / ویژه / تبلیغات',
        'expiry_now' => 'اطلاع‌رسانی زمان پایان اشتراک / ویژه / تبلیغات',
    ];

    public const TEMPLATES = [
        'company_approved' => [
            'label' => 'متن پیامک تأیید شرکت',
            'vars' => '{company} (نام شرکت)، {url} (لینک صفحه شرکت)',
            'default' => "شرکت «{company}» در ۲ کیلو کاغذ تأیید و منتشر شد.\n{url}",
        ],
        'company_rejected' => [
            'label' => 'متن پیامک رد / نیاز به ویرایش شرکت',
            'vars' => '{company} (نام شرکت)',
            'default' => "شرکت «{company}» در ۲ کیلو کاغذ نیاز به ویرایش دارد. لطفاً به میز کار مراجعه کنید.",
        ],
        'job_approved' => [
            'label' => 'متن پیامک تأیید آگهی استخدام',
            'vars' => '{job} (عنوان آگهی)',
            'default' => "آگهی استخدام «{job}» در ۲ کیلو کاغذ تأیید و منتشر شد.",
        ],
        'job_rejected' => [
            'label' => 'متن پیامک رد آگهی استخدام',
            'vars' => '{job} (عنوان آگهی)',
            'default' => "آگهی استخدام «{job}» در ۲ کیلو کاغذ نیاز به ویرایش دارد.",
        ],
        'subscription_activated' => [
            'label' => 'متن پیامک فعال‌سازی اشتراک',
            'vars' => '{plan} (نام پلن اشتراک)',
            'default' => "اشتراک «{plan}» شما در ۲ کیلو کاغذ با موفقیت فعال شد.",
        ],
        'new_application' => [
            'label' => 'متن پیامک ارسال رزومه جدید برای کارفرما',
            'vars' => '{applicant} (نام کارجو)، {job} (عنوان آگهی)',
            'default' => "رزومه جدید از {applicant} برای آگهی «{job}» در ۲ کیلو کاغذ ثبت شد.",
        ],
        'job_alert' => [
            'label' => 'متن پیامک گوش‌به‌زنگ آگهی جدید',
            'vars' => '{job} (عنوان آگهی)',
            'default' => "آگهی جدید مطابق گوش‌به‌زنگ شما: «{job}» در ۲ کیلو کاغذ منتشر شد.",
        ],
        'expiry_7d' => [
            'label' => 'متن پیامک یادآوری ۷ روز مانده به پایان (اشتراک / ویژه / تبلیغات)',
            'vars' => '{type} (نوع سرویس)، {company} (نام شرکت)',
            'default' => "یادآوری: ۷ روز تا پایان {type} شرکت «{company}» در ۲ کیلو کاغذ باقی مانده است. جهت تمدید به میز کار مراجعه کنید.",
        ],
        'expiry_now' => [
            'label' => 'متن پیامک زمان پایان اعتبار (اشتراک / ویژه / تبلیغات)',
            'vars' => '{type} (نوع سرویس)، {company} (نام شرکت)',
            'default' => "{type} شرکت «{company}» در ۲ کیلو کاغذ به پایان رسید. جهت تمدید مجدد به میز کار مراجعه کنید.",
        ],
    ];

    public static function renderTemplate(string $key, array $vars = []): string
    {
        $default = self::TEMPLATES[$key]['default'] ?? '';
        $text = (string) Setting::getValue('sms_tpl_' . $key, $default);
        foreach ($vars as $k => $v) {
            $text = str_replace('{' . $k . '}', (string) $v, $text);
        }
        return $text;
    }

    public static function isEnabled(): bool
    {
        return Setting::getValue('sms_enabled', '1') === '1';
    }

    public static function isEventEnabled(string $eventKey): bool
    {
        if (!self::isEnabled()) {
            return false;
        }
        return Setting::getValue('sms_event_' . $eventKey, '1') === '1';
    }

    public static function getConfig(): array
    {
        $env = config('gap.sms', []);
        return [
            'driver' => $env['driver'] ?? 'melipayamak',
            'username' => Setting::getValue('sms_username') ?: ($env['username'] ?? ''),
            'password' => Setting::getValue('sms_password') ?: ($env['password'] ?? ''),
            'from' => Setting::getValue('sms_from') ?: ($env['from'] ?? ''),
        ];
    }

    public static function send(?string $phone, string $text, ?string $eventKey = null): bool
    {
        $phone = trim((string) $phone);
        if ($phone === '' || !self::isEnabled()) {
            return false;
        }

        $c = self::getConfig();
        if (($c['driver'] ?? 'log') === 'log') {
            Log::info("SMS to {$phone}: {$text}");
            self::logSms($phone, $text, $eventKey, 'sent', 'log_driver');
            return true;
        }

        if (empty($c['username']) || empty($c['password']) || empty($c['from'])) {
            Log::warning('SmsService: Melipayamak credentials missing.');
            self::logSms($phone, $text, $eventKey, 'failed', 'credentials_missing');
            return false;
        }

        try {
            $res = Http::asForm()
                ->connectTimeout(5)
                ->timeout(10)
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ],
                ])
                ->post('https://rest.payamak-panel.com/api/SendSMS/SendSMS', [
                    'username' => $c['username'],
                    'password' => $c['password'],
                    'to' => $phone,
                    'from' => $c['from'],
                    'text' => $text . "\nلغو11",
                    'isFlash' => false,
                ]);
            $ok = $res->successful() && ((int) $res->json('RetStatus') === 1);
            if (!$ok) {
                Log::warning('SmsService failed', ['to' => $phone, 'status' => $res->status(), 'body' => $res->body()]);
            }
            self::logSms($phone, $text, $eventKey, $ok ? 'sent' : 'failed', substr((string) $res->body(), 0, 500));
            return $ok;
        } catch (\Throwable $e) {
            Log::error('SmsService error: ' . $e->getMessage());
            self::logSms($phone, $text, $eventKey, 'failed', substr($e->getMessage(), 0, 500));
            return false;
        }
    }

    private static function logSms(string $phone, string $message, ?string $eventKey, string $status, ?string $response = null): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('sms_logs')) {
                \Illuminate\Support\Facades\DB::table('sms_logs')->insert([
                    'phone' => $phone,
                    'message' => $message,
                    'event_key' => $eventKey,
                    'status' => $status,
                    'response' => $response,
                    'created_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {}
    }

    public static function notifyCompanyStatus(Company $company, string $status): void
    {
        if (!self::isEventEnabled('company_status') || !$company->user?->phone) {
            return;
        }
        $key = $status === 'approved' ? 'company_approved' : 'company_rejected';
        $shortUrl = url('/c/' . $company->id);
        $msg = self::renderTemplate($key, ['company' => $company->name, 'url' => $shortUrl]);
        self::send($company->user->phone, $msg, $key);
    }

    public static function notifyJobStatus(JobPosting $job, string $status): void
    {
        if (!self::isEventEnabled('job_status') || !$job->user?->phone) {
            return;
        }
        $key = $status === 'approved' ? 'job_approved' : 'job_rejected';
        $msg = self::renderTemplate($key, ['job' => $job->title]);
        self::send($job->user->phone, $msg);
    }

    public static function notifySubscriptionActivated(User $user, string $planTitle): void
    {
        if (!self::isEventEnabled('subscription_activated') || !$user->phone) {
            return;
        }
        self::send($user->phone, self::renderTemplate('subscription_activated', ['plan' => $planTitle]));
    }

    public static function notifyNewApplication(JobPosting $job, string $applicantName): void
    {
        if (!self::isEventEnabled('new_application') || !$job->user?->phone) {
            return;
        }
        self::send($job->user->phone, self::renderTemplate('new_application', ['applicant' => $applicantName, 'job' => $job->title]));
    }

    public static function notifyJobAlert(User $user, JobPosting $job): void
    {
        if (!self::isEventEnabled('job_alert') || !$user->phone) {
            return;
        }
        self::send($user->phone, self::renderTemplate('job_alert', ['job' => $job->title]), 'job_alert');
    }

    public static function runExpiryReminders(): array
    {
        $sent7d = 0;
        $sentNow = 0;
        $target7d = now()->addDays(7)->toDateString();
        $today = now()->toDateString();

        $checks = [
            'subscription_expires_at' => 'اشتراک',
            'featured_until' => 'پکیج ویژه',
        ];

        foreach ($checks as $col => $typeLabel) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('companies', $col)) {
                continue;
            }

            if (self::isEventEnabled('expiry_7d')) {
                $companies7d = Company::with('user')->whereNotNull('user_id')->whereDate($col, $target7d)->get();
                foreach ($companies7d as $c) {
                    if (!$c->user?->phone) continue;
                    $dedupe = "sms_rem_7d_{$col}_{$c->id}_{$target7d}";
                    if (\Illuminate\Support\Facades\Cache::add($dedupe, 1, now()->addDays(10))) {
                        $msg = self::renderTemplate('expiry_7d', ['type' => $typeLabel, 'company' => $c->name]);
                        if (self::send($c->user->phone, $msg, 'expiry_7d')) $sent7d++;
                    }
                }
            }

            if (self::isEventEnabled('expiry_now')) {
                $companiesNow = Company::with('user')->whereNotNull('user_id')->whereDate($col, $today)->get();
                foreach ($companiesNow as $c) {
                    if (!$c->user?->phone) continue;
                    $dedupe = "sms_rem_now_{$col}_{$c->id}_{$today}";
                    if (\Illuminate\Support\Facades\Cache::add($dedupe, 1, now()->addDays(10))) {
                        $msg = self::renderTemplate('expiry_now', ['type' => $typeLabel, 'company' => $c->name]);
                        if (self::send($c->user->phone, $msg, 'expiry_now')) $sentNow++;
                    }
                }
            }
        }

        return ['sent_7d' => $sent7d, 'sent_now' => $sentNow];
    }
}
