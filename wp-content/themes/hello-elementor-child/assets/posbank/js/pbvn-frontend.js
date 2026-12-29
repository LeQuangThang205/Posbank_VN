(function () {
  'use strict';

  function getTodayKey() {
    var d = new Date();
    var m = String(d.getMonth() + 1).padStart(2, '0');
    var day = String(d.getDate()).padStart(2, '0');
    return d.getFullYear() + '-' + m + '-' + day;
  }

  /* ---------- 1. Global Search Overlay ---------- */
  function initSearchOverlay() {
    var overlay = document.getElementById('pbvn-search-overlay');
    if (!overlay) {
      return;
    }
    var input = document.getElementById('pbvn-global-search-input');
    var openers = document.querySelectorAll('[data-pbvn-search-open]');
    var closers = overlay.querySelectorAll('[data-pbvn-search-close]');

    function openSearch() {
      overlay.hidden = false;
      openers.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'true');
      });
      if (input) {
        setTimeout(function () {
          input.focus();
          input.select();
        }, 40);
      }
    }

    function closeSearch() {
      overlay.hidden = true;
      openers.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'false');
      });
    }

    openers.forEach(function (btn) {
      btn.addEventListener('click', openSearch);
    });
    closers.forEach(function (el) {
      el.addEventListener('click', closeSearch);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !overlay.hidden) {
        closeSearch();
      }
    });
  }

  /* ---------- 2. Popup thông báo sự kiện (localStorage theo ngày) ---------- */
  function initEventPopup() {
    var popup = document.getElementById('pbvn-event-popup');
    if (!popup) {
      return;
    }
    var storageKey = 'pbvn_popup_hide_date';
    var today = getTodayKey();

    try {
      if (window.localStorage && window.localStorage.getItem(storageKey) === today) {
        return;
      }
    } catch (e) {
      // Bỏ qua nếu trình duyệt chặn localStorage.
    }

    popup.hidden = false;

    function closePopup() {
      popup.hidden = true;
    }

    popup.querySelectorAll('[data-pbvn-popup-close]').forEach(function (el) {
      el.addEventListener('click', closePopup);
    });

    popup.querySelectorAll('[data-pbvn-popup-dismiss-today]').forEach(function (el) {
      el.addEventListener('click', function () {
        try {
          if (window.localStorage) {
            window.localStorage.setItem(storageKey, today);
          }
        } catch (e) {
          // Bỏ qua lỗi lưu trữ.
        }
        closePopup();
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !popup.hidden) {
        closePopup();
      }
    });
  }

  /* ---------- 3. Tab Bản đồ Google Maps 3 chi nhánh (/phan-phoi-viet-nam/) ---------- */
  function initBranchMapTabs() {
    var tabs = document.querySelectorAll('[data-pbvn-map-tab]');
    var panels = document.querySelectorAll('[data-pbvn-map-panel]');
    if (!tabs.length || !panels.length) {
      return;
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var key = tab.getAttribute('data-pbvn-map-tab');
        tabs.forEach(function (t) {
          var active = t === tab;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
          panel.hidden = panel.getAttribute('data-pbvn-map-panel') !== key;
        });
      });
    });
  }

  /* ---------- 4. Newsletter Footer AJAX thực tế ---------- */
  function initNewsletterForm() {
    var btn = document.getElementById('subscribeBtn');
    var input = document.getElementById('subscribeEmail');
    var msgEl = document.getElementById('pbvn-newsletter-msg');
    var cfg = window.pbvnNewsletter;
    if (!btn || !input || !cfg || !cfg.ajax_url || !cfg.nonce) {
      return;
    }

    function showMsg(text, isError) {
      if (!msgEl) {
        return;
      }
      msgEl.hidden = false;
      msgEl.textContent = text;
      msgEl.classList.toggle('is-error', Boolean(isError));
      msgEl.classList.toggle('is-success', !isError);
    }

    function submit() {
      var email = (input.value || '').trim();
      var ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      if (!ok) {
        showMsg('Vui lòng nhập địa chỉ email hợp lệ.', true);
        input.focus();
        return;
      }

      btn.disabled = true;
      var body = new FormData();
      body.append('action', 'posbank_vn_subscribe_newsletter');
      body.append('nonce', cfg.nonce);
      body.append('email', email);

      fetch(cfg.ajax_url, {
        method: 'POST',
        credentials: 'same-origin',
        body: body
      })
        .then(function (resp) {
          return resp.json();
        })
        .then(function (json) {
          if (json && json.success) {
            showMsg((json.data && json.data.message) || 'Đăng ký nhận tin thành công!', false);
            input.value = '';
          } else {
            showMsg((json && json.data && json.data.message) || 'Chưa thể đăng ký lúc này. Vui lòng thử lại.', true);
          }
        })
        .catch(function () {
          showMsg('Lỗi kết nối. Vui lòng thử lại sau.', true);
        })
        .finally(function () {
          btn.disabled = false;
        });
    }

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      submit();
    });
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        submit();
      }
    });
  }

  /* ---------- 5. Tự động điền ?model= / ?product= vào Fluent Forms & Form PHP ---------- */
  function initFormModelPrefill() {
    var params = new URLSearchParams(window.location.search);
    var model = (params.get('model') || params.get('product') || '').trim();
    if (!model) {
      var wrap = document.querySelector('[data-pbvn-prefill-model]');
      if (wrap) {
        model = (wrap.getAttribute('data-pbvn-prefill-model') || '').trim();
      }
    }
    if (!model) {
      return;
    }

    var targets = document.querySelectorAll('.pbvn-ff-model-input, input[name="product_model"], input[name="pbvn_model"]');
    targets.forEach(function (el) {
      if (!el.value) {
        el.value = model;
      }
    });
  }

  /* ---------- 6. Kiểm tra dung lượng & đuôi file <= 5MB phía client ---------- */
  function initFileUploadGuard() {
    var input = document.getElementById('pbvn_t_file');
    var errEl = document.getElementById('pbvn-file-error');
    if (!input) {
      return;
    }
    var maxBytes = parseInt(input.getAttribute('data-pbvn-max-bytes'), 10) || 5242880;
    var allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'zip'];

    function setErr(msg) {
      if (!errEl) {
        return;
      }
      if (msg) {
        errEl.textContent = msg;
        errEl.hidden = false;
      } else {
        errEl.textContent = '';
        errEl.hidden = true;
      }
    }

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) {
        setErr('');
        return;
      }
      var parts = file.name.toLowerCase().split('.');
      var ext = parts.length > 1 ? parts.pop() : '';
      if (allowedExt.indexOf(ext) === -1) {
        setErr('Định dạng không hợp lệ. Chỉ chấp nhận .jpg, .jpeg, .png, .pdf, .zip.');
        input.value = '';
        return;
      }
      if (file.size > maxBytes) {
        setErr('Dung lượng tệp vượt quá giới hạn 5MB. Vui lòng chọn tệp nhỏ hơn.');
        input.value = '';
        return;
      }
      setErr('');
    });
  }

  function initPageTabs() {
    var tabGroups = document.querySelectorAll('.page-tabs');
    if (!tabGroups.length) {
      return;
    }
    tabGroups.forEach(function (ul) {
      var links = ul.querySelectorAll('a[data-id]');
      links.forEach(function (link) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          var targetId = link.getAttribute('data-id');
          if (!targetId) {
            return;
          }
          links.forEach(function (a) {
            a.classList.remove('on');
            a.setAttribute('aria-selected', 'false');
          });
          link.classList.add('on');
          link.setAttribute('aria-selected', 'true');
          var wrap = ul.closest('.sub-page-wrap') || document;
          wrap.querySelectorAll('.page-area').forEach(function (panel) {
            if (panel.id === targetId) {
              panel.classList.add('on');
            } else {
              panel.classList.remove('on');
            }
          });
        });
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initSearchOverlay();
      initEventPopup();
      initBranchMapTabs();
      initNewsletterForm();
      initFormModelPrefill();
      initFileUploadGuard();
      initPageTabs();
    });
  } else {
    initSearchOverlay();
    initEventPopup();
    initBranchMapTabs();
    initNewsletterForm();
    initFormModelPrefill();
    initFileUploadGuard();
    initPageTabs();
  }
})();
