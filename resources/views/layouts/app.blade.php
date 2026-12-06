<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'دایرکتوری صنعت کاغذ، چاپ و بسته‌بندی' }} | {{ config('app.name') }}</title>
<meta name="description" content="{{ $description ?? 'دایرکتوری شرکت‌های کاغذ، چاپ و بسته‌بندی ایران' }}">
<meta name="robots" content="noindex, nofollow">
<link rel="canonical" href="{{ $canonical ?? url()->current() }}">
<link rel="stylesheet" href="{{ asset('assets/fonts/vazirmatn/Vazirmatn-font-face.css') }}">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}?v={{ file_exists(public_path('assets/style.css')) ? filemtime(public_path('assets/style.css')) : '1.2' }}">
<script>
  (function() {
    try {
      if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
      }
    } catch (e) {}
  })();
</script>
@stack('head')
</head>
<body>
<header class="site site-header-2row">
  <!-- ردیف اول: لوگو، جستجوی سراسری، تغییر شب/روز، ثبت اطلاعات و میز کار/ورود -->
  <div class="container header-top-row">
    <!-- دکمه منوی موبایل (سمت راست در موبایل) -->
    <button type="button" class="mobile-menu-toggle" onclick="toggleMobileHeaderNav()" aria-label="منوی سایت">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>

    <a class="logo header-brand" href="{{ route('home') }}">
      <span style="display:inline-flex;align-items:center;gap:8px">
        <span>{{ config('app.name') }}</span>
      </span>
    </a>

    <!-- جستجوی سریع سراسری در هدر -->
    <form class="header-search-form" action="{{ route('directory') }}" method="get" role="search">
      <input type="text" name="q" class="header-search-input" value="{{ request('q') }}" placeholder="جستجو برای نام شرکت، محصول یا رسته..." aria-label="جستجوی شرکت‌ها">
      <button type="submit" class="header-search-btn" aria-label="جستجو">
        {!! svg_icon('search', 17) !!}
      </button>
    </form>

    <!-- دکمه‌های کاربری سمت چپ -->
    <div class="header-user-actions">
      <!-- دکمه حالت شب و روز -->
      <button type="button" id="themeToggleBtn" class="theme-toggle-btn" onclick="toggleSiteTheme()" title="تغییر حالت شب و روز" aria-label="تغییر حالت شب و روز">
        <span class="theme-icon-sun" style="display:none">{!! svg_icon('sun', 17) !!}</span>
        <span class="theme-icon-moon">{!! svg_icon('moon', 17) !!}</span>
      </button>

      <!-- دکمه ثبت اطلاعات (منوی کشویی) -->
      <div class="header-dropdown header-add-dropdown">
        <button type="button" class="header-add-btn" onclick="toggleHeaderDropdown(this)">
          <span class="header-add-plus">{!! svg_icon('plus', 14) !!}</span>
          <span>ثبت اطلاعات</span>
          {!! svg_icon('chevron-down', 13) !!}
        </button>
        <div class="header-dropdown-menu">
          <a href="{{ route('companies.create') }}">{!! svg_icon('building', 15) !!} ثبت رایگان شرکت / کارخانه</a>
          <a href="{{ route('employer.jobs.create') }}">{!! svg_icon('briefcase', 15) !!} ثبت آگهی استخدام</a>
          <a href="{{ route('resumes.create') }}">{!! svg_icon('user', 15) !!} ثبت رزومه کارجو</a>
        </div>
      </div>

      <!-- دکمه حساب من / میز کار / ورود -->
      @auth
        @php $authUser = auth()->user(); @endphp
        <div class="header-dropdown">
          <button type="button" class="header-account-btn" onclick="toggleHeaderDropdown(this)">
            {!! svg_icon('user', 15) !!}
            <span>{{ \Illuminate\Support\Str::limit($authUser->name ?: $authUser->phone, 18) }}</span>
            {!! svg_icon('chevron-down', 13) !!}
          </button>
          <div class="header-dropdown-menu header-account-menu">
            <div style="padding:8px 12px;border-bottom:1px solid var(--border);margin-bottom:2px">
              <div style="font-size:15px;font-weight:700;color:var(--text)">{{ $authUser->name ?: 'کاربر گرامی' }}</div>
              <div style="font-size:14px;color:var(--muted);direction:ltr;text-align:right;margin-top:2px">{{ $authUser->phone }}</div>
            </div>
            <a href="{{ route('dashboard') }}" style="font-size:14.5px">{!! svg_icon('user', 16) !!} میز کار من</a>
            @if($authUser->isAdmin())
              <a href="{{ route('admin.dashboard') }}" style="color:#d97706;font-weight:700;font-size:14.5px">{!! svg_icon('star-filled', 16) !!} پنل مدیریت</a>
            @endif
            <form method="post" action="{{ route('logout') }}" style="margin:2px 0 0">
              @csrf
              <button type="submit" class="header-logout-item" style="font-size:14.5px">{!! svg_icon('x-circle', 16) !!} خروج از حساب</button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="header-account-btn">
          {!! svg_icon('user', 15) !!}
          <span>ورود / ثبت‌نام</span>
        </a>
      @endauth

      <!-- دکمه‌های موبایل: ذره‌بین و آدمک (سمت چپ ذره‌بین) -->
      <button type="button" class="mobile-icon-btn mobile-search-toggle" onclick="openMobileSearch()" aria-label="جستجو">
        {!! svg_icon('search', 20) !!}
      </button>
      @auth
        <button type="button" class="mobile-icon-btn mobile-account-toggle" onclick="toggleMobileDashboardDrawer()" aria-label="منوی داشبورد">
          {!! svg_icon('user', 20) !!}
        </button>
      @else
        <a href="{{ route('login') }}" class="mobile-icon-btn mobile-account-toggle" aria-label="ورود / ثبت‌نام">
          {!! svg_icon('user', 20) !!}
        </a>
      @endauth
    </div>
  </div>

  <div id="mobileNavBackdrop" class="mobile-drawer-backdrop" onclick="closeAllMobileDrawers()"></div>

  <!-- ردیف دوم: منوی اصلی سایت -->
  <nav class="header-bottom-row" id="headerBottomNav" aria-label="منوی اصلی">
    <div class="mobile-drawer-header">
      <span style="font-weight:800;font-size:16px;color:var(--text)">منوی سایت</span>
      <div style="display:flex;align-items:center;gap:6px">
        <button type="button" class="mobile-drawer-close" onclick="toggleSiteTheme()" title="تغییر حالت شب و روز" aria-label="تغییر حالت شب و روز" style="font-size:16px">
          <span class="theme-icon-sun" style="display:none">{!! svg_icon('sun', 17) !!}</span>
          <span class="theme-icon-moon">{!! svg_icon('moon', 17) !!}</span>
        </button>
        <button type="button" class="mobile-drawer-close" onclick="closeAllMobileDrawers()" aria-label="بستن منو">&times;</button>
      </div>
    </div>
    <div class="container header-nav-list">
      <a href="{{ route('home') }}" class="header-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
        {!! svg_icon('home', 16) !!}
        <span>خانه</span>
      </a>
      <span class="header-nav-sep"></span>

      <div class="header-dropdown">
        <a href="{{ route('directory') }}" class="header-nav-link {{ request()->routeIs('directory') ? 'active' : '' }}">
          {!! svg_icon('briefcase', 16) !!}
          <span>شرکت‌ها</span>
          {!! svg_icon('chevron-down', 13) !!}
        </a>
        <div class="header-dropdown-menu">
          <a href="{{ route('directory') }}">{!! svg_icon('building', 15) !!} همه شرکت‌ها و کارخانجات</a>
          <a href="{{ route('directory', ['featured' => 1]) }}">{!! svg_icon('star-filled', 15) !!} شرکت‌های ویژه</a>
          <a href="{{ route('companies.create') }}">{!! svg_icon('plus', 15) !!} ثبت رایگان شرکت</a>
        </div>
      </div>
      <span class="header-nav-sep"></span>

      <div class="header-dropdown">
        <a href="{{ route('categories.index') }}" class="header-nav-link {{ request()->routeIs('categories.*') || request()->routeIs('locations.*') ? 'active' : '' }}">
          {!! svg_icon('folder', 16) !!}
          <span>دسته‌بندی‌ها</span>
          {!! svg_icon('chevron-down', 13) !!}
        </a>
        <div class="header-dropdown-menu">
          <a href="{{ route('categories.index') }}">{!! svg_icon('folder', 15) !!} دسته‌بندی بر اساس فعالیت</a>
          <a href="{{ route('locations.index') }}">{!! svg_icon('map-pin', 15) !!} دسته‌بندی بر اساس استان</a>
          <a href="{{ route('categories.role', ['role' => 'تولیدکننده']) }}">{!! svg_icon('factory', 15) !!} تولیدکنندگان</a>
          <a href="{{ route('categories.role', ['role' => 'واردکننده']) }}">{!! svg_icon('ship', 15) !!} واردکنندگان</a>
          <a href="{{ route('categories.role', ['role' => 'فروشنده']) }}">{!! svg_icon('store', 15) !!} فروشندگان و تامین‌کنندگان</a>
          <a href="{{ route('categories.role', ['role' => 'چاپخانه']) }}">{!! svg_icon('printer', 15) !!} چاپخانه‌ها</a>
          <a href="{{ route('categories.role', ['role' => 'خدمات‌دهنده']) }}">{!! svg_icon('settings', 15) !!} خدمات‌دهندگان فنی</a>
        </div>
      </div>
      <span class="header-nav-sep"></span>

      <div class="header-dropdown">
        <a href="{{ route('jobs.index') }}" class="header-nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}">
          {!! svg_icon('users', 16) !!}
          <span>کاریابی</span>
          {!! svg_icon('chevron-down', 13) !!}
        </a>
        <div class="header-dropdown-menu">
          <a href="{{ route('jobs.index') }}">{!! svg_icon('briefcase', 15) !!} فرصت‌های شغلی و استخدام</a>
          <a href="{{ route('resumes.index') }}">{!! svg_icon('users', 15) !!} بانک کارجویان و رزومه‌ها</a>
          <a href="{{ route('employer.jobs.create') }}">{!! svg_icon('plus', 15) !!} ثبت آگهی استخدام</a>
          <a href="{{ route('resumes.create') }}">{!! svg_icon('user', 15) !!} ثبت رزومه کارجو</a>
        </div>
      </div>
      <span class="header-nav-sep"></span>

      <div class="header-dropdown">
        <a href="{{ route('subscription.fee') }}" class="header-nav-link {{ request()->routeIs('subscription.fee') || request()->routeIs('advertising') ? 'active' : '' }}">
          {!! svg_icon('gem', 16) !!}
          <span>تعرفه‌ها</span>
          {!! svg_icon('chevron-down', 13) !!}
        </a>
        <div class="header-dropdown-menu">
          <a href="{{ route('subscription.fee') }}">{!! svg_icon('star-filled', 15) !!} تعرفه اشتراک‌ها</a>
          <a href="{{ route('advertising') }}">{!! svg_icon('megaphone', 15) !!} تعرفه تبلیغات و بنرها</a>
        </div>
      </div>
      <span class="header-nav-sep"></span>

      <div class="header-dropdown">
        <a href="{{ route('pages.about') }}" class="header-nav-link {{ request()->routeIs('pages.*') ? 'active' : '' }}">
          {!! svg_icon('info', 16) !!}
          <span>سایر اطلاعات</span>
          {!! svg_icon('chevron-down', 13) !!}
        </a>
        <div class="header-dropdown-menu">
          <a href="{{ route('pages.phone-numbers') }}">{!! svg_icon('phone', 15) !!} شماره تماس‌های ضروری صنایع سلولزی</a>
          <a href="{{ route('pages.app') }}">{!! svg_icon('smartphone', 15) !!} دانلود اپلیکیشن</a>
          <a href="{{ route('pages.faqs') }}">{!! svg_icon('help', 15) !!} سوالات متداول کاربران</a>
          <a href="{{ route('pages.about') }}">{!! svg_icon('info', 15) !!} درباره ۲ کیلو کاغذ</a>
          <a href="{{ route('pages.contact') }}">{!! svg_icon('mail', 15) !!} تماس با ما</a>
        </div>
      </div>
    </div>
  </nav>
