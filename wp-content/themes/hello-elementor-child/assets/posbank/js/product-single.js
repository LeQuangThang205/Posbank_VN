(function () {
  'use strict';

  /* ---------- 1. Gallery Switcher & Lightbox Zoom ---------- */
  function initGalleryAndLightbox() {
    var mainBtn = document.getElementById('pbvn-gallery-main');
    var mainImg = document.getElementById('pbvn-gallery-main-img');
    var dataEl = document.getElementById('pbvn-gallery-data');
    var lightbox = document.getElementById('pbvn-lightbox');
    var lbImg = document.getElementById('pbvn-lightbox-img');
    var lbCounter = document.getElementById('pbvn-lightbox-counter');
    var thumbs = document.querySelectorAll('.pbvn-gallery-thumb');

    var images = [];
    if (dataEl) {
      try {
        images = JSON.parse(dataEl.textContent || '[]');
      } catch (e) {
        images = [];
      }
    }
    var currentIndex = 0;

    function setActiveSlide(idx) {
      if (!images.length) {
        return;
      }
      currentIndex = (idx + images.length) % images.length;
      var item = images[currentIndex];
      if (mainImg && item) {
        mainImg.src = item.url || '';
        mainImg.alt = item.alt || '';
      }
      thumbs.forEach(function (t, i) {
        t.classList.toggle('is-active', i === currentIndex);
      });
      if (lightbox && !lightbox.hidden && lbImg && item) {
        lbImg.src = item.url || '';
        lbImg.alt = item.alt || '';
        if (lbCounter) {
          lbCounter.textContent = (currentIndex + 1) + ' / ' + images.length;
        }
      }
    }

    thumbs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var idx = parseInt(btn.getAttribute('data-index'), 10);
        if (!isNaN(idx)) {
          setActiveSlide(idx);
        }
      });
    });

    function openLightbox() {
      if (!lightbox || !images.length) {
        return;
      }
      lightbox.hidden = false;
      setActiveSlide(currentIndex);
    }

    function closeLightbox() {
      if (!lightbox) {
        return;
      }
      lightbox.hidden = true;
    }

    if (mainBtn) {
      mainBtn.addEventListener('click', openLightbox);
    }
    if (lightbox) {
      lightbox.querySelectorAll('[data-pbvn-lightbox-close]').forEach(function (el) {
        el.addEventListener('click', closeLightbox);
      });
      var prevBtn = lightbox.querySelector('[data-pbvn-lightbox-prev]');
      var nextBtn = lightbox.querySelector('[data-pbvn-lightbox-next]');
      if (prevBtn) {
        prevBtn.addEventListener('click', function () {
          setActiveSlide(currentIndex - 1);
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          setActiveSlide(currentIndex + 1);
        });
      }
    }

    document.addEventListener('keydown', function (e) {
      if (!lightbox || lightbox.hidden) {
        return;
      }
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft' && images.length > 1) {
        setActiveSlide(currentIndex - 1);
      } else if (e.key === 'ArrowRight' && images.length > 1) {
        setActiveSlide(currentIndex + 1);
      }
    });
  }

  /* ---------- 2. Tabs Chi tiết (Overview / Specs / Downloads) ---------- */
  function initDetailTabs() {
    var tabButtons = document.querySelectorAll('.pbvn-detail-tabs button[data-tab]');
    if (!tabButtons.length) {
      return;
    }

    function activateTab(tabName) {
      var targetPanel = document.getElementById('pbvn-tab-' + tabName);
      if (!targetPanel) {
        return;
      }
      tabButtons.forEach(function (btn) {
        var active = btn.getAttribute('data-tab') === tabName;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      document.querySelectorAll('.pbvn-tab-panel').forEach(function (panel) {
        var isTarget = panel.id === 'pbvn-tab-' + tabName;
        panel.classList.toggle('is-active', isTarget);
        panel.hidden = !isTarget;
      });
    }

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activateTab(btn.getAttribute('data-tab'));
      });
    });

    var hash = (window.location.hash || '').replace('#', '');
    if (hash && document.getElementById('pbvn-tab-' + hash)) {
      activateTab(hash);
    }
  }

  /* ---------- 3. Sticky Section Nav (cuộn mượt & tự active khi cuộn) ---------- */
  function initStickySectionNav() {
    var nav = document.getElementById('pbvn-sticky-nav');
    if (!nav) {
      return;
    }
    var links = Array.prototype.slice.call(nav.querySelectorAll('.pbvn-sticky-link[data-pbvn-anchor]'));
    if (!links.length) {
      return;
    }
    var sections = links
      .map(function (link) {
        return document.getElementById(link.getAttribute('data-pbvn-anchor'));
      })
      .filter(Boolean);

    function setActive(id) {
      links.forEach(function (link) {
        var active = link.getAttribute('data-pbvn-anchor') === id;
        link.classList.toggle('is-active', active);
      });
    }

    links.forEach(function (link) {
      link.addEventListener('click', function (e) {
        var id = link.getAttribute('data-pbvn-anchor');
        var target = document.getElementById(id);
        if (!target) {
          return;
        }
        e.preventDefault();
        var topOffset = nav.offsetHeight + 84;
        var y = target.getBoundingClientRect().top + window.pageYOffset - topOffset;
        window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
        setActive(id);
      });
    });

    if ('IntersectionObserver' in window && sections.length) {
      var observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              setActive(entry.target.id);
            }
          });
        },
        { rootMargin: '-120px 0px -55% 0px', threshold: 0.05 }
      );
      sections.forEach(function (sec) {
        observer.observe(sec);
      });
    }
  }

  /* ---------- 4. Thanh .pos-header & nút BỘ XỬ LÝ / THÔNG SỐ / DATASHEET chuẩn posbank.com ---------- */
  function initOfficialHardwareUI() {
    var posHeader = document.querySelector('.pos-header');
    if (!posHeader) {
      return;
    }

    // Đóng dropdown chọn dòng máy khi bấm ra ngoài hoặc nhấn Esc.
    var selectTrigger = posHeader.querySelector('.pos-select-menu > a');
    if (selectTrigger) {
      document.addEventListener('click', function (e) {
        if (!e.target.closest('.pos-select-menu')) {
          selectTrigger.classList.remove('on');
          selectTrigger.setAttribute('aria-expanded', 'false');
        }
      });
      selectTrigger.addEventListener('click', function () {
        setTimeout(function () {
          selectTrigger.setAttribute('aria-expanded', selectTrigger.classList.contains('on') ? 'true' : 'false');
        }, 10);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          selectTrigger.classList.remove('on');
          selectTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // Chuyển 3 tab Tính năng / Thông số kỹ thuật / Trung tâm tải về trên .pos-tabs-menu.
    var tabLinks = posHeader.querySelectorAll('.pos-tabs-menu a[data-id]');
    tabLinks.forEach(function (link) {
      link.addEventListener('click', function (e) {
        var targetId = link.getAttribute('data-id');
        var panel = targetId ? document.getElementById(targetId) : null;
        if (!panel) {
          return;
        }
        e.preventDefault();
        tabLinks.forEach(function (l) {
          l.classList.toggle('on', l === link);
        });
        document.querySelectorAll('.pos-tabarea').forEach(function (area) {
          area.classList.toggle('on', area.id === targetId);
        });
        var y = posHeader.getBoundingClientRect().top + window.pageYOffset - 10;
        if (window.pageYOffset > y + 80) {
          window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
        }
      });
    });

    // 3 nút mở rộng cuối tab Tính năng: BỘ XỬ LÝ | THÔNG SỐ KỸ THUẬT | DATASHEET.
    var btnBox = document.querySelector('.hw-spec-btn-box');
    if (btnBox) {
      var pairs = [
        { btn: btnBox.querySelector('.hw-spec-btn1'), panel: document.querySelector('.hw-processor') },
        { btn: btnBox.querySelector('.hw-spec-btn2'), panel: document.querySelector('.hw-spec-rela') },
        { btn: btnBox.querySelector('.hw-spec-btn3'), panel: document.querySelector('.hw-datasheet') },
      ];

      pairs.forEach(function (item) {
        if (!item.btn || !item.panel) {
          return;
        }
        item.btn.addEventListener('click', function () {
          var willOpen = !item.panel.classList.contains('toggle-on');
          pairs.forEach(function (other) {
            if (!other.btn || !other.panel) {
              return;
            }
            other.panel.classList.remove('toggle-on');
            other.panel.style.display = 'none';
            other.btn.classList.remove('is-active');
            var oi = other.btn.querySelector('i');
            if (oi) {
              oi.classList.remove('el-icon-arrow-up');
              oi.classList.add('el-icon-arrow-down');
            }
          });

          if (willOpen) {
            item.panel.classList.add('toggle-on');
            item.panel.style.display = 'block';
            item.btn.classList.add('is-active');
            var icon = item.btn.querySelector('i');
            if (icon) {
              icon.classList.remove('el-icon-arrow-down');
              icon.classList.add('el-icon-arrow-up');
            }
          }
        });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initGalleryAndLightbox();
      initDetailTabs();
      initStickySectionNav();
      initOfficialHardwareUI();
    });
  } else {
    initGalleryAndLightbox();
    initDetailTabs();
    initStickySectionNav();
    initOfficialHardwareUI();
  }
})();
