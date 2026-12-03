@extends('admin.layout')

@section('title', 'تنظیمات سایت')

@section('content')
<div class="admin-header">
  <div>
    <h1>{!! svg_icon('settings', 22) !!} تنظیمات سایت</h1>
    <p>مدیریت تعرفه اشتراک‌ها، پکیج‌های ویژه، درگاه پرداخت آنلاین و اطلاعات پایه سایت</p>
  </div>
</div>

<form method="post" action="{{ route('admin.settings.update') }}">
  @csrf
  @method('PUT')

  <!-- تعرفه اشتراک‌ها و پکیج‌های ویژه -->
  <div class="card" style="padding:20px;margin-bottom:20px;border-radius:12px">
    <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700">تعرفه اشتراک‌ها و پکیج‌های ویژه (به تومان)</h3>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
      @foreach($plans as $key => $plan)
        <div>
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">{{ $plan['label'] }}</label>
          <input type="text" inputmode="numeric" class="price-format-input" name="price_{{ $key }}" value="{{ number_format($plan['amount']) }}" required style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;direction:ltr;text-align:left;box-sizing:border-box">
        </div>
      @endforeach
    </div>
  </div>

  <!-- تنظیمات درگاه پرداخت آنلاین -->
  <div class="card" style="padding:20px;margin-bottom:20px;border-radius:12px">
    <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700">تنظیمات درگاه پرداخت آنلاین</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;align-items:center">
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">کد پذیرنده (Merchant ID)</label>
        <input type="text" name="payment_merchant_id" value="{{ $paymentMerchantId }}" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;direction:ltr;text-align:left;box-sizing:border-box">
      </div>
      <div style="padding-top:20px">
        <label style="display:inline-flex;align-items:center;gap:8px;font-size:13.5px;cursor:pointer">
          <input type="checkbox" name="payment_sandbox" value="1" @checked($paymentSandbox)>
          <span>فعال‌بودن حالت آزمایشی (Sandbox)</span>
        </label>
      </div>
    </div>
  </div>

  <!-- تنظیمات عمومی و پشتیبانی -->
  <div class="card" style="padding:20px;margin-bottom:20px;border-radius:12px">
    <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700">اطلاعات پشتیبانی</h3>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">شماره تماس پشتیبانی</label>
        <input type="text" name="support_phone" value="{{ $supportPhone }}" placeholder="021-..." style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;direction:ltr;text-align:left;box-sizing:border-box">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">ایمیل پشتیبانی</label>
        <input type="email" name="support_email" value="{{ $supportEmail }}" placeholder="info@..." style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;direction:ltr;text-align:left;box-sizing:border-box">
      </div>
    </div>
  </div>

  <div style="display:flex;justify-content:flex-end">
    <button type="submit" class="btn" style="background:var(--admin-primary);padding:10px 28px;font-family:inherit;font-weight:700">ذخیره تنظیمات</button>
  </div>
</form>
<script>
document.querySelectorAll('.price-format-input').forEach(function (el) {
  el.addEventListener('input', function () {
    const raw = el.value.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[^0-9]/g, '');
    el.value = raw ? Number(raw).toLocaleString('en-US') : '';
  });
});
</script>
@endsection
