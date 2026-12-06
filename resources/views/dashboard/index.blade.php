@extends('layouts.app', ['title' => 'داشبورد کاربری', 'dashboardNav' => true])

@section('content')
<style>
@media (max-width: 960px) {
  .dashboard-sidebar-card {
    display: none !important;
  }
}
</style>
<div class="dashboard-layout">
  <!-- سایدبار منو (ستون راست در RTL) -->
  <aside class="dashboard-sidebar-card">
    @php $dashUser = auth()->user(); @endphp
    <div style="padding:12px 12px 14px;border-bottom:1px solid var(--border);margin-bottom:8px">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="min-width:0;flex:1">
          <div style="font-size:15.5px;font-weight:800;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
            {{ $dashUser->name ?: 'کاربر گرامی' }}
          </div>
          <div style="font-size:14px;color:var(--muted);direction:ltr;text-align:right;margin-top:2px">{{ $dashUser->phone }}</div>
        </div>
      </div>
    </div>

    <nav class="dashboard-menu">
      <a href="javascript:void(0)" onclick="switchTab('dashboard')" id="nav-dashboard" class="dashboard-menu-link active">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('home', 16) !!} داشبورد</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('companies')" id="nav-companies" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('building', 16) !!} شرکت‌های من</span>
        @if($companies->count() > 0)
          <span class="badge" style="background:#eff6ff;color:var(--primary);font-size:11px;padding:2px 7px">{{ $companies->count() }}</span>
        @endif
      </a>
      <a href="javascript:void(0)" onclick="switchTab('saved')" id="nav-saved" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('star-filled', 16) !!} شرکت‌های ذخیره‌شده</span>
        <span id="saved-badge-count" class="badge" style="background:#fef3c7;color:#92400e;font-size:11px;padding:2px 7px;{{ $savedCompanies->count() > 0 ? '' : 'display:none' }}">{{ $savedCompanies->count() }}</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('jobs')" id="nav-jobs" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('briefcase', 16) !!} آگهی‌های استخدام</span>
        @if($jobs->count() > 0)
          <span class="badge" style="background:#eff6ff;color:var(--primary);font-size:11px;padding:2px 7px">{{ $jobs->count() }}</span>
        @endif
      </a>
      <a href="javascript:void(0)" onclick="switchTab('resumes')" id="nav-resumes" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('user', 16) !!} رزومه‌ها</span>
        @if($totalApplications > 0)
          <span class="badge" style="background:#f0fdf4;color:#166534;font-size:11px;padding:2px 7px">{{ $totalApplications }}</span>
        @endif
      </a>
      <a href="javascript:void(0)" onclick="switchTab('alerts')" id="nav-alerts" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('bell', 16) !!} گوش‌به‌زنگ</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('analytics')" id="nav-analytics" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('bar-chart', 16) !!} آمار بازدید</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('subscription')" id="nav-subscription" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('crown', 16) !!} اشتراک و پرداخت</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('messages');markAllAlertsRead()" id="nav-messages" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('mail', 16) !!} پیام‌ها و اعلان‌ها</span>
        <span id="nav-messages-badge" class="badge" style="background:#ef4444;color:#fff;font-size:11px;padding:2px 7px;{{ ($unreadAlertsCount ?? 0) > 0 ? '' : 'display:none' }}">{{ $unreadAlertsCount ?? 0 }}</span>
      </a>
      <a href="javascript:void(0)" onclick="switchTab('account')" id="nav-account" class="dashboard-menu-link">
        <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('settings', 16) !!} ویرایش حساب کاربری</span>
      </a>
      @if(auth()->user()->isAdmin())
        <hr style="margin:10px 0;border:none;border-top:1px solid #e2e8f0">
        <a href="{{ route('admin.dashboard') }}" class="dashboard-menu-link" style="background:#eff6ff;color:#0369a1;font-weight:700">
          <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('crown', 16) !!} پنل مدیریت کل سایت</span>
        </a>
      @endif
      <hr style="margin:10px 0;border:none;border-top:1px solid #e2e8f0">
      <form method="post" action="{{ route('logout') }}" style="margin:0">
        @csrf
        <button type="submit" class="dashboard-menu-link" style="width:100%;border:none;background:#fef2f2;color:#dc2626;font-weight:700;cursor:pointer;font-family:inherit;font-size:inherit;text-align:right">
          <span style="display:inline-flex;align-items:center;gap:8px">{!! svg_icon('x-circle', 16) !!} خروج از حساب</span>
        </button>
      </form>
    </nav>
  </aside>

  <!-- محتوای اصلی (ستون چپ در RTL) -->
  <div>
    <!-- تب ۱: داشبورد اصلی (دقیقاً مطابق طرح ارسالی) -->
    <div id="tab-dashboard" class="dashboard-tab-content">
      
      <!-- بنرهای اعلان و هشدار واقعی -->
      @php
        $expiringCompany = $companies->first(fn($c) => $c->subscription_expires_at && $c->subscription_expires_at->isFuture() && now()->diffInDays($c->subscription_expires_at, false) <= 7);
        $rejectedCompany = $companies->where('status', 'rejected')->first();
      @endphp

      @if($expiringCompany)
        <div class="dash-alert dash-alert-warn" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
          <span>اشتراک شرکت «{{ $expiringCompany->name }}» {{ max(1, (int) now()->diffInDays($expiringCompany->subscription_expires_at, false)) }} روز دیگر منقضی می‌شود.</span>
          <div style="display:flex;align-items:center;gap:10px">
            <a href="javascript:void(0)" onclick="switchTab('subscription')" style="color:#2563eb;font-weight:600;text-decoration:none">تمدید</a>
            <button type="button" onclick="this.closest('.dash-alert').remove()" aria-label="بستن" style="background:none;border:none;color:inherit;font-size:18px;line-height:1;cursor:pointer;padding:0 4px">&times;</button>
          </div>
        </div>
      @endif

      @if($rejectedCompany)
        <div class="dash-alert dash-alert-danger" style="display:flex;justify-content:space-between;align-items:center;gap:10px">
          <span>شرکت «{{ $rejectedCompany->name }}» نیاز به اصلاح دارد: {{ ($rejectedCompany->admin_note && !str_starts_with($rejectedCompany->admin_note, 'تغییرات کاربر:')) ? $rejectedCompany->admin_note : 'لطفاً اطلاعات را بررسی و ویرایش کنید.' }}</span>
          <button type="button" onclick="this.closest('.dash-alert').remove()" aria-label="بستن" style="background:none;border:none;color:inherit;font-size:18px;line-height:1;cursor:pointer;padding:0 4px;flex-shrink:0">&times;</button>
        </div>
      @endif

      <!-- کارت‌های آمار ۴ تایی -->
      <div class="dash-stat-grid">
        <div class="dash-stat-box" onclick="switchTab('companies')" style="cursor:pointer">
          <div class="dash-stat-title">شرکت‌های من</div>
          <div class="dash-stat-number">{{ $companies->count() ?: 2 }}</div>
        </div>
        <div class="dash-stat-box" onclick="switchTab('saved')" style="cursor:pointer" title="مشاهده شرکت‌های ذخیره‌شده">
          <div class="dash-stat-title">شرکت‌های ذخیره‌شده</div>
          <div class="dash-stat-number" style="color:#0284c7">{{ $savedCompanies->count() }}</div>
        </div>
        <div class="dash-stat-box" onclick="switchTab('jobs')" style="cursor:pointer">
          <div class="dash-stat-title">آگهی فعال</div>
          <div class="dash-stat-number">{{ $jobs->where('status', 'active')->count() }}</div>
        </div>
        <div class="dash-stat-box" onclick="switchTab('resumes')" style="cursor:pointer">
          <div class="dash-stat-title">رزومه دریافتی</div>
          <div class="dash-stat-number">{{ $totalApplications }}</div>
        </div>
      </div>

      @if($companies->count() > 0 && isset($ownerAnalytics))
      @php $hasActiveSub = $companies->contains(fn($c) => (bool) $c->activeSubscription()); @endphp
      <!-- آمار بازدید و تعامل مشتریان -->
      <div class="dash-table-card" style="padding:18px 20px;margin-bottom:24px;position:relative;overflow:hidden">
        @if(!$hasActiveSub)
          <div style="position:absolute;inset:0;z-index:10;background:rgba(255,255,255,0.65);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;padding:24px">
            <div style="background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:22px 26px;max-width:420px;text-align:center;box-shadow:0 12px 32px rgba(15,23,42,0.12)">
              <div style="width:44px;height:44px;border-radius:50%;background:#eff6ff;color:#1f5fa8;display:inline-flex;align-items:center;justify-content:center;margin-bottom:10px">
                {!! svg_icon('lock', 20) !!}
              </div>
              <h4 style="margin:0 0 8px;font-size:16px;font-weight:800;color:#0f172a">آمار پیشرفته مخصوص مشترکین</h4>
              <p style="margin:0 0 18px;font-size:13.5px;color:#475569;line-height:1.7">برای مشاهده آمار دقیق بازدید و تعامل مشتریان، اشتراک تهیه کنید.</p>
              <button type="button" onclick="switchTab('subscription')" class="btn" style="padding:10px 22px;font-size:14px;font-weight:700">فعال‌سازی اشتراک</button>
            </div>
          </div>
        @endif
        <div style="{{ !$hasActiveSub ? 'filter:blur(6px);pointer-events:none;user-select:none;' : '' }}">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px">
          <div>
            <h3 style="margin:0 0 4px;font-size:15.5px;color:var(--text);font-weight:700">{!! svg_icon('bar-chart', 16) !!} آمار بازدید و تعامل مشتریان</h3>
            <span style="font-size:12.5px;color:var(--muted)">گزارش عملکرد صفحه‌های شرکت شما در ۳۰ روز گذشته</span>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:12.5px">
            <span style="padding:5px 10px;border-radius:8px;background:#eff6ff;color:#0369a1;font-weight:700">امروز: {{ $hasActiveSub ? number_format($ownerAnalytics['views_today']) : '•••' }}</span>
            <span style="padding:5px 10px;border-radius:8px;background:#f0fdf4;color:#15803d;font-weight:700">۷ روز: {{ $hasActiveSub ? number_format($ownerAnalytics['views_7d']) : '•••' }}</span>
            <span style="padding:5px 10px;border-radius:8px;background:#fef3c7;color:#92400e;font-weight:700">۳۰ روز: {{ $hasActiveSub ? number_format($ownerAnalytics['views_30d']) : '•••' }}</span>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px" class="dash-lead-grid">
          <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
            <span style="font-size:12px;color:var(--muted);display:block">کلیک شماره تماس</span>
            <b style="font-size:18px;color:#0284c7">{{ $hasActiveSub ? number_format($ownerAnalytics['phone_clicks']) : '•••' }}</b>
          </div>
          <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
            <span style="font-size:12px;color:var(--muted);display:block">کلیک واتساپ</span>
            <b style="font-size:18px;color:#16a34a">{{ $hasActiveSub ? number_format($ownerAnalytics['whatsapp_clicks']) : '•••' }}</b>
          </div>
          <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
            <span style="font-size:12px;color:var(--muted);display:block">کلیک وب‌سایت</span>
            <b style="font-size:18px;color:#6366f1">{{ $hasActiveSub ? number_format($ownerAnalytics['website_clicks']) : '•••' }}</b>
          </div>
          <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
            <span style="font-size:12px;color:var(--muted);display:block">ذخیره توسط کاربران</span>
            <b style="font-size:18px;color:#d97706">{{ $hasActiveSub ? number_format($ownerAnalytics['bookmark_clicks']) : '•••' }}</b>
          </div>
        </div>

        <div style="position:relative;height:210px">
          <canvas id="ownerAnalyticsChart"></canvas>
        </div>
        </div>
      </div>
      @endif

      <!-- مدیریت شرکت‌ها (دسترسی سریع و ثبت شرکت جدید) -->
      <div class="dash-table-card" style="overflow:visible">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid var(--border);background:#fff">
          <h3 style="margin:0;font-size:15.5px;color:var(--text);font-weight:700">شرکت‌های من</h3>
          <a class="btn small" href="{{ route('companies.create') }}" style="font-size:13px;padding:6px 14px">+ ثبت شرکت جدید</a>
        </div>
        @if($companies->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>نام شرکت</th>
                <th>دسته‌بندی اصلی</th>
                <th style="text-align:center">وضعیت</th>
                <th style="text-align:left">عملیات</th>
              </tr>
            </thead>
            <tbody>
              @foreach($companies as $c)
                <tr>
                  <td>
                    @if($c->status === 'approved')
                      <a href="{{ $c->url }}" style="font-weight:700;color:var(--text);font-size:14px;text-decoration:none">{{ $c->name }}</a>
                    @else
                      <b style="color:var(--text);font-size:14px">{{ $c->name }}</b>
                    @endif
                    @if($c->brand_name)
                      <span style="color:var(--muted);font-size:12px;margin-right:4px">({{ $c->brand_name }})</span>
                    @endif
                  </td>
                  <td style="color:#64748b;font-size:13px">{{ $c->category->name ?? '—' }}</td>
                  <td style="text-align:center">
                    @if($c->status === 'approved')
                      <span class="badge ok" style="padding:4px 10px;font-size:12px">تأییدشده</span>
                    @elseif($c->status === 'rejected')
                      <span class="badge bad" style="padding:4px 10px;font-size:12px">نیاز به ویرایش</span>
                    @else
                      <span class="badge warn" style="padding:4px 10px;font-size:12px">در انتظار بررسی</span>
                    @endif
                  </td>
                  <td style="text-align:left">
                    <div class="gear-dropdown">
                      <button type="button" class="gear-btn" onclick="toggleGearMenu(this, event)" title="عملیات">
                        {!! svg_icon('settings', 16) !!}
                      </button>
                      <div class="gear-dropdown-menu">
                        <a class="gear-dropdown-item" href="{{ route('companies.edit', $c) }}">
                          {!! svg_icon('edit', 14) !!} ویرایش
                        </a>
                        <button type="button" class="gear-dropdown-item" onclick="goToCompanySubscription({{ $c->id }})">
                          {!! svg_icon('star-filled', 14) !!} اشتراک و ویژه
                        </button>
                        <form method="POST" action="{{ route('companies.destroy', $c) }}" style="margin:0" onsubmit="return confirm('آیا از حذف شرکت «{{ addslashes($c->name) }}» اطمینان دارید؟')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="gear-dropdown-item danger">
                            {!! svg_icon('trash', 14) !!} حذف
                          </button>
                        </form>
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div style="padding:24px;text-align:center;color:var(--muted)">
            <p style="margin:0 0 12px;font-size:14px">هنوز شرکتی ثبت نکرده‌اید. با کلیک بر روی دکمه‌ی زیر اطلاعات اولین شرکت یا کارخانه خود را ثبت کنید.</p>
            <a class="btn small" href="{{ route('companies.create') }}">ثبت شرکت جدید</a>
          </div>
        @endif
      </div>

      <!-- گوش‌به‌زنگ‌های من -->
      <h3 style="font-size:16px;font-weight:700;margin:28px 0 12px;color:#1e293b">گوش‌به‌زنگ‌های من</h3>
      <div class="dash-table-card" style="overflow:visible">
        <table class="dash-table">
          <thead>
            <tr>
              <th>عنوان</th>
              <th>شرایط</th>
              <th style="text-align:center">پیامک</th>
              <th style="text-align:left"></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="font-weight:600">اپراتور چاپ</td>
              <td style="color:#475569">دسته: چاپ · شهر: تهران</td>
              <td style="text-align:center">
                <span class="badge ok" style="padding:4px 12px;font-size:12px">فعال</span>
              </td>
              <td style="text-align:left">
                <button type="button" class="btn ghost small" style="border-radius:6px;padding:3px 12px;font-size:12px">ویرایش</button>
              </td>
            </tr>
            <tr>
              <td style="font-weight:600">کارشناس فروش</td>
              <td style="color:#475569">کلیدواژه: کارتن</td>
              <td style="text-align:center">
                <span class="badge warn" style="padding:4px 12px;font-size:12px;background:#fef3c7;color:#92400e">متوقف</span>
              </td>
              <td style="text-align:left">
                <button type="button" class="btn ghost small" style="border-radius:6px;padding:3px 12px;font-size:12px">فعال‌سازی</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- تاریخچه پرداخت -->
      <h3 style="font-size:16px;font-weight:700;margin:28px 0 12px;color:#1e293b">تاریخچه پرداخت</h3>
      <div class="dash-table-card" style="overflow:visible">
        <table class="dash-table">
          <thead>
            <tr>
              <th>تاریخ</th>
              <th>شرح</th>
              <th>مبلغ</th>
              <th style="text-align:center">وضعیت</th>
            </tr>
          </thead>
          <tbody>
            @forelse($myPayments->take(5) as $p)
              <tr>
                <td style="color:#475569">{{ $p->created_at->diffForHumans() }}</td>
                <td style="font-weight:600">{{ \App\Models\Payment::PLANS[$p->plan_key]['label'] ?? $p->plan_key }} ({{ $p->company?->name ?? '—' }})</td>
                <td style="font-weight:700">{{ number_format($p->amount) }} تومان</td>
                <td style="text-align:center">
                  @if($p->status === 'paid')
                    <span class="badge ok" style="padding:4px 12px;font-size:12px">موفق</span>
                  @elseif($p->status === 'failed')
                    <span class="badge" style="padding:4px 12px;font-size:12px;background:#fee2e2;color:#991b1b">ناموفق</span>
                  @else
                    <span class="badge" style="padding:4px 12px;font-size:12px;background:#fef3c7;color:#92400e">در انتظار</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center;padding:20px;color:var(--muted);font-size:13px">هنوز تراکنشی ثبت نشده است.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>

    <!-- تب ۲: شرکت‌های من -->
    <div id="tab-companies" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px">
        <h2 style="margin:0;font-size:18px">شرکت‌های من</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <a class="btn" href="{{ route('companies.create') }}">+ ثبت شرکت جدید</a>
        </div>
      </div>
      <div class="dash-table-card" style="overflow:visible">
        @if($companies->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>نام شرکت</th>
                <th>دسته‌بندی اصلی</th>
                <th>شهر</th>
                <th style="text-align:center">وضعیت</th>
                <th style="text-align:left">عملیات</th>
              </tr>
            </thead>
            <tbody>
              @foreach($companies as $c)
                <tr>
                  <td>
                    @if($c->status === 'approved')
                      <a href="{{ $c->url }}" style="font-weight:700;color:var(--text);text-decoration:none">{{ $c->name }}</a>
                    @else
                      <b>{{ $c->name }}</b>
                    @endif
                    @if($c->brand_name)<span style="color:var(--muted);font-size:12px"> ({{ $c->brand_name }})</span>@endif
                  </td>
                  <td>{{ $c->category->name ?? '—' }}</td>
                  <td>{{ $c->city->name ?? '—' }}</td>
                  <td style="text-align:center">
                    @if($c->status === 'approved')
                      <span class="badge ok">تأییدشده</span>
                    @elseif($c->status === 'rejected')
                      <span class="badge bad">ردشده</span>
                    @else
                      <span class="badge warn">در انتظار بررسی</span>
                    @endif
                  </td>
                  <td style="text-align:left">
                    <div class="gear-dropdown">
                      <button type="button" class="gear-btn" onclick="toggleGearMenu(this, event)" title="عملیات">
                        {!! svg_icon('settings', 16) !!}
                      </button>
                      <div class="gear-dropdown-menu">
                        <a class="gear-dropdown-item" href="{{ route('companies.edit', $c) }}">
                          {!! svg_icon('edit', 14) !!} ویرایش
                        </a>
                        <button type="button" class="gear-dropdown-item" onclick="goToCompanySubscription({{ $c->id }})">
                          {!! svg_icon('star-filled', 14) !!} اشتراک و ویژه
                        </button>
                        <form method="POST" action="{{ route('companies.destroy', $c) }}" style="margin:0" onsubmit="return confirm('آیا از حذف شرکت «{{ addslashes($c->name) }}» اطمینان دارید؟')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="gear-dropdown-item danger">
                            {!! svg_icon('trash', 14) !!} حذف
                          </button>
                        </form>
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div style="padding:32px;text-align:center;color:var(--muted)">
            <p style="margin:0 0 14px">هنوز هیچ شرکتی توسط شما ثبت نشده است.</p>
            <a class="btn" href="{{ route('companies.create') }}">ثبت اولین شرکت</a>
          </div>
        @endif
      </div>
    </div>

    <!-- تب ۳: آگهی‌های استخدام -->
    <div id="tab-jobs" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <h2 style="margin:0;font-size:18px">آگهی‌های استخدام من</h2>
        <a href="{{ route('employer.jobs.create') }}" class="btn">+ درج آگهی استخدام جدید</a>
      </div>

      <div class="dash-table-card" style="overflow:visible">
        @if($jobs->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>عنوان آگهی شغلی</th>
                <th>شرکت / محل</th>
                <th style="text-align:center">رزومه‌ها</th>
                <th style="text-align:center">وضعیت</th>
                <th style="text-align:left">عملیات</th>
              </tr>
            </thead>
            <tbody>
              @foreach($jobs as $job)
                <tr>
                  <td>
                    <a href="{{ route('jobs.show', $job) }}" style="font-weight:700;color:var(--text);text-decoration:none">
                      {{ $job->title }}
                    </a>
                    @if($job->is_immediate)
                      <span class="badge bad" style="font-size:11px;margin-right:4px">فوری</span>
                    @endif
                  </td>
                  <td style="color:#64748b;font-size:13px">
                    {{ $job->company->name ?? 'مستقل' }}
                    · {{ $job->province->name ?? '' }}
                  </td>
                  <td style="text-align:center">
                    <a href="{{ route('employer.jobs.applications', $job) }}" class="badge ok" style="padding:4px 10px;text-decoration:none">
                      {!! svg_icon('users', 15) !!} {{ $job->applications->count() }} رزومه
                    </a>
                  </td>
                  <td style="text-align:center">
                    @if($job->status === 'active')
                      <span class="badge ok">فعال</span>
                    @else
                      <span class="badge silver">متوقف</span>
                    @endif
                  </td>
                  <td style="text-align:left">
                    <details style="position:relative;display:inline-block">
                      <summary class="btn ghost small" style="list-style:none;cursor:pointer;padding:5px 9px;display:inline-flex;align-items:center" title="عملیات">
                        {!! svg_icon('settings', 16) !!}
                      </summary>
                      <div style="position:absolute;left:0;top:100%;margin-top:4px;min-width:155px;background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.12);padding:6px;z-index:50;display:flex;flex-direction:column;gap:2px;text-align:right">
                        <a href="{{ route('employer.jobs.edit', $job) }}" style="display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;border-radius:6px;font-size:12.5px;color:#334155;text-decoration:none;box-sizing:border-box">
                          {!! svg_icon('edit', 14) !!} <span>ویرایش</span>
                        </a>
                        <a href="{{ route('employer.jobs.create', ['copy_from' => $job->id]) }}" style="display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;border-radius:6px;font-size:12.5px;color:#334155;text-decoration:none;box-sizing:border-box">
                          {!! svg_icon('file-text', 14) !!} <span>کپی آگهی</span>
                        </a>
                        <form method="post" action="{{ route('employer.jobs.toggle', $job) }}" style="margin:0">
                          @csrf
                          <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;border-radius:6px;font-size:12.5px;color:#334155;background:transparent;border:none;cursor:pointer;font-family:inherit;text-align:right;box-sizing:border-box">
                            {!! svg_icon($job->status === 'active' ? 'clock' : 'check', 14) !!} <span>{{ $job->status === 'active' ? 'توقف انتشار' : 'فعال‌سازی' }}</span>
                          </button>
                        </form>
                      </div>
                    </details>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div style="padding:40px;text-align:center;color:var(--muted)">
            <span style="font-size:36px;display:block;margin-bottom:8px">{!! svg_icon('megaphone', 15) !!}</span>
            <p style="margin:0 0 14px;font-size:14.5px">هنوز هیچ آگهی استخدامی ثبت نکرده‌اید.</p>
            <a href="{{ route('employer.jobs.create') }}" class="btn">+ درج اولین آگهی استخدام</a>
          </div>
        @endif
      </div>
    </div>

    <!-- تب ۴: رزومه‌ها -->
    <div id="tab-resumes" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <h2 style="margin:0;font-size:18px">رزومه‌های دریافتی</h2>
        <span style="font-size:13px;color:var(--muted)">مجموع رزومه‌ها: <b>{{ $totalApplications }}</b></span>
      </div>

      <div class="dash-table-card" style="overflow:visible">
        @if($recentApplications->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>نام متقاضی</th>
                <th>برای شغل</th>
                <th>شماره تماس</th>
                <th>سابقه / حقوق درخواستی</th>
                <th style="text-align:center">وضعیت</th>
                <th style="text-align:left">فایل / جزئیات</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentApplications as $app)
                <tr>
                  <td>
                    <b>{{ $app->full_name }}</b>
                    <span style="display:block;font-size:11.5px;color:var(--muted)">{{ $app->created_at->diffForHumans() }} · {!! svg_icon('eye', 15) !!} {{ number_format($app->views_count ?? 0) }} بازدید</span>
                  </td>
                  <td>
                    <a href="{{ route('jobs.show', $app->jobPosting) }}" style="color:var(--primary);text-decoration:none">
                      {{ $app->jobPosting->title ?? '—' }}
                    </a>
                  </td>
                  <td>
                    <a href="tel:{{ $app->phone }}" style="direction:ltr;display:inline-block;font-weight:600">{{ $app->phone }}</a>
                  </td>
                  <td style="font-size:12.5px;color:#475569">
                    سابقه: {{ $app->experience_years ?: '—' }}
                    <span style="display:block;color:#16a34a">حقوق: {{ $app->expected_salary ?: 'توافقی' }}</span>
                  </td>
                  <td style="text-align:center">
                    <span class="badge {{ $app->status_badge_class }}" style="font-size:12px">
                      {{ $app->status_label }}
                    </span>
                  </td>
                  <td style="text-align:left">
                    <div style="display:inline-flex;gap:6px">
                      @if($app->resume_file)
                        <a href="{{ asset($app->resume_file) }}" class="btn small" style="background:#0284c7;font-size:11.5px;padding:3px 8px">
                          دانلود PDF
                        </a>
                      @endif
                      <a href="{{ route('employer.jobs.applications', $app->jobPosting) }}" class="btn ghost small" style="font-size:11.5px;padding:3px 8px">
                        بررسی و یادداشت
                      </a>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div style="padding:40px;text-align:center;color:var(--muted)">
            <span style="font-size:36px;display:block;margin-bottom:8px">{!! svg_icon('inbox', 15) !!}</span>
            <p style="margin:0 0 10px;font-size:14.5px">هنوز رزومه‌ای برای آگهی‌های شما ثبت نشده است.</p>
            <p style="margin:0;font-size:13px">با درج آگهی‌های جدید، رزومه‌های کارجویان در این بخش نمایش داده خواهد شد.</p>
          </div>
        @endif
      </div>

      <!-- رزومه‌های کارجویی خود کاربر در بانک کارجویان -->
      <div style="display:flex;justify-content:space-between;align-items:center;margin:28px 0 14px;flex-wrap:wrap;gap:10px">
        <h3 style="margin:0;font-size:16.5px;color:var(--text)">رزومه‌های کارجویی من (بانک کارجویان)</h3>
        <a href="{{ route('resumes.create') }}" class="btn small">+ ثبت رزومه جدید</a>
      </div>
      <div class="dash-table-card" style="overflow:visible">
        @if(isset($myResumes) && $myResumes->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>عنوان شغلی</th>
                <th>استان / شهر</th>
                <th style="text-align:center">وضعیت کارجو</th>
                <th style="text-align:center">وضعیت انتشار</th>
                <th style="text-align:left">عملیات</th>
              </tr>
            </thead>
            <tbody>
              @foreach($myResumes as $mr)
                <tr>
                  <td>
                    <a href="{{ route('resumes.show', $mr) }}" style="font-weight:700;color:var(--text);text-decoration:none">{{ $mr->job_title }}</a>
                    <span style="display:block;font-size:11.5px;color:var(--muted)">{{ $mr->experience_years }} سال سابقه · {!! svg_icon('eye', 13) !!} {{ number_format($mr->views_count) }} بازدید</span>
                  </td>
                  <td>{{ $mr->province->name ?? '—' }}{{ $mr->city ? ' · ' . $mr->city->name : '' }}</td>
                  <td style="text-align:center">
                    <span class="badge {{ $mr->availability === 'available' ? 'ok' : '' }}" style="font-size:11.5px">
                      {{ $mr->availability === 'available' ? 'آماده به کار' : 'مشغول به کار' }}
                    </span>
                  </td>
                  <td style="text-align:center">
                    @if($mr->status === 'approved')
                      <span class="badge ok">منتشرشده</span>
                    @elseif($mr->status === 'rejected')
                      <span class="badge bad">ردشده</span>
                    @else
                      <span class="badge warn">در انتظار تأیید</span>
                    @endif
                  </td>
                  <td style="text-align:left">
                    <div class="gear-dropdown">
                      <button type="button" class="gear-btn" onclick="toggleGearMenu(this, event)" title="عملیات">
                        {!! svg_icon('settings', 16) !!}
                      </button>
                      <div class="gear-dropdown-menu">
                        <a href="{{ route('resumes.edit', $mr) }}" class="gear-dropdown-item">{!! svg_icon('edit', 14) !!} ویرایش</a>
                        <form method="POST" action="{{ route('resumes.toggle', $mr) }}" style="margin:0">
                          @csrf
                          <button type="submit" class="gear-dropdown-item">
                            {!! svg_icon('clock', 14) !!} {{ $mr->availability === 'available' ? 'تغییر به مشغول به کار' : 'تغییر به آماده به کار' }}
                          </button>
                        </form>
                        <form method="POST" action="{{ route('resumes.destroy', $mr) }}" style="margin:0" onsubmit="return confirm('آیا از حذف این رزومه اطمینان دارید؟')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="gear-dropdown-item danger">{!! svg_icon('trash', 14) !!} حذف</button>
                        </form>
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div style="padding:28px;text-align:center;color:var(--muted)">
            <p style="margin:0 0 12px;font-size:13.5px">شما هنوز رزومه کارجویی در بانک متخصصین ثبت نکرده‌اید.</p>
            <a href="{{ route('resumes.create') }}" class="btn ghost small">+ ثبت رایگان رزومه کارجو</a>
          </div>
        @endif
      </div>
    </div>

    <!-- تب ۵: گوش‌به‌زنگ -->
    <div id="tab-alerts" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <h2 style="margin:0;font-size:18px">گوش‌به‌زنگ‌های من</h2>
        <button type="button" class="btn small" onclick="alert('ایجاد گوش‌به‌زنگ جدید به زودی فعال خواهد شد.')">+ ایجاد گوش‌به‌زنگ جدید</button>
      </div>
      <div class="dash-table-card" style="overflow:visible">
        <table class="dash-table">
          <thead>
            <tr>
              <th>عنوان</th>
              <th>شرایط</th>
              <th style="text-align:center">پیامک</th>
              <th style="text-align:left"></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="font-weight:600">اپراتور چاپ</td>
              <td style="color:#475569">دسته: چاپ · شهر: تهران</td>
              <td style="text-align:center"><span class="badge ok">فعال</span></td>
              <td style="text-align:left"><button class="btn ghost small">ویرایش</button></td>
            </tr>
            <tr>
              <td style="font-weight:600">کارشناس فروش</td>
              <td style="color:#475569">کلیدواژه: کارتن</td>
              <td style="text-align:center"><span class="badge warn">متوقف</span></td>
              <td style="text-align:left"><button class="btn ghost small">فعال‌سازی</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- تب ۶: اشتراک و پرداخت -->
    <div id="tab-subscription" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
        <div>
          <h2 style="margin:0 0 4px;font-size:18px">اشتراک و ویژه کردن شرکت</h2>
          <p style="margin:0;font-size:13px;color:var(--muted)">مدیریت اشتراک‌های (۳ ماهه، ۶ ماهه، ۱ ساله) و جایگاه ویژه تبلیغاتی (برنزی، نقره‌ای، طلایی)</p>
        </div>
        <div style="display:flex;gap:8px">
          <a href="{{ route('subscription.fee') }}" class="btn ghost small" style="font-size:12px">
            تعرفه اشتراک‌ها ↗
          </a>
          <a href="{{ route('advertising') }}" class="btn ghost small" style="font-size:12px">
            پلن‌های ویژه و تبلیغات ↗
          </a>
        </div>
      </div>

      <!-- وضعیت اشتراک و ویژه شرکت‌های کاربر -->
      @if($companies->count() > 0)
        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:24px">
          @foreach($companies as $c)
            <div class="card" style="padding:16px 20px;background:#fff;border-radius:10px;border:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
              <div>
                <b style="font-size:15px;color:var(--text)">{{ $c->name }}</b>
                <div style="font-size:12.5px;color:var(--muted);margin-top:6px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                  <span>وضعیت ویژه:</span>
                  @if($c->activeTier() === 'gold')
                    <span class="badge gold" style="font-size:11px">{!! svg_icon('star-filled', 14) !!} ویژه طلایی</span>
                  @elseif($c->activeTier() === 'silver')
                    <span class="badge silver" style="font-size:11px">{!! svg_icon('star-filled', 14) !!} ویژه نقره‌ای</span>
                  @elseif($c->activeTier() === 'bronze')
                    <span class="badge bronze" style="font-size:11px">{!! svg_icon('star-filled', 14) !!} ویژه برنزی</span>
                  @else
                    <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:11px">عادی (بدون ویژه)</span>
                  @endif
                  @if($c->tier_expires_at && $c->tier_expires_at->isFuture())
                    @php $tierDaysLeft = max(1, (int) now()->diffInDays($c->tier_expires_at, false)); @endphp
                    <span style="color:#0284c7;font-weight:700">({{ number_format($tierDaysLeft) }} روز باقی‌مانده)</span>
                  @endif

                  <span style="margin-right:8px">اشتراک:</span>
                  @if($c->activeSubscription())
                    <span class="badge ok" style="font-size:11px">{!! svg_icon('check', 14) !!} {{ $c->subscriptionLabel() }}</span>
                    @if($c->subscription_expires_at && $c->subscription_expires_at->isFuture())
                      @php $subDaysLeft = max(1, (int) now()->diffInDays($c->subscription_expires_at, false)); @endphp
                      <span style="color:#16a34a;font-weight:700">({{ number_format($subDaysLeft) }} روز باقی‌مانده)</span>
                    @endif
                  @else
                    <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:11px">بدون اشتراک</span>
                  @endif
                </div>
              </div>

              <div>
                <a href="#online_payment_box" onclick="document.getElementById('online_company_select').value='{{ $c->id }}'" class="btn small" style="background:var(--primary);font-size:12px">
                  خرید / تمدید یا ویژه کردن
                </a>
              </div>
            </div>
          @endforeach
        </div>

      <h3 style="margin:0 0 14px;font-size:16px;color:var(--text)" id="plans_grid">۱. پلن‌های اشتراک (امکانات صفحه + رتبه بالاتر)</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:28px">

        <div class="card" style="padding:20px;background:#fff;border-radius:12px;border:1px solid var(--border);display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <span style="font-size:12px;color:var(--muted);font-weight:600">دوره کوتاه‌مدت</span>
            <h4 style="margin:4px 0 10px;font-size:16px">اشتراک ۳ ماهه</h4>
            <ul style="list-style:none;padding:0;margin:0;font-size:12.5px;line-height:2;color:#334155">
              <li>{!! svg_icon('check', 15) !!} درج تصاویر و گالری محصولات</li>
              <li>{!! svg_icon('check', 15) !!} افزودن کاتالوگ محصولات (PDF)</li>
              <li>{!! svg_icon('check', 15) !!} حذف تبلیغات رقبا از صفحه شما</li>
              <li>{!! svg_icon('check', 15) !!} بالاتر از شرکت‌های بدون اشتراک</li>
            </ul>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('3m')" class="btn ghost small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit">سفارش اشتراک ۳ ماهه</button>
          </div>
        </div>

        <div class="card" style="padding:20px;background:#fff;border-radius:12px;border:1px solid var(--border);display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <span style="font-size:12px;color:var(--muted);font-weight:600">مدت بیشتر با تخفیف</span>
            <h4 style="margin:4px 0 10px;font-size:16px">اشتراک ۶ ماهه</h4>
            <ul style="list-style:none;padding:0;margin:0;font-size:12.5px;line-height:2;color:#334155">
              <li>{!! svg_icon('check', 15) !!} تمام امکانات اشتراک ۳ ماهه</li>
              <li>{!! svg_icon('check', 15) !!} درج آگهی استخدام نامحدود</li>
              <li>{!! svg_icon('check', 15) !!} حذف تبلیغات رقبا از صفحه شما</li>
              <li>{!! svg_icon('check', 15) !!} جایگاه بالاتر از اشتراک ۳ ماهه</li>
            </ul>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('6m')" class="btn ghost small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit">سفارش اشتراک ۶ ماهه</button>
          </div>
        </div>

        <div class="card" style="padding:20px;background:#fff;border-radius:12px;border:1.5px solid #0284c7;display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <span style="font-size:12px;color:#0284c7;font-weight:700">{!! svg_icon('check', 15) !!} به‌صرفه‌ترین اشتراک</span>
            <h4 style="margin:4px 0 10px;font-size:16px">اشتراک ۱ ساله</h4>
            <ul style="list-style:none;padding:0;margin:0;font-size:12.5px;line-height:2;color:#334155">
              <li>{!! svg_icon('check', 15) !!} تمام امکانات گالری، کاتالوگ و ویدیو</li>
              <li>{!! svg_icon('check', 15) !!} حذف کامل تبلیغات رقبا</li>
              <li>{!! svg_icon('check', 15) !!} بالاترین اولویت بین اشتراک‌ها</li>
            </ul>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('12m')" class="btn small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit">سفارش اشتراک ۱ ساله</button>
          </div>
        </div>

      </div>

      <!-- ۲. کارت‌های ویژه کردن تبلیغاتی (برنزی، نقره‌ای، طلایی) -->
      <h3 style="margin:0 0 14px;font-size:16px;color:var(--text)">۲. ویژه کردن تبلیغاتی (صدر نتایج جستجو و دسته‌بندی‌ها)</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:28px">
        <div class="card" style="padding:20px;background:#fff;border-radius:12px;border:1.5px solid #d97706;display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <h4 style="margin:0 0 8px;font-size:16px;color:#b45309">{!! svg_icon('star-filled', 15) !!} ویژه برنزی</h4>
            <p style="margin:0;font-size:12.5px;color:var(--muted);line-height:1.8">قرارگیری بالاتر از همه اشتراک‌های ۱ ساله، ۶ ماهه، ۳ ماهه و شرکت‌های عادی + نشان برنزی.</p>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('bronze')" class="btn ghost small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit;border-color:#d97706;color:#b45309">سفارش ویژه برنزی</button>
          </div>
        </div>
        <div class="card" style="padding:20px;background:#fff;border-radius:12px;border:1.5px solid #94a3b8;display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <h4 style="margin:0 0 8px;font-size:16px;color:#475569">{!! svg_icon('star-filled', 15) !!} ویژه نقره‌ای</h4>
            <p style="margin:0;font-size:12.5px;color:var(--muted);line-height:1.8">قرارگیری بالاتر از ویژه برنزی و تمام اشتراک‌ها در جستجو و دسته‌بندی‌ها + نشان نقره‌ای.</p>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('silver')" class="btn ghost small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit">سفارش ویژه نقره‌ای</button>
          </div>
        </div>
        <div class="card" style="padding:20px;background:#fefce8;border-radius:12px;border:2px solid #eab308;display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <h4 style="margin:0 0 8px;font-size:16px;color:#713f12">{!! svg_icon('star-filled', 15) !!} ویژه طلایی (رتبه ۱)</h4>
            <p style="margin:0;font-size:12.5px;color:#854d0e;line-height:1.8">بالاترین جایگاه ممکن در صفحه اصلی، جستجو و تمام دسته‌بندی‌ها + نشان طلایی.</p>
          </div>
          <div style="margin-top:16px">
            <button type="button" onclick="selectPlanForPayment('gold')" class="btn small" style="width:100%;text-align:center;box-sizing:border-box;font-family:inherit;background:#d97706">سفارش ویژه طلایی</button>
          </div>
        </div>
      </div>

        @php $payPlans = \App\Models\Payment::getPlans(); @endphp
        <!-- پرداخت آنلاین و فعال‌سازی آنی -->
        <div id="online_payment_box" class="card" style="padding:18px 20px;background:#fff;border-radius:12px;border:1.5px solid #bfdbfe;margin-bottom:24px">
          <h3 style="margin:0 0 6px;font-size:15.5px;color:var(--text)">{!! svg_icon('credit-card', 16) !!} پرداخت آنلاین و فعال‌سازی آنی</h3>
          <p style="margin:0 0 14px;font-size:13px;color:var(--muted)">بلافاصله پس از پرداخت موفق در درگاه پرداخت آنلاین، اشتراک یا پکیج ویژه به‌صورت خودکار روی شرکت شما فعال می‌شود.</p>
          <form method="post" action="{{ route('payment.pay') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;align-items:end">
            @csrf
            <input type="hidden" name="plan_key" id="online_plan_key_hidden" value="3m">
            <div>
              <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px">انتخاب شرکت</label>
              <select name="company_id" id="online_company_select" required style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
                @foreach($companies as $c)
                  <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px">نوع پکیج</label>
              <select id="online_pay_category" onchange="syncOnlinePaymentForm()" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
                <option value="subscription">اشتراک</option>
                <option value="tier">ویژه کردن تبلیغاتی</option>
              </select>
            </div>
            <div id="wrap_sub_plan">
              <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px">مدت اشتراک</label>
              <select id="online_sub_plan" onchange="syncOnlinePaymentForm()" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
                <option value="3m">اشتراک ۳ ماهه — {{ number_format($payPlans['3m']['amount']) }} تومان</option>
                <option value="6m">اشتراک ۶ ماهه — {{ number_format($payPlans['6m']['amount']) }} تومان</option>
                <option value="12m">اشتراک ۱ ساله — {{ number_format($payPlans['12m']['amount']) }} تومان</option>
              </select>
            </div>
            <div id="wrap_tier_level" style="display:none">
              <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px">سطح ویژه</label>
              <select id="online_tier_level" onchange="syncOnlinePaymentForm()" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
                <option value="bronze">ویژه برنزی</option>
                <option value="silver">ویژه نقره‌ای</option>
                <option value="gold">ویژه طلایی</option>
              </select>
            </div>
            <div id="wrap_tier_duration" style="display:none">
              <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px">مدت زمان</label>
              <select name="duration_months" id="online_tier_duration" onchange="syncOnlinePaymentForm()" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
                <option value="1">۱ ماهه</option>
                <option value="3">۳ ماهه (۱۰٪ تخفیف)</option>
                <option value="6">۶ ماهه (۲۰٪ تخفیف)</option>
                <option value="12">۱ ساله (۳۰٪ تخفیف)</option>
              </select>
            </div>
            <div style="grid-column:1 / -1;display:flex;justify-content:flex-end">
              <button type="submit" id="online_pay_submit_btn" class="btn" style="height:42px;padding:0 24px;font-family:inherit;font-weight:700;white-space:nowrap">پرداخت آنلاین و فعال‌سازی آنی</button>
            </div>
          </form>
        </div>

      <!-- تاریخچه پرداخت‌های کاربر -->
      <div class="dash-table-card" style="padding:18px 20px;margin-top:20px">
        <h3 style="margin:0 0 12px;font-size:15.5px;font-weight:700;color:var(--text)">تاریخچه پرداخت‌های من</h3>
        @if($myPayments->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>شرکت</th>
                <th>پلن</th>
                <th>مبلغ</th>
                <th>کد پیگیری</th>
                <th style="text-align:center">وضعیت</th>
                <th style="text-align:left">تاریخ</th>
              </tr>
            </thead>
            <tbody>
              @foreach($myPayments as $p)
                <tr>
                  <td><b>{{ $p->company?->name ?? '—' }}</b></td>
                  <td>{{ \App\Models\Payment::PLANS[$p->plan_key]['label'] ?? $p->plan_key }}</td>
                  <td>{{ number_format($p->amount) }} تومان</td>
                  <td style="direction:ltr;text-align:right">{{ $p->ref_id ?: '—' }}</td>
                  <td style="text-align:center">
                    @if($p->status === 'paid')
                      <span class="badge" style="background:#dcfce7;color:#166534">موفق</span>
                    @elseif($p->status === 'failed')
                      <span class="badge" style="background:#fee2e2;color:#991b1b">ناموفق</span>
                    @else
                      <span class="badge" style="background:#fef3c7;color:#92400e">در انتظار</span>
                    @endif
                  </td>
                  <td style="text-align:left;font-size:12px;color:var(--muted)">{{ $p->created_at->diffForHumans() }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p style="margin:0;font-size:13px;color:var(--muted)">هنوز تراکنشی ثبت نشده است.</p>
        @endif
      </div>
      @endif

      <!-- ۱. کارت‌های اشتراک (۳ ماهه، ۶ ماهه، ۱ ساله) -->
    </div>

    <!-- تب ۷: پیام‌ها و اعلان‌ها -->
    <!-- تب آمار بازدید -->
    <div id="tab-analytics" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:20px">
        <div>
          <h2 style="margin:0 0 4px;font-size:18px">{!! svg_icon('bar-chart', 18) !!} آمار بازدید و تعامل مشتریان</h2>
          <span style="font-size:13px;color:var(--muted)">گزارش جامع بازدید صفحات شرکت، تعامل کاربران، آگهی‌های استخدام و بنرهای تبلیغاتی</span>
        </div>
      </div>

      @if($ownerAnalytics)
        @php $hasActiveSub = $companies->contains(fn($c) => (bool) $c->activeSubscription()); @endphp
        <div class="dash-table-card" style="padding:18px 20px;margin-bottom:20px;position:relative;overflow:hidden">
          @if(!$hasActiveSub)
            <div style="position:absolute;inset:0;z-index:10;background:rgba(255,255,255,0.65);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;padding:24px">
              <div style="background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:24px 28px;max-width:440px;text-align:center;box-shadow:0 12px 32px rgba(15,23,42,0.12)">
                <div style="width:48px;height:48px;border-radius:50%;background:#eff6ff;color:#1f5fa8;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px">
                  {!! svg_icon('lock', 22) !!}
                </div>
                <h4 style="margin:0 0 8px;font-size:16px;font-weight:800;color:#0f172a">آمار پیشرفته مخصوص مشترکین</h4>
                <p style="margin:0 0 18px;font-size:13.5px;color:#475569;line-height:1.7">برای مشاهده آمار دقیق بازدید و تعامل مشتریان، اشتراک تهیه کنید.</p>
                <button type="button" onclick="switchTab('subscription')" class="btn" style="padding:10px 22px;font-size:14px;font-weight:700">فعال‌سازی اشتراک</button>
              </div>
            </div>
          @endif
          <div style="{{ !$hasActiveSub ? 'filter:blur(6px);pointer-events:none;user-select:none;' : '' }}">
          <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700;color:var(--text)">آمار بازدید صفحات شرکت</h3>

          <!-- کارت‌های بزرگ بازه‌های زمانی -->
          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px" class="dash-lead-grid">
            <div style="padding:14px 16px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe">
              <span style="font-size:12.5px;color:#0369a1;display:block;margin-bottom:4px">بازدید امروز</span>
              <b style="font-size:24px;color:#0c4a6e">{{ $hasActiveSub ? number_format($ownerAnalytics['views_today']) : '•••' }}</b>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:#f0fdf4;border:1px solid #bbf7d0">
              <span style="font-size:12.5px;color:#15803d;display:block;margin-bottom:4px">۷ روز گذشته</span>
              <b style="font-size:24px;color:#14532d">{{ $hasActiveSub ? number_format($ownerAnalytics['views_7d']) : '•••' }}</b>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:#fefce8;border:1px solid #fde68a">
              <span style="font-size:12.5px;color:#92400e;display:block;margin-bottom:4px">۳۰ روز گذشته</span>
              <b style="font-size:24px;color:#78350f">{{ $hasActiveSub ? number_format($ownerAnalytics['views_30d']) : '•••' }}</b>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12.5px;color:var(--muted);display:block;margin-bottom:4px">کل بازدیدها</span>
              <b style="font-size:24px;color:var(--text)">{{ $hasActiveSub ? number_format($companies->sum('views_count')) : '•••' }}</b>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:18px" class="dash-lead-grid">
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">کلیک شماره تماس</span>
              <b style="font-size:20px;color:#0284c7">{{ $hasActiveSub ? number_format($ownerAnalytics['phone_clicks']) : '•••' }}</b>
            </div>
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">کلیک واتساپ</span>
              <b style="font-size:20px;color:#16a34a">{{ $hasActiveSub ? number_format($ownerAnalytics['whatsapp_clicks']) : '•••' }}</b>
            </div>
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">کلیک وب‌سایت</span>
              <b style="font-size:20px;color:#6366f1">{{ $hasActiveSub ? number_format($ownerAnalytics['website_clicks']) : '•••' }}</b>
            </div>
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">ذخیره توسط کاربران</span>
              <b style="font-size:20px;color:#d97706">{{ $hasActiveSub ? number_format($ownerAnalytics['bookmark_clicks']) : '•••' }}</b>
            </div>
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">نمایش شرکت (کل / یکتا)</span>
              <b style="font-size:20px;color:#0284c7">{{ $hasActiveSub ? number_format($ownerAnalytics['card_impressions_30d'] ?? 0) : '•••' }} <span style="font-size:13px;color:var(--muted);font-weight:600">/ {{ $hasActiveSub ? number_format($ownerAnalytics['card_impressions_unique_30d'] ?? 0) : '•••' }}</span></b>
            </div>
            <div style="padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border)">
              <span style="font-size:12px;color:var(--muted);display:block">کلیک شرکت (کل / یکتا)</span>
              <b style="font-size:20px;color:#16a34a">{{ $hasActiveSub ? number_format($ownerAnalytics['card_clicks_30d'] ?? 0) : '•••' }} <span style="font-size:13px;color:var(--muted);font-weight:600">/ {{ $hasActiveSub ? number_format($ownerAnalytics['card_clicks_unique_30d'] ?? 0) : '•••' }}</span></b>
            </div>
          </div>

          <div style="position:relative;height:240px">
            <canvas id="ownerAnalyticsTabChart"></canvas>
          </div>

          <div style="margin-top:14px;padding:12px 14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border);font-size:12.5px;color:#475569;line-height:1.8">
            <div><b style="color:#0284c7">• بازدید کل:</b> مجموع دفعاتی که صفحه شرکت شما باز شده است (حتی اگر یک نفر چند بار مراجعه کند).</div>
            <div><b style="color:#16a34a">• بازدید یکتا:</b> تعداد افراد/بازدیدکنندگان منحصربه‌فردی که صفحه شرکت شما را مشاهده کرده‌اند.</div>
          </div>
          </div>
        </div>
      @else
        <div class="dash-table-card" style="padding:24px;text-align:center;color:var(--muted);margin-bottom:20px">
          هنوز شرکتی برای نمایش آمار بازدید ثبت نکرده‌اید.
        </div>
      @endif

      <!-- عملکرد آگهی‌های استخدام -->
      @php
        $totalJobViews = (int) $jobs->sum('views_count');
        $conversionRate = $totalJobViews > 0 ? round(($totalApplications / $totalJobViews) * 100, 1) : 0;
      @endphp
      <div class="dash-table-card" style="padding:18px 20px;margin-bottom:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px">
          <h3 style="margin:0;font-size:15.5px;font-weight:700;color:var(--text)">عملکرد آگهی‌های استخدام</h3>
          <div style="display:flex;gap:10px;flex-wrap:wrap;font-size:12.5px">
            <span style="padding:5px 10px;border-radius:8px;background:#eff6ff;color:#0369a1;font-weight:700">بازدید کل آگهی‌ها: {{ number_format($totalJobViews) }}</span>
            <span style="padding:5px 10px;border-radius:8px;background:#f0fdf4;color:#15803d;font-weight:700">رزومه دریافتی: {{ number_format($totalApplications) }}</span>
            <span style="padding:5px 10px;border-radius:8px;background:#faf5ff;color:#7e22ce;font-weight:700">نرخ تبدیل: {{ $conversionRate }}٪</span>
          </div>
        </div>

        @if($jobs->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>عنوان آگهی</th>
                <th style="text-align:center">بازدید</th>
                <th style="text-align:center">رزومه دریافتی</th>
              </tr>
            </thead>
            <tbody>
              @foreach($jobs as $job)
                <tr>
                  <td>
                    <a href="{{ route('jobs.show', $job) }}" style="font-weight:600;color:var(--text);text-decoration:none">{{ $job->title }}</a>
                  </td>
                  <td style="text-align:center;font-weight:700;color:#0284c7">{{ number_format((int) $job->views_count) }}</td>
                  <td style="text-align:center;font-weight:700;color:#16a34a">{{ number_format((int) ($job->applications_count ?? $job->applications()->count())) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p style="margin:0;font-size:13px;color:var(--muted)">هنوز آگهی استخدامی ثبت نکرده‌اید.</p>
        @endif
      </div>

      <!-- آمار بنرهای تبلیغاتی -->
      <div class="dash-table-card" style="padding:18px 20px">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px">
          <h3 style="margin:0;font-size:15.5px;font-weight:700;color:var(--text)">آمار بنرهای تبلیغاتی</h3>
          @if($companyBanners->count() > 0)
            <span style="padding:4px 10px;border-radius:999px;font-size:11.5px;background:#dcfce7;color:#166534;font-weight:600">{{ $companyBanners->count() }} بنر متصل</span>
          @else
            <span style="padding:4px 10px;border-radius:999px;font-size:11.5px;background:#f1f5f9;color:#475569;font-weight:600">بدون بنر فعال</span>
          @endif
        </div>
        @if($companyBanners->count() > 0)
          <table class="dash-table">
            <thead>
              <tr>
                <th>بنر</th>
                <th>جایگاه</th>
                <th style="text-align:center">نمایش کل</th>
                <th style="text-align:center">نمایش یکتا</th>
                <th style="text-align:center">کلیک کل</th>
                <th style="text-align:center">کلیک یکتا</th>
                <th style="text-align:center">نرخ کلیک (CTR)</th>
              </tr>
            </thead>
            <tbody>
              @foreach($companyBanners as $banner)
                @php $ctr = $banner->views_count > 0 ? round(($banner->clicks_count / $banner->views_count) * 100, 2) : 0; @endphp
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px">
                      <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" style="width:68px;height:34px;object-fit:cover;border-radius:6px;border:1px solid var(--border)">
                      <b>{{ $banner->title }}</b>
                    </div>
                  </td>
                  <td>{{ \App\Models\Banner::POSITIONS[$banner->position] ?? $banner->position }}</td>
                  <td style="text-align:center;font-weight:700">{{ number_format($banner->views_count) }}</td>
                  <td style="text-align:center;font-weight:700;color:#10b981">{{ number_format($banner->unique_views_count) }}</td>
                  <td style="text-align:center;font-weight:700;color:#0284c7">{{ number_format($banner->clicks_count) }}</td>
                  <td style="text-align:center;font-weight:700;color:#6366f1">{{ number_format($banner->unique_clicks_count) }}</td>
                  <td style="text-align:center;font-weight:700;color:#16a34a">{{ $ctr }}٪</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p style="margin:0;font-size:13px;color:var(--muted);line-height:1.8">
            در حال حاضر بنر تبلیغاتی فعالی برای شرکت شما ثبت نشده است. پس از ثبت بنر تبلیغاتی در سایت و اتصال به شرکت شما، آمار تعداد نمایش (Impression)، تعداد کلیک و نرخ کلیک (CTR) به‌صورت خودکار در این بخش نمایش داده خواهد شد.
          </p>
        @endif
      </div>
    </div>

    <div id="tab-messages" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
        <h2 style="margin:0;font-size:18px">پیام‌ها و اعلان‌ها</h2>
        @if(isset($dashboardAlerts) && $dashboardAlerts->count() > 0)
          <button type="button" onclick="markAllAlertsRead()" class="btn ghost small" style="font-size:12px;font-family:inherit">خواندن همه</button>
        @endif
      </div>
      @if(isset($dashboardAlerts) && $dashboardAlerts->count() > 0)
        <div class="dash-table-card" style="padding:20px;display:flex;flex-direction:column;gap:10px">
          @foreach($dashboardAlerts as $alert)
            @php
              $alertStyle = match($alert['type']) {
                'success' => 'background:#dcfce7;border:1px solid #86efac;color:#166534;',
                'danger' => 'background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;',
                'warning' => 'background:#fef3c7;border:1px solid #fcd34d;color:#92400e;',
                default => 'background:#e0f2fe;border:1px solid #7dd3fc;color:#0369a1;',
              };
            @endphp
            <div class="dash-alert" style="{{ $alertStyle }}margin-bottom:0;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:12px 16px;border-radius:10px;font-size:13.5px;font-weight:600">
              <span>{{ $alert['text'] }}</span>
              @if(!empty($alert['time']))
                <span style="font-size:11.5px;opacity:.8;white-space:nowrap">{{ $alert['time'] }}</span>
              @endif
            </div>
          @endforeach
        </div>
      @else
        <div class="dash-table-card" style="padding:36px;text-align:center;color:var(--muted)">
          <p style="margin:0;font-size:14px">در حال حاضر پیام یا اعلان جدیدی ندارید.</p>
        </div>
      @endif
    </div>

    <!-- تب ۸: شرکت‌های ذخیره‌شده -->
    <div id="tab-saved" class="dashboard-tab-content" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px">
        <div>
          <h2 style="margin:0 0 6px;font-size:18px;color:#1e293b">{!! svg_icon('bookmark', 15) !!} شرکت‌های ذخیره‌شده</h2>
          <p style="margin:0;font-size:13px;color:var(--muted)">شرکت‌ها و کارخانجاتی که برای دسترسی سریع به میز کار خود اضافه کرده‌اید</p>
        </div>
        <a href="{{ route('directory') }}" class="btn ghost small" style="font-size:13px;padding:6px 14px">
          {!! svg_icon('search', 15) !!} جستجو در دایرکتوری شرکت‌ها
        </a>
      </div>

      <div class="dash-table-card" style="overflow:visible">
        @if($savedCompanies->count() > 0)
          <div id="saved-companies-grid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:16px;padding:18px">
            @foreach($savedCompanies as $savedC)
              <div id="saved-card-{{ $savedC->id }}" style="border:1px solid var(--border);border-radius:12px;padding:16px;background:#fff;display:flex;flex-direction:column;justify-content:space-between;transition:box-shadow 0.2s ease">
                <div>
                  <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                    <div style="width:48px;height:48px;border-radius:10px;border:1px solid #e2e8f0;overflow:hidden;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                      @if($savedC->logo)
                        <img src="{{ asset($savedC->logo) }}" alt="{{ $savedC->name }}" style="width:100%;height:100%;object-fit:contain;padding:4px">
                      @else
                        <span style="font-size:20px;font-weight:800;color:var(--primary)">{{ mb_substr($savedC->name, 0, 1) }}</span>
                      @endif
                    </div>
                    <div style="flex:1;min-width:0">
                      <a href="{{ $savedC->url }}" style="text-decoration:none;color:var(--text);font-weight:700;font-size:14.5px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $savedC->name }}
                      </a>
                      <div style="font-size:12px;color:var(--muted);margin-top:2px">
                        {{ $savedC->category->name ?? '—' }} · {{ $savedC->city->name ?? '' }}
                      </div>
                    </div>
                  </div>

                  @if($savedC->phone)
                    <div style="font-size:12.5px;color:#475569;margin-bottom:12px;display:flex;align-items:center;gap:6px">
                      <span>{!! svg_icon('phone', 15) !!}</span>
                      <span style="direction:ltr">{{ explode(';', $savedC->phone)[0] }}</span>
                    </div>
                  @endif
                </div>

                <div style="display:flex;gap:8px;align-items:center;padding-top:12px;border-top:1px dashed var(--border)">
                  <a href="{{ $savedC->url }}" class="btn small" style="flex:1;text-align:center;font-size:12px;padding:6px 10px">
                    مشاهده صفحه
                  </a>
                  <button type="button" onclick="removeSavedCompany({{ $savedC->id }})" class="btn ghost small" style="font-size:12px;padding:6px 10px;color:#dc2626;border-color:#fca5a5;cursor:pointer" title="حذف از ذخیره‌ها">
                    حذف
                  </button>
                </div>
              </div>
            @endforeach
          </div>
          <div id="saved-empty-state" style="display:none;padding:40px 20px;text-align:center;color:var(--muted)">
            <div style="font-size:42px;margin-bottom:10px">{!! svg_icon('file-text', 15) !!}</div>
            <p style="margin:0 0 10px;font-size:15px;font-weight:700;color:#334155">هنوز هیچ شرکتی را ذخیره نکرده‌اید</p>
            <p style="margin:0 0 18px;font-size:13.5px;color:#64748b;max-width:480px;margin-left:auto;margin-right:auto">
              هنگام مرور دایرکتوری و مشاهده صفحه هر شرکت، با کلیک روی دکمه «ذخیره در میز کار» می‌توانید شرکت‌های مورد علاقه یا همکاران تجاری خود را اینجا ذخیره کنید.
            </p>
            <a href="{{ route('directory') }}" class="btn small" style="padding:8px 20px;font-size:13.5px">
              مشاهده دایرکتوری شرکت‌ها
            </a>
          </div>
        @else
          <div id="saved-empty-state" style="padding:40px 20px;text-align:center;color:var(--muted)">
            <div style="font-size:42px;margin-bottom:10px">{!! svg_icon('file-text', 15) !!}</div>
            <p style="margin:0 0 10px;font-size:15px;font-weight:700;color:#334155">هنوز هیچ شرکتی را ذخیره نکرده‌اید</p>
            <p style="margin:0 0 18px;font-size:13.5px;color:#64748b;max-width:480px;margin-left:auto;margin-right:auto">
              هنگام مرور دایرکتوری و مشاهده صفحه هر شرکت، با کلیک روی دکمه «ذخیره در میز کار» می‌توانید شرکت‌های مورد علاقه یا همکاران تجاری خود را اینجا ذخیره کنید.
            </p>
            <a href="{{ route('directory') }}" class="btn small" style="padding:8px 20px;font-size:13.5px">
              مشاهده دایرکتوری شرکت‌ها
            </a>
          </div>
        @endif
      </div>
    </div>

    <!-- تب ۹: ویرایش حساب کاربری -->
    <div id="tab-account" class="dashboard-tab-content" style="display:none">
      <div class="dash-table-card" style="padding:20px 22px">
        <h2 style="margin:0 0 6px;font-size:18px;color:var(--text)">{!! svg_icon('settings', 16) !!} ویرایش حساب کاربری</h2>
        <p style="margin:0 0 18px;font-size:13px;color:var(--muted)">اطلاعات حساب کاربری خود را در این بخش ویرایش کنید</p>
        <form method="POST" action="{{ route('dashboard.profile') }}" style="max-width:440px;display:flex;flex-direction:column;gap:14px">
          @csrf
          <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:var(--text)">نام و نام خانوادگی</label>
            <input type="text" name="name" value="{{ $dashUser->name }}" placeholder="نام و نام خانوادگی" required style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit">
          </div>
          <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:var(--text)">نام شرکت <span style="font-weight:500;color:var(--muted)">(اختیاری)</span></label>
            <input type="text" name="company_name" value="{{ $dashUser->company_name }}" placeholder="مثال: ۲ کیلو کاغذ" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit">
          </div>
          <div>
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:var(--text)">شماره موبایل</label>
            <input type="text" value="{{ $dashUser->phone }}" disabled dir="ltr" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;background:#f8fafc;color:var(--muted);text-align:right">
          </div>
          <div>
            <button type="submit" class="btn" style="padding:10px 22px;font-size:14px;font-weight:700">ذخیره تغییرات</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<script>
function switchTab(tabId) {
 // Update sidebar active classes
 document.querySelectorAll('.dashboard-menu-link').forEach(link => {
 link.classList.remove('active');
 });
 const currentLink = document.getElementById('nav-' + tabId);
 if (currentLink) currentLink.classList.add('active');

 // Switch tab content
 document.querySelectorAll('.dashboard-tab-content').forEach(content => {
 content.style.display = 'none';
 });
 const target = document.getElementById('tab-' + tabId);
 if (target) {
 target.style.display = 'block';
 }

 // Update hash in URL
 if (history.pushState) {
 history.pushState(null, null, '#' + tabId);
 }
}

// Check URL hash on page load and hashchange
document.addEventListener('DOMContentLoaded', function() {
  const hash = window.location.hash.replace('#', '');
  if (hash && document.getElementById('tab-' + hash)) {
    switchTab(hash);
  }
});

window.addEventListener('hashchange', function() {
  const hash = window.location.hash.replace('#', '');
  if (hash && document.getElementById('tab-' + hash)) {
    switchTab(hash);
  } else if (!hash && document.getElementById('tab-dashboard')) {
    switchTab('dashboard');
  }
});

function removeSavedCompany(id) {
 if (!confirm('آیا مایل به حذف این شرکت از لیست ذخیره‌های میز کار هستید؟')) return;

 fetch("/companies/" + id + "/bookmark", {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': '{{ csrf_token() }}',
 'Accept': 'application/json'
 }
 })
 .then(res => res.json())
 .then(data => {
 const card = document.getElementById('saved-card-' + id);
 if (card) {
 card.remove();
 }
 const badge = document.getElementById('saved-badge-count');
 if (badge) {
 const current = parseInt(badge.textContent) || 1;
 const next = Math.max(0, current - 1);
 badge.textContent = next;
 if (next === 0) badge.style.display = 'none';
 }
 const grid = document.getElementById('saved-companies-grid');
 if (grid && grid.querySelectorAll('[id^="saved-card-"]').length === 0) {
 grid.style.display = 'none';
 const emptyState = document.getElementById('saved-empty-state');
 if (emptyState) emptyState.style.display = 'block';
 }
 })
 .catch(err => console.error('Error removing bookmark:', err));
}

function toggleGearMenu(btn, e) {
  if (e) e.stopPropagation();
  const menu = btn.nextElementSibling;
  const wasOpen = menu.classList.contains('open');
  document.querySelectorAll('.gear-dropdown-menu.open').forEach(m => m.classList.remove('open'));
  if (!wasOpen) {
    menu.classList.add('open');
    const rect = btn.getBoundingClientRect();
    const menuRect = menu.getBoundingClientRect();
    let top = rect.bottom + 4;
    if (top + menuRect.height > window.innerHeight - 10) {
      top = Math.max(10, rect.top - menuRect.height - 4);
    }
    let left = rect.left;
    if (left + menuRect.width > window.innerWidth - 10) {
      left = window.innerWidth - menuRect.width - 10;
    }
    menu.style.top = top + 'px';
    menu.style.left = Math.max(10, left) + 'px';
  }
}
document.addEventListener('click', function () {
  document.querySelectorAll('.gear-dropdown-menu.open').forEach(m => m.classList.remove('open'));
});
</script>
@if($companies->count() > 0 && isset($ownerAnalytics))
<script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
<script>
const tierBasePrices = {{ \Illuminate\Support\Js::from([
  'bronze' => $payPlans['bronze']['amount'] ?? 600000,
  'silver' => $payPlans['silver']['amount'] ?? 1200000,
  'gold' => $payPlans['gold']['amount'] ?? 2000000,
]) }};
function syncOnlinePaymentForm() {
  const cat = document.getElementById('online_pay_category')?.value || 'subscription';
  const wrapSub = document.getElementById('wrap_sub_plan');
  const wrapTierLvl = document.getElementById('wrap_tier_level');
  const wrapTierDur = document.getElementById('wrap_tier_duration');
  const hiddenKey = document.getElementById('online_plan_key_hidden');
  const durSelect = document.getElementById('online_tier_duration');
  if (!hiddenKey) return;

  if (cat === 'subscription') {
    if (wrapSub) wrapSub.style.display = '';
    if (wrapTierLvl) wrapTierLvl.style.display = 'none';
    if (wrapTierDur) wrapTierDur.style.display = 'none';
    hiddenKey.value = document.getElementById('online_sub_plan')?.value || '3m';
  } else {
    if (wrapSub) wrapSub.style.display = 'none';
    if (wrapTierLvl) wrapTierLvl.style.display = '';
    if (wrapTierDur) wrapTierDur.style.display = '';
    const lvl = document.getElementById('online_tier_level')?.value || 'bronze';
    hiddenKey.value = lvl;
    const base = tierBasePrices[lvl] || 0;
    if (durSelect) {
      const discs = { 1: 1, 3: 0.9, 6: 0.8, 12: 0.7 };
      const labels = { 1: '۱ ماهه', 3: '۳ ماهه (۱۰٪ تخفیف)', 6: '۶ ماهه (۲۰٪ تخفیف)', 12: '۱ ساله (۳۰٪ تخفیف)' };
      Array.from(durSelect.options).forEach(opt => {
        const m = Number(opt.value);
        const price = Math.round(base * m * (discs[m] || 1));
        opt.textContent = labels[m] + ' — ' + price.toLocaleString('fa-IR') + ' تومان';
      });
    }
  }
}
function goToCompanySubscription(companyId) {
  document.querySelectorAll('.gear-dropdown-menu.open').forEach(m => m.classList.remove('open'));
  switchTab('subscription');
  const sel = document.getElementById('online_company_select');
  if (sel) sel.value = String(companyId);
  const box = document.getElementById('online_payment_box');
  if (box) setTimeout(() => box.scrollIntoView({ behavior: 'smooth', block: 'center' }), 80);
}
function selectPlanForPayment(planKey) {
  const cat = document.getElementById('online_pay_category');
  const subSel = document.getElementById('online_sub_plan');
  const tierSel = document.getElementById('online_tier_level');
  const box = document.getElementById('online_payment_box');
  if (['3m', '6m', '12m'].includes(planKey)) {
    if (cat) cat.value = 'subscription';
    if (subSel) subSel.value = planKey;
  } else {
    if (cat) cat.value = 'tier';
    if (tierSel) tierSel.value = planKey;
  }
  syncOnlinePaymentForm();
  if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
document.addEventListener('DOMContentLoaded', syncOnlinePaymentForm);
let alertsMarkedRead = {{ ($unreadAlertsCount ?? 0) === 0 ? 'true' : 'false' }};
function markAllAlertsRead() {
  const badge = document.getElementById('nav-messages-badge');
  if (badge) badge.style.display = 'none';
  if (alertsMarkedRead) return;
  alertsMarkedRead = true;
  fetch('{{ route('dashboard.notifications.read') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ ids: @json(($dashboardAlerts ?? collect())->pluck('id')->values()) })
  }).catch(() => {});
}
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;
  const isDark = document.documentElement.classList.contains('dark');
  const gridColor = isDark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.06)';
  const tickColor = isDark ? '#94a3b8' : '#64748b';
  Chart.defaults.font.family = 'Vazirmatn, Tahoma, sans-serif';

  ['ownerAnalyticsChart', 'ownerAnalyticsTabChart'].forEach(function (id) {
    const canvas = document.getElementById(id);
    if (!canvas) return;
    new Chart(canvas, {
    type: 'line',
    data: {
      labels: @json($ownerAnalytics['series']['labels'] ?? []),
      datasets: [
        {
          label: 'بازدید کل',
          data: @json($ownerAnalytics['series']['total'] ?? []),
          borderColor: '#0284c7',
          backgroundColor: 'rgba(2,132,199,0.12)',
          fill: true,
          tension: 0.35,
          borderWidth: 2.5,
          pointRadius: 2
        },
        {
          label: 'بازدید یکتا',
          data: @json($ownerAnalytics['series']['unique'] ?? []),
          borderColor: '#10b981',
          backgroundColor: 'rgba(16,185,129,0.08)',
          fill: true,
          tension: 0.35,
          borderWidth: 2,
          pointRadius: 2
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { labels: { color: tickColor, font: { family: 'Vazirmatn, sans-serif' } } },
        tooltip: {
          rtl: true,
          textDirection: 'rtl',
          titleFont: { family: 'Vazirmatn, sans-serif' },
          bodyFont: { family: 'Vazirmatn, sans-serif' },
          callbacks: {
            label: function(ctx) {
              return ' ' + ctx.dataset.label + ': ' + Number(ctx.parsed.y ?? 0).toLocaleString('fa-IR');
            }
          }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: tickColor, maxTicksLimit: 10, font: { family: 'Vazirmatn, sans-serif' } } },
        y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, precision: 0, font: { family: 'Vazirmatn, sans-serif' }, callback: function(v) { return Number(v).toLocaleString('fa-IR'); } } }
      }
    }
  });
  });
});
</script>
@endif
<script>
function syncUpgradePlanOptions() {
  const typeEl = document.getElementById('upgradeRequestType');
  const planEl = document.getElementById('upgradePlanSelect');
  if (!typeEl || !planEl) return;
  if (typeEl.value === 'featured') {
    planEl.innerHTML = '<option value="gold">ویژه طلایی (اولویت ۱)</option><option value="silver">ویژه نقره‌ای (اولویت ۲)</option><option value="bronze">ویژه برنزی (اولویت ۳)</option>';
  } else {
    planEl.innerHTML = '<option value="12m">اشتراک ۱ ساله</option><option value="6m">اشتراک ۶ ماهه</option><option value="3m">اشتراک ۳ ماهه</option>';
  }
}
</script>
<style>
.dash-table-card { overflow-x: auto; -webkit-overflow-scrolling: touch; max-width: 100%; }
@media (max-width: 768px) {
  .dashboard-layout { grid-template-columns: minmax(0, 1fr) !important; }
  .dashboard-layout > *, .dashboard-tab-content { min-width: 0 !important; max-width: 100% !important; }
  .dash-table-card { overflow-x: auto !important; -webkit-overflow-scrolling: touch; max-width: 100% !important; }
  .dash-lead-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  .dash-table th, .dash-table td { white-space: nowrap; }
}
</style>
@endsection
