(function ($) {
  'use strict';

  // Správa výběru obrázků z WordPress Knihovny médií v nastavení šablony.
  $(document).on('click', '.zarat-media-select', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.zarat-media-picker');
    var $input = $wrap.find('.zarat-media-id');
    var $preview = $wrap.find('.zarat-media-preview');
    var $remove = $wrap.find('.zarat-media-remove');

    if (typeof wp === 'undefined' || !wp.media) {
      return;
    }

    var frame = wp.media({
      title: 'Vyberte nebo nahrajte fotografii',
      button: { text: 'Použít fotografii' },
      multiple: false
    });

    frame.on('select', function () {
      var attachment = frame.state().get('selection').first().toJSON();
      $input.val(attachment.id);
      var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
      var safeUrl = typeof url === 'string' && /^(https?:\/\/|\/)/i.test(url) ? url : '';
      if (safeUrl) {
        var $img = $('<img />', {
          src: safeUrl,
          alt: ''
        }).css({
          maxWidth: '240px',
          height: 'auto',
          borderRadius: '6px',
          border: '1px solid #dcdcde'
        });
        $preview.empty().append($img);
      }
      $remove.show();
    });

    frame.open();
  });

  $(document).on('click', '.zarat-media-remove', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.zarat-media-picker');
    $wrap.find('.zarat-media-id').val('0');
    $wrap.find('.zarat-media-preview').empty().append(
      $('<span />', {
        'class': 'zarat-media-empty',
        text: 'Zatím není vybrána vlastní fotografie (zobrazuje se výchozí ilustrace šablony).'
      })
    );
    $(this).hide();
  });

  // Bezpečné potvrzení akcí přes data-atribut bez inline JS.
  $(document).on('click', '[data-zarat-confirm]', function (e) {
    var message = $(this).attr('data-zarat-confirm');
    if (message && !window.confirm(message)) {
      e.preventDefault();
    }
  });

  // Naplnění hodnoty ceny při kliknutí na "Rychlé úpravy" v seznamu jídel.
  if (typeof inlineEditPost !== 'undefined') {
    var wpInlineEdit = inlineEditPost.edit;
    inlineEditPost.edit = function (id) {
      wpInlineEdit.apply(this, arguments);
      var postId = 0;
      if (typeof id === 'object') {
        postId = parseInt(this.getId(id), 10);
      }
      if (postId > 0) {
        var $row = $('#post-' + postId);
        var price = $row.find('.zarat-col-price').data('price');
        var $editRow = $('#edit-' + postId);
        $editRow.find('.zarat-quick-price').val(price !== undefined ? price : '');
      }
    };
  }
})(jQuery);
