(function ($) {
  'use strict';

  $(function () {
    $(document).on('click', '.pbvn-media-pick', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var targetId = $btn.data('target');
      var previewId = $btn.data('preview');
      var $input = $(targetId);
      var $preview = $(previewId);
      var $clearBtn = $btn.siblings('.pbvn-media-clear');

      if (!$input.length || typeof wp === 'undefined' || !wp.media) {
        return;
      }

      var frame = wp.media({
        title: 'Chọn hình ảnh',
        button: { text: 'Sử dụng ảnh này' },
        library: { type: 'image' },
        multiple: false
      });

      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        if (attachment && attachment.url) {
          $input.val(attachment.url).trigger('change');
          if ($preview.length) {
            $preview.attr('src', attachment.url).show();
          }
          if ($clearBtn.length) {
            $clearBtn.show();
          }
        }
      });

      frame.open();
    });

    $(document).on('click', '.pbvn-media-clear', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var $input = $($btn.data('target'));
      var $preview = $($btn.data('preview'));

      if ($input.length) {
        $input.val('').trigger('change');
      }
      if ($preview.length) {
        $preview.attr('src', '').hide();
      }
      $btn.hide();
    });
  });
})(jQuery);
