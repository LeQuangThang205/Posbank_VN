(function () {
  'use strict';

  function initProductFilter() {
    var form = document.getElementById('pbvn-product-filter-form');
    var resultsEl = document.getElementById('pbvn-product-results');
    var cfg = window.pbvnProductFilter;

    if (!form || !resultsEl || !cfg || !cfg.ajax_url || !cfg.nonce) {
      return;
    }

    var catSelect = document.getElementById('pbvn-filter-cat');
    var seriesSelect = document.getElementById('pbvn-filter-series');
    var osSelect = document.getElementById('pbvn-filter-os');
    var kwInput = document.getElementById('pbvn-filter-kw');
    var resetBtn = document.getElementById('pbvn-filter-reset');
    var countEl = document.getElementById('pbvn-result-count');
    var loaderEl = document.getElementById('pbvn-loading-indicator');
    var showcaseEl = document.getElementById('pbvn-catalog-showcase');
    var pills = document.querySelectorAll('.pbvn-filter [data-pbvn-cat]');

    var debounceTimer = null;
    var activeRequest = 0;

    function getState(pagedOverride) {
      return {
        cat: catSelect ? catSelect.value : '',
        series: seriesSelect ? seriesSelect.value : '',
        os: osSelect ? osSelect.value : '',
        kw: kwInput ? kwInput.value.trim() : '',
        paged: pagedOverride ? parseInt(pagedOverride, 10) || 1 : 1
      };
    }

    function syncPills(catSlug) {
      pills.forEach(function (pill) {
        if ((pill.getAttribute('data-pbvn-cat') || '') === catSlug) {
          pill.classList.add('is-active');
        } else {
          pill.classList.remove('is-active');
        }
      });
    }

    function syncUrl(state) {
      var params = new URLSearchParams();
      if (state.cat) params.set('cat', state.cat);
      if (state.series) params.set('series', state.series);
      if (state.os) params.set('os', state.os);
      if (state.kw) params.set('kw', state.kw);
      if (state.paged > 1) params.set('paged', String(state.paged));

      var baseUrl = cfg.archive_url || window.location.pathname;
      var query = params.toString();
      var nextUrl = query ? baseUrl + '?' + query : baseUrl;

      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', nextUrl);
      }
    }

    function updateUiState(state, foundPosts) {
      var hasFilter = Boolean(state.cat || state.series || state.os || state.kw);
      var hideShowcase = Boolean(state.series || state.os || state.kw);

      if (resetBtn) {
        resetBtn.hidden = !hasFilter;
      }
      if (showcaseEl) {
        showcaseEl.hidden = hideShowcase;
      }
      if (countEl && typeof foundPosts === 'number') {
        countEl.textContent = 'Hiển thị ' + foundPosts + ' sản phẩm';
      }
      syncPills(state.cat);
    }

    function runFilter(paged, shouldScroll) {
      var state = getState(paged);
      var reqId = ++activeRequest;

      resultsEl.classList.add('is-loading');
      if (loaderEl) loaderEl.hidden = false;

      var body = new FormData();
      body.append('action', 'posbank_vn_filter_products');
      body.append('nonce', cfg.nonce);
      body.append('cat', state.cat);
      body.append('series', state.series);
      body.append('os', state.os);
      body.append('kw', state.kw);
      body.append('paged', String(state.paged));

      fetch(cfg.ajax_url, {
        method: 'POST',
        credentials: 'same-origin',
        body: body
      })
        .then(function (resp) {
          return resp.json();
        })
        .then(function (json) {
          if (reqId !== activeRequest) {
            return;
          }
          if (json && json.success && json.data) {
            resultsEl.innerHTML = json.data.html || '';
            updateUiState(state, json.data.found_posts);
            syncUrl(state);
            if (shouldScroll) {
              form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          }
        })
        .catch(function () {
          // Giữ nguyên HTML hiện tại nếu lỗi mạng.
        })
        .finally(function () {
          if (reqId === activeRequest) {
            resultsEl.classList.remove('is-loading');
            if (loaderEl) loaderEl.hidden = true;
          }
        });
    }

    function resetAll() {
      if (catSelect) catSelect.value = '';
      if (seriesSelect) seriesSelect.value = '';
      if (osSelect) osSelect.value = '';
      if (kwInput) kwInput.value = '';
      runFilter(1, false);
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearTimeout(debounceTimer);
      runFilter(1, false);
    });

    if (catSelect) {
      catSelect.addEventListener('change', function () {
        runFilter(1, false);
      });
    }
    if (seriesSelect) {
      seriesSelect.addEventListener('change', function () {
        runFilter(1, false);
      });
    }
    if (osSelect) {
      osSelect.addEventListener('change', function () {
        runFilter(1, false);
      });
    }
    if (kwInput) {
      kwInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
          runFilter(1, false);
        }, 350);
      });
    }
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        resetAll();
      });
    }

    pills.forEach(function (pill) {
      pill.addEventListener('click', function (e) {
        e.preventDefault();
        if (catSelect) {
          catSelect.value = pill.getAttribute('data-pbvn-cat') || '';
        }
        runFilter(1, false);
      });
    });

    resultsEl.addEventListener('click', function (e) {
      var pageLink = e.target.closest('.pbvn-ajax-pagination a[data-paged]');
      if (pageLink) {
        e.preventDefault();
        runFilter(pageLink.getAttribute('data-paged'), true);
        return;
      }
      var inlineReset = e.target.closest('[data-pbvn-reset-filters]');
      if (inlineReset) {
        e.preventDefault();
        resetAll();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProductFilter);
  } else {
    initProductFilter();
  }
})();
