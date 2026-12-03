<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const PLANS = [
        '3m' => ['type' => 'subscription', 'label' => 'اشتراک ۳ ماهه', 'amount' => 5000000, 'months' => 3],
        '6m' => ['type' => 'subscription', 'label' => 'اشتراک ۶ ماهه', 'amount' => 7000000, 'months' => 6],
        '12m' => ['type' => 'subscription', 'label' => 'اشتراک ۱ ساله', 'amount' => 10000000, 'months' => 12],
        'bronze' => ['type' => 'tier', 'label' => 'پکیج ویژه برنزی (۳۰ روزه)', 'amount' => 600000, 'days' => 30],
        'silver' => ['type' => 'tier', 'label' => 'پکیج ویژه نقره‌ای (۳۰ روزه)', 'amount' => 1200000, 'days' => 30],
        'gold' => ['type' => 'tier', 'label' => 'پکیج ویژه طلایی (۳۰ روزه)', 'amount' => 2000000, 'days' => 30],
    ];

    public static function getPlans(): array
    {
        $plans = self::PLANS;
        foreach ($plans as $key => &$plan) {
            $plan['amount'] = (int) Setting::getValue("price_{$key}", $plan['amount']);
        }
        return $plans;
    }

    protected $fillable = [
        'user_id',
        'company_id',
        'type',
        'plan_key',
        'amount',
        'authority',
        'ref_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
