function toggleSiteTheme() {
  const isDark = document.documentElement.classList.toggle('dark');
  try {
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
  } catch (e) {}
}

function toggleHeaderDropdown(btn) {
  const parent = btn.closest('.header-dropdown');
  const wasOpen = parent.classList.contains('open');
  document.querySelectorAll('.header-dropdown.open').forEach(el => el.classList.remove('open'));
  if (!wasOpen) parent.classList.add('open');
}

function closeAllMobileDrawers() {
  const nav = document.getElementById('headerBottomNav');
  const dash = document.getElementById('mobileDashboardDrawer');
  const backdrop = document.getElementById('mobileNavBackdrop');
  if (nav) nav.classList.remove('mobile-open');
  if (dash) dash.classList.remove('open');
  if (backdrop) backdrop.classList.remove('open');
  document.body.style.overflow = '';
}

function toggleMobileHeaderNav() {
  const nav = document.getElementById('headerBottomNav');
  const backdrop = document.getElementById('mobileNavBackdrop');
  const isOpen = nav && nav.classList.contains('mobile-open');
  closeAllMobileDrawers();
  if (!isOpen && nav) {
    nav.classList.add('mobile-open');
    if (backdrop) backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}

function toggleMobileDashboardDrawer() {
  const dash = document.getElementById('mobileDashboardDrawer');
  const backdrop = document.getElementById('mobileNavBackdrop');
  const isOpen = dash && dash.classList.contains('open');
  closeAllMobileDrawers();
  if (!isOpen && dash) {
    dash.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}

function openMobileSearch() {
  closeAllMobileDrawers();
  const overlay = document.getElementById('mobileSearchOverlay');
  if (overlay) {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    const input = document.getElementById('mobileSearchInput');
    if (input) setTimeout(() => input.focus(), 60);
  }
}

function closeMobileSearch() {
  const overlay = document.getElementById('mobileSearchOverlay');
  if (overlay) overlay.classList.remove('open');
  document.body.style.overflow = '';
}

document.addEventListener('click', function(e) {
  if (window.innerWidth <= 960) {
    const navLink = e.target.closest('#headerBottomNav .header-dropdown > .header-nav-link');
    if (navLink) {
      e.preventDefault();
      const dropdown = navLink.closest('.header-dropdown');
      if (dropdown) dropdown.classList.toggle('open');
      return;
    }
  }
  if (!e.target.closest('.header-dropdown')) {
    document.querySelectorAll('.header-dropdown.open').forEach(el => el.classList.remove('open'));
  }
});

(function() {
  const PHONE_SEL = 'input[type="tel"], input[name*="phone"], input[name*="mobile"], input[name*="whatsapp"]';
  const toFa = s => String(s).replace(/[0-9]/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]).replace(/[٠-٩]/g, d => '۰۱۲۳۴۵۶۷۸۹'['٠١٢٣٤٥٦٧٨٩'.indexOf(d)]);
  const toEn = s => String(s).replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));

  function convertInputToFa(el) {
    if (!el || !el.value) return;
    const converted = toFa(el.value);
    if (converted !== el.value) {
      const start = el.selectionStart;
      const end = el.selectionEnd;
      el.value = converted;
      if (start !== null && end !== null) {
        try { el.setSelectionRange(start, end); } catch (err) {}
      }
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll(PHONE_SEL).forEach(convertInputToFa);
  });
  document.addEventListener('input', function(e) {
    if (e.target && e.target.matches && e.target.matches(PHONE_SEL)) {
      convertInputToFa(e.target);
    }
  });
  document.addEventListener('submit', function(e) {
    if (!e.target || !e.target.querySelectorAll) return;
    e.target.querySelectorAll(PHONE_SEL).forEach(el => {
      if (el.value) el.value = toEn(el.value);
    });
  }, true);

  function formatThousandSep(val) {
    const en = toEn(String(val || ''));
    const digits = en.replace(/[^0-9]/g, '');
    if (!digits) return val;
    if (/^[0-9,\s۰-۹]+$/.test(String(val).trim())) {
      return digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
    return val;
  }
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.price-format').forEach(el => {
      if (el.value) el.value = formatThousandSep(el.value);
    });
  });
  document.addEventListener('input', function(e) {
    if (e.target && e.target.classList && e.target.classList.contains('price-format')) {
      e.target.value = formatThousandSep(e.target.value);
    }
  });
})();

