/**
 *  meta box interactions.
 */

(function ($) {
  'use strict';

  var strings =
    typeof blackgoldAdmin !== 'undefined'
      ? blackgoldAdmin
      : { confirmRemove: 'Remove this row?', rowLabel: 'Row' };

  function reindex($repeater) {
    var key = $repeater.data('key');

    $repeater
      .find('.blackgold-repeater__rows > .blackgold-repeater__row')
      .each(function (index) {
        var $row = $(this);

        $row.find('.blackgold-repeater__number').text(index + 1);

        $row.find('input, textarea, select').each(function () {
          var $field = $(this);
          var name = $field.attr('name');
          var id = $field.attr('id');

          if (name) {
            var open = name.indexOf('[' + key + '][');

            if (open !== -1) {
              var start = open + ('[' + key + '][').length;
              var end = name.indexOf(']', start);

              if (end !== -1) {
                $field.attr(
                  'name',
                  name.slice(0, start) + index + name.slice(end)
                );
              }
            }
          }

          if (id) {
            var prefix = 'blackgold-field-' + key + '-';

            if (id.indexOf(prefix) === 0) {
              var remainder = id.slice(prefix.length);
              var dash = remainder.indexOf('-');

              if (dash !== -1) {
                var newId = prefix + index + remainder.slice(dash);
                var $label = $row.find('label[for="' + id + '"]');

                $field.attr('id', newId);
                $label.attr('for', newId);
              }
            }
          }
        });
      });
  }

  function addRow($repeater) {
    var $template = $repeater.find('.blackgold-repeater__template');
    var $clone = $template.children('.blackgold-repeater__row').first().clone();

    $clone.find('input, textarea, select').prop('disabled', false).val('');

    $repeater.find('.blackgold-repeater__rows').append($clone);

    reindex($repeater);

    $clone.find('input, textarea').first().trigger('focus');
  }

  function removeRow($row) {
    var $repeater = $row.closest('.blackgold-repeater');

    if (!window.confirm(strings.confirmRemove)) {
      return;
    }

    $row.remove();
    reindex($repeater);
  }

  function initSortable($repeater) {
    var $rows = $repeater.find('.blackgold-repeater__rows');

    if (!$.fn.sortable) {
      return;
    }

    $rows.sortable({
      handle: '.blackgold-repeater__handle',
      placeholder: 'blackgold-repeater__placeholder',
      forcePlaceholderSize: true,
      axis: 'y',
      tolerance: 'pointer',
      start: function (event, ui) {
        ui.item.addClass('is-dragging');
      },
      stop: function (event, ui) {
        ui.item.removeClass('is-dragging');
        reindex($repeater);
      },
    });
  }

  function syncTemplateBoxes() {
    var $select = $('#page_template');

    if (!$select.length) {
      return;
    }

    var current = $select.val();

    $('.blackgold-meta[data-template]').each(function () {
      var $meta = $(this);
      var matches = $meta.data('template') === current;
      var $postbox = $meta.closest('.postbox');

      $meta.prop('hidden', !matches);

      if ($postbox.length) {
        $postbox.toggle(matches);
      }
    });
  }

  $(function () {
    $('.blackgold-repeater').each(function () {
      initSortable($(this));
    });

    $(document).on('click', '.blackgold-repeater__add', function (event) {
      event.preventDefault();
      addRow($(this).closest('.blackgold-repeater'));
    });

    $(document).on('click', '.blackgold-repeater__remove', function (event) {
      event.preventDefault();
      removeRow($(this).closest('.blackgold-repeater__row'));
    });

    syncTemplateBoxes();
    $(document).on('change', '#page_template', syncTemplateBoxes);
  });
})(jQuery);
