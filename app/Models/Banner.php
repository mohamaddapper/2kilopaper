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
        'target_url',
        'company_id',
        'sort_order',
        'views_count',
        'clicks_count',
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
}
