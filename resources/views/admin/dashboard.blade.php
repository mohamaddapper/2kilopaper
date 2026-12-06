@extends('admin.layout', ['title' => 'پیشخوان مدیریت'])

@section('content')
<div>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
    <div>
      <h1 style="margin:0 0 6px;font-size:22px;color:#0f172a">{!! svg_icon('bar-chart', 15) !!} پیشخوان مدیریت ارشد ۲ کیلو کاغذ</h1>
      <p style="margin:0;color:#64748b;font-size:13.5px">خلاصه وضعیت دایرکتوری شرکت‌ها، آگهی‌های استخدامی و رزومه‌های صنعتی</p>
    </div>
    <div style="display:flex;gap:8px">
      <a href="{{ route('admin.companies', ['status' => 'pending']) }}" class="btn small" style="background:#f59e0b;color:#000;font-weight:700">
        {!! svg_icon('clock', 15) !!} بررسی شرکت‌های جدید ({{ $stats['companies_pending'] }})
      </a>
      <a href="{{ route('admin.jobs') }}" class="btn small ghost">
        مدیریت آگهی‌ها
      </a>
    </div>
  </div>

  <!-- کارت‌های آمار کلیدی -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-bottom:24px">
    
    <div class="stat-card" style="border-right:4px solid #f59e0b;padding:12px 14px">
      <div class="stat-icon" style="background:#fef3c7;color:#b45309">{!! svg_icon('clock', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">در انتظار بررسی</span>
        <b style="font-size:20px;color:#b45309;white-space:nowrap">{{ number_format($stats['companies_pending']) }}</b>
      </div>
    </div>

    @php $smsCredit = \App\Services\OtpService::getCredit(); @endphp
    <div class="stat-card" style="border-right:4px solid #16a34a;padding:12px 14px">
      <div class="stat-icon" style="background:#dcfce7;color:#15803d">{!! svg_icon('message', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">اعتبار پیامک</span>
        <b style="font-size:18px;color:#15803d;white-space:nowrap">{{ $smsCredit !== null ? number_format((int) $smsCredit) . ' پیامک' : 'نامشخص' }}</b>
      </div>
    </div>

    <div class="stat-card" style="border-right:4px solid #0284c7;padding:12px 14px">
      <div class="stat-icon" style="background:#e0f2fe;color:#0284c7">{!! svg_icon('building', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">کل شرکت‌ها</span>
        <span style="display:inline-flex;align-items:baseline;gap:5px;white-space:nowrap">
          <b style="font-size:20px;color:#0f172a">{{ number_format($stats['companies_total']) }}</b>
        </span>
      </div>
    </div>

    <div class="stat-card" style="border-right:4px solid #eab308;padding:12px 14px">
      <div class="stat-icon" style="background:#fef9c3;color:#854d0e">{!! svg_icon('star-filled', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">شرکت‌های ویژه</span>
        <span style="display:inline-flex;align-items:baseline;gap:5px;white-space:nowrap">
          <b style="font-size:20px;color:#854d0e">{{ number_format($stats['companies_gold'] + $stats['companies_silver'] + $stats['companies_bronze']) }}</b>
        </span>
      </div>
    </div>

    <div class="stat-card" style="border-right:4px solid #10b981;padding:12px 14px">
      <div class="stat-icon" style="background:#d1fae5;color:#047857">{!! svg_icon('briefcase', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">آگهی‌های استخدامی</span>
        <span style="display:inline-flex;align-items:baseline;gap:5px;white-space:nowrap">
          <b style="font-size:20px;color:#047857">{{ number_format($stats['jobs_active']) }}</b>
        </span>
      </div>
    </div>

    <div class="stat-card" style="border-right:4px solid #6366f1;padding:12px 14px">
      <div class="stat-icon" style="background:#e0e7ff;color:#4338ca">{!! svg_icon('users', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">رزومه‌ها و متقاضیان</span>
        <span style="display:inline-flex;align-items:baseline;gap:5px;white-space:nowrap">
          <b style="font-size:20px;color:#4338ca">{{ number_format($stats['applications_total']) }}</b>
        </span>
      </div>
    </div>

    <div class="stat-card" style="border-right:4px solid #8b5cf6;padding:12px 14px">
      <div class="stat-icon" style="background:#ede9fe;color:#6d28d9">{!! svg_icon('user', 15) !!}</div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex:1;min-width:0">
        <span style="font-size:13px;color:#475569;white-space:nowrap">کاربران عضو سامانه</span>
        <b style="font-size:20px;color:#6d28d9;white-space:nowrap">{{ number_format($stats['users_total']) }}</b>
      </div>
    </div>

  </div>

  <!-- شرکت‌های در انتظار تأیید -->
  <div class="admin-table-card">
    <div style="padding:16px 20px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
      <div style="display:flex;align-items:center;gap:8px">
        <span style="font-size:18px">{!! svg_icon('clock', 15) !!}</span>
        <h3 style="margin:0;font-size:16px;color:#0f172a">شرکت‌های در انتظار بررسی و تأیید</h3>
        <span class="badge" style="background:#fef3c7;color:#b45309;font-size:11.5px">{{ $pendingCompanies->count() }} مورد</span>
      </div>
      <a href="{{ route('admin.companies', ['status' => 'pending']) }}" style="font-size:12.5px;color:var(--admin-primary);text-decoration:none">
        مشاهده تمام موارد در انتظار <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:middle"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </a>
    </div>

    @if($pendingCompanies->count() > 0)
      <table class="admin-table">
        <thead>
          <tr>
            <th>نام شرکت / کارخانه</th>
            <th>دسته‌بندی تخصصی</th>
            <th>موقعیت مکانی</th>
            <th>کاربر ثبت‌کننده</th>
            <th>تاریخ ثبت</th>
            <th style="text-align:left">عملیات ادمین</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pendingCompanies as $c)
            <tr>
              <td>
                <a href="{{ $c->url }}" target="_blank" style="font-weight:700;color:#0f172a;text-decoration:none">{{ $c->name }}</a>
                @if($c->phone)
                  <span style="display:block;font-size:11.5px;color:#64748b;direction:ltr;text-align:right">{{ $c->phone }}</span>
                @endif
              </td>
              <td>
                <span class="badge" style="background:#f1f5f9;color:#334155;font-size:12px">
                  {{ $c->category->name ?? '—' }}
                </span>
              </td>
              <td style="color:#64748b">
                {{ $c->city->name ?? '—' }}
              </td>
              <td>
                {{ $c->user->phone ?? '—' }}
              </td>
              <td style="color:#64748b;font-size:12.5px">
                {{ $c->created_at->diffForHumans() }}
              </td>
              <td style="text-align:left">
                <div class="gear-dropdown">
                  <button type="button" class="gear-btn" onclick="toggleGearMenu(this, event)" title="عملیات ادمین">
                    {!! svg_icon('settings', 16) !!}
                  </button>
                  <div class="gear-dropdown-menu">
                    <form method="post" action="{{ route('admin.companies.approve', $c) }}" style="margin:0" onsubmit="return confirm('آیا از تأیید و انتشار این شرکت اطمینان دارید؟')">
                      @csrf
                      <button type="submit" class="gear-dropdown-item" style="color:#16a34a">
                        {!! svg_icon('check', 14) !!} تأیید و انتشار
                      </button>
                    </form>
                    <form method="post" action="{{ route('admin.companies.reject', $c) }}" style="margin:0" onsubmit="return confirm('شرکت رد/معلق شود؟')">
                      @csrf
                      <button type="submit" class="gear-dropdown-item" style="color:#d97706">
                        {!! svg_icon('x', 14) !!} رد / تعلیق
                      </button>
                    </form>
                    <a href="{{ route('companies.edit', $c) }}" target="_blank" class="gear-dropdown-item">
                      {!! svg_icon('edit', 14) !!} ویرایش کامل
                    </a>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div style="padding:32px;text-align:center;color:#64748b">
        <span style="font-size:32px;display:block;margin-bottom:8px">{!! svg_icon('sparkles', 15) !!}</span>
        <b>عالیه! در حال حاضر هیچ شرکتی در صف انتظار بررسی وجود ندارد.</b>
      </div>
    @endif
  </div>

  <!-- دو ستون: آخرین آگهی‌های شغلی و آخرین رزومه‌ها -->
  <div class="grid-2" style="gap:20px;margin-top:20px">
    
    <!-- آخرین آگهی‌های استخدام -->
    <div class="admin-table-card">
      <div style="padding:14px 18px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:15px;color:#0f172a">{!! svg_icon('briefcase', 15) !!} آخرین فرصت‌های شغلی ثبت‌شده</h3>
        <a href="{{ route('admin.jobs') }}" style="font-size:12px;color:var(--admin-primary);text-decoration:none">مشاهده همه</a>
      </div>
      <table class="admin-table">
        <tbody>
          @forelse($recentJobs as $j)
            <tr>
              <td>
                <a href="{{ route('jobs.show', $j) }}" target="_blank" style="color:#0f172a;font-weight:700;text-decoration:none">
                  {{ $j->title }}
                </a>
                <span style="display:block;font-size:11.5px;color:#64748b">
                  {{ $j->company->name ?? 'مستقل' }} · {{ $j->city->name ?? '' }}
                </span>
              </td>
              <td style="text-align:left">
                @if($j->is_immediate)
                  <span class="badge bad" style="font-size:10.5px">فوری</span>
                @endif
                <span class="badge {{ $j->status === 'active' ? 'ok' : '' }}" style="font-size:10.5px">
                  {{ $j->status === 'active' ? 'فعال' : 'متوقف' }}
                </span>
              </td>
            </tr>
          @empty
            <tr><td colspan="2" style="text-align:center;color:#64748b">هنوز آگهی ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- آخرین متقاضیان و رزومه‌ها -->
    <div class="admin-table-card">
      <div style="padding:14px 18px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:15px;color:#0f172a">{!! svg_icon('users', 15) !!} آخرین متقاضیان و رزومه‌های کارجو</h3>
        <a href="{{ route('admin.applications') }}" style="font-size:12px;color:var(--admin-primary);text-decoration:none">مشاهده همه</a>
      </div>
      <table class="admin-table">
        <tbody>
          @forelse($recentApplications as $app)
            <tr>
              <td>
                <b>{{ $app->full_name }}</b>
                <span style="display:block;font-size:11.5px;color:#64748b">
                  برای شغل: {{ $app->jobPosting->title ?? '—' }} ({{ $app->jobPosting->company->name ?? '' }})
                </span>
              </td>
              <td style="text-align:left">
                @if($app->resume_file)
                  <a href="{{ asset($app->resume_file) }}" target="_blank" class="btn-action btn-view" style="font-size:11px">
                    دانلود PDF {!! svg_icon('download', 15) !!}
                  </a>
                @else
                  <span style="font-size:11px;color:#94a3b8">بدون فایل</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="2" style="text-align:center;color:#64748b">رزومه‌ای ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>

</div>
@endsection
