<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('companies') || !Schema::hasColumn('companies', 'contacts') || !Schema::hasColumn('companies', 'socials')) {
            return;
        }

        $norm = function ($val): string {
            $s = strtr((string) $val, [
                '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
                '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
                '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            ]);
            return preg_replace('/\D+/', '', $s) ?? '';
        };

        $companies = DB::table('companies')->select('id', 'contacts', 'socials')->get();

        foreach ($companies as $company) {
            $contacts = json_decode((string) $company->contacts, true);
            $socials = json_decode((string) $company->socials, true);
            if (!is_array($contacts) || !is_array($socials)) {
                continue;
            }

            $wa = $norm($socials['whatsapp'] ?? '');
            $tg = $norm($socials['telegram'] ?? '');
            if (strlen($wa) < 10 && strlen($tg) < 10) {
                continue;
            }

            $changed = false;
            $map = [
                'ceo_phone' => ['ceo_whatsapp', 'ceo_telegram'],
                'sales_phone' => ['sales_whatsapp', 'sales_telegram'],
                'purchase_phone' => ['purchase_whatsapp', 'purchase_telegram'],
                'support_mobile' => ['support_whatsapp', 'support_telegram'],
            ];

            foreach ($map as $phoneKey => [$waKey, $tgKey]) {
                $p = $norm($contacts[$phoneKey] ?? '');
                if (strlen($p) < 10) {
                    continue;
                }
                $last10 = substr($p, -10);

                if (strlen($wa) >= 10 && str_ends_with($wa, $last10) && empty($contacts[$waKey])) {
                    $contacts[$waKey] = '1';
                    $changed = true;
                }
                if (strlen($tg) >= 10 && str_ends_with($tg, $last10) && empty($contacts[$tgKey])) {
                    $contacts[$tgKey] = '1';
                    $changed = true;
                }
            }

            if ($changed) {
                DB::table('companies')
                    ->where('id', $company->id)
                    ->update(['contacts' => json_encode($contacts, JSON_UNESCAPED_UNICODE)]);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};
