/* =====================================================================
 * POSBANK Home - hành vi trang chủ
 * Gồm: menu hover, slider banner (video/ảnh theo thiết bị), slider sản phẩm,
 *       sticky header, fullpage scroll (desktop >= 1200px), popup, newsletter.
 * ===================================================================== */
(function () {
  'use strict';

  /* ---------- 1. Menu header (desktop) ---------- */
  $(document).ready(function () {
    $(".dep01-2-list>li>a").on("click", function () {
      $(".dep01-2-list>li>a").removeClass("on2");
      $(this).addClass("on2");
    });

    $(".product_menu").on("mouseenter", function () {
      $(this).find(".product_dept").stop(true, true).slideDown();
    }).on("mouseleave", function () {
      $(this).find(".product_dept").stop(true, true).slideUp();
    });
  });

  /* ---------- 2. Banner chính (Swiper + lazy mount video/ảnh theo thiết bị) ---------- */
  (function () {
    const root = document.querySelector('#main-slide');
    if (!root) {
      return;
    }

    const swiper = new Swiper('#main-slide', {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: true,
      speed: 500,
      simulateTouch: true,
      allowTouchMove: true,
      grabCursor: true,
      preloadImages: false,
      watchSlidesProgress: true,
      observer: true,
      observeParents: true,
      pagination: { el: '#main-slide .swiper-pagination', clickable: true },
      autoplay: { delay: 5000, disableOnInteraction: false }
    });

    const slides = Array.from(root.querySelectorAll('.swiper-slide'));
    const real = () => (typeof swiper.realIndex === 'number') ? swiper.realIndex : swiper.activeIndex;

    function enforceFlags(v) {
      v.setAttribute('autoplay', '');
      v.setAttribute('muted', '');
      v.setAttribute('playsinline', '');
      v.autoplay = true;
      v.muted = true;
      v.defaultMuted = true;
      v.playsInline = true;
      v.webkitPlaysInline = true;
      v.volume = 0;
    }

    function mount(slide) {
      const wrap = slide.querySelector('.media-wrap');
      if (!wrap) return null;
      const el = wrap.querySelector('video, img');
      if (el) return el;

      let src = wrap.dataset.pc || wrap.dataset.tablet || wrap.dataset.mobile;
      const ua = navigator.userAgent;
      if (/Mobi|Android|iPhone|iPod/i.test(ua)) src = wrap.dataset.mobile || src;
      else if (/Tablet|iPad/i.test(ua)) src = wrap.dataset.tablet || src;

      if (!src) return null;

      const isVid = /\.(mp4|webm|ogg|mov)(\?|$)/i.test(src);

      if (isVid) {
        const v = document.createElement('video');
        v.className = 'video-active';
        v.preload = 'auto';
        v.style.setProperty('display', 'block', 'important');
        enforceFlags(v);
        const s = document.createElement('source');
        s.src = src;
        s.type = 'video/mp4';
        v.appendChild(s);
        wrap.appendChild(v);
        setTimeout(() => playWithRetry(v), 50);
        return v;
      }

      const img = document.createElement('img');
      img.className = 'video-active';
      img.src = src;
      img.style.setProperty('display', 'block', 'important');
      wrap.appendChild(img);
      return img;
    }

    const pause = (el) => {
      const v = el?.querySelector?.('video');
      if (v) v.pause();
    };

    function unload(slide) {
      const wrap = slide.querySelector('.media-wrap');
      if (!wrap) return;
      const v = wrap.querySelector('video');
      if (v) {
        v.pause();
        v.removeAttribute('src');
        const s = v.querySelector('source');
        if (s) s.removeAttribute('src');
        try { v.load(); } catch (e) {}
      }
      wrap.innerHTML = '';
    }

    function playWithRetry(v) {
      if (!v) return;
      enforceFlags(v);
      let t = 0;
      const max = 5;
      const go = () => {
        const p = v.play();
        if (p?.catch) p.catch(() => { if (++t <= max) setTimeout(go, 120 * Math.pow(2, t - 1)); });
      };
      requestAnimationFrame(() => {
        if (v.readyState >= 2) go();
        else {
          v.addEventListener('canplay', () => go(), { once: true });
          v.preload = 'auto';
          try { v.load(); } catch (e) {}
        }
      });
    }

    function update() {
      const a = real(), n = slides.length;
      if (!n) return;
      const curr = slides[a % n], prev = slides[(a - 1 + n) % n], next = slides[(a + 1) % n];

      slides.forEach((sl, i) => {
        if (i !== a && i !== ((a - 1 + n) % n) && i !== ((a + 1) % n)) pause(sl);
      });

      [prev, curr, next].forEach(mount);

      const v = curr.querySelector('video');
      if (v) setTimeout(() => playWithRetry(v), 50);

      slides.forEach((sl, i) => {
        const d = Math.min(Math.abs(i - a), n - Math.abs(i - a));
        if (d > 1) unload(sl);
      });
    }

    swiper.on('afterInit', () => {
      update();
      const firstVideo = slides[real()]?.querySelector('video');
      if (firstVideo) setTimeout(() => playWithRetry(firstVideo), 50);
    });

    swiper.on('slideChangeTransitionStart', () => {
      const a = real();
      const n = slides.length;
      if (!n) return;
      const curr = slides[a % n];
      const prev = slides[(a - 1 + n) % n];
      const next = slides[(a + 1) % n];

      slides.forEach((sl, i) => {
        if (i !== a && i !== ((a - 1 + n) % n) && i !== ((a + 1) % n)) {
          pause(sl);
          unload(sl);
        }
      });

      const activeSlide = swiper.slides[swiper.activeIndex];
      if (a === 0 && activeSlide) {
        const v = activeSlide.querySelector('video');
        if (v) {
          v.pause();
          v.currentTime = 0;
          playWithRetry(v);
        }
      }

      [prev, curr, next].forEach((sl) => {
        if (sl && !sl.querySelector('video, img')) mount(sl);
      });
    });

    swiper.on('slideChangeTransitionEnd', () => {
      const a = real();
      const curr = slides[a % slides.length];
      const v = curr?.querySelector('video');
      if (v) playWithRetry(v);
    });

    if (swiper.initialized) update();

    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) {
        const v = root.querySelector('.swiper-slide-active video');
        if (v && v.paused) playWithRetry(v);
      }
    });
    window.addEventListener('focus', () => {
      const v = root.querySelector('.swiper-slide-active video');
      if (v && v.paused) playWithRetry(v);
    });

    let rid;
    window.addEventListener('resize', () => {
      cancelAnimationFrame(rid);
      rid = requestAnimationFrame(update);
    });
  })();

  /* ---------- Slider sản phẩm (hỗ trợ kéo chuột & vuốt chạm mượt mà) ---------- */
  if (document.querySelector('#product-slide')) {
    new Swiper('#product-slide', {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: true,
      speed: 500,
      simulateTouch: true,
      allowTouchMove: true,
      grabCursor: true,
      pagination: {
        el: '#product-slide .swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '#product-slide .swiper-button-next',
        prevEl: '#product-slide .swiper-button-prev',
      },
    });
  }

  /* ---------- Kéo chuột ngang cho khối Tin tức trên màn hình nhỏ ---------- */
  (function () {
    const track = document.querySelector('.main-newsroom-wrap .news-list-wrap > ul');
    if (!track) return;
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    track.addEventListener('mousedown', (e) => {
      if (track.scrollWidth <= track.clientWidth) return;
      isDown = true;
      startX = e.pageX - track.offsetLeft;
      scrollLeft = track.scrollLeft;
      track.classList.add('is-dragging');
    });
    window.addEventListener('mouseup', () => {
      isDown = false;
      track.classList.remove('is-dragging');
    });
    track.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - track.offsetLeft;
      track.scrollLeft = scrollLeft - (x - startX);
    });
  })();

  /* ---------- 3. Sticky header khi cuộn ---------- */
  if (!$('.pos-tabs-menu').length) {
    var relabar = document.getElementById("relabar");
    if (relabar) {
      var sticky = relabar.offsetTop;
      window.addEventListener('scroll', function () {
        if (window.pageYOffset >= sticky) {
          relabar.classList.add("sticky");
        } else {
          relabar.classList.remove("sticky");
        }
      }, { passive: true });
    }
  }

  /* ---------- 4. Popup, tìm kiếm, newsletter ---------- */
  window.pbvnHomePopupsHandled = true;
  $(function () {
    $("#pop-copy-trigger").on("click", function () { $('#pop-copyright').fadeIn(); });
    $("#pop-copyright .popup__dim, #pop-copyright .close-btn").on("click", function () { $('#pop-copyright').fadeOut(); });

    $("#pop-privacy-trigger").on("click", function () { $('#pop-privacy').fadeIn(); });
    $("#pop-privacy .popup__dim, #pop-privacy .close-btn").on("click", function () { $('#pop-privacy').fadeOut(); });

    /* Newsletter footer đã chuyển sang AJAX trong pbvn-frontend.js */

    $(".search-input").on("keyup", function (e) {
      if (e.keyCode === 13) { location.href = '/?s=' + encodeURIComponent($(this).val()); }
    });
    $(".search-button").on("click", function () {
      location.href = '/?s=' + encodeURIComponent($(".search-input").val());
    });
  });

  /* ---------- 5. Fullpage scroll (chỉ bật ở desktop >= 1200px) + nav chấm bên phải ---------- */
  let isFullpageActive = false;

  function initFullpage() {
    if (!document.querySelector('#fullpage')) {
      return;
    }
    if (window.innerWidth >= 1200) {
      if (!isFullpageActive) {
        new fullpage('#fullpage', {
          licenseKey: 'gplv3-license',
          verticalCentered: false,
          scrollBar: true,
          scrollingSpeed: 100,
          easingcss3: 'ease-in-out',
          anchors: ['main', 'products', 'company', 'news', 'footer'],
          afterLoad: function (origin, destination) {
            if (destination.anchor === 'footer') {
              $('#nav-menu li').removeClass('active');
            } else {
              $('#nav-menu li').removeClass('active');
              $('#nav-menu li[data-menuanchor="' + destination.anchor + '"]').addClass('active');
            }
          }
        });
        $('#nav-menu').show();
        isFullpageActive = true;
      }
    } else {
      if (isFullpageActive && typeof fullpage_api !== 'undefined') {
        fullpage_api.destroy('all');
        isFullpageActive = false;
      }
      $('#nav-menu').hide();
    }
  }

  $(document).ready(function () {
    initFullpage();

    $(window).on('resize', function () {
      initFullpage();
    });

    $(window).on('scroll', function () {
      const $footer = $('footer');
      if (!isFullpageActive && $footer.length) {
        const footerTop = $footer.offset().top;
        const windowBottom = $(window).scrollTop() + $(window).height();

        if (windowBottom >= footerTop) {
          $('#nav-menu li').removeClass('active');
        }
      }

      if ($(window).scrollTop() > 60) {
        $('#relabar').addClass('scrolled');
      } else {
        $('#relabar').removeClass('scrolled');
      }
    });
  });
})();