document.addEventListener('DOMContentLoaded', function () {
  const inputs = document.querySelectorAll('input[name="q"]');
  inputs.forEach(function (input) {
    const parent = input.closest('form') || input.parentElement;
    if (!parent) return;

    const box = document.createElement('div');
    box.className = 'live-search-dropdown';
    document.body.appendChild(box);

    function positionBox() {
      const r = input.getBoundingClientRect();
      box.style.top = (r.bottom + 6) + 'px';
      box.style.left = r.left + 'px';
      box.style.width = Math.max(r.width, 280) + 'px';
    }

    let timer = null;
    input.setAttribute('autocomplete', 'off');

    input.addEventListener('input', function () {
      const q = input.value.trim();
      clearTimeout(timer);
      if (q.length < 2) {
        box.style.display = 'none';
        box.innerHTML = '';
        return;
      }
      timer = setTimeout(function () {
        fetch('/search-suggest?q=' + encodeURIComponent(q))
          .then(r => r.json())
          .then(data => {
            let html = '';
            if (data.companies && data.companies.length) {
              html += '<div class="live-search-group">شرکت‌ها</div>';
              data.companies.forEach(c => {
                const img = c.logo ? `<img src="${c.logo}" class="live-search-logo" alt="">` : `<div class="live-search-logo" style="display:flex;align-items:center;justify-content:center;font-size:11px;color:#94a3b8">2K</div>`;
                const meta = [c.category, c.city].filter(Boolean).join(' • ');
                html += `<a href="${c.url}" class="live-search-item">${img}<div style="min-width:0"><div style="font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${c.name}</div>${meta ? `<div style="font-size:11.5px;color:#64748b">${meta}</div>` : ''}</div></a>`;
              });
            }
            if (data.categories && data.categories.length) {
              html += '<div class="live-search-group">دسته‌بندی‌ها</div>';
              data.categories.forEach(cat => {
                const parentBadge = cat.parent ? `<span style="font-size:11px;color:#64748b;font-weight:500;margin-right:6px">(${cat.parent})</span>` : '';
                html += `<a href="${cat.url}" class="live-search-item"><span style="font-size:13px;font-weight:700;color:#0284c7"># ${cat.name}</span>${parentBadge}</a>`;
              });
            }
            if (data.locations && data.locations.length) {
              html += '<div class="live-search-group">شهرها و استان‌ها</div>';
              data.locations.forEach(loc => {
                html += `<a href="${loc.url}" class="live-search-item"><span style="font-size:13px;font-weight:700;color:#059669">${loc.name}</span></a>`;
              });
            }
            if (!html) {
              html = '<div class="live-search-empty">نتیجه‌ای یافت نشد — برای جستجوی کامل Enter بزنید</div>';
            }
            box.innerHTML = html;
            positionBox();
            box.style.display = 'block';
          })
          .catch(() => { box.style.display = 'none'; });
      }, 250);
    });

    document.addEventListener('click', function (e) {
      if (!parent.contains(e.target) && !box.contains(e.target)) box.style.display = 'none';
    });
    window.addEventListener('scroll', function () {
      if (box.style.display === 'block') positionBox();
    }, { passive: true });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var cards = document.querySelectorAll('.company-card[data-company-id]');
  if (cards.length > 0 && navigator.sendBeacon) {
    var fd = new FormData();
    var seen = {};
    cards.forEach(function (c) {
      var id = c.getAttribute('data-company-id');
      if (id && !seen[id]) {
        seen[id] = true;
        fd.append('ids[]', id);
      }
    });
    navigator.sendBeacon('/track/card-impressions', fd);
  }
});

document.addEventListener('click', function (e) {
  var card = e.target.closest('.company-card[data-company-id]');
  if (card && navigator.sendBeacon) {
    var fd = new FormData();
    fd.append('id', card.getAttribute('data-company-id'));
    navigator.sendBeacon('/track/card-click', fd);
  }
});
