@extends('admin.layout')

@section('title', 'مدیریت بنرهای تبلیغاتی')

@section('content')
<div class="admin-header">
  <div>
    <h1>{!! svg_icon('image', 22) !!} مدیریت بنرهای تبلیغاتی</h1>
    <p>ثبت، مدیریت و اتصال بنرهای تبلیغاتی به شرکت‌ها و مشاهده آمار نمایش و کلیک</p>
  </div>
</div>

<!-- فرم ثبت بنر جدید -->
<div class="card" style="padding:20px;margin-bottom:24px;border-radius:12px">
  <h3 style="margin:0 0 14px;font-size:15.5px;font-weight:700">+ افزودن بنر جدید</h3>
  <form method="post" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;align-items:end">
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">عنوان بنر <span style="color:red">*</span></label>
        <input type="text" name="title" required placeholder="مثال: بنر صفحه اصلی شرکت حریر پیران" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">جایگاه نمایش <span style="color:red">*</span></label>
        <select name="position" required style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
          @foreach(\App\Models\Banner::POSITIONS as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">اتصال به شرکت (اختیاری)</label>
        <select name="company_id" id="add_company_id" onchange="syncCompanyUrl(this, 'add_target_url')" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
          <option value="" data-url="">— بدون اتصال به شرکت —</option>
          @foreach($companies as $c)
            <option value="{{ $c->id }}" data-url="{{ route('company.short', $c) }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">لینک مقصد</label>
        <input type="url" name="target_url" id="add_target_url" placeholder="https://..." style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box;direction:ltr;text-align:left">
      </div>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">تصویر بنر <span style="color:red">*</span></label>
        <input type="file" name="image" accept="image/*" required style="width:100%;height:42px;padding:7px 10px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
      </div>
      <div id="createMobileImageWrap">
        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">تصویر بنر موبایل <span style="font-weight:500;color:var(--muted)">(اختیاری - ۱۰۸۰×۱۰۸۰ ویژه اسلایدر اصلی)</span></label>
        <input type="file" name="mobile_image" accept="image/*" style="width:100%;height:42px;padding:7px 10px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
      </div>
      <script>
        (function(){
          const sel = document.querySelector('form select[name="position"]');
          const wrap = document.getElementById('createMobileImageWrap');
          if (!sel || !wrap) return;
          function sync() { wrap.style.display = sel.value === 'home_slider' ? '' : 'none'; }
          sel.addEventListener('change', sync);
          sync();
        })();
      </script>
      <div>
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px">ترتیب نمایش</label>
        <input type="number" name="sort_order" value="0" min="0" style="width:100%;height:42px;padding:0 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit;box-sizing:border-box">
      </div>
    </div>
    <div style="margin-top:16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
      <label style="display:inline-flex;align-items:center;gap:6px;font-size:13px;cursor:pointer">
        <input type="checkbox" name="is_active" value="1" checked> فعال باشد
      </label>
      <button type="submit" class="btn" style="background:var(--admin-primary);padding:9px 24px;font-family:inherit">ثبت بنر</button>
    </div>
  </form>
</div>

<!-- فیلتر کپسولی جایگاه -->
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
  <a href="{{ route('admin.banners.index') }}" class="badge" style="padding:7px 14px;border-radius:999px;text-decoration:none;font-size:12.5px;font-weight:600;{{ empty($position) ? 'background:var(--admin-primary);color:#fff' : 'background:#fff;color:var(--text);border:1px solid var(--border)' }}">همه جایگاه‌ها</a>
  @foreach(\App\Models\Banner::POSITIONS as $key => $label)
    <a href="{{ route('admin.banners.index', ['position' => $key]) }}" class="badge" style="padding:7px 14px;border-radius:999px;text-decoration:none;font-size:12.5px;font-weight:600;{{ ($position ?? '') === $key ? 'background:var(--admin-primary);color:#fff' : 'background:#fff;color:var(--text);border:1px solid var(--border)' }}">{{ $label }}</a>
  @endforeach
</div>

<!-- لیست بنرها -->
<div class="card" style="overflow:visible;border-radius:12px">
  <table class="admin-table">
    <thead>
      <tr>
        <th>تصویر</th>
        <th>عنوان</th>
        <th>جایگاه</th>
        <th>شرکت متصل</th>
        <th style="text-align:center">ترتیب</th>
        <th style="text-align:center">نمایش کل</th>
        <th style="text-align:center">نمایش یکتا</th>
        <th style="text-align:center">کلیک کل</th>
        <th style="text-align:center">کلیک یکتا</th>
        <th style="text-align:center">نرخ کلیک</th>
        <th style="text-align:center">وضعیت</th>
        <th style="text-align:left">عملیات</th>
      </tr>
    </thead>
    <tbody>
      @forelse($banners as $b)
        @php $ctr = $b->views_count > 0 ? round(($b->clicks_count / $b->views_count) * 100, 2) : 0; @endphp
        <tr>
          <td>
            <img src="{{ asset($b->image) }}" alt="{{ $b->title }}" style="width:90px;height:44px;object-fit:cover;border-radius:6px;border:1px solid var(--border)">
          </td>
          <td>
            <b>{{ $b->title }}</b>
            @if($b->target_url)
              <div style="font-size:11.5px;color:var(--muted);direction:ltr;text-align:right">{{ \Illuminate\Support\Str::limit($b->target_url, 38) }}</div>
            @endif
          </td>
          <td><span class="badge" style="background:#eff6ff;color:#0369a1">{{ \App\Models\Banner::POSITIONS[$b->position] ?? $b->position }}</span></td>
          <td>{{ $b->company?->name ?? '—' }}</td>
          <td style="text-align:center;font-weight:700;color:var(--muted)">{{ $b->sort_order }}</td>
          <td style="text-align:center;font-weight:700">{{ number_format($b->views_count) }}</td>
          <td style="text-align:center;font-weight:700;color:#10b981">{{ number_format($b->unique_views_count) }}</td>
          <td style="text-align:center;font-weight:700;color:#0284c7">{{ number_format($b->clicks_count) }}</td>
          <td style="text-align:center;font-weight:700;color:#6366f1">{{ number_format($b->unique_clicks_count) }}</td>
          <td style="text-align:center;font-weight:700;color:#16a34a">{{ $ctr }}٪</td>
          <td style="text-align:center">
            <form method="post" action="{{ route('admin.banners.toggle', $b) }}" style="display:inline">
              @csrf
              <button type="submit" class="badge" style="border:none;cursor:pointer;font-family:inherit;background:{{ $b->is_active ? '#dcfce7' : '#fee2e2' }};color:{{ $b->is_active ? '#166534' : '#991b1b' }}">
                {{ $b->is_active ? 'فعال' : 'غیرفعال' }}
              </button>
            </form>
          </td>
          <td style="text-align:left">
            <div class="gear-dropdown">
              <button type="button" class="gear-btn" onclick="toggleGearMenu(this, event)" title="عملیات">{!! svg_icon('settings', 16) !!}</button>
              <div class="gear-dropdown-menu">
                <button type="button" class="gear-dropdown-item" onclick='openEditBanner(@json($b))'>{!! svg_icon('edit', 14) !!} ویرایش بنر</button>
                <form method="post" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('این بنر حذف شود؟')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="gear-dropdown-item danger">{!! svg_icon('trash', 14) !!} حذف بنر</button>
                </form>
              </div>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="11" style="text-align:center;padding:32px;color:var(--muted)">هنوز بنری ثبت نشده است.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- مودال ویرایش بنر -->
<div id="editBannerModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.55);z-index:9999;align-items:center;justify-content:center;padding:16px">
  <div class="card" style="width:100%;max-width:560px;padding:22px;border-radius:14px;background:#fff;position:relative">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
      <h3 style="margin:0;font-size:16px;font-weight:700">ویرایش بنر</h3>
      <button type="button" onclick="closeEditBanner()" style="border:none;background:none;font-size:20px;cursor:pointer;color:var(--muted)">×</button>
    </div>
    <form id="editBannerForm" method="post" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div style="display:grid;gap:12px">
        <div>
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">عنوان بنر</label>
          <input type="text" name="title" id="eb_title" required style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
        </div>
        <div>
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">جایگاه نمایش</label>
          <select name="position" id="eb_position" required style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
            @foreach(\App\Models\Banner::POSITIONS as $key => $label)
              <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">اتصال به شرکت</label>
          <select name="company_id" id="eb_company_id" onchange="syncCompanyUrl(this, 'eb_target_url')" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
            <option value="" data-url="">— بدون اتصال به شرکت —</option>
            @foreach($companies as $c)
              <option value="{{ $c->id }}" data-url="{{ route('company.short', $c) }}">{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">لینک مقصد</label>
          <input type="url" name="target_url" id="eb_target_url" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
          <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">ترتیب نمایش</label>
            <input type="number" name="sort_order" id="eb_sort_order" min="0" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
          </div>
          <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">تصویر جدید (اختیاری)</label>
            <input type="file" name="image" accept="image/*" style="width:100%;padding:7px 10px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
          </div>
          <div id="editMobileImageWrap">
            <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px">تصویر موبایل جدید (اختیاری - ۱۰۸۰×۱۰۸۰)</label>
            <input type="file" name="mobile_image" accept="image/*" style="width:100%;padding:7px 10px;border:1px solid var(--border);border-radius:8px;font-family:inherit">
          </div>
        </div>
        <label style="display:inline-flex;align-items:center;gap:6px;font-size:13px;cursor:pointer">
          <input type="checkbox" name="is_active" id="eb_is_active" value="1"> فعال باشد
        </label>
      </div>
      <div style="margin-top:16px;display:flex;justify-content:flex-end;gap:8px">
        <button type="button" onclick="closeEditBanner()" class="btn ghost small" style="font-family:inherit">انصراف</button>
        <button type="submit" class="btn" style="background:var(--admin-primary);padding:8px 20px;font-family:inherit">ذخیره تغییرات</button>
      </div>
    </form>
  </div>
</div>

<script>
function syncCompanyUrl(selectEl, inputId) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const opt = selectEl.options[selectEl.selectedIndex];
  const url = opt ? (opt.getAttribute('data-url') || '') : '';
  if (url) {
    input.value = url;
    input.readOnly = true;
    input.style.background = '#f8fafc';
  } else {
    input.readOnly = false;
    input.style.background = '#fff';
  }
}
function syncEditMobileImage() {
  const pos = document.getElementById('eb_position');
  const wrap = document.getElementById('editMobileImageWrap');
  if (pos && wrap) wrap.style.display = pos.value === 'home_slider' ? '' : 'none';
}
document.addEventListener('DOMContentLoaded', function() {
  const pos = document.getElementById('eb_position');
  if (pos) pos.addEventListener('change', syncEditMobileImage);
});
function openEditBanner(b) {
  document.getElementById('editBannerForm').action = '/admin/banners/' + b.id;
  document.getElementById('eb_title').value = b.title || '';
  document.getElementById('eb_position').value = b.position || 'home_slider';
  syncEditMobileImage();
  const companySel = document.getElementById('eb_company_id');
  companySel.value = b.company_id || '';
  document.getElementById('eb_target_url').value = b.target_url || '';
  syncCompanyUrl(companySel, 'eb_target_url');
  document.getElementById('eb_sort_order').value = b.sort_order ?? 0;
  document.getElementById('eb_is_active').checked = !!b.is_active;
  document.getElementById('editBannerModal').style.display = 'flex';
}
function closeEditBanner() {
  document.getElementById('editBannerModal').style.display = 'none';
}
</script>
@endsection
