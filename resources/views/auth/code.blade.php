@extends('layouts.app', ['title' => 'کد تأیید'])
@section('content')
<div class="center-box">
  <p>کد ۵ رقمی به <b>{{ $phone }}</b> ارسال شد (اعتبار ۲ دقیقه).</p>
  <form method="post" action="{{ route('login.verify') }}" id="otp-verify-form">@csrf
    <div class="field"><label>کد تأیید</label><input id="otp-code-input" name="code" inputmode="numeric" maxlength="5" required autofocus autocomplete="one-time-code"></div>
    @error('code')<p style="color:#c0392b">{{ $message }}</p>@enderror
    @if(!empty($needsName))
      <div class="field" style="margin-top:10px">
        <label>نام و نام خانوادگی <span style="color:red">*</span></label>
        <input name="name" value="{{ old('name') }}" required placeholder="مثال: علی محمدی">
      </div>
      <div class="field">
        <label>نام شرکت <span style="color:var(--muted);font-weight:400">(اختیاری)</span></label>
        <input name="company_name" value="{{ old('company_name') }}" placeholder="مثال: کارتن‌سازی ...">
      </div>
      @error('name')<p style="color:#c0392b">{{ $message }}</p>@enderror
    @endif
    <button class="btn" style="width:100%">ورود</button>
  </form>
  <p class="note"><a href="{{ route('login') }}">تغییر شماره / ارسال مجدد</a></p>
</div>
<script>
(function() {
  const input = document.getElementById('otp-code-input');
  const form = document.getElementById('otp-verify-form');
  const needsName = {{ !empty($needsName) ? 'true' : 'false' }};
  if (!input || !form) return;

  const toEnDigits = s => String(s || '').replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));

  input.addEventListener('input', function() {
    const clean = toEnDigits(this.value).replace(/\D/g, '').slice(0, 5);
    if (this.value !== clean) this.value = clean;
    if (clean.length === 5 && !needsName) {
      form.submit();
    }
  });

  if ('OTPCredential' in window) {
    const ac = new AbortController();
    form.addEventListener('submit', () => ac.abort());
    navigator.credentials.get({ otp: { transport: ['sms'] }, signal: ac.signal })
      .then(otp => {
        if (otp && otp.code) {
          input.value = toEnDigits(otp.code).replace(/\D/g, '').slice(0, 5);
          if (input.value.length === 5 && !needsName) form.submit();
        }
      })
      .catch(() => {});
  }
})();
</script>
@endsection
