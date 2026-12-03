<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ZarinpalService
{
    protected string $merchantId;
    protected bool $sandbox;

    public function __construct()
    {
        $this->merchantId = (string) \App\Models\Setting::getValue('payment_merchant_id', env('ZARINPAL_MERCHANT_ID', ''));
        $sandboxVal = \App\Models\Setting::getValue('payment_sandbox', env('ZARINPAL_SANDBOX', true));
        $this->sandbox = filter_var($sandboxVal, FILTER_VALIDATE_BOOLEAN);
    }

    protected function apiBase(): string
    {
        return $this->sandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://payment.zarinpal.com/pg/v4/payment';
    }

    public function startPayUrl(string $authority): string
    {
        return $this->sandbox
            ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
            : "https://payment.zarinpal.com/pg/StartPay/{$authority}";
    }

    public function request(int $amountToman, string $description, string $callbackUrl, ?string $mobile = null): array
    {
        $payload = [
            'merchant_id' => $this->merchantId,
            'amount' => $amountToman,
            'currency' => 'IRT',
            'description' => $description,
            'callback_url' => $callbackUrl,
        ];

        if ($mobile) {
            $payload['metadata'] = ['mobile' => $mobile];
        }

        $res = Http::timeout(15)->acceptJson()->post($this->apiBase() . '/request.json', $payload);
        $json = $res->json() ?? [];
        $code = $json['data']['code'] ?? null;

        if ($res->successful() && (int) $code === 100 && !empty($json['data']['authority'])) {
            return ['ok' => true, 'authority' => $json['data']['authority']];
        }

        return ['ok' => false, 'message' => $json['errors']['message'] ?? 'خطا در اتصال به درگاه پرداخت آنلاین.'];
    }

    public function verify(int $amountToman, string $authority): array
    {
        $res = Http::timeout(15)->acceptJson()->post($this->apiBase() . '/verify.json', [
            'merchant_id' => $this->merchantId,
            'amount' => $amountToman,
            'authority' => $authority,
        ]);

        $json = $res->json() ?? [];
        $code = (int) ($json['data']['code'] ?? 0);

        if ($res->successful() && in_array($code, [100, 101], true)) {
            return ['ok' => true, 'ref_id' => (string) ($json['data']['ref_id'] ?? '')];
        }

        return ['ok' => false, 'message' => $json['errors']['message'] ?? 'تراکنش توسط درگاه تأیید نشد.'];
    }
}
