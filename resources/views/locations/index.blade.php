@extends('layouts.app', [
 'title' => 'دسته‌بندی شرکت‌ها و کارخانجات صنایع سلولزی بر اساس استان',
 'description' => 'مشاهده فهرست تولیدکنندگان، واردکنندگان، فروشندگان و چاپخانه‌های صنعت کاغذ و کارتن ایران به تفکیک ۳۱ استان کشور.',
 'canonical' => route('locations.index'),
])

@push('head')
<script type="application/ld+json">{!! json_encode([
 '@context' => 'https://schema.org',
 '@type' => 'BreadcrumbList',
 'itemListElement' => [
 ['@type' => 'ListItem', 'position' => 1, 'name' => 'خانه', 'item' => url('/')],
 ['@type' => 'ListItem', 'position' => 2, 'name' => 'دسته‌بندی بر اساس استان', 'item' => route('locations.index')],
 ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<div style="margin:0 0 60px;width:100%">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" style="font-size:12.5px;color:#64748b;margin-bottom:14px;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
    <a href="{{ route('home') }}" style="color:#64748b;text-decoration:none">خانه</a>
    <span>›</span>
    <span style="color:#0f172a;font-weight:700">دسته‌بندی بر اساس موقعیت مکانی (استان‌ها)</span>
  </nav>

  <!-- Header -->
  <div style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);color:#fff;border-radius:18px;padding:28px 30px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px">
    <div>
      <h1 style="margin:0 0 8px;font-size:24px;font-weight:900;color:#fff">
        {!! svg_icon('map-pin', 15) !!} دسته‌بندی تامین‌کنندگان و کارخانجات بر اساس استان
      </h1>
      <p style="margin:0;font-size:14px;color:#cbd5e1;line-height:1.7;max-width:740px">
        انتخاب استان مورد نظر برای دسترسی سریع به <strong>{{ number_format($totalCompanies) }}</strong> کارخانه، فروشنده، واردکننده و چاپخانه فعال در سراسر ایران.
      </p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a href="{{ route('categories.index') }}" class="btn small" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.2);font-weight:700">
        {!! svg_icon('folder', 15) !!} مشاهده بر اساس زمینه فعالیت
      </a>
      <a href="{{ route('directory') }}" class="btn small" style="background:#0ea5e9;color:#fff;font-weight:700">
        {!! svg_icon('search', 15) !!} جستجو در دایرکتوری
      </a>
    </div>
  </div>

  <!-- Provinces Grid -->
  <div class="locations-grid-4">
    @foreach($provinces as $prov)
      <div class="hub-cat-card" onclick="if(!event.target.closest('a')) window.location='{{ $prov->url }}'" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;display:flex;flex-direction:column;gap:8px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
          <a href="{{ $prov->url }}" style="font-size:14px;font-weight:800;color:#0f172a;text-decoration:none">
            {{ $prov->name }}
          </a>
          <span style="font-size:11.5px;font-weight:700;padding:2px 8px;border-radius:20px;white-space:nowrap;{{ $prov->companies_count > 0 ? 'background:#e0f2fe;color:#0369a1' : 'background:#f1f5f9;color:#94a3b8' }}">
            {{ number_format($prov->companies_count) }}
          </span>
        </div>

        @if($prov->cities->isNotEmpty())
          <div style="display:flex;flex-wrap:wrap;gap:6px;padding-top:6px;border-top:1px dashed #e2e8f0">
            @foreach($prov->cities as $city)
              <a href="{{ route('directory', ['province' => $prov->id, 'city' => $city->id]) }}" class="city-chip">
                <bdi>{{ $city->name }}</bdi>
                <span style="color:#94a3b8">({{ $city->companies_count }})</span>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    @endforeach
  </div>
</div>
@endsection
