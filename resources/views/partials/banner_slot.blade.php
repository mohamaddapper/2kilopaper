@php
  $slotBanners = \App\Models\Banner::active()
    ->where('position', $position)
    ->orderBy('sort_order')
    ->latest('id')
    ->limit($limit ?? 4)
    ->get();

  if ($slotBanners->isNotEmpty()) {
    \App\Models\Banner::whereIn('id', $slotBanners->pluck('id'))->increment('views_count');
  }
@endphp

@if($slotBanners->isNotEmpty())
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax({{ ($cols ?? 2) >= 4 ? '220px' : '280px' }},1fr));gap:14px;margin:{{ $margin ?? '18px 0' }}">
    @foreach($slotBanners as $banner)
      <a href="{{ route('banners.click', $banner) }}" target="_blank" rel="noopener" title="{{ $banner->title }}" style="display:block;border-radius:12px;overflow:hidden;border:1px solid var(--border);box-shadow:0 2px 8px rgba(15,23,42,0.05);transition:transform .2s">
        <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" style="width:100%;height:{{ $height ?? '130px' }};object-fit:cover;display:block">
      </a>
    @endforeach
  </div>
@endif
