@extends('admin.layout')

@section('title', 'تراکنش‌ها و پرداخت‌ها')

@section('content')
<div class="admin-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div>
    <h1>{!! svg_icon('credit-card', 22) !!} تراکنش‌ها و پرداخت‌ها</h1>
    <p>گزارش کامل پرداخت‌های آنلاین کاربران برای اشتراک‌ها و پکیج‌های ویژه</p>
  </div>
  <div class="card" style="padding:10px 18px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0">
    <span style="font-size:12px;color:#15803d;display:block">جمع پرداخت‌های موفق</span>
    <b style="font-size:18px;color:#166534">{{ number_format($totalPaid) }} تومان</b>
  </div>
</div>

<div class="card" style="overflow:visible;border-radius:12px">
  <table class="admin-table">
    <thead>
      <tr>
        <th>کاربر</th>
        <th>شرکت</th>
        <th>پلن</th>
        <th>مبلغ</th>
        <th>کد پیگیری</th>
        <th style="text-align:center">وضعیت</th>
        <th style="text-align:left">تاریخ</th>
      </tr>
    </thead>
    <tbody>
      @forelse($payments as $p)
        <tr>
          <td>
            <b>{{ $p->user?->name ?? '—' }}</b>
            <div style="font-size:12px;color:var(--muted)">{{ $p->user?->phone ?? '' }}</div>
          </td>
          <td>{{ $p->company?->name ?? '—' }}</td>
          <td>{{ \App\Models\Payment::PLANS[$p->plan_key]['label'] ?? $p->plan_key }}</td>
          <td style="font-weight:700">{{ number_format($p->amount) }} تومان</td>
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
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:36px;color:var(--muted)">هنوز تراکنشی ثبت نشده است.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($payments->hasPages())
  <div style="margin-top:16px">{{ $payments->links() }}</div>
@endif
@endsection
