@extends('layouts.app', ['title' => $resume->job_title . ' - ' . $resume->full_name])

@section('content')
<div class="page-wrapper" style="margin:28px 0 56px">
  <div style="margin-bottom:14px">
    <a href="{{ route('resumes.index') }}" style="font-size:13px;color:var(--primary);text-decoration:none;font-weight:700">→ بازگشت به بانک کارجویان</a>
  </div>

  <div class="card" style="padding:26px;margin-bottom:20px">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;margin-bottom:16px">
      <div style="display:flex;align-items:center;gap:14px">
        @if($resume->photo)
          @if($canSeeContact)
            <div style="width:72px;height:72px;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;flex-shrink:0">
              <img src="{{ asset($resume->photo) }}" alt="{{ $resume->full_name }}" style="width:100%;height:100%;object-fit:cover;display:block">
            </div>
          @else
            <div title="تصویر برای مشترکین قابل مشاهده است" style="width:72px;height:72px;border-radius:12px;border:1px solid #cbd5e1;background:linear-gradient(135deg,#f1f5f9,#e2e8f0);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;flex-shrink:0;color:#64748b">
              {!! svg_icon('lock', 18) !!}
              <span style="font-size:11px;font-weight:700">{{ $resume->maskedName() }}</span>
            </div>
          @endif
        @endif
        <div>
          <h1 style="margin:0 0 6px;font-size:22px;color:var(--text)">{{ $resume->job_title }}</h1>
          <div style="font-size:15px;font-weight:700;color:var(--primary)">{{ $canSeeContact ? $resume->full_name : $resume->maskedName() }}</div>
        </div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <span title="تعداد بازدید" style="display:inline-flex;align-items:center;gap:4px;font-size:13px;color:var(--muted);padding:4px 8px">
          {!! svg_icon('eye', 15) !!} {{ number_format($resume->views_count ?? 0) }}
        </span>
        @if(auth()->check() && ($resume->user_id === auth()->id() || auth()->user()->isAdmin()))
          <a href="{{ route('resumes.edit', ['resume' => $resume, 'return_to' => route('resumes.show', $resume)]) }}" class="btn small ghost" style="font-size:12.5px;padding:4px 12px">
            {!! svg_icon('edit', 14) !!} ویرایش رزومه
          </a>
        @endif
        <span class="badge ok" style="font-size:12.5px;padding:4px 12px">
          {{ $resume->availability === 'available' ? 'آماده به کار' : 'مشغول به کار' }}
        </span>
        @if($resume->specialty)
          <span class="badge" style="background:#eff6ff;color:#0369a1;font-size:12px;padding:4px 12px">{{ $resume->specialty }}</span>
        @endif
      </div>
    </div>

    @php
      $faDigits = fn($v) => strtr((string)$v, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
    @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:12px;padding:14px;border-radius:10px;background:#f8fafc;border:1px solid var(--border);margin-bottom:20px;font-size:13px">
      <div>
        <span style="color:var(--muted);display:block;font-size:11.5px">موقعیت مکانی</span>
        <b style="color:var(--text)">{{ $resume->province->name ?? 'ایران' }}{{ $resume->city ? ' · ' . $resume->city->name : '' }}</b>
        @if($canSeeContact && $resume->address)
          <span style="display:block;font-size:13px;color:#475569;margin-top:4px">{{ $resume->address }}</span>
        @endif
      </div>
      @if($resume->gender || $resume->birth_year)
        <div>
          <span style="color:var(--muted);display:block;font-size:11.5px">جنسیت و سال تولد</span>
          <b style="color:var(--text)">
            {{ $resume->gender === 'female' ? 'خانم' : ($resume->gender === 'male' ? 'آقا' : '') }}
            @if($resume->birth_year)
              {{ $resume->gender ? '·' : '' }} متولد {{ $faDigits($resume->birth_year) }}
            @endif
            @if($resume->marital_status)
              · {{ $resume->marital_status }}
            @endif
          </b>
        </div>
      @endif
      @if($resume->gender !== 'female' && $resume->military_status)
        <div>
          <span style="color:var(--muted);display:block;font-size:11.5px">نظام وظیفه</span>
          <b style="color:var(--text)">{{ $resume->military_status }}</b>
        </div>
      @endif
      @if($resume->education_level || $resume->field_of_study)
        <div>
          <span style="color:var(--muted);display:block;font-size:11.5px">تحصیلات</span>
          <b style="color:var(--text)">{{ $resume->education_level }}{{ $resume->field_of_study ? ' · ' . $resume->field_of_study : '' }}</b>
        </div>
      @endif
      @if($resume->experience_years > 0)
        <div>
          <span style="color:var(--muted);display:block;font-size:11.5px">سابقه کار مرتبط</span>
          <b style="color:var(--text)">{{ $faDigits($resume->experience_years) }} سال</b>
        </div>
      @endif
      <div>
        <span style="color:var(--muted);display:block;font-size:11.5px">نوع همکاری</span>
        <b style="color:var(--text)">{{ $resume->workTypeLabel() }}{{ $resume->attendance_type ? ' (' . $resume->attendance_type . ')' : '' }}</b>
      </div>
      <div>
        <span style="color:var(--muted);display:block;font-size:11.5px">حقوق درخواستی</span>
        @php
          $salRaw = trim((string)($resume->expected_salary ?? ''));
          $salClean = preg_replace('/[^0-9]/', '', strtr($salRaw, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9']));
          $salFormatted = ($salClean !== '' && preg_match('/^[0-9,\s\/۰-۹]+$/u', $salRaw)) ? $faDigits(number_format((int)$salClean)) . ' تومان' : ($salRaw ?: 'توافقی');
        @endphp
        <b style="color:var(--text)">{{ $salFormatted }}</b>
      </div>
    </div>

    @if(!$resume->no_job_record && !empty($resume->career_history))
      <div style="margin-bottom:22px">
        <h3 style="margin:0 0 10px;font-size:15px;color:var(--text)">سوابق شغلی</h3>
        <div style="display:flex;flex-direction:column;gap:8px">
          @foreach((array)$resume->career_history as $hist)
            <div style="padding:10px 14px;border-radius:8px;background:#f8fafc;border:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:13.5px">
              <div>
                <b style="color:var(--text)">{{ $hist['job_title'] ?? '' }}</b>
                @if($canSeeContact && !empty($hist['company']))
                  <span style="color:#475569;font-size:13.5px">در {{ $hist['company'] }}</span>
                @endif
              </div>
              <span style="font-size:13.5px;color:#475569">
                @if(!empty($hist['start_year'])) از {{ $faDigits($hist['start_year']) }} @endif
                @if(!empty($hist['still_working']))
                  تاکنون (مشغول به کار)
                @elseif(!empty($hist['end_year']))
                  تا {{ $faDigits($hist['end_year']) }}
                @endif
              </span>
            </div>
          @endforeach
        </div>
      </div>
    @endif

    @if(!empty($resume->machines))
      <div style="margin-bottom:20px">
        <h3 style="margin:0 0 10px;font-size:15px;color:var(--text)">تخصص و تسلط بر دستگاه‌ها و مهارت‌ها</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          @foreach((array)$resume->machines as $m)
            <span class="badge" style="background:#eff6ff;color:#0369a1;font-size:12.5px;padding:5px 12px">{{ $m }}</span>
          @endforeach
        </div>
      </div>
    @endif

    @if(!empty($resume->languages))
      <div style="margin-bottom:20px">
        <h3 style="margin:0 0 10px;font-size:15px;color:var(--text)">زبان‌های خارجی</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          @foreach((array)$resume->languages as $lang)
            <span class="badge" style="background:#f5f3ff;color:#5b21b6;font-size:12.5px;padding:5px 12px">{{ $lang['name'] ?? '' }} · {{ $lang['level'] ?? '' }}</span>
          @endforeach
        </div>
      </div>
    @endif

    @if(!empty($resume->preferences))
      <div style="margin-bottom:20px">
        <h3 style="margin:0 0 10px;font-size:15px;color:var(--text)">شرایط و اولویت‌های همکاری</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          @foreach((array)$resume->preferences as $pref)
            <span class="badge" style="background:#f0fdf4;color:#166534;font-size:12.5px;padding:5px 12px">{{ $pref }}</span>
          @endforeach
        </div>
      </div>
    @endif

    @if($resume->bio)
      <div style="margin-bottom:22px">
        <h3 style="margin:0 0 8px;font-size:15px;color:var(--text)">شرح سوابق کاری و توانمندی‌ها</h3>
        <p style="margin:0;font-size:14px;line-height:1.9;color:var(--text);white-space:pre-line">{{ $resume->bio }}</p>
      </div>
    @endif

    <!-- بخش اطلاعات تماس (محافظت‌شده برای مشترکین) -->
    <div style="padding:18px;border-radius:12px;border:1.5px solid {{ $canSeeContact ? '#10b981' : '#f59e0b' }};background:{{ $canSeeContact ? '#ecfdf5' : '#fffbeb' }}">
      @if($canSeeContact)
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
          <div>
            <div style="font-size:12.5px;color:#047857;font-weight:700;margin-bottom:8px">اطلاعات تماس کارجو</div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
              <a href="tel:{{ $resume->phone }}" class="btn small" style="background:#065f46;color:#fff;direction:ltr;text-decoration:none;font-size:16px;font-weight:800;padding:8px 16px">
                {!! svg_icon('phone', 17) !!} {{ $resume->phone }}
              </a>
              @php
                $phoneMs = (array)($resume->messengers['phone'] ?? []);
                $waMs = (array)($resume->messengers['whatsapp'] ?? []);
                $cleanPhone = preg_replace('/[^0-9]/', '', (string)$resume->phone);
                $intlPhone = str_starts_with($cleanPhone, '0') ? '98' . substr($cleanPhone, 1) : $cleanPhone;
                $cleanWa = preg_replace('/[^0-9]/', '', (string)$resume->whatsapp);
                $intlWa = str_starts_with($cleanWa, '0') ? '98' . substr($cleanWa, 1) : $cleanWa;
              @endphp
              @if(in_array('whatsapp', $phoneMs) && $intlPhone)
                <a href="https://wa.me/{{ $intlPhone }}" target="_blank" title="واتساپ" class="btn small" style="background:#25d366;color:#fff;text-decoration:none;font-size:15px;font-weight:700;padding:8px 14px">
                  {!! svg_icon('message', 18) !!}
                </a>
              @endif
              @if(in_array('telegram', $phoneMs) && $intlPhone)
                <a href="https://t.me/+{{ $intlPhone }}" target="_blank" title="تلگرام" class="btn small" style="background:#0088cc;color:#fff;text-decoration:none;font-size:15px;font-weight:700;padding:8px 14px">
                  تلگرام
                </a>
              @endif
              @if($resume->whatsapp)
                @if(in_array('whatsapp', $waMs) && $intlWa)
                  <a href="https://wa.me/{{ $intlWa }}" target="_blank" title="واتساپ" class="btn small" style="background:#25d366;color:#fff;text-decoration:none;font-size:15px;font-weight:700;padding:8px 14px;direction:ltr">
                    {!! svg_icon('message', 18) !!} {{ $resume->whatsapp }}
                  </a>
                @endif
                @if(in_array('telegram', $waMs) && $intlWa)
                  <a href="https://t.me/+{{ $intlWa }}" target="_blank" title="تلگرام" class="btn small" style="background:#0088cc;color:#fff;text-decoration:none;font-size:15px;font-weight:700;padding:8px 14px;direction:ltr">
                    تلگرام · {{ $resume->whatsapp }}
                  </a>
                @endif
                @if(empty($waMs))
                  <span style="font-size:13.5px;font-weight:700;color:#047857;direction:ltr">پیام‌رسان: {{ $resume->whatsapp }}</span>
                @endif
              @endif
              @if($resume->email)
                <a href="mailto:{{ $resume->email }}" class="btn small ghost" style="direction:ltr;text-decoration:none">{{ $resume->email }}</a>
              @endif
            </div>
          </div>
          @if($resume->resume_file)
            <a href="{{ asset($resume->resume_file) }}" target="_blank" class="btn small" style="background:#059669;color:#fff">
              {!! svg_icon('file-text', 15) !!} دانلود فایل رزومه (PDF)
            </a>
          @endif
        </div>
      @else
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
          <div>
            <b style="font-size:14.5px;color:#92400e;display:block;margin-bottom:4px">شماره تماس و فایل رزومه کارجو برای کارفرمایان دارای اشتراک فعال نمایش داده می‌شود</b>
            <span style="font-size:12.5px;color:#b45309">
              شماره تماس: <span style="direction:ltr;display:inline-block">{{ substr($resume->phone, 0, 4) . '****' . substr($resume->phone, -3) }}</span>
            </span>
          </div>
          <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn small" style="background:#d97706;color:#fff;font-weight:700">
            {{ auth()->check() ? 'تهیه اشتراک و مشاهده شماره' : 'ورود کارفرما / تهیه اشتراک' }}
          </a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
