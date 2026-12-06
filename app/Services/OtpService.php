<?php
namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class OtpService
{
    const TTL = 120;
    const MAX_ATTEMPTS = 5;

    /** @return string|null پیام خطا؛ null یعنی موفق */
    public function send(string $phone, string $ip): ?string
    {
        if (RateLimiter::tooManyAttempts("otp-phone-min:$phone", 1)) {
            return 'لطفاً ۶۰ ثانیه صبر کنید و دوباره تلاش کنید.';
        }
        if (RateLimiter::tooManyAttempts("otp-phone-hour:$phone", 5) || RateLimiter::tooManyAttempts("otp-ip:$ip", 20)) {
            return 'تعداد درخواست‌ها زیاد است. بعداً تلاش کنید.';
        }
        RateLimiter::hit("otp-phone-min:$phone", 60);
        RateLimiter::hit("otp-phone-hour:$phone", 3600);
        RateLimiter::hit("otp-ip:$ip", 3600);

        $code = (string) random_int(10000, 99999);
        Otp::where('phone', $phone)->whereNull('used_at')->update(['used_at' => now()]);
        Otp::create([
            'phone' => $phone,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addSeconds(self::TTL),
        ]);

        $delivered = $this->deliver($phone, $code);
        if (!$delivered) {
            RateLimiter::clear("otp-phone-min:$phone");
            return 'ارسال پیامک ناموفق بود. دوباره تلاش کنید.';
        }

        return null;
    }

    public function verify(string $phone, string $code): bool
    {
        $otp = Otp::where('phone', $phone)->whereNull('used_at')->latest('id')->first();
        if (!$otp || $otp->expires_at->isPast() || $otp->attempts >= self::MAX_ATTEMPTS) return false;
        $otp->increment('attempts');
        if (!Hash::check($code, $otp->code_hash)) return false;
        $otp->update(['used_at' => now()]);
        return true;
    }

    public static function getCredit(): ?float
    {
        $c = config('gap.sms');
        if (($c['driver'] ?? 'log') === 'log' || empty($c['username']) || empty($c['password'])) {
            return null;
        }
        return \Illuminate\Support\Facades\Cache::remember('melipayamak_credit', 300, function () use ($c) {
            try {
                $res = Http::asForm()
                    ->connectTimeout(5)
                    ->timeout(8)
                    ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                    ->post('https://rest.payamak-panel.com/api/SendSMS/GetCredit', [
                        'username' => $c['username'],
                        'password' => $c['password'],
                    ]);
                if ($res->successful() && (int) $res->json('RetStatus') === 1) {
                    return (float) $res->json('Value');
                }
            } catch (\Throwable $e) {
                Log::warning('Melipayamak GetCredit error: ' . $e->getMessage());
            }
            return null;
        });
    }

    private function deliver(string $phone, string $code): bool
    {
        $c = config('gap.sms');
        if ($c['driver'] === 'log') {
            Log::info("OTP for $phone: $code");
            return true;
        }
        if (empty($c['username']) || empty($c['password']) || empty($c['from'])) {
            Log::warning('Melipayamak credentials or from number missing in .env');
            return false;
        }
        $text = "کد تأیید ورود به ۲کیلوکاغذ: {$code}\nلغو11\n@bestory.ir #{$code}";
        try {
            $res = Http::asForm()
                ->connectTimeout(10)
                ->timeout(20)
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
                    'text' => $text,
                    'isFlash' => false,
                ]);
            $ok = $res->successful() && ((int) $res->json('RetStatus') === 1);
            if (!$ok) Log::warning('Melipayamak failed', ['status' => $res->status(), 'body' => $res->body()]);
            return $ok;
        } catch (\Throwable $e) {
            Log::error('Melipayamak error: ' . $e->getMessage());
            return false;
        }
    }
}
