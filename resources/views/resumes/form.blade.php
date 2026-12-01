@extends('layouts.app', ['title' => $resume->exists ? 'ویرایش رزومه کارجو' : 'ثبت رزومه کارجو در بانک متخصصین'])

@section('content')
@php
  $faDigits = fn($v) => strtr((string)$v, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
  $selectedGender = old('gender', $resume->gender ?: 'male');
  $selectedWorkType = old('work_type', $resume->work_type ?: 'full_time');
  $selectedAttendance = old('attendance_type', $resume->attendance_type ?: 'حضوری');
  $selectedMilitary = old('military_status', $resume->military_status ?: 'پایان خدمت');
  $selectedEdu = old('education_level', $resume->education_level ?: '');
  $noJobRecord = old('no_job_record', $resume->no_job_record);
  $careerHistory = old('career_history', $resume->career_history ?? []);
  if (!is_array($careerHistory) || empty($careerHistory)) {
      $careerHistory = [['job_title' => '', 'company' => '', 'start_year' => '', 'end_year' => '', 'still_working' => false]];
  }
  $selectedMachines = (array) old('machines', $resume->machines ?? []);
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
  .career-item {
    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; margin-bottom: 12px; position: relative;
  }
</style>

<div class="page-wrapper" style="margin:28px 0 56px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
    <div>
      <h1 style="margin:0 0 6px;font-size:22px;color:var(--text)">
        {{ $resume->exists ? 'ویرایش رزومه کارجو' : 'ثبت رایگان رزومه در بانک کارجویان صنعت' }}
      </h1>
      <p style="margin:0;font-size:13.5px;color:var(--muted)">
        اطلاعات شما در بانک کارجویان کارخانجات کاغذ، کارتن، چاپ و بسته‌بندی ثبت می‌شود تا مدیران و کارفرمایان با شما تماس بگیرند.
      </p>
    </div>
    <a href="{{ request('return_to') ?: route('dashboard') }}" class="btn ghost small">{{ request('return_to') ? 'بازگشت به رزومه' : 'بازگشت به میز کار' }}</a>
  </div>

  @if($errors->any())
    <div class="notice bad" style="margin-bottom:18px">
      @foreach($errors->all() as $err)
        <div>• {{ $err }}</div>
      @endforeach
    </div>
  @endif

  <form method="POST" action="{{ $resume->exists ? route('resumes.update', $resume) : route('resumes.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="return_to" value="{{ old('return_to', request('return_to')) }}">
    @if($resume->exists)
      @method('PUT')
    @endif

    <!-- ۱. مشخصات فردی و تماس -->
    <div class="form-card">
      <h3><span>۱. مشخصات فردی و اطلاعات تماس</span></h3>

      <div class="form-row">
        <div class="field">
          <label>نام و نام خانوادگی <span style="color:red">*</span></label>
          <input name="full_name" value="{{ old('full_name', $resume->full_name) }}" required placeholder="مثال: علی محمدی">
        </div>
        <div class="field">
          <label>سال تولد</label>
          <select name="birth_year">
            <option value="">انتخاب سال تولد...</option>
            @for($y = 1387; $y >= 1330; $y--)
              <option value="{{ $y }}" @selected((string)old('birth_year', $resume->birth_year) === (string)$y)>{{ $faDigits($y) }}</option>
            @endfor
          </select>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>جنسیت</label>
          <div class="pill-radio-group">
            <label class="pill-radio-item">
              <input type="radio" name="gender" value="male" @checked($selectedGender === 'male') onchange="toggleMilitaryField()">
              <span>آقا</span>
            </label>
            <label class="pill-radio-item">
              <input type="radio" name="gender" value="female" @checked($selectedGender === 'female') onchange="toggleMilitaryField()">
              <span>خانم</span>
            </label>
          </div>
        </div>
        <div class="field">
          <label>وضعیت تأهل</label>
          <div class="pill-radio-group">
            <label class="pill-radio-item">
              <input type="radio" name="marital_status" value="مجرد" @checked(old('marital_status', $resume->marital_status) === 'مجرد')>
              <span>مجرد</span>
            </label>
            <label class="pill-radio-item">
              <input type="radio" name="marital_status" value="متأهل" @checked(old('marital_status', $resume->marital_status) === 'متأهل')>
              <span>متأهل</span>
            </label>
          </div>
        </div>
        <div class="field" id="military_status_field" style="{{ $selectedGender === 'female' ? 'display:none;' : '' }}">
          <label>وضعیت نظام وظیفه</label>
          <select name="military_status">
            @foreach(['پایان خدمت', 'معاف', 'مشمول'] as $ms)
              <option value="{{ $ms }}" @selected($selectedMilitary === $ms)>{{ $ms }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>شماره تماس <span style="color:red">*</span></label>
          <input name="phone" value="{{ old('phone', $resume->phone) }}" required dir="ltr" style="text-align:left" placeholder="09121234567">
          <div style="display:flex;gap:14px;align-items:center;margin-top:6px;font-size:12.5px;color:var(--muted)">
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="phone_messengers[]" value="whatsapp" @checked(in_array('whatsapp', (array)old('phone_messengers', $resume->messengers['phone'] ?? [])))>
              <span>واتساپ</span>
            </label>
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="phone_messengers[]" value="telegram" @checked(in_array('telegram', (array)old('phone_messengers', $resume->messengers['phone'] ?? [])))>
              <span>تلگرام</span>
            </label>
          </div>
          <div class="note">شماره شما برای عموم مخفی است و فقط به کارفرمایان معتبر نمایش داده می‌شود.</div>
        </div>
        <div class="field">
          <label>شماره پیام‌رسان</label>
          <input name="whatsapp" value="{{ old('whatsapp', $resume->whatsapp) }}" dir="ltr" style="text-align:left" placeholder="09121234567">
          <div style="display:flex;gap:14px;align-items:center;margin-top:6px;font-size:12.5px;color:var(--muted)">
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="whatsapp_messengers[]" value="whatsapp" @checked(in_array('whatsapp', (array)old('whatsapp_messengers', $resume->messengers['whatsapp'] ?? [])))>
              <span>واتساپ</span>
            </label>
            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer">
              <input type="checkbox" name="whatsapp_messengers[]" value="telegram" @checked(in_array('telegram', (array)old('whatsapp_messengers', $resume->messengers['whatsapp'] ?? [])))>
              <span>تلگرام</span>
            </label>
          </div>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>ایمیل (اختیاری)</label>
          <input type="email" name="email" value="{{ old('email', $resume->email) }}" dir="ltr" style="text-align:left" placeholder="name@example.com">
        </div>
        <div class="field">
          <label>تصویر پرسنلی (اختیاری)</label>
          <div style="display:flex;align-items:center;gap:12px">
            @if($resume->photo)
              <img id="photoPreview" src="{{ asset($resume->photo) }}" alt="تصویر کارجو" style="width:52px;height:52px;border-radius:8px;object-fit:cover;border:1px solid #cbd5e1">
            @else
              <img id="photoPreview" src="" alt="" style="display:none;width:52px;height:52px;border-radius:8px;object-fit:cover;border:1px solid #cbd5e1">
            @endif
            <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)">
          </div>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>استان محل سکونت <span style="color:red">*</span></label>
          <select name="province_id" id="resume_province" required onchange="updateResumeCities()">
            <option value="">انتخاب استان...</option>
            @foreach($provinces as $prov)
              <option value="{{ $prov->id }}" @selected(old('province_id', $resume->province_id) == $prov->id)>{{ $prov->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>شهر</label>
          <select name="city_id" id="resume_city">
            <option value="">ابتدا استان را انتخاب کنید...</option>
          </select>
        </div>
      </div>

      <div class="field" style="margin-top:10px">
        <label>آدرس یا محدوده سکونت (اختیاری)</label>
        <input name="address" value="{{ old('address', $resume->address) }}" placeholder="مثال: تهران، شهرک صنعتی چهاردانگه">
      </div>
    </div>

    <!-- ۲. سوابق تحصیلی -->
    <div class="form-card">
      <h3><span>۲. سوابق تحصیلی</span></h3>
      <div class="form-row">
        <div class="field">
          <label>آخرین مدرک تحصیلی</label>
          <select name="education_level">
            <option value="">انتخاب کنید...</option>
            @foreach(['زیر دیپلم', 'دیپلم', 'کاردانی', 'کارشناسی', 'کارشناسی ارشد', 'دکترا'] as $edu)
              <option value="{{ $edu }}" @selected($selectedEdu === $edu)>{{ $edu }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>رشته تحصیلی</label>
          <input name="field_of_study" value="{{ old('field_of_study', $resume->field_of_study) }}" placeholder="مثال: مهندسی صنایع / چاپ و بسته‌بندی / حسابداری">
        </div>
      </div>
    </div>

    <!-- ۳. سوابق شغلی -->
    <div class="form-card">
      <h3><span>۳. سوابق شغلی</span></h3>

      <div style="margin-bottom:14px">
        <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;font-size:13.5px">
          <input type="checkbox" name="no_job_record" id="no_job_record_chk" value="1" @checked($noJobRecord) onchange="toggleCareerSection()">
          <span>سابقه شغلی ندارم</span>
        </label>
      </div>

      <div id="career_history_section" style="{{ $noJobRecord ? 'display:none;' : '' }}">
        <div id="career_list">
          @foreach($careerHistory as $idx => $hist)
            <div class="career-item">
              <div class="form-row">
                <div class="field">
                  <label>عنوان شغلی قبلی</label>
                  <input name="career_history[{{ $idx }}][job_title]" value="{{ $hist['job_title'] ?? '' }}" placeholder="مثال: اپراتور دایکات بوبست">
                </div>
                <div class="field">
                  <label>نام شرکت یا کارخانه</label>
                  <input name="career_history[{{ $idx }}][company]" value="{{ $hist['company'] ?? '' }}" placeholder="مثال: کارتن‌سازی نمونه">
                </div>
              </div>
              <div class="form-row" style="margin-top:8px;align-items:center">
                <div class="field">
                  <label>سال شروع</label>
                  <input name="career_history[{{ $idx }}][start_year]" value="{{ $hist['start_year'] ?? '' }}" placeholder="مثال: ۱۳۹۸">
                </div>
                <div class="field">
                  <label>سال پایان</label>
                  <input name="career_history[{{ $idx }}][end_year]" value="{{ $hist['end_year'] ?? '' }}" placeholder="مثال: ۱۴۰۲">
                </div>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer">
                  <input type="checkbox" name="career_history[{{ $idx }}][still_working]" value="1" @checked(!empty($hist['still_working']))>
                  <span>هنوز در این شرکت مشغول به کار هستم</span>
                </label>
                <button type="button" class="btn ghost small" style="color:#dc2626;border-color:#fecaca;font-size:12px" onclick="this.closest('.career-item').remove()">حذف</button>
              </div>
            </div>
          @endforeach
        </div>
        <button type="button" class="btn ghost small" onclick="addCareerItem()">+ افزودن سابقه شغلی دیگر</button>
      </div>
    </div>

    <!-- ۴. شرایط همکاری و مهارت‌ها -->
    <div class="form-card">
      <h3><span>۴. شرایط همکاری و مهارت‌ها</span></h3>

      <div class="form-row">
        <div class="field">
          <label>عنوان شغلی / تخصص اصلی <span style="color:red">*</span></label>
          <input name="job_title" value="{{ old('job_title', $resume->job_title) }}" required placeholder="مثال: اپراتور خط ورق‌سازی ۵ لایه / کارشناس فروش کارتن">
        </div>
        <div class="field">
          <label>دسته‌بندی تخصصی</label>
          <select name="specialty">
            <option value="">انتخاب کنید...</option>
            @foreach(\App\Models\Resume::SPECIALTIES as $sp)
              <option value="{{ $sp }}" @selected(old('specialty', $resume->specialty) == $sp)>{{ $sp }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>نوع همکاری <span style="color:red">*</span></label>
          <div class="pill-radio-group">
            @foreach(\App\Models\Resume::WORK_TYPES as $wtKey => $wtLabel)
              <label class="pill-radio-item">
                <input type="radio" name="work_type" value="{{ $wtKey }}" @checked($selectedWorkType === $wtKey)>
                <span>{{ $wtLabel }}</span>
              </label>
            @endforeach
          </div>
        </div>
        <div class="field">
          <label>شرایط حضور</label>
          <div class="pill-radio-group">
            @foreach(['حضوری', 'غیرحضوری', 'منعطف'] as $att)
              <label class="pill-radio-item">
                <input type="radio" name="attendance_type" value="{{ $att }}" @checked($selectedAttendance === $att)>
                <span>{{ $att }}</span>
              </label>
            @endforeach
          </div>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div class="field">
          <label>سابقه کار (به سال)</label>
          <input type="text" inputmode="numeric" name="experience_years" value="{{ old('experience_years', $resume->experience_years ?? 0) }}" placeholder="مثال: ۵">
        </div>
        <div class="field">
          <label>حداقل حقوق درخواستی (تومان)</label>
          <input name="expected_salary" class="price-format" value="{{ old('expected_salary', $resume->expected_salary) }}" placeholder="مثال: 20,000,000 یا توافقی">
        </div>
      </div>

      <div class="field" style="margin-top:14px">
        <label>شرایط و اولویت‌های مورد نیاز</label>
        @php
          $prefOptions = [
            'بیمه تأمین اجتماعی (الزامی)',
            'بیمه تکمیلی',
            'نیاز به سرویس ایاب‌وذهاب',
            'ناهار / وعده غذایی',
            'آمادگی کار در شیفت شب',
            'آمادگی اضافه‌کاری',
          ];
          $selectedPrefs = (array) old('preferences', $resume->preferences ?? []);
        @endphp
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:8px;margin-top:6px">
          @foreach($prefOptions as $pref)
            <label style="display:flex;align-items:center;gap:7px;font-size:13px;cursor:pointer;background:#f8fafc;padding:7px 10px;border-radius:8px;border:1px solid #e2e8f0">
              <input type="checkbox" name="preferences[]" value="{{ $pref }}" @checked(in_array($pref, $selectedPrefs))>
              <span>{{ $pref }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <div class="field" style="margin-top:14px">
        <label>زبان‌های خارجی</label>
        @php
          $langList = old('languages', $resume->languages ?? []);
          if (!is_array($langList) || empty($langList)) {
              $langList = [['name' => '', 'level' => 'متوسط']];
          }
        @endphp
        <div id="languages_list" style="display:flex;flex-direction:column;gap:8px;margin-top:6px">
          @foreach($langList as $lIdx => $lang)
            <div class="lang-item" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
              <select name="languages[{{ $lIdx }}][name]" style="flex:1;min-width:160px">
                <option value="">انتخاب زبان...</option>
                @foreach(['انگلیسی', 'ترکی استانبولی', 'عربی', 'چینی', 'آلمانی', 'روسی', 'سایر'] as $ln)
                  <option value="{{ $ln }}" @selected(($lang['name'] ?? '') === $ln)>{{ $ln }}</option>
                @endforeach
              </select>
              <select name="languages[{{ $lIdx }}][level]" style="flex:1;min-width:160px">
                @foreach(['مبتدی / آشنا', 'متوسط', 'مسلط / پیشرفته', 'زبان مادری'] as $lv)
                  <option value="{{ $lv }}" @selected(($lang['level'] ?? 'متوسط') === $lv)>{{ $lv }}</option>
                @endforeach
              </select>
              <button type="button" class="btn ghost small" style="color:#dc2626;border-color:#fecaca;font-size:12px" onclick="this.closest('.lang-item').remove()">حذف</button>
            </div>
          @endforeach
        </div>
        <button type="button" class="btn ghost small" style="margin-top:8px" onclick="addLanguageItem()">+ افزودن زبان</button>
      </div>

      <div class="field" style="margin-top:14px">
        <label>توضیحات تکمیلی و شرح مهارت‌ها</label>
        <textarea name="bio" rows="4" placeholder="درباره توانایی‌ها، دستگاه‌هایی که با آن‌ها کار کرده‌اید و سوابق خود بنویسید...">{{ old('bio', $resume->bio) }}</textarea>
      </div>

      <div class="field" style="margin-top:12px">
        <label>آپلود فایل رزومه (PDF - حداکثر ۵ مگابایت)</label>
        @if($resume->resume_file)
          <div style="margin-bottom:6px;font-size:12.5px">
            فایل فعلی: <a href="{{ asset($resume->resume_file) }}" target="_blank" style="color:var(--primary)">مشاهده رزومه فعلی</a>
          </div>
        @endif
        <input type="file" name="resume_file" accept="application/pdf">
      </div>
    </div>

    <div style="display:flex;gap:12px;align-items:center;margin-top:16px">
      <button type="submit" class="btn" style="padding:12px 36px;font-size:15px;font-weight:700">
        {{ $resume->exists ? 'ذخیره تغییرات رزومه' : 'ثبت و انتشار رزومه' }}
      </button>
      <a href="{{ request('return_to') ?: route('dashboard') }}" class="btn ghost">انصراف</a>
    </div>
  </form>
</div>

@php
  $resumeLocationsData = $locationsTree ?? $provinces->map(fn($p) => [
    'id' => $p->id,
    'name' => $p->name,
    'cities' => $p->cities->map(fn($c) => ['id' => $c->id, 'name' => $c->name]),
  ]);
@endphp
<script>
const resumeLocations = @json($resumeLocationsData);
const currentResumeCityId = '{{ old("city_id", $resume->city_id) }}';
let careerIndex = {{ count($careerHistory) }};

function updateResumeCities() {
  const prov = document.getElementById('resume_province');
  const city = document.getElementById('resume_city');
  if (!prov || !city) return;
  const p = resumeLocations.find(x => String(x.id) === String(prov.value));
  city.innerHTML = '<option value="">انتخاب شهر...</option>';
  if (p && p.cities) {
    p.cities.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = c.name;
      if (String(c.id) === String(currentResumeCityId)) opt.selected = true;
      city.appendChild(opt);
    });
  }
}

function toggleCareerSection() {
  const chk = document.getElementById('no_job_record_chk');
  const sec = document.getElementById('career_history_section');
  if (chk && sec) sec.style.display = chk.checked ? 'none' : 'block';
}

function addCareerItem() {
  const list = document.getElementById('career_list');
  const idx = careerIndex++;
  const div = document.createElement('div');
  div.className = 'career-item';
  div.innerHTML = `
    <div class="form-row">
      <div class="field">
        <label>عنوان شغلی قبلی</label>
        <input name="career_history[${idx}][job_title]" placeholder="مثال: اپراتور دایکات بوبست">
      </div>
      <div class="field">
        <label>نام شرکت یا کارخانه</label>
        <input name="career_history[${idx}][company]" placeholder="مثال: کارتن‌سازی نمونه">
      </div>
    </div>
    <div class="form-row" style="margin-top:8px;align-items:center">
      <div class="field">
        <label>سال شروع</label>
        <input name="career_history[${idx}][start_year]" placeholder="مثال: ۱۳۹۸">
      </div>
      <div class="field">
        <label>سال پایان</label>
        <input name="career_history[${idx}][end_year]" placeholder="مثال: ۱۴۰۲">
      </div>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
      <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer">
        <input type="checkbox" name="career_history[${idx}][still_working]" value="1">
        <span>هنوز در این شرکت مشغول به کار هستم</span>
      </label>
      <button type="button" class="btn ghost small" style="color:#dc2626;border-color:#fecaca;font-size:12px" onclick="this.closest('.career-item').remove()">حذف</button>
    </div>
  `;
  list.appendChild(div);
}

function previewPhoto(input) {
  const img = document.getElementById('photoPreview');
  if (!img || !input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
  reader.readAsDataURL(input.files[0]);
}

function toggleMilitaryField() {
  const isFemale = document.querySelector('input[name="gender"][value="female"]')?.checked;
  const milField = document.getElementById('military_status_field');
  if (milField) milField.style.display = isFemale ? 'none' : '';
}

let langIndex = {{ count($langList ?? []) }};
function addLanguageItem() {
  const list = document.getElementById('languages_list');
  const idx = langIndex++;
  const div = document.createElement('div');
  div.className = 'lang-item';
  div.style.cssText = 'display:flex;gap:8px;align-items:center;flex-wrap:wrap';
  div.innerHTML = `
    <select name="languages[${idx}][name]" style="flex:1;min-width:160px">
      <option value="">انتخاب زبان...</option>
      <option value="انگلیسی">انگلیسی</option>
      <option value="ترکی استانبولی">ترکی استانبولی</option>
      <option value="عربی">عربی</option>
      <option value="چینی">چینی</option>
      <option value="آلمانی">آلمانی</option>
      <option value="روسی">روسی</option>
      <option value="سایر">سایر</option>
    </select>
    <select name="languages[${idx}][level]" style="flex:1;min-width:160px">
      <option value="مبتدی / آشنا">مبتدی / آشنا</option>
      <option value="متوسط" selected>متوسط</option>
      <option value="مسلط / پیشرفته">مسلط / پیشرفته</option>
      <option value="زبان مادری">زبان مادری</option>
    </select>
    <button type="button" class="btn ghost small" style="color:#dc2626;border-color:#fecaca;font-size:12px" onclick="this.closest('.lang-item').remove()">حذف</button>
  `;
  list.appendChild(div);
}

document.addEventListener('DOMContentLoaded', function() {
  updateResumeCities();
  toggleMilitaryField();
});
</script>
@endsection
