(function () {
  'use strict';

  function normalizeText(str) {
    return String(str || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .trim();
  }

  function initFaqAccordion() {
    /* ---------- 0. Đồng bộ URL & ARIA cho 6 thẻ Icon Tab + Accordion chuẩn posbank.com ---------- */
    var tabLinks = document.querySelectorAll('.ico-tabs-wrap a[data-faq-tab]');
    if (tabLinks.length) {
      tabLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          var key = link.getAttribute('data-faq-tab');
          if (!key) {
            return;
          }
          tabLinks.forEach(function (a) {
            var active = a === link;
            a.setAttribute('aria-selected', active ? 'true' : 'false');
            if (!window.jQuery) {
              a.classList.toggle('on', active);
            }
          });
          if (!window.jQuery) {
            document.querySelectorAll('#anc01 .page-area').forEach(function (panel) {
              panel.classList.toggle('on', panel.id === 'faq-tab-' + key);
            });
          }
          if (window.history && window.history.replaceState) {
            var nextUrl = key === 'top10' ? window.location.pathname : window.location.pathname + '?cate=' + encodeURIComponent(key);
            window.history.replaceState(null, '', nextUrl);
          }
        });
      });
    }

    document.addEventListener('click', function (e) {
      var officialTrigger = e.target.closest('.toggle-list.faq-list dt a');
      if (officialTrigger) {
        e.preventDefault();
        var dt = officialTrigger.closest('dt');
        var dd = dt ? dt.nextElementSibling : null;
        if (!dd || dd.tagName.toLowerCase() !== 'dd') {
          return;
        }
        if (!window.jQuery) {
          var isOpen = officialTrigger.classList.contains('on');
          officialTrigger.classList.toggle('on', !isOpen);
          dd.classList.toggle('on', !isOpen);
        }
        setTimeout(function () {
          officialTrigger.setAttribute('aria-expanded', officialTrigger.classList.contains('on') ? 'true' : 'false');
        }, 0);
        return;
      }

      /* ---------- 1. Đóng/mở Accordion ARIA (fallback nếu có) ---------- */
      var trigger = e.target.closest('.pbvn-acc-trigger');
      if (!trigger) {
        return;
      }

      var item = trigger.closest('.pbvn-acc-item');
      var panelId = trigger.getAttribute('aria-controls');
      var panel = panelId ? document.getElementById(panelId) : null;
      if (!item || !panel) {
        return;
      }

      var isExpanded = trigger.getAttribute('aria-expanded') === 'true';
      var nextState = !isExpanded;

      trigger.setAttribute('aria-expanded', nextState ? 'true' : 'false');
      panel.hidden = !nextState;
      item.classList.toggle('is-open', nextState);
    });

    /* ---------- 2. Lọc chủ đề + Tìm kiếm nhanh phía client ---------- */
    var listEl = document.getElementById('pbvn-faq-all-list');
    if (!listEl) {
      return;
    }

    var pills = document.querySelectorAll('.pbvn-faq-cat-pill[data-faq-cat]');
    var searchInput = document.getElementById('pbvn-faq-search');
    var countEl = document.getElementById('pbvn-faq-count');
    var emptyEl = document.getElementById('pbvn-faq-empty');
    var resetBtn = document.getElementById('pbvn-faq-reset');
    var items = listEl.querySelectorAll('[data-faq-item]');

    var activeCat = '';

    function applyFilter() {
      var kw = normalizeText(searchInput ? searchInput.value : '');
      var visibleCount = 0;

      items.forEach(function (item) {
        var catsAttr = (item.getAttribute('data-faq-cats') || '').trim();
        var cats = catsAttr ? catsAttr.split(/\s+/) : [];
        var searchBlob = normalizeText(item.getAttribute('data-faq-search-text') || item.textContent || '');

        var matchCat = !activeCat || cats.indexOf(activeCat) !== -1;
        var matchKw = !kw || searchBlob.indexOf(kw) !== -1;
        var show = matchCat && matchKw;

        item.hidden = !show;
        if (show) {
          visibleCount++;
        }
      });

      if (countEl) {
        countEl.textContent = 'Hiển thị ' + visibleCount + ' câu hỏi';
      }
      if (emptyEl) {
        emptyEl.hidden = visibleCount > 0;
      }
      listEl.hidden = visibleCount === 0;
    }

    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        activeCat = pill.getAttribute('data-faq-cat') || '';
        pills.forEach(function (p) {
          p.classList.toggle('is-active', p === pill);
        });
        applyFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        activeCat = '';
        if (searchInput) {
          searchInput.value = '';
        }
        pills.forEach(function (p) {
          p.classList.toggle('is-active', (p.getAttribute('data-faq-cat') || '') === '');
        });
        applyFilter();
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFaqAccordion);
  } else {
    initFaqAccordion();
  }
})();
