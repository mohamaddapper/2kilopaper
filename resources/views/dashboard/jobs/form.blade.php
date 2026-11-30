@extends('layouts.app', ['title' => $job->exists ? 'ویرایش آگهی استخدام' : 'درج آگهی استخدام جدید', 'dashboardNav' => true])

@section('content')
<div class="page-wrapper" style="margin:24px 0 48px">
  
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <div>
      <h1 style="margin:0 0 6px;font-size:22px;color:var(--text)">
        {{ $job->exists ? ' ویرایش آگهی استخدام' : ' درج آگهی استخدام جدید' }}
      </h1>
      <p style="margin:0;color:var(--muted);font-size:13.5px">اطلاعات شغل، شرایط کارخانه یا دفتر و تسهیلات رفاهی را مشخص کنید.</p>
    </div>
    <a href="{{ request('return_to') ?: route('dashboard') . '#jobs' }}" class="btn ghost small">{{ request('return_to') ? 'بازگشت به آگهی' : 'بازگشت به میز کار' }}</a>
  </div>

  @if(!empty($copiedFromTitle))
    <div class="card" style="border-color:#3b82f6;background:#eff6ff;color:#1e40af;margin-bottom:20px;padding:12px 18px;font-size:13.5px">
      در حال ایجاد آگهی جدید با مشخصات کپی‌شده از <b>«{{ $copiedFromTitle }}»</b> — کافیست عنوان شغلی جدید را وارد کنید.
    </div>
  @endif

  @if($errors->any())
    <div class="card" style="border-color:#ef4444;background:#fef2f2;color:#991b1b;margin-bottom:20px;padding:14px 18px">
      <b style="display:block;margin-bottom:6px">لطفاً موارد زیر را اصلاح فرمایید:</b>
      <ul style="margin:0;padding-right:20px;font-size:13.5px">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="post" action="{{ $job->exists ? route('employer.jobs.update', $job) : route('employer.jobs.store') }}" style="display:flex;flex-direction:column;gap:20px">
    @csrf
    @if($job->exists)
      @method('PUT')
    @endif
    <input type="hidden" name="return_to" value="{{ request('return_to', old('return_to')) }}">

    <!-- بخش ۱: اطلاعات پایه آگهی -->
    <div class="card" style="background:#fff;border-radius:12px;padding:22px">
      <h3 style="margin:0 0 16px;font-size:16px;color:var(--primary);border-bottom:1px solid var(--border);padding-bottom:10px">
        ۱. عنوان و هویت کارفرما
      </h3>

      <div class="grid-2" style="margin-bottom:16px">
        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">
            عنوان آگهی شغلی <span style="color:red">*</span>
          </label>
          <input name="title" value="{{ old('title', $job->title) }}" placeholder="مثال: اپراتور چاپ فلکسو، کارشناس فروش کارتن..." required style="width:100%;border:1px solid var(--border)">
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">شرکت کارفرما (اختیاری)</label>
          <select name="company_id" style="width:100%">
            <option value="">-- بدون انتساب به شرکت (آگهی مستقل) --</option>
            @foreach($companies as $c)
              <option value="{{ $c->id }}" @selected(old('company_id', $job->company_id) == $c->id)>
 {{ $c->name }}
 </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="grid-3">

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">نوع همکاری <span style="color:red">*</span></label>
          <select name="job_type" required style="width:100%">
            <option value="full_time" @selected(old('job_type', $job->job_type) == 'full_time')>تمام‌وقت</option>
            <option value="part_time" @selected(old('job_type', $job->job_type) == 'part_time')>پاره‌وقت</option>
            <option value="shift" @selected(old('job_type', $job->job_type) == 'shift')>شیفتی / نوبت‌کاری</option>
            <option value="project" @selected(old('job_type', $job->job_type) == 'project')>پروژه‌ای</option>
            <option value="internship" @selected(old('job_type', $job->job_type) == 'internship')>کارآموزی</option>
          </select>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">شیفت کاری</label>
          <select name="work_shift" style="width:100%">
            <option value="">عادی / مشخص نیست</option>
            <option value="day" @selected(old('work_shift', $job->work_shift) == 'day')>تک شیفت روز</option>
            <option value="rotational" @selected(old('work_shift', $job->work_shift) == 'rotational')>دو شیفت چرخشی</option>
            <option value="night" @selected(old('work_shift', $job->work_shift) == 'night')>شیفت شب</option>
            <option value="shift" @selected(old('work_shift', $job->work_shift) == 'shift')>نوبت‌کاری گردشی</option>
          </select>
        </div>
      </div>

      <!-- نشان آگهی فوری -->
      <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9">
        <label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;padding:10px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;user-select:none">
          <input type="checkbox" name="is_immediate" value="1" @checked(old('is_immediate', $job->is_immediate)) style="width:18px!important;height:18px!important;accent-color:#d97706;cursor:pointer;margin:0">
          <div>
            <span style="font-size:13.5px;font-weight:700;color:#92400e;display:block">{!! svg_icon('zap', 15) !!} نیاز فوری به جذب نیرو (نشان آگهی فوری)</span>
            <span style="font-size:12px;color:#b45309;display:block;margin-top:2px">این آگهی با برچسب برجسته قرمز «فوری» در صدر فرصت‌های شغلی نمایش داده می‌شود.</span>
          </div>
        </label>
      </div>
    </div>

    <!-- بخش ۲: محل کار و موقعیت جغرافیایی -->
    <div class="card" style="background:#fff;border-radius:12px;padding:22px">
      <h3 style="margin:0 0 16px;font-size:16px;color:var(--primary);border-bottom:1px solid var(--border);padding-bottom:10px">
        ۲. محل کار و موقعیت جغرافیایی
      </h3>

      <div class="grid-3" style="margin-bottom:16px">
        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">نوع محل کار <span style="color:red">*</span></label>
          <select name="workplace_type" required style="width:100%">
            <option value="factory" @selected(old('workplace_type', $job->workplace_type) == 'factory')>کارخانه / کارگاه</option>
            <option value="office" @selected(old('workplace_type', $job->workplace_type) == 'office')>دفتر مرکزی / اداری</option>
            <option value="store" @selected(old('workplace_type', $job->workplace_type) == 'store')>فروشگاه / انبار</option>
          </select>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">استان</label>
          <select name="province_id" id="job_province" style="width:100%">
            <option value="">انتخاب استان...</option>
            @foreach($provinces as $p)
              <option value="{{ $p->id }}" @selected(old('province_id', $job->province_id) == $p->id)>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">شهر / شهرستان</label>
          <select name="city_id" id="job_city" style="width:100%">
            <option value="">ابتدا استان را انتخاب کنید</option>
          </select>
        </div>
      </div>

      <div>
        <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">آدرس دقیق یا نام شهرک صنعتی</label>
        <input name="address" value="{{ old('address', $job->address) }}" placeholder="مثال: شهرک صنعتی شمس‌آباد، فاز ۲، بلوار تلاش، پلاک ۱۲" style="width:100%;border:1px solid var(--border)">
      </div>
    </div>

    <!-- بخش ۳: حقوق، مزایا و تسهیلات کارخانه -->
    <div class="card" style="background:#fff;border-radius:12px;padding:22px">
      <h3 style="margin:0 0 16px;font-size:16px;color:var(--primary);border-bottom:1px solid var(--border);padding-bottom:10px">
        ۳. حقوق، مزایا و تسهیلات رفاهی
      </h3>

      <div class="grid-3" style="margin-bottom:18px">
        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">نوع حقوق پیشنهادی <span style="color:red">*</span></label>
          <select name="salary_type" id="salary_type_select" required style="width:100%">
            <option value="negotiable" @selected(old('salary_type', $job->salary_type) == 'negotiable')>توافقی</option>
            <option value="ministry_plus" @selected(old('salary_type', $job->salary_type) == 'ministry_plus')>قانون کار + پاداش تولید</option>
            <option value="range" @selected(old('salary_type', $job->salary_type) == 'range')>بازه عددی مشخص (تومان)</option>
          </select>
        </div>

        <div id="salary_min_box">
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">حداقل حقوق (تومان)</label>
          <input type="text" inputmode="numeric" name="salary_min" id="salary_min_input" class="salary-number-format"
 value="{{ old('salary_min', $job->salary_min ? number_format((int)$job->salary_min) : '') }}"
                 placeholder="مثال: ۱۵,۰۰۰,۰۰۰"
                 autocomplete="off"
                 style="width:100%;border:1px solid var(--border);padding:9px 12px;font-size:14px;border-radius:8px">
          <span class="salary-helper" id="salary_min_helper" style="font-size:11.5px;color:var(--muted);display:block;margin-top:4px"></span>
        </div>

        <div id="salary_max_box">
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">حداکثر حقوق (تومان)</label>
          <input type="text" inputmode="numeric" name="salary_max" id="salary_max_input" class="salary-number-format"
 value="{{ old('salary_max', $job->salary_max ? number_format((int)$job->salary_max) : '') }}"
                 placeholder="مثال: ۲۵,۰۰۰,۰۰۰"
                 autocomplete="off"
                 style="width:100%;border:1px solid var(--border);padding:9px 12px;font-size:14px;border-radius:8px">
          <span class="salary-helper" id="salary_max_helper" style="font-size:11.5px;color:var(--muted);display:block;margin-top:4px"></span>
        </div>
      </div>

      <!-- امکانات رفاهی کارخانه‌ای -->
      <label style="display:block;margin-bottom:10px;font-size:13.5px;font-weight:700;color:var(--text)">
        امکانات و مزایای ویژه (تاثیرگذار در جذب نیروهای صنعتی):
      </label>

      @php
 $benefits = $job->benefits ?? [];
 @endphp
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px;background:#fbfcfe;border:1px solid var(--border);border-radius:10px;padding:16px">
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_service]" id="chk_service" value="1" @checked(!empty($benefits['has_service'])) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('bus', 15) !!} سرویس رفت‌وآمد</span>
        </label>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_meal]" value="1" @checked(!empty($benefits['has_meal'])) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('utensils', 15) !!} وعده غذایی (ناهار / صبحانه)</span>
        </label>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_accommodation]" value="1" @checked(!empty($benefits['has_accommodation'])) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('bed', 15) !!} خوابگاه / اسکان پرسنل</span>
        </label>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_insurance]" value="1" @checked(!empty($benefits['has_insurance']) || !$job->exists) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('shield', 15) !!} بیمه تأمین اجتماعی</span>
        </label>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_supplementary_insurance]" value="1" @checked(!empty($benefits['has_supplementary_insurance'])) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('heart-pulse', 15) !!} بیمه تکمیلی درمان</span>
        </label>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;user-select:none">
          <input type="checkbox" name="benefits[has_bonus]" value="1" @checked(!empty($benefits['has_bonus'])) style="width:18px;height:18px;accent-color:var(--primary);flex-shrink:0;cursor:pointer">
          <span style="font-size:13.5px;font-weight:600;white-space:nowrap;color:#1e293b">{!! svg_icon('wallet', 15) !!} پاداش تولید / آکورد / پورسانت</span>
        </label>
      </div>

      <div id="service_routes_row" style="margin-top:12px;display:{{ !empty($benefits['has_service']) ? 'block' : 'none' }}">
        <label style="display:block;margin-bottom:6px;font-size:13px">مسیرهای سرویس ایاب و ذهاب:</label>
        <input name="benefits[service_routes]" value="{{ $benefits['service_routes'] ?? '' }}" placeholder="مثال: آزادی، اسلامشهر، نسیم‌شهر، رباط کریم، جاده ساوه..." style="width:100%;border:1px solid var(--border)">
      </div>
    </div>

    <!-- بخش ۴: شرایط احراز و مهارت‌های مورد نظر -->
    <div class="card" style="background:#fff;border-radius:12px;padding:22px">
      <h3 style="margin:0 0 16px;font-size:16px;color:var(--primary);border-bottom:1px solid var(--border);padding-bottom:10px">
        ۴. شرایط احراز و مهارت‌های فنی
      </h3>

      <div class="grid-3" style="margin-bottom:16px">
        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">سابقه کار مورد نیاز <span style="color:red">*</span></label>
          <select name="experience_years" required style="width:100%">
            <option value="0" @selected(old('experience_years', $job->experience_years) == '0')>بدون نیاز به سابقه کار</option>
            <option value="1-3" @selected(old('experience_years', $job->experience_years) == '1-3')>۱ تا ۳ سال سابقه</option>
            <option value="3-6" @selected(old('experience_years', $job->experience_years) == '3-6')>۳ تا ۶ سال سابقه</option>
            <option value="6+" @selected(old('experience_years', $job->experience_years) == '6+')>بیش از ۶ سال سابقه</option>
          </select>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">وضعیت خدمت سربازی</label>
          <select name="military_service" style="width:100%">
            <option value="not_required" @selected(old('military_service', $job->military_service) == 'not_required')>مهم نیست / فرقی ندارد</option>
            <option value="exempt_or_done" @selected(old('military_service', $job->military_service) == 'exempt_or_done')>کارت پایان خدمت یا معافیت دائم الزامی است</option>
          </select>
        </div>
      </div>

      @php
        $selectedGender = old('gender', $job->gender ?: 'any');
        $genderOptions = [
          'any' => 'تفاوتی ندارد',
          'prefer_female' => 'ترجیحاً خانم',
          'prefer_male' => 'ترجیحاً آقا',
          'female' => 'فقط خانم',
          'male' => 'فقط آقا',
        ];
        $ageMode = old('benefits.age_mode', $job->benefits['age_mode'] ?? 'any');
        $ageMin = old('benefits.age_min', $job->benefits['age_min'] ?? '');
        $ageMax = old('benefits.age_max', $job->benefits['age_max'] ?? '');
      @endphp

      <style>
        .pill-radio-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .pill-radio-item { position: relative; cursor: pointer; }
        .pill-radio-item input { position: absolute; opacity: 0; pointer-events: none; }
        .pill-radio-item span {
          display: inline-flex; align-items: center; gap: 5px;
          padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600;
          border: 1px solid #cbd5e1; background: #fff; color: #475569; transition: all .15s;
        }
        .pill-radio-item input:checked + span {
          border-color: #2563eb; background: #eff6ff; color: #1d4ed8;
        }
        .pill-radio-item input:checked + span::before {
          content: "✓"; font-weight: 700; font-size: 12px;
        }
        .quick-age-btn {
          padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 600;
          border: 1px solid #e2e8f0; background: #f1f5f9; color: #475569; cursor: pointer;
          transition: all .15s;
        }
        .quick-age-btn:hover, .quick-age-btn.active {
          border-color: #2563eb; background: #eff6ff; color: #1d4ed8;
        }
      </style>

      <div style="margin-bottom:16px">
        <label style="display:block;margin-bottom:8px;font-size:13px;font-weight:600">جنسیت <span style="color:red">*</span></label>
        <div class="pill-radio-group">
          @foreach($genderOptions as $gVal => $gLabel)
            <label class="pill-radio-item">
              <input type="radio" name="gender" value="{{ $gVal }}" @checked($selectedGender === $gVal)>
              <span>{{ $gLabel }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <div style="margin-bottom:16px">
        <label style="display:block;margin-bottom:8px;font-size:13px;font-weight:600">بازه سنی <span style="color:red">*</span></label>
        <div class="pill-radio-group" style="margin-bottom:12px">
          <label class="pill-radio-item">
            <input type="radio" name="benefits[age_mode]" value="any" @checked($ageMode !== 'range') onchange="toggleAgeRangeBox()">
            <span>تفاوتی ندارد</span>
          </label>
          <label class="pill-radio-item">
            <input type="radio" name="benefits[age_mode]" value="range" @checked($ageMode === 'range') onchange="toggleAgeRangeBox()">
            <span>تعیین بازه سنی</span>
          </label>
        </div>

        <div id="age_range_box" style="{{ $ageMode === 'range' ? '' : 'display:none;' }}">
          <div class="grid-2" style="margin-bottom:10px">
            <div>
              <label style="display:block;margin-bottom:6px;font-size:12.5px;font-weight:600">حداقل سن <span style="color:red">*</span></label>
              <select name="benefits[age_min]" id="age_min_select" style="width:100%">
                <option value="">انتخاب کنید</option>
                @for($age = 18; $age <= 55; $age++)
                  <option value="{{ $age }}" @selected((string)$ageMin === (string)$age)>{{ $age }} سال</option>
                @endfor
              </select>
            </div>
            <div>
              <label style="display:block;margin-bottom:6px;font-size:12.5px;font-weight:600">حداکثر سن <span style="color:red">*</span></label>
              <select name="benefits[age_max]" id="age_max_select" style="width:100%">
                <option value="">بدون محدودیت</option>
                @for($age = 20; $age <= 65; $age++)
                  <option value="{{ $age }}" @selected((string)$ageMax === (string)$age)>{{ $age }} سال</option>
                @endfor
              </select>
            </div>
          </div>

          <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
            <span style="font-size:12.5px;color:var(--muted);margin-left:4px">انتخاب سریع:</span>
            @foreach([[20,30],[20,35],[25,35],[25,40],[30,40],[30,45]] as [$qMin, $qMax])
              <button type="button" class="quick-age-btn" onclick="setQuickAge({{ $qMin }}, {{ $qMax }}, this)">
                {{ $qMin }} تا {{ $qMax }} سال
              </button>
            @endforeach
          </div>
        </div>
      </div>

      <script>
        function toggleAgeRangeBox() {
          const isRange = document.querySelector('input[name="benefits[age_mode]"][value="range"]')?.checked;
          const box = document.getElementById('age_range_box');
          if (box) box.style.display = isRange ? 'block' : 'none';
        }
        function setQuickAge(min, max, btn) {
          const minSel = document.getElementById('age_min_select');
          const maxSel = document.getElementById('age_max_select');
          if (minSel) minSel.value = String(min);
          if (maxSel) maxSel.value = String(max);
          document.querySelectorAll('.quick-age-btn').forEach(b => b.classList.remove('active'));
          if (btn) btn.classList.add('active');
        }
      </script>

      <div style="margin-bottom:16px">
        <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">دستگاه‌ها و مهارت‌های تخصصی (با ویرگول یا کاما جدا کنید)</label>
        <input name="skills" value="{{ is_array($job->skills) ? implode('، ', $job->skills) : old('skills', $job->skills) }}" placeholder="مثال: دایکات بوبست، چاپ فلکسو، ورق‌سازی، لمینت اتوماتیک، کنترل کیفیت" style="width:100%;border:1px solid var(--border)">
      </div>

      <div style="margin-bottom:16px">
        <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">شرح شغل و وظایف <span style="color:red">*</span></label>
        <textarea name="description" rows="4" required placeholder="توضیح دهید کارجو چه مسئولیت‌ها و کارهایی را انجام خواهد داد..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px">{{ old('description', $job->description) }}</textarea>
      </div>

      <div>
        <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">شرایط احراز و ویژگی‌های فردی (اختیاری)</label>
        <textarea name="requirements" rows="3" placeholder="مدرک تحصیلی، دقت، روحیه کار تیمی، توانایی کار در شیفت..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px">{{ old('requirements', $job->requirements) }}</textarea>
      </div>
    </div>

    <!-- بخش ۵: روش ارتباط و دریافت متقاضی -->
    <div class="card" style="background:#fff;border-radius:12px;padding:22px">
      <h3 style="margin:0 0 16px;font-size:16px;color:var(--primary);border-bottom:1px solid var(--border);padding-bottom:10px">
        ۵. نحوه دریافت رزومه و ارتباط با کارجویان
      </h3>

      <div class="grid-3" style="margin-bottom:16px">
        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px;font-weight:600">روش ارتباطی اصلی</label>
          <select name="contact_type" style="width:100%">
            <option value="platform" @selected(old('contact_type', $job->contact_type) == 'platform')>دریافت رزومه در سامانه (پیش‌فرض)</option>
            <option value="direct" @selected(old('contact_type', $job->contact_type) == 'direct')>تماس تلفنی مستقیم / واتساپ (فوری)</option>
            <option value="both" @selected(old('contact_type', $job->contact_type) == 'both')>هر دو حالت (رزومه + تماس مستقیم)</option>
          </select>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px">تلفن تماس مستقیم مسئول استخدام</label>
          <input name="contact_phone" value="{{ old('contact_phone', $job->contact_phone) }}" placeholder="مثال: ۰۹۱۲۱۲۳۴۵۶۷" style="width:100%;border:1px solid var(--border)">
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px">شماره پیام‌رسان</label>
          <input name="contact_whatsapp" value="{{ old('contact_whatsapp', $job->contact_whatsapp) }}" placeholder="مثال: ۰۹۱۲۱۲۳۴۵۶۷" style="width:100%;border:1px solid var(--border)">
          <div style="display:flex;gap:14px;align-items:center;margin-top:6px;font-size:12.5px;color:var(--muted)">
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="benefits[messenger_whatsapp]" value="1" @checked(old('benefits.messenger_whatsapp', $job->benefits['messenger_whatsapp'] ?? false))>
              <span>واتساپ</span>
            </label>
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="benefits[messenger_telegram]" value="1" @checked(old('benefits.messenger_telegram', $job->benefits['messenger_telegram'] ?? false))>
              <span>تلگرام</span>
            </label>
          </div>
        </div>

        <div>
          <label style="display:block;margin-bottom:6px;font-size:13px">ایمیل دریافت رزومه (اختیاری)</label>
          <input type="email" name="contact_email" value="{{ old('contact_email', $job->contact_email) }}" placeholder="hr@company.ir" dir="ltr" style="width:100%;border:1px solid var(--border);text-align:left">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:10px">
      <button type="submit" class="btn" style="padding:12px 36px;font-size:16px;font-weight:700">
        {{ $job->exists ? 'ذخیره تغییرات آگهی' : ' انتشار آگهی استخدام' }}
      </button>
      @if(!$job->exists)
        <button type="submit" name="after_save" value="create_another" class="btn ghost" style="padding:12px 22px;font-size:14px;font-weight:700;border-color:var(--primary);color:var(--primary)">
          ذخیره و ثبت آگهی بعدی
        </button>
      @endif
      <a href="{{ request('return_to') ?: route('dashboard') . '#jobs' }}" class="btn ghost">انصراف</a>
    </div>

  </form>
</div>

<script>
const locationsTree = @json($locationsTree);
const currentCityId = '{{ old("city_id", $job->city_id) }}';
const companyDefaults = @json($companyDefaults ?? []);
const isCreateMode = {{ !$job->exists ? 'true' : 'false' }};
const isCopiedMode = {{ !empty($copiedFromTitle) ? 'true' : 'false' }};

function updateCities() {
 const provSelect = document.getElementById('job_province');
 const citySelect = document.getElementById('job_city');
 if (!provSelect || !citySelect) return;

 const provId = provSelect.value;
 citySelect.innerHTML = '<option value="">انتخاب شهر...</option>';

 if (!provId) return;

 const foundProv = locationsTree.find(p => String(p.id) === String(provId));
 if (foundProv && foundProv.cities) {
 foundProv.cities.forEach(city => {
 const opt = document.createElement('option');
 opt.value = city.id;
 opt.textContent = city.name;
 if (String(city.id) === String(currentCityId)) {
 opt.selected = true;
 }
 citySelect.appendChild(opt);
 });
 }
}

document.addEventListener('DOMContentLoaded', function() {
 const provSelect = document.getElementById('job_province');
 if (provSelect) {
 provSelect.addEventListener('change', updateCities);
 if (provSelect.value) {
 updateCities();
 }
 }

 // Toggle service routes field
 const chkService = document.getElementById('chk_service');
 const serviceRow = document.getElementById('service_routes_row');
 if (chkService && serviceRow) {
 chkService.addEventListener('change', function() {
 serviceRow.style.display = this.checked ? 'block' : 'none';
 });
 }

 // Salary formatting (thousands separator & Persian/English digits)
 function cleanToRawDigits(str) {
 if (!str) return '';
 var persian = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
 var arabic = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
 for (var i = 0; i < 10; i++) {
 str = str.split(persian[i]).join(i.toString());
 str = str.split(arabic[i]).join(i.toString());
 }
 return str.replace(/\D/g, '');
 }

 function formatCommas(str) {
 var raw = cleanToRawDigits(str);
 if (!raw) return '';
 return raw.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
 }

 function updateSalaryHelper(input, helperId) {
 var helper = document.getElementById(helperId);
 if (!helper) return;
 var raw = cleanToRawDigits(input.value);
 if (!raw || parseInt(raw, 10) === 0) {
 helper.textContent = '';
 return;
 }
 var num = parseInt(raw, 10);
 if (num >= 1000000) {
 var millions = (num / 1000000).toLocaleString('fa-IR', { maximumFractionDigits: 2 });
 helper.textContent = 'معادل ' + millions + ' میلیون تومان';
 helper.style.color = '#0284c7';
 } else if (num >= 1000) {
 var thousands = (num / 1000).toLocaleString('fa-IR', { maximumFractionDigits: 1 });
 helper.textContent = 'معادل ' + thousands + ' هزار تومان';
 helper.style.color = 'var(--muted)';
 } else {
 helper.textContent = num.toLocaleString('fa-IR') + ' تومان';
 helper.style.color = 'var(--muted)';
 }
 }

 document.querySelectorAll('.salary-number-format').forEach(function(input) {
 var helperId = input.id === 'salary_min_input' ? 'salary_min_helper' : 'salary_max_helper';
 if (input.value) {
 input.value = formatCommas(input.value);
 updateSalaryHelper(input, helperId);
 }
 input.addEventListener('input', function() {
 this.value = formatCommas(this.value);
 updateSalaryHelper(this, helperId);
 });
 });

 function applyCompanyDefaults(companyId) {
  const def = companyDefaults[companyId];
  if (!def) return;
  const provSelect = document.getElementById('job_province');
  const citySelect = document.getElementById('job_city');
  const addrInput = document.querySelector('input[name="address"]');
  const phoneInput = document.querySelector('input[name="contact_phone"]');
  const emailInput = document.querySelector('input[name="contact_email"]');

  if (provSelect && !provSelect.value && def.province_id) {
   provSelect.value = String(def.province_id);
   updateCities();
   if (citySelect && def.city_id) {
    citySelect.value = String(def.city_id);
   }
  }
  if (addrInput && !addrInput.value && def.address) addrInput.value = def.address;
  if (phoneInput && !phoneInput.value && def.contact_phone) phoneInput.value = def.contact_phone;
  if (emailInput && !emailInput.value && def.contact_email) emailInput.value = def.contact_email;
 }

 const companySelect = document.querySelector('select[name="company_id"]');
 if (companySelect && isCreateMode) {
  companySelect.addEventListener('change', function() {
   applyCompanyDefaults(this.value);
  });
  if (!isCopiedMode && companySelect.value) {
   applyCompanyDefaults(companySelect.value);
  }
 }
});
</script>
@endsection
