/* اسکریپت تب‌های نمایشگاه */
function switchShowcaseTab(tabKey, btn) {
 document.querySelectorAll('.showcase-tab').forEach(b => b.classList.remove('active'));
 document.querySelectorAll('.showcase-content').forEach(c => c.classList.remove('active'));
 
 btn.classList.add('active');
 const target = document.getElementById('tab-' + tabKey);
 if (target) {
 target.classList.add('active');
 }
}

/* اسکریپت اسلایدر ۵۰۰ پیکسلی Center Mode Peek */
document.addEventListener('DOMContentLoaded', function () {
 const wrapper = document.getElementById('homeSliderWrapper');
 const track = document.getElementById('homeSliderTrack');
 const items = document.querySelectorAll('.home-slider-item');
 const dots = document.querySelectorAll('.home-slider-dot');
 const totalRealSlides = 5;
 
 if (!wrapper || !track || items.length === 0) return;

 const leadingClones = items.length >= totalRealSlides + 4 ? 2 : 1;
 let currentTrackIndex = totalRealSlides + leadingClones - 1;
 let isAnimating = false;
 let autoPlayTimer = null;

 function getSlideDimensions() {
 const wrapperW = wrapper.offsetWidth;
 const isMobile = window.innerWidth <= 768;
 const isSmallMobile = window.innerWidth <= 480;

 // فاصله افقی (گپ) بین بنرها دقیقاً ۱۰ پیکسل
 const gap = 0;

 let slideW;
 let slideH;

 if (isMobile) {
 // در گوشی: بنر اصلی بزرگ‌تر باشد (۹۲٪ عرض صفحه) و بنرهای کناری باریک‌تر
 const mobileRatio = isSmallMobile ? 0.92 : 0.90;
 slideW = Math.floor(wrapperW * mobileRatio);
 // نسبت ۱:۱ مربعی ۱۰۸۰ در ۱۰۸۰ در گوشی متناسب با عرض
 slideH = slideW;
 } else {
 // در دسکتاپ: اندازه بنر اسلایدی از عرض باکس اصلی سایت بیشتر نشود و دقیقاً با آن یکی باشد
 const mainContainer = document.querySelector('main.container');
 let maxSiteBoxW = 1160;
 if (mainContainer) {
 const cs = window.getComputedStyle(mainContainer);
 const pl = parseFloat(cs.paddingLeft) || 20;
 const pr = parseFloat(cs.paddingRight) || 20;
 maxSiteBoxW = Math.round(mainContainer.clientWidth - pl - pr);
 }

 // عرض بنر اسلایدی از عرض باکس اصلی فراتر نرود و با آن تراز باشد
 slideW = Math.min(maxSiteBoxW, Math.floor(wrapperW * 0.86));
 slideH = Math.round(slideW * (500 / 1320));
 }

 return { wrapperW, slideW, slideH, gap, isMobile };
 }

 function applyDimensions() {
 const { slideW, slideH, gap } = getSlideDimensions();

 wrapper.style.height = slideH + 'px';
 track.style.height = slideH + 'px';

 items.forEach((item, idx) => {
 item.style.width = slideW + 'px';
 item.style.height = slideH + 'px';
 const card = item.querySelector('.home-banner-card');
 if (card) {
 card.style.height = slideH + 'px';
 }

 if (idx < items.length - 1) {
 item.style.marginRight = gap + 'px';
 } else {
 item.style.marginRight = '0px';
 }
 });
 }

 function updatePosition(animate = true) {
 const { wrapperW, slideW, gap } = getSlideDimensions();
 const centerOffset = (wrapperW - slideW) / 2;
 const itemLeft = currentTrackIndex * (slideW + gap);
 const translateX = centerOffset - itemLeft;

 if (animate) {
 track.style.transition = 'transform 0.45s cubic-bezier(0.25, 1, 0.5, 1)';
 } else {
 track.style.transition = 'none';
 items.forEach(item => { item.style.transition = 'none'; });
 }

 track.style.transform = 'translateX(' + translateX + 'px)';

 const realIndex = ((currentTrackIndex - leadingClones) % totalRealSlides + totalRealSlides) % totalRealSlides;

 items.forEach((item, idx) => {
 if (idx === currentTrackIndex) {
 item.classList.add('is-active');
 item.classList.remove('is-peek');
 } else {
 item.classList.remove('is-active');
 item.classList.add('is-peek');
 }
 });

 if (!animate) {
 void track.offsetWidth;
 items.forEach(item => { item.style.transition = ''; });
 }

 const activeDotIdx = (totalRealSlides - 1) - realIndex;
 dots.forEach((dot, dotIdx) => {
 if (dotIdx === activeDotIdx) {
 dot.classList.add('active');
 } else {
 dot.classList.remove('active');
 }
 });
 }

 function moveTo(index) {
 if (isAnimating) return;
 isAnimating = true;
 currentTrackIndex = index;
 updatePosition(true);
 }

 track.addEventListener('transitionend', function () {
 isAnimating = false;
 if (currentTrackIndex === leadingClones - 1) {
 currentTrackIndex = totalRealSlides + leadingClones - 1;
 updatePosition(false);
 } else if (currentTrackIndex === totalRealSlides + leadingClones) {
 currentTrackIndex = leadingClones;
 updatePosition(false);
 }
 });

 window.moveHomeSlider = function (step) {
 stopAutoPlay();
 moveTo(currentTrackIndex + step);
 startAutoPlay();
 };

 window.goToHomeSlide = function (realIdx) {
 stopAutoPlay();
 moveTo(realIdx + 1);
 startAutoPlay();
 };

 items.forEach((item, idx) => {
 item.addEventListener('click', function (e) {
 if (idx !== currentTrackIndex) {
 if (e.target.tagName !== 'A' && !e.target.closest('a')) {
 e.preventDefault();
 stopAutoPlay();
 moveTo(idx);
 startAutoPlay();
 }
 }
 });
 });

 function startAutoPlay() {
 stopAutoPlay();
 autoPlayTimer = setInterval(function () {
 moveTo(currentTrackIndex - 1);
 }, 4500);
 }

 function stopAutoPlay() {
 if (autoPlayTimer) {
 clearInterval(autoPlayTimer);
 autoPlayTimer = null;
 }
 }

 wrapper.addEventListener('mouseenter', stopAutoPlay);
 wrapper.addEventListener('mouseleave', startAutoPlay);

 let touchStartX = 0;
 let touchEndX = 0;
 wrapper.addEventListener('touchstart', function (e) {
 stopAutoPlay();
 touchStartX = e.touches[0].clientX;
 }, { passive: true });

 wrapper.addEventListener('touchend', function (e) {
 touchEndX = e.changedTouches[0].clientX;
 const diff = touchEndX - touchStartX;
 if (Math.abs(diff) > 40) {
 if (diff > 0) {
 moveTo(currentTrackIndex - 1);
 } else {
 moveTo(currentTrackIndex + 1);
 }
 }
 startAutoPlay();
 });

 let resizeTimer;
 window.addEventListener('resize', function () {
 clearTimeout(resizeTimer);
 resizeTimer = setTimeout(function () {
 applyDimensions();
 updatePosition(false);
 }, 100);
 });

 applyDimensions();
 updatePosition(false);
 startAutoPlay();
});

