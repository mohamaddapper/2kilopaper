@extends('layouts.app')

@section('hero')
<!-- اسلایدر بنرهای بالای صفحه اصلی (ارتفاع ۵۰۰ پیکسل با استایل ورق‌خور و نمایش بنرهای قبل و بعد) -->
<section class="home-slider-section">
  
  <!-- دکمه‌های ناوبری اسلایدر در کناره‌های چپ و راست -->
  <button type="button" class="home-slider-arrow home-slider-prev" onclick="moveHomeSlider(-1)" aria-label="بنر قبلی" title="بنر قبلی">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
  </button>
  <button type="button" class="home-slider-arrow home-slider-next" onclick="moveHomeSlider(1)" aria-label="بنر بعدی" title="بنر بعدی">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
  </button>

  <!-- کادر تمام‌عرض اسلایدر -->
  <div class="home-slider-wrapper" id="homeSliderWrapper">
    <div class="home-slider-track" id="homeSliderTrack">
      @php
        $homeSliderBanners = \App\Models\Banner::active()
          ->where('position', 'home_slider')
          ->orderBy('sort_order')
          ->latest('id')
          ->limit(5)
          ->get();
        if ($homeSliderBanners->isNotEmpty()) {
          \App\Models\Banner::recordViews($homeSliderBanners);
          $homeSliderBanners = $homeSliderBanners->reverse()->values();
        }
      @endphp
      @if($homeSliderBanners->isNotEmpty())
        @php
          $lastSlide = $homeSliderBanners->last();
          $firstSlide = $homeSliderBanners->first();
          $prevLastSlide = $homeSliderBanners->count() > 1 ? $homeSliderBanners->values()->get($homeSliderBanners->count() - 2) : $lastSlide;
        @endphp
        <div class="home-slider-item" data-clone="prev-last">
          <a href="{{ route('banners.click', $prevLastSlide) }}" class="home-banner-card" style="padding:0;display:block;overflow:hidden">
            <picture>
              @if($prevLastSlide->mobile_image)
                <source media="(max-width: 768px)" srcset="{{ asset($prevLastSlide->mobile_image) }}">
              @endif
              <img src="{{ asset($prevLastSlide->image) }}" alt="{{ $prevLastSlide->title }}" style="width:100%;height:100%;object-fit:cover;display:block">
            </picture>
          </a>
        </div>
        <div class="home-slider-item" data-clone="{{ $homeSliderBanners->count() }}">
          <a href="{{ route('banners.click', $lastSlide) }}" class="home-banner-card" style="padding:0;display:block;overflow:hidden">
            <picture>
              @if($lastSlide->mobile_image)
                <source media="(max-width: 768px)" srcset="{{ asset($lastSlide->mobile_image) }}">
              @endif
              <img src="{{ asset($lastSlide->image) }}" alt="{{ $lastSlide->title }}" style="width:100%;height:100%;object-fit:cover;display:block">
            </picture>
          </a>
        </div>
        @foreach($homeSliderBanners as $banner)
          <div class="home-slider-item">
            <a href="{{ route('banners.click', $banner) }}" class="home-banner-card" style="padding:0;display:block;overflow:hidden">
              <picture>
                @if($banner->mobile_image)
                  <source media="(max-width: 768px)" srcset="{{ asset($banner->mobile_image) }}">
                @endif
                <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" style="width:100%;height:100%;object-fit:cover;display:block">
              </picture>
            </a>
          </div>
        @endforeach
        <div class="home-slider-item" data-clone="1">
          <a href="{{ route('banners.click', $firstSlide) }}" class="home-banner-card" style="padding:0;display:block;overflow:hidden">
            <picture>
              @if($firstSlide->mobile_image)
                <source media="(max-width: 768px)" srcset="{{ asset($firstSlide->mobile_image) }}">
              @endif
              <img src="{{ asset($firstSlide->image) }}" alt="{{ $firstSlide->title }}" style="width:100%;height:100%;object-fit:cover;display:block">
            </picture>
          </a>
        </div>
        @if($homeSliderBanners->count() > 1)
          @php $secondSlide = $homeSliderBanners->values()->get(1); @endphp
          <div class="home-slider-item" data-clone="2">
            <a href="{{ route('banners.click', $secondSlide) }}" class="home-banner-card" style="padding:0;display:block;overflow:hidden">
              <picture>
                @if($secondSlide->mobile_image)
                  <source media="(max-width: 768px)" srcset="{{ asset($secondSlide->mobile_image) }}">
                @endif
                <img src="{{ asset($secondSlide->image) }}" alt="{{ $secondSlide->title }}" style="width:100%;height:100%;object-fit:cover;display:block">
              </picture>
            </a>
          </div>
        @endif
      @else

      <!-- آیتم ۰: کلون اسلاید ۵ (جهت چرخش بی‌نهایت بدون پرش) -->
      <div class="home-slider-item" data-clone="5">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #be123c 0%, #e11d48 50%, #f43f5e 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('megaphone', 15) !!}</span>
                <span>تبلیغات هدفمند B2B</span>
              </div>
              <h2 class="home-banner-title">برند خود را به هزاران خریدار و فعال صنعت معرفی کنید</h2>
              <p class="home-banner-desc">جایگاه‌های اختصاصی بنر، اسپانسری دسته‌ها و دیده‌شدن توسط فعالان صنعت چاپ، کارتن‌سازی و بسته‌بندی</p>
              <div class="home-banner-action">
                <a href="{{ route('advertising') }}" class="btn home-banner-btn" style="color:#be123c!important">
                  <span>تعرفه‌ها و رزرو تبلیغات</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('target', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- اسلاید ۱: دایرکتوری و جستجوی جامع شرکت‌ها -->
      <div class="home-slider-item" data-index="0">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #0284c7 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('box', 15) !!}</span>
                <span>دایرکتوری تخصصی صنعت کاغذ، کارتن و چاپ</span>
              </div>
              <h2 class="home-banner-title">بزرگ‌ترین بانک اطلاعاتی کارخانجات و تولیدکنندگان ایران</h2>
              <p class="home-banner-desc">دسترسی به اطلاعات تماس، نشانی، محصولات و مشخصات فنی بیش از ۹۰۰ شرکت معتبر در سراسر کشور</p>
              <div class="home-banner-action">
                <a href="{{ route('directory') }}" class="btn home-banner-btn" style="color:#0369a1!important">
                  <span>مشاهده دایرکتوری شرکت‌ها</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('factory', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- اسلاید ۲: ارتقای ویژه طلایی و فروش بیشتر -->
      <div class="home-slider-item" data-index="1">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #b45309 0%, #d97706 45%, #f59e0b 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('star-filled', 15) !!}</span>
                <span>دیده‌شدن حداکثری و افزایش فروش</span>
              </div>
              <h2 class="home-banner-title">با ویژه طلایی، در رتبه اول نتایج و دید خریداران باشید</h2>
              <p class="home-banner-desc">نمایش نشان ویژه، اولویت در نتایج جستجو، حذف تبلیغات رقبا و دسترسی مستقیم به خریداران عمده کاغذ و مقوا</p>
              <div class="home-banner-action">
                <a href="{{ route('subscription.fee') }}" class="btn home-banner-btn" style="color:#b45309!important">
                  <span>مشاهده پلن‌ها و تعرفه‌ها</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('crown', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- اسلاید ۳: کاریابی و استخدام تخصصی صنعت -->
      <div class="home-slider-item" data-index="2">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('briefcase', 15) !!}</span>
                <span>کاریابی و استخدام صنایع چاپ و بسته‌بندی</span>
              </div>
              <h2 class="home-banner-title">مرجع فرصت‌های شغلی و جذب نیروهای متخصص</h2>
              <p class="home-banner-desc">ارسال رزومه برای برترین کارخانجات یا ثبت آگهی جهت استخدام سریع اپراتور دستگاه، کارشناس فروش و مدیر تولید</p>
              <div class="home-banner-action">
                <a href="{{ route('jobs.index') }}" class="btn home-banner-btn" style="color:#047857!important">
                  <span>مشاهده فرصت‌های شغلی</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('handshake', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- اسلاید ۴: ثبت رایگان شرکت و کارگاه -->
      <div class="home-slider-item" data-index="3">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #4338ca 0%, #6366f1 50%, #818cf8 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('rocket', 15) !!}</span>
                <span>ویژه مدیران و تولیدکنندگان</span>
              </div>
              <h2 class="home-banner-title">شرکت یا کارگاه خود را رایگان در دایرکتوری ثبت کنید</h2>
              <p class="home-banner-desc">ایجاد صفحه اختصاصی با کاتالوگ PDF، عکس نمونه محصولات، فیلم کارخانه و نمایش مستقیم شماره‌های تماس</p>
              <div class="home-banner-action">
                <a href="{{ route('companies.create') }}" class="btn home-banner-btn" style="color:#4338ca!important">
                  <span>+ ثبت رایگان شرکت</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('file-text', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- اسلاید ۵: تبلیغات بنری و معرفی برند -->
      <div class="home-slider-item" data-index="4">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #be123c 0%, #e11d48 50%, #f43f5e 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('megaphone', 15) !!}</span>
                <span>تبلیغات هدفمند B2B</span>
              </div>
              <h2 class="home-banner-title">برند خود را به هزاران خریدار و فعال صنعت معرفی کنید</h2>
              <p class="home-banner-desc">جایگاه‌های اختصاصی بنر، اسپانسری دسته‌ها و دیده‌شدن توسط فعالان صنعت چاپ، کارتن‌سازی و بسته‌بندی</p>
              <div class="home-banner-action">
                <a href="{{ route('advertising') }}" class="btn home-banner-btn" style="color:#be123c!important">
                  <span>تعرفه‌ها و رزرو تبلیغات</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('target', 15) !!}</div>
          </div>
        </div>
      </div>

      <!-- آیتم ۶: کلون اسلاید ۱ (جهت چرخش بی‌نهایت بدون پرش) -->
      <div class="home-slider-item" data-clone="1">
        <div class="home-banner-card" style="background:linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #0284c7 100%)">
          <div class="banner-decor decor-1"></div>
          <div class="banner-decor decor-2"></div>
          <div class="home-banner-inner">
            <div class="home-banner-content">
              <div class="home-banner-badge">
                <span>{!! svg_icon('box', 15) !!}</span>
                <span>دایرکتوری تخصصی صنعت کاغذ، کارتن و چاپ</span>
              </div>
              <h2 class="home-banner-title">بزرگ‌ترین بانک اطلاعاتی کارخانجات و تولیدکنندگان ایران</h2>
              <p class="home-banner-desc">دسترسی به اطلاعات تماس، نشانی، محصولات و مشخصات فنی بیش از ۹۰۰ شرکت معتبر در سراسر کشور</p>
              <div class="home-banner-action">
                <a href="{{ route('directory') }}" class="btn home-banner-btn" style="color:#0369a1!important">
                  <span>مشاهده دایرکتوری شرکت‌ها</span>
                  <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
                </a>
              </div>
            </div>
            <div class="home-banner-graphic">{!! svg_icon('factory', 15) !!}</div>
          </div>
        </div>
      </div>
      @endif

    </div>
  </div>

  <!-- نشانگرهای دایره‌ای (۵ دات در پایین اسلایدر) -->
  <div class="home-slider-dots">
    <span class="home-slider-dot active" onclick="goToHomeSlide(0)" title="بنر ۱"></span>
    <span class="home-slider-dot" onclick="goToHomeSlide(1)" title="بنر ۲"></span>
    <span class="home-slider-dot" onclick="goToHomeSlide(2)" title="بنر ۳"></span>
    <span class="home-slider-dot" onclick="goToHomeSlide(3)" title="بنر ۴"></span>
    <span class="home-slider-dot" onclick="goToHomeSlide(4)" title="بنر ۵"></span>
  </div>

</section>
@endsection

@section('content')

<!-- ۱. بخش جستجوی متمرکز (دنبال چی می‌گردی؟) با الهام از ساختار سایت اصلی -->
<section class="home-search-section">
  <div class="search-title-wrap">
    <h2 class="search-title-text">دنبال چی می‌گردی؟</h2>
  </div>
  <p class="search-subtitle">جستجو در میان بیش از ۹۰۰ کارخانه، تولیدکننده و تامین‌کننده فعال صنعت کاغذ، چاپ و بسته‌بندی ایران</p>

  <form class="home-search-bar" action="{{ route('directory') }}" method="get">
    <div class="search-input-field">
      <span class="search-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </span>
      <input type="text" name="q" placeholder="جستجو برای نام شرکت، نوع جعبه، ورق کارتن، رسته یا محصول..." value="{{ request('q') }}">
    </div>
  </form>

  <!-- برچسب‌ها و چیپ‌های جستجوی پرطرفدار صنعت -->
  <div class="search-chips-wrap">
    <span class="search-chips-label">جستجوهای پرطرفدار:</span>
    <a href="{{ route('directory', ['q' => 'جعبه کارتن']) }}" class="search-chip">#جعبه_کارتن</a>
    <a href="{{ route('directory', ['q' => 'ورق ۵ لایه']) }}" class="search-chip">#ورق_۵_لایه</a>
    <a href="{{ route('directory', ['q' => 'ورق ۳ لایه']) }}" class="search-chip">#ورق_۳_لایه</a>
    <a href="{{ route('directory', ['q' => 'کاغذ کرافت']) }}" class="search-chip">#کاغذ_کرافت</a>
    <a href="{{ route('directory', ['q' => 'فلوتینگ']) }}" class="search-chip">#فلوتینگ</a>
  </div>
</section>

<!-- ۳. بخش ۴ بنر تبلیغاتی هم‌سطح (مشابه بنرهای ۴ گانه صفحه اصلی ۲ کیلو کاغذ) -->
<section class="home-section">
  @php
    $homeBelowBanners = \Illuminate\Support\Facades\Cache::remember('home_below_banners', 300, function () {
      return \App\Models\Banner::active()
        ->where('position', 'home_below_search')
        ->orderBy('sort_order')
        ->latest('id')
        ->limit(4)
        ->get();
    });
    if ($homeBelowBanners->isNotEmpty()) {
      \App\Models\Banner::recordViews($homeBelowBanners);
    }
  @endphp
  @if($homeBelowBanners->isNotEmpty())
    <div class="triple-banners-grid">
      @foreach($homeBelowBanners as $banner)
        <a href="{{ route('banners.click', $banner) }}" title="{{ $banner->title }}" style="display:block;border-radius:16px;overflow:hidden;border:1px solid var(--border);box-shadow:0 4px 12px rgba(15,23,42,0.06)">
          <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" loading="lazy" style="width:100%;height:auto;aspect-ratio:417/500;object-fit:cover;display:block">
        </a>
      @endforeach
    </div>
  @else
  <div class="triple-banners-grid">
    
    <!-- بنر ۱: نگین کوثر پارس -->
    <div class="ad-promo-card promo-blue">
      <div class="promo-badge">تولیدکننده برتر صنعت</div>
      <h3 class="promo-title">نگین کوثر پارس</h3>
      <p class="promo-desc">تولید انواع کاغذ تست لاینر، شبه‌کرافت و فلوتینگ با استانداردهای صنعتی و کیفیت پایدار</p>
      <div class="promo-action">
        <a href="{{ route('directory', ['q' => 'نگین کوثر پارس']) }}" class="promo-btn">
          <span>اطلاعات تماس و استعلام</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

    <!-- بنر ۲: اپلیکیشن ۲ کیلو کاغذ -->
    <div class="ad-promo-card promo-green">
      <div class="promo-badge">نسخه تلفن همراه</div>
      <h3 class="promo-title">اپ ۲ کیلو کاغذ</h3>
      <p class="promo-desc">دسترسی لحظه‌ای به شماره تلفن کارخانجات، نقشه جغرافیایی واحدها و ثبت آگهی‌های اختصاصی</p>
      <div class="promo-action">
        <a href="#app-download" class="promo-btn">
          <span>دانلود مستقیم اپلیکیشن</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

    <!-- بنر ۳: سامانه پیامکی نرخ روز بازار -->
    <div class="ad-promo-card promo-teal">
      <div class="promo-badge">اطلاع‌رسانی لحظه‌ای</div>
      <h3 class="promo-title">سامانه پیامکی نرخ روز</h3>
      <p class="promo-desc">دریافت روزانه آخرین مظنه و نوسانات قیمت رول کاغذ، ورق کارتن و مواد اولیه در بازار ایران</p>
      <div class="promo-action">
        <a href="https://t.me" target="_blank" rel="noopener" class="promo-btn">
          <span>عضویت و دریافت پیامک</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

    <!-- بنر ۴: سامانه هوشمند استعلام -->
    <div class="ad-promo-card promo-amber">
      <div class="promo-badge">استعلام بدون واسطه</div>
      <h3 class="promo-title">سامانه هوشمند استعلام</h3>
      <p class="promo-desc">دریافت مستقیم پیش‌فاکتور قیمت ورق و کارتن از تولیدکنندگان سراسر کشور بدون پرداخت کمیسیون</p>
      <div class="promo-action">
        <a href="{{ route('directory') }}" class="promo-btn">
          <span>شروع استعلام آنلاین</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

  </div>
  @endif
</section>

<!-- ۴. بخش شرکت‌های ویژه -->
@if($featured->count())
<section class="home-section">
  <div class="home-section-header">
    <div class="header-right">
      <h2 class="home-section-title">
        <span style="color:#f59e0b;margin-left:4px">{!! svg_icon('star-filled', 20) !!}</span>
        شرکت‌های ویژه
      </h2>
    </div>
    <a href="{{ route('directory', ['featured' => 1]) }}" class="home-section-link">
      <span>مشاهده همه</span>
      <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
    </a>
  </div>

  <!-- اسلایدر چرخشی شرکت‌های ویژه -->
  <div class="company-carousel-wrap" data-carousel="featured">
    <button type="button" class="company-carousel-nav-btn prev-btn" aria-label="قبلی" onclick="slideCompanyRow('featured', -1)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </button>

    <div class="company-carousel-viewport" id="carousel-featured">
      <div class="company-carousel-track">
        @foreach($featured as $company)
          <div class="company-carousel-slide">
            @include('partials.card', ['company' => $company])
          </div>
        @endforeach
      </div>
    </div>

    <button type="button" class="company-carousel-nav-btn next-btn" aria-label="بعدی" onclick="slideCompanyRow('featured', 1)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
    </button>
  </div>

<!-- ۲. بخش ۸ رسته صنعتی اصلی (شبکه دسترسی سریع با تعداد شرکت‌ها) -->
<section class="home-section">
  <div class="home-section-header">
    <div class="header-right">
      <h2 class="home-section-title">رسته‌های اصلی صنعت</h2>
      <span class="home-section-tag">پرطرفدارترین بخش‌ها</span>
    </div>
    <a href="{{ route('directory') }}" class="home-section-link">
      <span>مشاهده همه دسته‌بندی‌ها</span>
      <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
    </a>
  </div>

  @php
  $catIcons = [
      41 => ['icon' => svg_icon('box', 22), 'color' => '#2563eb', 'bg' => '#eff6ff'], // جعبه کارتن
      130 => ['icon' => svg_icon('megaphone', 22), 'color' => '#0891b2', 'bg' => '#ecfeff'], // چاپ تبلیغاتی
      124 => ['icon' => svg_icon('printer', 22), 'color' => '#4f46e5', 'bg' => '#eef2ff'], // چاپ افست
      128 => ['icon' => svg_icon('tag', 22), 'color' => '#059669', 'bg' => '#ecfdf5'], // چاپ لیبل و برچسب
      129 => ['icon' => svg_icon('gift', 22), 'color' => '#9333ea', 'bg' => '#faf5ff'], // چاپ جعبه و بسته بندی
      40 => ['icon' => svg_icon('file-text', 22), 'color' => '#d97706', 'bg' => '#fffbeb'], // ورق کارتن
      62 => ['icon' => svg_icon('factory', 22), 'color' => '#e11d48', 'bg' => '#fff1f2'], // جعبه مقوایی
      56 => ['icon' => svg_icon('settings', 22), 'color' => '#475569', 'bg' => '#f1f5f9'], // ماشین آلات
  ];
  @endphp

  <div class="core-cat-grid">
    @foreach($coreCategories as $cat)
      @php $meta = $catIcons[$cat->id] ?? ['icon' => svg_icon('folder', 22), 'color' => '#1f5fa8', 'bg' => '#f0f7ff']; @endphp
      <a href="{{ route('directory', ['cat' => $cat->id]) }}" class="core-cat-card">
        <div class="core-cat-icon" style="background:{{ $meta['bg'] }};color:{{ $meta['color'] }}">
          <span style="display:inline-flex;align-items:center">{!! $meta['icon'] !!}</span>
        </div>
        <div class="core-cat-info">
          <h3 class="core-cat-name">{{ $cat->name }}</h3>
          <span class="core-cat-count">{{ number_format($cat->companies_count) }} شرکت فعال</span>
        </div>
        <span class="core-cat-arrow" style="color:{{ $meta['color'] }}"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
      </a>
    @endforeach
  </div>
</section>

<!-- ۵. بخش کاریابی و استخدام دو ستونه (آگهی‌های استخدام + رزومه کارجویان) -->
<section class="home-section">
  <div class="jobs-dual-grid">
    
    <!-- ستون راست: آگهی‌های استخدام -->
    <div class="jobs-col">
      <div class="jobs-col-head">
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:20px">{!! svg_icon('briefcase', 15) !!}</span>
          <h3 style="margin:0;font-size:17px;font-weight:800;color:#0f172a">فرصت‌های شغلی جدید</h3>
        </div>
        <a href="{{ route('jobs.index') }}" style="font-size:13px;font-weight:700;color:var(--primary)">همه آگهی‌ها <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></a>
      </div>

      <div class="jobs-list">
        @forelse($recentJobs as $job)
          <a href="{{ route('jobs.show', $job) }}" class="job-item-card">
            <div class="job-item-main">
              <h4 class="job-item-title">{{ $job->title }}</h4>
              <p class="job-item-company">
                {{ $job->company->name ?? 'کارخانه معتبر صنعتی' }} · {!! svg_icon('map-pin', 15) !!} {{ $job->province->name ?? 'ایران' }}
              </p>
            </div>
            <div class="job-item-badges">
              @if($job->is_immediate)
                <span class="badge" style="background:#fee2e2;color:#b91c1c;font-size:11px">فوری</span>
              @endif
              <span class="badge" style="background:#eef2ff;color:#4338ca;font-size:11px">
                {{ $job->job_type_label }}
              </span>
            </div>
          </a>
        @empty
          <div class="job-empty-box">
            <p>در حال حاضر آگهی استخدامی فعالی ثبت نشده است.</p>
          </div>
        @endforelse
      </div>

      <div class="jobs-col-footer">
        <a href="{{ route('employer.jobs.create') }}" class="btn ghost small" style="width:100%;text-align:center">
          + ثبت رایگان آگهی استخدام نیرو
        </a>
      </div>
    </div>

    <!-- ستون چپ: بانک رزومه متخصصین صنعت -->
    <div class="jobs-col">
      <div class="jobs-col-head">
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:20px">{!! svg_icon('user', 15) !!}</span>
          <h3 style="margin:0;font-size:17px;font-weight:800;color:#0f172a">رزومه متخصصین و کارجویان</h3>
        </div>
        <a href="{{ route('resumes.index') }}" style="font-size:13px;font-weight:700;color:var(--primary)">بانک کارجویان <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></a>
      </div>

      <div class="jobs-list">
        @forelse($recentResumes as $resume)
          <a href="{{ route('resumes.show', $resume) }}" class="job-item-card" style="text-decoration:none;color:inherit">
            <div class="job-item-main">
              <h4 class="job-item-title">{{ $resume->job_title }}</h4>
              <p class="job-item-company">
                {{ $resume->full_name }} · {!! svg_icon('map-pin', 15) !!} {{ $resume->province->name ?? 'ایران' }}
              </p>
            </div>
            <div class="job-item-badges">
              <span class="badge" style="background:#ecfdf5;color:#047857;font-size:11px">
                {{ $resume->experience_years > 0 ? $resume->experience_years . ' سال سابقه' : 'آماده به کار' }}
              </span>
            </div>
          </a>
        @empty
          <div class="job-empty-box">
            <p>در حال حاضر رزومه‌ای برای نمایش وجود ندارد.</p>
          </div>
        @endforelse
      </div>

      <div class="jobs-col-footer">
        <a href="{{ route('resumes.create') }}" class="btn ghost small" style="width:100%;text-align:center">
          + ثبت رزومه کاری برای شرکت‌ها
        </a>
      </div>
    </div>

  </div>
</section>

  @foreach(($homeCarousels ?? []) as $hc)
    <div style="margin:32px 0 12px">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px">
        <h2 class="home-section-title" style="margin:0">{{ $hc['title'] }}</h2>
        <a href="{{ $hc['link'] }}" class="home-section-link"><span>مشاهده همه</span> <span style="font-size:16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span></a>
      </div>
      <div class="home-pill-filters" style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn small home-pill-btn active" onclick="filterCarouselRow('{{ $hc['id'] }}', '', this)" style="border-radius:999px;padding:5px 14px;font-size:12.5px">همه</button>
        @foreach($hc['pills'] as $pill)
          <button type="button" class="btn ghost small home-pill-btn" onclick="filterCarouselRow('{{ $hc['id'] }}', '{{ $pill }}', this)" style="border-radius:999px;padding:5px 14px;font-size:12.5px">{{ $pill }}</button>
        @endforeach
      </div>
    </div>
    <div class="company-carousel-wrap" data-carousel="{{ $hc['id'] }}">
      <button type="button" class="company-carousel-nav-btn prev-btn" aria-label="قبلی" onclick="slideCompanyRow('{{ $hc['id'] }}', -1)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </button>
      <div class="company-carousel-viewport" id="carousel-{{ $hc['id'] }}">
        <div class="company-carousel-track">
          @foreach($hc['companies'] as $c)
            @php
              $catNames = collect([$c->category?->name])->merge($c->categories->pluck('name'))->filter()->implode(' | ');
            @endphp
            <div class="company-carousel-slide" data-cats="{{ $catNames }}">
              @include('partials.card', ['company' => $c])
            </div>
          @endforeach
        </div>
      </div>
      <button type="button" class="company-carousel-nav-btn next-btn" aria-label="بعدی" onclick="slideCompanyRow('{{ $hc['id'] }}', 1)">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </button>
    </div>
  @endforeach

  <script>
    const initialCarouselTracks = {};
    function filterCarouselRow(carouselId, term, btn) {
      const wrap = btn.closest('div').parentElement;
      wrap.querySelectorAll('.home-pill-btn').forEach(b => {
        b.classList.remove('active');
        b.classList.add('ghost');
      });
      btn.classList.add('active');
      btn.classList.remove('ghost');

      const viewport = document.getElementById('carousel-' + carouselId);
      const track = viewport ? viewport.querySelector('.company-carousel-track') : null;
      if (!viewport || !track) return;

      if (!initialCarouselTracks[carouselId]) {
        initialCarouselTracks[carouselId] = track.innerHTML;
      }

      if (!term) {
        track.innerHTML = initialCarouselTracks[carouselId];
        viewport.scrollTo({ left: 0, behavior: 'smooth' });
        return;
      }

      track.style.opacity = '0.5';
      fetch('{{ route('home.carousel_filter') }}?term=' + encodeURIComponent(term))
        .then(r => r.json())
        .then(data => {
          track.style.opacity = '1';
          if (data.html) {
            track.innerHTML = data.html;
          } else {
            track.innerHTML = '<div style="padding:24px;color:var(--muted);font-size:13.5px">شرکتی در این زیرشاخه یافت نشد.</div>';
          }
          viewport.scrollTo({ left: 0, behavior: 'smooth' });
        })
        .catch(() => {
          track.style.opacity = '1';
        });
    }
  </script>

  <!-- نوار ترغیب مدیران به ارتقای اشتراک -->
  <div class="vip-cta-bar">
    <div class="vip-cta-text">
      <strong>شما هم مدیر یا تولیدکننده در این صنعت هستید؟</strong>
      <span>با ویژه کردن طلایی، در رتبه اول نتایج جستجو و دید هزاران خریدار روزانه قرار بگیرید.</span>
    </div>
    <a href="{{ route('subscription.fee') }}" class="btn vip-cta-btn">
      <span>تعرفه‌های ویژه و اشتراک</span>
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
    </a>
  </div>
</section>
@endif

<!-- ۶. بخش ۲ بنر عریض میانی (حامیان برتر صنعت مشابه ۲ کیلو کاغذ) -->
<section class="home-section">
  <div class="dual-banners-grid">
    
    <!-- بنر ۱: شهباز صنعت آسیا -->
    <div class="dual-banner-box banner-shahbaz">
      <div class="dual-banner-content">
        <span class="dual-banner-badge">تولیدکننده تخصصی ورق</span>
        <h3 class="dual-banner-title">شهباز صنعت آسیا</h3>
        <p class="dual-banner-desc">تولیدکننده انواع سینگل فیس فلوت‌های E, B, C, F در عرض ۱۰۰ تا ۱۶۰ سانتیمتر به صورت رول و شیت</p>
        <a href="{{ route('directory', ['q' => 'شهباز صنعت آسیا']) }}" class="btn dual-banner-btn">
          <span>مشاهده و سفارش</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

    <!-- بنر ۲: مواد شیمیایی و سولفات آلومینیوم -->
    <div class="dual-banner-box banner-alum">
      <div class="dual-banner-content">
        <span class="dual-banner-badge">مواد اولیه و شیمیایی</span>
        <h3 class="dual-banner-title">تولید سولفات آلومینیوم</h3>
        <p class="dual-banner-desc">تولید منعقدکننده‌های ویژه صنایع کاغذسازی، مقوا و تصفیه پساب کارخانجات با خلوص بالا و مطابق استاندارد</p>
        <a href="{{ route('directory', ['q' => 'سولفات']) }}" class="btn dual-banner-btn">
          <span>استعلام قیمت و ارسال نمونه</span>
          <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- ۸. بخش ۱۲ قطب صنعتی برتر کشور (تفکیک جغرافیایی کارخانجات) -->
<section class="home-section">
  <div class="home-section-header">
    <div class="header-right">
      <h2 class="home-section-title">قطب‌های صنعتی برتر کشور</h2>
      <span class="home-section-tag">پوشش سراسری</span>
    </div>
    <span class="home-section-desc-inline">دسترسی مستقیم به کارخانجات بر اساس استان</span>
  </div>

  <div class="provinces-grid">
    @foreach($topProvinces as $province)
      <a href="{{ route('directory', ['province' => $province->id]) }}" class="province-card">
        <div class="province-card-right">
          <span class="province-pin">{!! svg_icon('map-pin', 15) !!}</span>
          <span class="province-name">{{ $province->name }}</span>
        </div>
        <span class="province-badge">{{ number_format($province->companies_count) }} واحد</span>
      </a>
    @endforeach
  </div>
</section>

<!-- ۹. بخش دانشنامه و مقالات تخصصی خریداران صنعت -->
<section class="home-section">
  <div class="home-section-header">
    <div class="header-right">
      <h2 class="home-section-title">دانشنامه و راهنمای تخصصی</h2>
      <span class="home-section-tag">راهنمای خریداران</span>
    </div>
  </div>

  <div class="knowledge-grid">
    
    <div class="knowledge-card">
      <div class="knowledge-tag">اصول فنی ورق‌سازی</div>
      <h3 class="knowledge-title">راهنمای محاسبه گراماژ و مقاومت فلوت در جعبه‌های صادراتی</h3>
      <p class="knowledge-desc">تفاوت مقاومت کارتن‌های فلوت B، C و ترکیب فلوت BC در برابر ضربه، ارتعاشات حمل‌ونقل و رطوبت سردخانه‌ها.</p>
      <div class="knowledge-link">
        <span>مطالعه راهنما</span>
        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
      </div>
    </div>

    <div class="knowledge-card">
      <div class="knowledge-tag">مواد اولیه کاغذ</div>
      <h3 class="knowledge-title">تفاوت کاغذ لاینر، کرافت خالص و فلوتینگ در استحکام کارتن</h3>
      <p class="knowledge-desc">چگونه با انتخاب ترکیب صحیح لایه‌های داخلی و خارجی، وزن بسته‌بندی را کاهش داده و استحکام جعبه را دوچندان کنیم؟</p>
      <div class="knowledge-link">
        <span>مطالعه راهنما</span>
        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
      </div>
    </div>

    <div class="knowledge-card">
      <div class="knowledge-tag">فناوری‌های چاپ</div>
      <h3 class="knowledge-title">انتخاب مناسب‌ترین شیوه چاپ: افست، فلکسو یا سیلک؟</h3>
      <p class="knowledge-desc">بررسی اقتصادی تیراژ، رزولوشن مورد نیاز، سلفون‌کشی و یووی موضعی در بسته‌بندی محصولات صنایع غذایی و دارویی.</p>
      <div class="knowledge-link">
        <span>مطالعه راهنما</span>
        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg></span>
      </div>
    </div>

  </div>
</section>

<!-- ۱۰. کادر فراخوان نصب اپلیکیشن و کانال تلگرام ۲ کیلو کاغذ -->
<section class="home-section" id="app-download">
  <div class="app-cta-banner">
    <div class="app-cta-content">
      <div class="app-cta-badge">همراه هوشمند صنعت</div>
      <h2 class="app-cta-title">اپلیکیشن اختصاصی ۲ کیلو کاغذ را نصب کنید</h2>
      <p class="app-cta-desc">بانک اطلاعات بیش از ۹۰۰ شرکت، استعلام لحظه‌ای قیمت، فرصت‌های شغلی و دسترسی آفلاین به تلفن کارخانجات همگی در جیب شما.</p>
      <div class="app-cta-actions">
        <a href="{{ route('home') }}" class="btn app-btn-white">
          <span>دانلود مستقیم اپلیکیشن</span>
          <span>{!! svg_icon('download', 15) !!}</span>
        </a>
        <a href="https://t.me" target="_blank" rel="noopener" class="btn app-btn-trans">
          <span>عضویت در کانال تلگرام قیمت‌ها</span>
          <span>{!! svg_icon('send', 15) !!}</span>
        </a>
      </div>
    </div>
    <div class="app-cta-icon-box">
      <span style="font-size:100px;opacity:0.35">{!! svg_icon('smartphone', 15) !!}</span>
    </div>
  </div>
</section>

<!-- ۱۱. نوار آمار و اعتبار پلتفرم (۴ شاخص کلیدی اعتماد) -->
<section class="home-section">
  <div class="stats-counter-strip">
    <div class="stat-counter-item">
      <div class="stat-counter-num">۹۰۰+</div>
      <div class="stat-counter-label">کارخانه و تولیدکننده فعال</div>
    </div>
    <div class="stat-counter-item">
      <div class="stat-counter-num">۳۱</div>
      <div class="stat-counter-label">استان تحت پوشش سراسری</div>
    </div>
    <div class="stat-counter-item">
      <div class="stat-counter-num">۲۵۰+</div>
      <div class="stat-counter-label">رسته و کالای تخصصی کاغذ و چاپ</div>
    </div>
    <div class="stat-counter-item">
      <div class="stat-counter-num">۱۰۰٪</div>
      <div class="stat-counter-label">ارتباط مستقیم و بدون واسطه</div>
    </div>
  </div>
</section>

<link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v={{ file_exists(public_path('assets/css/home.css')) ? filemtime(public_path('assets/css/home.css')) : '1.0' }}">
<script src="{{ asset('assets/js/home.js') }}?v={{ file_exists(public_path('assets/js/home.js')) ? filemtime(public_path('assets/js/home.js')) : '1.0' }}" defer></script>
@endsection
