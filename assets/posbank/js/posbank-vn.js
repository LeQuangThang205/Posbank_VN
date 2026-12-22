/* =====================================================================
 * POSBANK Việt Nam – JS dùng chung cho trang con
 * - Header đổi nền khi cuộn (trang con)
 * - Popup Bản quyền / Chính sách bảo mật
 * - Newsletter footer
 * - Form liên hệ: điền sẵn sản phẩm từ query ?product=, trạng thái gửi
 * - FAQ (details) chỉ mở 1 mục (tuỳ chọn)
 * ===================================================================== */
(function ($) {
  'use strict';

  /* ---------- 0. Menu dropdown trên desktop (trang con) ---------- */
  $(function () {
    $('.product_menu').on('mouseenter', function () {
      $(this).find('.product_dept').stop(true, true).slideDown(180);
    }).on('mouseleave', function () {
      $(this).find('.product_dept').stop(true, true).slideUp(150);
    });
  });

  /* ---------- 1. FAQ: chỉ mở một câu hỏi tại một thời điểm ---------- */
  $(document).on('click', '.pbvn-faq summary', function () {
    var $details = $(this).closest('details');
    if ($details.prop('open')) {
      $details.find('summary').attr('aria-expanded', 'false');
    } else {
      $details.find('summary').attr('aria-expanded', 'true');
    }
  });

  /* ---------- 2. Footer: popup Bản quyền / Chính sách bảo mật ---------- */
  $(function () {
    if (window.pbvnHomePopupsHandled) {
      return;
    }
    $('#pop-copy-trigger').on('click', function () {
      $('#pop-copyright').fadeIn();
    });
    $('#pop-copyright .popup__dim, #pop-copyright .close-btn').on('click', function () {
      $('#pop-copyright').fadeOut();
    });
    $('#pop-privacy-trigger').on('click', function () {
      $('#pop-privacy').fadeIn();
    });
    $('#pop-privacy .popup__dim, #pop-privacy .close-btn').on('click', function () {
      $('#pop-privacy').fadeOut();
    });
  });

  /* ---------- 3. Newsletter footer đã chuyển sang AJAX trong pbvn-frontend.js ---------- */

  /* ---------- 4. Form liên hệ: điền sẵn sản phẩm quan tâm ---------- */
  $(function () {
    var $interest = $('#pbvn_interest');
    if (!$interest.length) {
      return;
    }
    var params = new URLSearchParams(window.location.search);
    var product = params.get('product');
    if (product) {
      product = product.trim();
      var matched = false;
      $interest.find('option').each(function () {
        if ($(this).val().toLowerCase() === product.toLowerCase() || $(this).text().toLowerCase() === product.toLowerCase()) {
          $interest.val($(this).val());
          matched = true;
          return false;
        }
      });
      if (!matched && product) {
        var slug = product.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        $interest.find('option').each(function () {
          if ($(this).val() === slug) {
            $interest.val(slug);
            return false;
          }
        });
      }
      $('#pbvn_message').attr('placeholder', 'Vui lòng cho biết số lượng dự kiến, địa điểm triển khai và nhu cầu tư vấn của bạn về ' + product + '...');
    }

    var $form = $('#pbvn_lead_form');
    $form.on('submit', function () {
      var $submit = $form.find('button[type="submit"]');
      if ($submit.data('sent')) {
        return false;
      }
      $submit.data('sent', true).prop('disabled', true).text('Đang gửi...');
      return true;
    });
  });

  /* ---------- 5. Cuộn mượt tới anchor (trừ khi trình duyệt tự xử lý) ---------- */
  $(function () {
    if (!window.location.hash) {
      return;
    }
    var el = document.getElementById(window.location.hash.slice(1));
    if (el) {
      setTimeout(function () {
        el.scrollIntoView({ behavior: 'auto', block: 'start' });
      }, 80);
    }
  });
})(jQuery);