</header>

@auth
<!-- کشوی منوی داشبورد در موبایل -->
<aside id="mobileDashboardDrawer" class="mobile-dashboard-drawer" aria-label="منوی داشبورد">
  <div class="mobile-drawer-header">
    <div>
      <div style="font-weight:800;font-size:15px;color:var(--text)">{{ auth()->user()->name ?: 'کاربر گرامی' }}</div>
      <div style="font-size:12px;color:var(--muted);direction:ltr;text-align:right">{{ auth()->user()->phone }}</div>
    </div>
    <div style="display:flex;align-items:center;gap:6px">
      <button type="button" class="mobile-drawer-close" onclick="toggleSiteTheme()" title="تغییر حالت شب و روز" aria-label="تغییر حالت شب و روز" style="font-size:16px">
        <span class="theme-icon-sun" style="display:none">{!! svg_icon('sun', 17) !!}</span>
        <span class="theme-icon-moon">{!! svg_icon('moon', 17) !!}</span>
      </button>
      <button type="button" class="mobile-drawer-close" onclick="closeAllMobileDrawers()" aria-label="بستن">&times;</button>
    </div>
  </div>
  <nav class="mobile-dash-nav">
    <a href="{{ route('dashboard') }}" onclick="closeAllMobileDrawers()">{!! svg_icon('home', 16) !!} داشبورد</a>
    <a href="{{ route('dashboard') }}#companies" onclick="closeAllMobileDrawers()">{!! svg_icon('building', 16) !!} شرکت‌های من</a>
    <a href="{{ route('dashboard') }}#saved" onclick="closeAllMobileDrawers()">{!! svg_icon('star-filled', 16) !!} شرکت‌های ذخیره‌شده</a>
    <a href="{{ route('dashboard') }}#jobs" onclick="closeAllMobileDrawers()">{!! svg_icon('briefcase', 16) !!} آگهی‌های استخدام من</a>
    <a href="{{ route('dashboard') }}#resumes" onclick="closeAllMobileDrawers()">{!! svg_icon('user', 16) !!} رزومه‌ها</a>
    <a href="{{ route('dashboard') }}#alerts" onclick="closeAllMobileDrawers()">{!! svg_icon('bell', 16) !!} گوش‌به‌زنگ</a>
    <a href="{{ route('dashboard') }}#analytics" onclick="closeAllMobileDrawers()">{!! svg_icon('bar-chart', 16) !!} آمار بازدید</a>
    <a href="{{ route('dashboard') }}#subscription" onclick="closeAllMobileDrawers()">{!! svg_icon('crown', 16) !!} اشتراک و پرداخت</a>
    <a href="{{ route('dashboard') }}#messages" onclick="closeAllMobileDrawers()">{!! svg_icon('mail', 16) !!} پیام‌ها و اعلان‌ها</a>
    <a href="{{ route('dashboard') }}#account" onclick="closeAllMobileDrawers()">{!! svg_icon('settings', 16) !!} ویرایش حساب کاربری</a>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('admin.dashboard') }}" style="color:#0369a1;font-weight:700;background:#eff6ff">{!! svg_icon('crown', 16) !!} پنل مدیریت کل سایت</a>
    @endif
    <form method="post" action="{{ route('logout') }}" style="margin:8px 0 0">
      @csrf
      <button type="submit" class="mobile-dash-logout">{!! svg_icon('x-circle', 16) !!} خروج از حساب</button>
    </form>
  </nav>
