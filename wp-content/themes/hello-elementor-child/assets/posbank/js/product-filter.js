(function () {
  'use strict';

  function normText(s) {
    return String(s || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd');
  }

  function initStaticProductFilter() {
    var form = document.getElementById('pbvn-product-filter-form');
    var resultsEl = document.getElementById('pbvn-product-results');
    if (!form || !resultsEl) return;

    var catSelect = document.getElementById('pbvn-filter-cat');
    var seriesSelect = document.getElementById('pbvn-filter-series');
    var osSelect = document.getElementById('pbvn-filter-os');
    var kwInput = document.getElementById('pbvn-filter-kw');
    var resetBtn = document.getElementById('pbvn-filter-reset');
    var countEl = document.getElementById('pbvn-result-count');
    var pills = document.querySelectorAll('.pbvn-filter [data-pbvn-cat]');

    var catHrefMap = {};
    pills.forEach(function (pill) {
      var slug = pill.getAttribute('data-pbvn-cat') || '';
      var href = pill.getAttribute('href') || '';
      if (href) catHrefMap[slug] = href;
    });

    var allCards = Array.prototype.slice.call(resultsEl.querySelectorAll('.pbvn-group-card'));
    var allSections = Array.prototype.slice.call(resultsEl.querySelectorAll('.pbvn-group-section'));
    var initialCountText = countEl ? countEl.textContent : '';
    var emptyEl = null;

    function applyLocalFilter() {
      var kw = normText(kwInput ? kwInput.value.trim() : '');
      var seriesVal = seriesSelect ? seriesSelect.value : '';
      var seriesLabel = seriesSelect && seriesSelect.selectedIndex > 0
        ? normText(seriesSelect.options[seriesSelect.selectedIndex].text)
        : '';
      var osVal = osSelect ? osSelect.value : '';
      var osLabel = osSelect && osSelect.selectedIndex > 0
        ? normText(osSelect.options[osSelect.selectedIndex].text)
        : '';

      var hasLocal = Boolean(kw || seriesVal || osVal);
      var hasAny = hasLocal || Boolean(catSelect && catSelect.value);
      if (resetBtn) resetBtn.hidden = !hasAny;

      var visibleCards = 0;
      var visibleModels = 0;

      allCards.forEach(function (card) {
        var text = normText(card.textContent);
        var matchKw = !kw || text.indexOf(kw) !== -1;
        var matchSeries = !seriesVal || text.indexOf(normText(seriesVal.replace(/-/g, ' '))) !== -1 || (seriesLabel && text.indexOf(seriesLabel) !== -1);
        var matchOs = !osVal || !osLabel || text.indexOf(osLabel) !== -1 || text.indexOf(normText(osVal)) !== -1;
        var show = matchKw && matchSeries && matchOs;
        card.style.display = show ? '' : 'none';
        if (show) {
          visibleCards++;
          var variants = card.querySelectorAll('.pbvn-group-card__models li, .pbvn-model-row');
          visibleModels += variants.length ? variants.length : 1;
        }
      });

      allSections.forEach(function (sec) {
        var cardsInSec = sec.querySelectorAll('.pbvn-group-card');
        var anyVisible = false;
        for (var i = 0; i < cardsInSec.length; i++) {
          if (cardsInSec[i].style.display !== 'none') {
            anyVisible = true;
            break;
          }
        }
        sec.style.display = anyVisible ? '' : 'none';
      });

      if (countEl) {
        if (!hasLocal) {
          countEl.textContent = initialCountText;
        } else if (visibleCards === visibleModels) {
          countEl.textContent = 'Hiển thị ' + visibleCards + ' sản phẩm';
        } else {
          countEl.textContent = 'Hiển thị ' + visibleCards + ' dòng máy (' + visibleModels + ' phiên bản)';
        }
      }

      if (visibleCards === 0 && hasLocal) {
        if (!emptyEl) {
          emptyEl = document.createElement('div');
          emptyEl.className = 'pbvn-empty-state';
          emptyEl.innerHTML = '<p>Không tìm thấy sản phẩm phù hợp với bộ lọc hiện tại.</p>';
          resultsEl.appendChild(emptyEl);
        }
        emptyEl.style.display = '';
      } else if (emptyEl) {
        emptyEl.style.display = 'none';
      }
    }

    // Category dropdown navigates directly to exported static category page
    if (catSelect) {
      catSelect.addEventListener('change', function () {
        var slug = catSelect.value || '';
        if (catHrefMap[slug]) {
          window.location.href = catHrefMap[slug];
        }
      });
    }

    // Pills keep native <a href="..."> navigation (no e.preventDefault!)
    if (seriesSelect) seriesSelect.addEventListener('change', applyLocalFilter);
    if (osSelect) osSelect.addEventListener('change', applyLocalFilter);
    if (kwInput) kwInput.addEventListener('input', applyLocalFilter);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      applyLocalFilter();
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (seriesSelect) seriesSelect.value = '';
        if (osSelect) osSelect.value = '';
        if (kwInput) kwInput.value = '';
        if (catSelect && catSelect.value && catHrefMap['']) {
          window.location.href = catHrefMap[''];
          return;
        }
        applyLocalFilter();
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStaticProductFilter);
  } else {
    initStaticProductFilter();
  }
})();
