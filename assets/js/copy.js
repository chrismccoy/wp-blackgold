/**
 * click-to-copy.
 */

(function () {
  'use strict';

  var strings =
    typeof blackgoldCopy !== 'undefined'
      ? blackgoldCopy
      : { copied: 'Copied', manual: 'Select and copy' };

  var RESTORE_DELAY = 2000;

  function announcer() {
    var node = document.getElementById('blackgold-copy-status');

    if (node) {
      return node;
    }

    node = document.createElement('p');
    node.id = 'blackgold-copy-status';
    node.className = 'sr-only';
    node.setAttribute('role', 'status');
    node.setAttribute('aria-live', 'polite');
    document.body.appendChild(node);

    return node;
  }

  function flash(button, message) {
    var label = button.querySelector('.blackgold-copy__label');

    announcer().textContent = message;

    if (!label) {
      return;
    }

    if (!button.dataset.originalLabel) {
      button.dataset.originalLabel = label.textContent;
    }

    label.textContent = message;

    window.setTimeout(function () {
      label.textContent = button.dataset.originalLabel;
    }, RESTORE_DELAY);
  }

  function selectFallback(button) {
    var target = button.querySelector('.blackgold-copy__label') || button;
    var range = document.createRange();
    var selection = window.getSelection();

    range.selectNodeContents(target);
    selection.removeAllRanges();
    selection.addRange(range);

    announcer().textContent = strings.manual;
  }

  document.addEventListener('click', function (event) {
    var button = event.target.closest('.blackgold-copy');

    if (!button) {
      return;
    }

    var value = button.getAttribute('data-copy');

    if (!value) {
      return;
    }

    event.preventDefault();

    if (!navigator.clipboard || !window.isSecureContext) {
      selectFallback(button);
      return;
    }

    navigator.clipboard.writeText(value).then(
      function () {
        flash(button, strings.copied);
      },
      function () {
        selectFallback(button);
      }
    );
  });
})();