/* ==========================================================================
 اسکریپت اسلایدر خودکار و کنترل دکمه‌های کارتهای شرکت‌ها (چرخشی و لمسی)
 ========================================================================== */
function slideCompanyRow(id, dir) {
 const vp = document.getElementById('carousel-' + id);
 if (!vp) return;
 const slide = vp.querySelector('.company-carousel-slide');
 const step = slide ? (slide.offsetWidth + 14) : 200;
 const maxScroll = vp.scrollWidth - vp.clientWidth;
 
 if (maxScroll <= 5) return;

 const isRTLNegative = (vp.scrollLeft <= 0);
 const currentScroll = Math.abs(vp.scrollLeft);

 if (dir > 0) {
 // بعدی (حرکت به چپ در راست‌چین)
 if (currentScroll >= maxScroll - 20) {
 vp.scrollTo({ left: 0, behavior: 'smooth' });
 } else {
 const scrollAmount = isRTLNegative ? -step : step;
 vp.scrollBy({ left: scrollAmount, behavior: 'smooth' });
 }
 } else {
 // قبلی (حرکت به راست در راست‌چین)
 if (currentScroll <= 20) {
 const endPos = isRTLNegative ? -maxScroll : maxScroll;
 vp.scrollTo({ left: endPos, behavior: 'smooth' });
 } else {
 const scrollAmount = isRTLNegative ? step : -step;
 vp.scrollBy({ left: scrollAmount, behavior: 'smooth' });
 }
 }
}

// راه‌اندازی چرخش خودکار کاروسل‌های شرکت‌ها با توقف موقت روی هاور یا لمس
document.addEventListener('DOMContentLoaded', function () {
 const companyWraps = document.querySelectorAll('.company-carousel-wrap');
 
 companyWraps.forEach(wrap => {
 let autoTimer = null;
 const carouselId = wrap.getAttribute('data-carousel');
 
 function startAutoScroll() {
 if (autoTimer) clearInterval(autoTimer);
 autoTimer = setInterval(() => {
 // تنها در صورتی که کاروسل در معرض دید باشد (مثلاً تب فعال است)
 if (wrap.offsetParent !== null) {
 slideCompanyRow(carouselId, 1);
 }
 }, 3500);
 }
 
 function stopAutoScroll() {
 if (autoTimer) {
 clearInterval(autoTimer);
 autoTimer = null;
 }
 }
 
 wrap.addEventListener('mouseenter', stopAutoScroll);
 wrap.addEventListener('mouseleave', startAutoScroll);
 wrap.addEventListener('touchstart', stopAutoScroll, { passive: true });
 wrap.addEventListener('touchend', function () {
 setTimeout(startAutoScroll, 2000);
 }, { passive: true });

 startAutoScroll();
 });
});