</aside>
@endauth

<!-- جستجوی تمام صفحه در موبایل -->
<div id="mobileSearchOverlay" class="mobile-search-overlay" aria-hidden="true">
  <div class="mobile-search-overlay-header">
    <span style="font-weight:800;font-size:16px;color:var(--text)">جستجو در {{ config('app.name') }}</span>
    <button type="button" class="mobile-drawer-close" onclick="closeMobileSearch()" aria-label="بستن جستجو">&times;</button>
  </div>
  <form action="{{ route('directory') }}" method="get" class="mobile-search-overlay-form">
    <input type="search" id="mobileSearchInput" name="q" value="{{ request('q') }}" placeholder="جستجو برای نام شرکت، محصول یا رسته..." autocomplete="off">
  </form>
</div>
@yield('hero')
<main class="container">
  @if(session('ok'))<div class="notice ok" style="margin-bottom:16px">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="notice bad" style="margin-bottom:16px">{{ session('error') }}</div>@endif
  @yield('content')
</main>
<footer class="site-footer">
  <div class="container footer-container">
    
    <div class="footer-grid">
      <!-- ستون ۱: درباره ۲ کیلو کاغذ -->
      <div class="footer-col col-about">
        <h3 class="footer-col-title">درباره ۲ کیلو کاغذ</h3>
        <p class="footer-about-text">
          مرکز و مرجع جامع صنعت کاغذ، کارتن، مقوا، چاپ و بسته‌بندی ایران؛ بستری هوشمند برای ارتباط مستقیم و بی‌واسطه تولیدکنندگان، واردکنندگان، چاپخانه‌ها و خریداران سراسر کشور.
        </p>
        <div class="footer-social-row">
          <a href="https://ble.ir/dokilopaper" target="_blank" rel="noopener" class="footer-social-btn" title="پیام‌رسان بله">
            <span>{!! svg_icon('message', 15) !!} بله</span>
          </a>
          <a href="https://t.me/dokilopaper" target="_blank" rel="noopener" class="footer-social-btn" title="تلگرام">
            <span>{!! svg_icon('send', 15) !!} تلگرام</span>
          </a>
          <a href="https://instagram.com/2kilopaper" target="_blank" rel="noopener" class="footer-social-btn" title="اینستاگرام">
            <span>{!! svg_icon('camera', 15) !!} اینستاگرام</span>
          </a>
        </div>
      </div>

      <!-- ستون ۲: دسترسی سریع و خدمات -->
      <div class="footer-col">
        <h4 class="footer-col-title">دسترسی سریع</h4>
        <ul class="footer-links">
          <li><a href="{{ route('home') }}">صفحه اصلی</a></li>
          <li><a href="{{ route('directory') }}">دایرکتوری و جستجوی شرکت‌ها</a></li>
          <li><a href="{{ route('categories.index') }}">دسته‌بندی بر اساس زمینه فعالیت</a></li>
          <li><a href="{{ route('locations.index') }}">دسته‌بندی بر اساس استان</a></li>
          <li><a href="{{ route('jobs.index') }}">فرصت‌های شغلی و کاریابی</a></li>
          <li><a href="{{ route('subscription.fee') }}">تعرفه‌های اشتراک و ویژه</a></li>
          <li><a href="{{ route('advertising') }}">تعرفه و جایگاه‌های تبلیغات</a></li>
          <li><a href="{{ route('companies.create') }}">ثبت رایگان شرکت و کارگاه</a></li>
        </ul>
      </div>

      <!-- ستون ۳: راهنما و صفحات رسمی -->
      <div class="footer-col">
        <h4 class="footer-col-title">راهنما و اطلاعات</h4>
        <ul class="footer-links">
          <li><a href="{{ route('pages.phone-numbers') }}">شماره تماس‌های صنایع سلولزی</a></li>
          <li><a href="{{ route('pages.app') }}">دانلود اپلیکیشن ۲ کیلو کاغذ</a></li>
          <li><a href="{{ route('pages.faqs') }}">سوالات متداول کاربران</a></li>
          <li><a href="{{ route('pages.about') }}">درباره ۲ کیلو کاغذ</a></li>
          <li><a href="{{ route('pages.terms') }}">شرایط و قوانین استفاده</a></li>
          <li><a href="{{ route('pages.privacy') }}">سیاست‌نامه حریم خصوصی</a></li>
        </ul>
      </div>

      <!-- ستون ۴: ارتباط با پشتیبانی -->
      <div class="footer-col col-contact">
        <h4 class="footer-col-title">تماس و پشتیبانی</h4>
        <div class="footer-contact-item">
          <span class="f-icon">{!! svg_icon('phone', 15) !!}</span>
          <div class="f-info">
            <span class="f-lbl">پشتیبانی تلفنی:</span>
            <a href="tel:02128421075" class="f-val ltr-text">۰۲۱-۲۸۴۲۱۰۷۵</a>
          </div>
        </div>

        <div class="footer-contact-item">
          <span class="f-icon">{!! svg_icon('mail', 15) !!}</span>
          <div class="f-info">
            <span class="f-lbl">پست الکترونیکی:</span>
            <a href="mailto:support@2kilopaper.ir" class="f-val ltr-text">support@2kilopaper.ir</a>
          </div>
        </div>

        <div class="footer-contact-item">
          <span class="f-icon">{!! svg_icon('map-pin', 15) !!}</span>
          <div class="f-info">
            <span class="f-lbl">آدرس دفتر مرکزی:</span>
            <span class="f-val" style="font-size:12.5px">تهران، خیابان مطهری، خیابان میرعماد، پلاک ۱۱، طبقه ۲</span>
          </div>
        </div>
      </div>
    </div>

    <!-- نوار کپی‌رایت پایین -->
    <div class="footer-bottom-bar">
      <div class="footer-copyright">
        © {{ date('Y') }} ۲ کیلو کاغذ · کلیه حقوق مادی و معنوی محفوظ است.
      </div>
      <div class="footer-bottom-links">
        <a href="{{ route('pages.terms') }}">قوانین و ضوابط</a>
        <span>·</span>
        <a href="{{ route('pages.privacy') }}">حریم خصوصی</a>
        <span>·</span>
        <a href="{{ route('pages.contact') }}">تماس با ما</a>
      </div>
    </div>

  </div>
</footer>

<link rel="stylesheet" href="{{ asset('assets/css/app-layout.css') }}?v={{ file_exists(public_path('assets/css/app-layout.css')) ? filemtime(public_path('assets/css/app-layout.css')) : '1.0' }}">
<script src="{{ asset('assets/js/app-layout.js') }}?v={{ file_exists(public_path('assets/js/app-layout.js')) ? filemtime(public_path('assets/js/app-layout.js')) : '1.0' }}" defer></script>
</body>
</html>
