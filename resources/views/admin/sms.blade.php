@extends('admin.layout', ['title' => 'تنظیمات سرویس پیامک'])

@section('content')
<div>
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
    <div>
      <h1 style="margin:0 0 6px;font-size:22px;color:#0f172a">{!! svg_icon('message', 18) !!} مدیریت سرویس پیامک</h1>
      <p style="margin:0;color:#64748b;font-size:13.5px">پیکربندی پنل ملی‌پیامک، فعال‌سازی پیامک‌های خودکار و ارسال پیامک تکی</p>
    </div>
    <div style="background:#dcfce7;color:#15803d;padding:8px 16px;border-radius:12px;font-weight:800;font-size:14px;border:1px solid #86efac">
      اعتبار فعلی: {{ $credit !== null ? number_format((int) $credit) . ' پیامک' : 'نامشخص' }}
    </div>
  </div>

  <form method="POST" action="{{ route('admin.sms.update') }}" class="card" style="padding:20px;margin-bottom:20px">
    @csrf
    @method('PUT')

    <h3 style="margin:0 0 14px;font-size:16px;color:#0f172a">تنظیمات اتصال به پنل پیامک</h3>
    <div style="margin-bottom:14px">
      <label style="display:inline-flex;align-items:center;gap:8px;font-weight:700;cursor:pointer">
        <input type="checkbox" name="sms_enabled" value="1" {{ $settings['sms_enabled'] === '1' ? 'checked' : '' }}>
        <span>سرویس ارسال پیامک سایت فعال باشد</span>
      </label>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:18px">
      <div>
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">نام کاربری ملی‌پیامک <span style="color:#64748b;font-weight:400">(خالی = پیش‌فرض .env)</span></label>
        <input type="text" name="sms_username" value="{{ $settings['sms_username'] }}" dir="ltr" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;text-align:right">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">رمز عبور ملی‌پیامک <span style="color:#64748b;font-weight:400">(برای عدم تغییر خالی بگذارید)</span></label>
        <input type="password" name="sms_password" value="" dir="ltr" placeholder="••••••••" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;text-align:right">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">شماره خط ارسال‌کننده</label>
        <input type="text" name="sms_from" value="{{ $settings['sms_from'] }}" dir="ltr" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;text-align:right">
      </div>
    </div>

    <h3 style="margin:18px 0 12px;font-size:16px;color:#0f172a;border-top:1px solid var(--border);padding-top:16px">رویدادهای ارسال پیامک خودکار</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:10px;margin-bottom:18px">
      @foreach($events as $key => $label)
        <label style="display:flex;align-items:center;gap:8px;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#f8fafc;cursor:pointer;font-size:13.5px;font-weight:600">
          <input type="checkbox" name="sms_event_{{ $key }}" value="1" {{ ($settings['sms_event_' . $key] ?? '1') === '1' ? 'checked' : '' }}>
          <span>{{ $label }}</span>
        </label>
      @endforeach
    </div>

    <h3 style="margin:18px 0 12px;font-size:16px;color:#0f172a;border-top:1px solid var(--border);padding-top:16px">متن پیامک‌های خودکار</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:14px;margin-bottom:18px">
      @foreach($templates as $key => $tpl)
        <div style="padding:12px 14px;border:1px solid var(--border);border-radius:10px;background:#f8fafc">
          <label style="display:block;font-size:13.5px;font-weight:700;margin-bottom:4px;color:#0f172a">{{ $tpl['label'] }}</label>
          <div style="font-size:11.5px;color:#64748b;margin-bottom:8px">متغیرها: <code style="direction:ltr;unicode-bidi:isolate">{{ $tpl['vars'] }}</code></div>
          <textarea name="sms_tpl_{{ $key }}" rows="2" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:8px;font-family:inherit;font-size:13px;background:#fff">{{ $settings['sms_tpl_' . $key] ?? $tpl['default'] }}</textarea>
        </div>
      @endforeach
    </div>

    <button type="submit" class="btn" style="padding:10px 24px;font-weight:700">ذخیره تنظیمات پیامک</button>
  </form>

  <form method="POST" action="{{ route('admin.sms.test') }}" class="card" style="padding:20px">
    @csrf
    <h3 style="margin:0 0 12px;font-size:16px;color:#0f172a">ارسال پیامک تکی / تستی</h3>
    <div style="display:grid;grid-template-columns:220px 1fr;gap:12px;margin-bottom:14px">
      <div>
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">شماره موبایل گیرنده</label>
        <input type="text" name="phone" required dir="ltr" placeholder="09123456789" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;text-align:right">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">متن پیامک</label>
        <input type="text" name="message" required placeholder="متن پیامک خود را بنویسید..." style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px">
      </div>
    </div>
    <button type="submit" class="btn ghost" style="padding:9px 20px;font-weight:700">ارسال پیامک</button>
  </form>

  <div class="card" style="padding:20px;margin-top:20px">
    <h3 style="margin:0 0 8px;font-size:16px;color:#0f172a">لینک کرون‌جاب یادآور خودکار (۷ روز مانده و زمان پایان)</h3>
    <p style="margin:0 0 10px;font-size:13px;color:#64748b">این آدرس را در بخش <b>Cron Jobs</b> هاست cPanel روی اجرای روزی یک‌بار (مثلاً ساعت ۱۰ صبح) قرار دهید:</p>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input type="text" readonly value="curl -s &quot;{{ $cronUrl }}&quot;" dir="ltr" style="flex:1;min-width:260px;padding:9px 12px;border:1px solid var(--border);border-radius:8px;background:#f8fafc;font-family:monospace;font-size:12.5px">
      <a href="{{ $cronUrl }}" target="_blank" class="btn ghost small" style="padding:9px 14px;font-weight:700">اجرای دستی الان</a>
    </div>
  </div>

  <div class="card" style="padding:20px;margin-top:20px">
    <h3 style="margin:0 0 14px;font-size:16px;color:#0f172a">گزارش آخرین پیامک‌های ارسالی</h3>
    @if(isset($logs) && $logs->isNotEmpty())
      <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:13px">
          <thead>
            <tr style="border-bottom:1px solid var(--border);text-align:right;color:#64748b">
              <th style="padding:8px">شماره گیرنده</th>
              <th style="padding:8px">متن پیامک</th>
              <th style="padding:8px">وضعیت</th>
              <th style="padding:8px">تاریخ</th>
            </tr>
          </thead>
          <tbody>
            @foreach($logs as $log)
              <tr style="border-bottom:1px solid #f1f5f9">
                <td style="padding:8px;direction:ltr;text-align:right;font-weight:700;white-space:nowrap">{{ $log->phone }}</td>
                <td style="padding:8px;color:#334155;max-width:460px">{{ $log->message }}</td>
                <td style="padding:8px;white-space:nowrap">
                  @if($log->status === 'sent')
                    <span class="badge ok">ارسال شد</span>
                  @else
                    <span class="badge bad">ناموفق</span>
                  @endif
                </td>
                <td style="padding:8px;color:#64748b;white-space:nowrap;font-size:12px">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p style="margin:0;color:#64748b;font-size:13.5px">هنوز پیامکی در گزارش ثبت نشده است.</p>
    @endif
  </div>
</div>
@endsection
