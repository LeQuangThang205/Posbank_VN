(function () {
  'use strict';

  function initDownloadFilter() {
    var form = document.getElementById('pbvn-download-filter-form');
    var resultsEl = document.getElementById('pbvn-dl-results');
    var cfg = window.pbvnDownloadFilter;

    if (!form || !resultsEl || !cfg || !cfg.ajax_url || !cfg.nonce) {
      return;
    }

    var typeSelect = document.getElementById('pbvn-dl-type');
    var catSelect = document.getElementById('pbvn-dl-cat');
    var productSelect = document.getElementById('pbvn-dl-product');
    var kwInput = document.getElementById('pbvn-dl-kw');
    var resetBtn = document.getElementById('pbvn-dl-reset');
    var metaEl = document.getElementById('pbvn-dl-meta');
    var countEl = document.getElementById('pbvn-dl-count');
    var loaderEl = document.getElementById('pbvn-dl-loading');
    var emptyPromptHtml = resultsEl.getAttribute('data-empty-prompt') || '';

    var debounceTimer = null;
    var activeFilterReq = 0;
    var activeCatReq = 0;

    function getState(pagedOverride) {
      return {
        type: typeSelect ? typeSelect.value : '',
        cat: catSelect ? catSelect.value : '',
        product_id: productSelect ? productSelect.value : '',
        kw: kwInput ? kwInput.value.trim() : '',
        paged: pagedOverride ? parseInt(pagedOverride, 10) || 1 : 1
      };
    }

    function syncUrl(state) {
      var params = new URLSearchParams();
      if (state.type) params.set('type', state.type);
      if (state.cat) params.set('cat', state.cat);
      if (state.product_id && state.product_id !== '0') params.set('product_id', state.product_id);
      if (state.kw) params.set('kw', state.kw);
      if (state.paged > 1) params.set('paged', String(state.paged));

      var baseUrl = cfg.page_url || window.location.pathname;
      var query = params.toString();
      var nextUrl = query ? baseUrl + '?' + query : baseUrl;

      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', nextUrl);
      }
    }

    function updateUiState(state, total) {
      var hasFilter = Boolean(state.type || state.cat || (state.product_id && state.product_id !== '0') || state.kw);
      if (metaEl) {
        metaEl.hidden = !hasFilter;
      }
      if (resetBtn) {
        resetBtn.hidden = !hasFilter;
      }
      if (countEl) {
        countEl.textContent = (hasFilter && typeof total === 'number') ? ('Hiển thị ' + total + ' tài liệu') : '';
      }
    }

    function populateProducts(products) {
      if (!productSelect) {
        return;
      }
      productSelect.innerHTML = '';

      var defaultOpt = document.createElement('option');
      defaultOpt.value = '';
      defaultOpt.textContent = 'Tên sản phẩm';
      productSelect.appendChild(defaultOpt);

      if (!Array.isArray(products)) {
        return;
      }

      products.forEach(function (item) {
        var opt = document.createElement('option');
        opt.value = String(item.id || '');
        var label = item.title || '';
        if (item.model && label.toLowerCase().indexOf(item.model.toLowerCase()) === -1) {
          label += ' (' + item.model + ')';
        }
        opt.textContent = label;
        productSelect.appendChild(opt);
      });
    }

    function loadProductsByCat(catSlug) {
      var reqId = ++activeCatReq;
      if (productSelect) {
        productSelect.disabled = true;
      }

      var body = new FormData();
      body.append('action', 'posbank_vn_get_products_by_cat');
      body.append('nonce', cfg.nonce);
      body.append('cat', catSlug || '');

      return fetch(cfg.ajax_url, {
        method: 'POST',
        credentials: 'same-origin',
        body: body
      })
        .then(function (resp) {
          return resp.json();
        })
        .then(function (json) {
          if (reqId !== activeCatReq) {
            return;
          }
          if (json && json.success && json.data) {
            populateProducts(json.data.products || []);
          }
        })
        .catch(function () {
          // Giữ nguyên danh sách hiện tại nếu lỗi mạng.
        })
        .finally(function () {
          if (reqId === activeCatReq && productSelect) {
            productSelect.disabled = false;
          }
        });
    }

    function runFilter(paged, shouldScroll) {
      var state = getState(paged);
      var hasFilter = Boolean(state.type || state.cat || (state.product_id && state.product_id !== '0') || state.kw);
      var reqId = ++activeFilterReq;

      if (!hasFilter && emptyPromptHtml) {
        resultsEl.innerHTML = emptyPromptHtml;
        resultsEl.classList.remove('is-loading');
        if (loaderEl) loaderEl.hidden = true;
        updateUiState(state, 0);
        syncUrl(state);
        return;
      }

      resultsEl.classList.add('is-loading');
      if (loaderEl) loaderEl.hidden = false;

      var body = new FormData();
      body.append('action', 'posbank_vn_filter_downloads');
      body.append('nonce', cfg.nonce);
      body.append('type', state.type);
      body.append('cat', state.cat);
      body.append('product_id', state.product_id);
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
          if (reqId !== activeFilterReq) {
            return;
          }
          if (json && json.success && json.data) {
            resultsEl.innerHTML = json.data.html || '';
            updateUiState(state, json.data.total);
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
          if (reqId === activeFilterReq) {
            resultsEl.classList.remove('is-loading');
            if (loaderEl) loaderEl.hidden = true;
          }
        });
    }

    function resetAll() {
      var hadCat = Boolean(catSelect && catSelect.value);
      if (typeSelect) typeSelect.value = '';
      if (catSelect) catSelect.value = '';
      if (productSelect) productSelect.value = '';
      if (kwInput) kwInput.value = '';

      if (hadCat) {
        loadProductsByCat('').finally(function () {
          runFilter(1, false);
        });
      } else {
        runFilter(1, false);
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearTimeout(debounceTimer);
      runFilter(1, false);
    });

    if (typeSelect) {
      typeSelect.addEventListener('change', function () {
        runFilter(1, false);
      });
    }

    if (catSelect) {
      catSelect.addEventListener('change', function () {
        if (productSelect) {
          productSelect.value = '';
        }
        var nextCat = catSelect.value;
        loadProductsByCat(nextCat);
        runFilter(1, false);
      });
    }

    if (productSelect) {
      productSelect.addEventListener('change', function () {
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

    resultsEl.addEventListener('click', function (e) {
      var pageLink = e.target.closest('.pbvn-dl-pagination a[data-paged]');
      if (pageLink) {
        e.preventDefault();
        runFilter(pageLink.getAttribute('data-paged'), true);
        return;
      }
      var inlineReset = e.target.closest('[data-pbvn-dl-reset]');
      if (inlineReset) {
        e.preventDefault();
        resetAll();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDownloadFilter);
  } else {
    initDownloadFilter();
  }
})();
