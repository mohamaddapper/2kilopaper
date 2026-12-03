@extends('admin.layout')

@section('title', 'ارسال پیام به کاربران')

@section('content')
<div class="admin-header">
  <div>
    <h1>{!! svg_icon('mail', 22) !!} ارسال پیام به کاربران</h1>
    <p>ارسال اطلاعیه عمومی برای همه کاربران یا پیام مستقیم به یک کاربر خاص در میز کار</p>
  </div>
</div>

<div class="card" style="padding:20px;margin-bottom:24px;border-radius:12px">
  <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700">+ ارسال پیام جدید</h3>
  <form method="post" action="{{ route('admin.user-messages.store') }}">
    @csrf
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:14px">
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">گیرنده</label>
        <select name="user_id" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
          <option value="">همه کاربران (اطلاعیه عمومی)</option>
          @foreach($users as $u)
            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->phone }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">عنوان (اختیاری)</label>
        <input type="text" name="title" placeholder="مثال: اطلاعیه مهم" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">نوع پیام</label>
        <select name="type" required style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
          <option value="info">اطلاعیه (آبی)</option>
          <option value="success">موفقیت / تبریک (سبز)</option>
          <option value="warning">هشدار (زرد)</option>
          <option value="danger">مهم / اخطار (قرمز)</option>
        </select>
      </div>
    </div>
    <div style="margin-bottom:14px">
      <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">متن پیام <span style="color:red">*</span></label>
      <textarea name="message" rows="3" required placeholder="متن پیام خود را بنویسید..." style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box"></textarea>
    </div>
    <div style="display:flex;justify-content:flex-end">
      <button type="submit" class="btn" style="background:var(--admin-primary);padding:9px 24px;font-family:inherit">ارسال پیام</button>
    </div>
  </form>
</div>

<div class="card" style="overflow:visible;border-radius:12px">
  <table class="admin-table">
    <thead>
      <tr>
        <th>گیرنده</th>
        <th>عنوان</th>
        <th>متن پیام</th>
        <th style="text-align:center">تاریخ</th>
        <th style="text-align:left">عملیات</th>
      </tr>
    </thead>
    <tbody>
      @forelse($messages as $m)
        <tr>
          <td>{{ $m->user ? "{$m->user->name} ({$m->user->phone})" : 'همه کاربران' }}</td>
          <td><b>{{ $m->title ?: '—' }}</b></td>
          <td style="max-width:420px;line-height:1.7;font-size:13px">{{ $m->message }}</td>
          <td style="text-align:center;font-size:12px;color:var(--muted);white-space:nowrap">{{ $m->created_at->diffForHumans() }}</td>
          <td style="text-align:left">
            <form method="post" action="{{ route('admin.user-messages.destroy', $m) }}" onsubmit="return confirm('این پیام حذف شود؟')" style="display:inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn small" style="background:#ef4444;color:#fff;font-family:inherit">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center;padding:36px;color:var(--muted)">هنوز پیامی برای کاربران ارسال نشده است.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
