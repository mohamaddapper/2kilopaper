<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public const POSITIONS = [
        'home_slider' => 'اسلایدر بالای صفحه اصلی (۵ عدد)',
        'home_below_search' => 'زیر بخش جستجو در صفحه اصلی (۴ عدد)',
        'companies_top' => 'بالای صفحه شرکت‌ها (۲ عدد)',
    ];

    protected $fillable = [
        'title',
        'position',
        'image',
        'mobile_image',
        'target_url',
        'company_id',
        'sort_order',
        'views_count',
        'unique_views_count',
        'clicks_count',
        'unique_clicks_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function recordViews($banners): void
    {
        if ($banners->isEmpty()) {
            return;
        }
        $ids = $banners->pluck('id')->all();
        static::whereIn('id', $ids)->increment('views_count');

        $viewed = session()->get('viewed_banner_ids', []);
        $newIds = array_values(array_diff($ids, $viewed));
        if (!empty($newIds)) {
            static::whereIn('id', $newIds)->increment('unique_views_count');
            session()->put('viewed_banner_ids', array_values(array_unique(array_merge($viewed, $newIds))));
        }
    }
}
