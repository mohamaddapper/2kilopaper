@extends('admin.layout')

@section('title', 'پیام‌های تماس با ما')

@section('content')
<div class="admin-header">
  <div>
    <h1>{!! svg_icon('mail', 22) !!} پیام‌های تماس با ما</h1>
    <p>مشاهده و مدیریت پیام‌های ارسال‌شده از فرم صفحه تماس با ما</p>
  </div>
</div>

<div class="card" style="overflow:visible;border-radius:12px">
  <table class="admin-table">
    <thead>
      <tr>
        <th>فرستنده</th>
        <th>تماس و ایمیل</th>
        <th>موضوع</th>
        <th>متن پیام</th>
        <th style="text-align:center">تاریخ</th>
        <th style="text-align:center">وضعیت</th>
        <th style="text-align:left">عملیات</th>
      </tr>
    </thead>
    <tbody>
      @forelse($messages as $m)
        <tr style="{{ !$m->is_read ? 'background:#f8fafc' : '' }}">
          <td><b>{{ $m->name }}</b></td>
          <td>
            <div style="direction:ltr;text-align:right;font-weight:600">{{ $m->phone }}</div>
            @if($m->email)
              <div style="font-size:12px;color:var(--muted);direction:ltr;text-align:right">{{ $m->email }}</div>
            @endif
          </td>
          <td>{{ $m->subject ?: '—' }}</td>
          <td style="max-width:340px;line-height:1.7;font-size:13px">{{ $m->message }}</td>
          <td style="text-align:center;font-size:12px;color:var(--muted);white-space:nowrap">
            {{ $m->created_at->diffForHumans() }}
          </td>
          <td style="text-align:center">
            <form method="post" action="{{ route('admin.contact-messages.toggle', $m) }}" style="display:inline">
              @csrf
              <button type="submit" class="badge" style="border:none;cursor:pointer;font-family:inherit;background:{{ $m->is_read ? '#dcfce7' : '#fef3c7' }};color:{{ $m->is_read ? '#166534' : '#92400e' }}">
                {{ $m->is_read ? 'خوانده‌شده' : 'جدید' }}
              </button>
            </form>
          </td>
          <td style="text-align:left">
            <form method="post" action="{{ route('admin.contact-messages.destroy', $m) }}" onsubmit="return confirm('این پیام حذف شود؟')" style="display:inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn small" style="background:#ef4444;color:#fff;font-family:inherit">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:36px;color:var(--muted)">هنوز پیامی از فرم تماس با ما ثبت نشده است.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($messages->hasPages())
  <div style="margin-top:16px">{{ $messages->links() }}</div>
@endif
@endsection
