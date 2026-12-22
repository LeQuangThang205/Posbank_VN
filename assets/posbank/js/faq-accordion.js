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
    /* ---------- 1. Đóng/mở Accordion ARIA ---------- */
    document.addEventListener('click', function (e) {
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
