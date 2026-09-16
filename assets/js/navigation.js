/**
 * header navigation.
 */

(function () {
  'use strict';

  var FOCUSABLE =
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  var toggle = document.getElementById('blackgold-menu-toggle');
  var panel = document.getElementById('blackgold-mobile-menu');

  if (!toggle || !panel) {
    return;
  }

  var desktop = window.matchMedia('(min-width: 768px)');

  function isOpen() {
    return toggle.getAttribute('aria-expanded') === 'true';
  }

  function focusable() {
    return Array.prototype.slice.call(panel.querySelectorAll(FOCUSABLE));
  }

  function open() {
    toggle.setAttribute('aria-expanded', 'true');
    panel.hidden = false;

    var items = focusable();

    if (items.length) {
      items[0].focus();
    }
  }

  function close(restoreFocus) {
    toggle.setAttribute('aria-expanded', 'false');
    panel.hidden = true;

    if (restoreFocus) {
      toggle.focus();
    }
  }

  function trapFocus(event) {
    if (event.key !== 'Tab' || !isOpen()) {
      return;
    }

    var items = focusable();

    if (!items.length) {
      return;
    }

    var first = items[0];
    var last = items[items.length - 1];
    var active = document.activeElement;

    if (event.shiftKey && (active === first || active === toggle)) {
      event.preventDefault();
      last.focus();
      return;
    }

    if (!event.shiftKey && active === last) {
      event.preventDefault();
      first.focus();
    }
  }

  toggle.addEventListener('click', function () {
    if (isOpen()) {
      close(false);
    } else {
      open();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && isOpen()) {
      close(true);
      return;
    }

    trapFocus(event);
  });

  document.addEventListener('pointerdown', function (event) {
    if (!isOpen()) {
      return;
    }

    if (panel.contains(event.target) || toggle.contains(event.target)) {
      return;
    }

    close(false);
  });

  function handleViewport(query) {
    if (query.matches && isOpen()) {
      close(false);
    }
  }

  if (typeof desktop.addEventListener === 'function') {
    desktop.addEventListener('change', handleViewport);
  } else if (typeof desktop.addListener === 'function') {
    desktop.addListener(handleViewport);
  }

  handleViewport(desktop);

  var parents = document.querySelectorAll('.md\\:block .menu-item-has-children > a');

  Array.prototype.forEach.call(parents, function (link) {
    link.addEventListener('keydown', function (event) {
      var item = link.parentElement;

      if (event.key === 'Enter' || event.key === ' ') {
        var submenu = item.querySelector('ul');

        if (submenu) {
          event.preventDefault();
          var first = submenu.querySelector(FOCUSABLE);

          if (first) {
            first.focus();
          }
        }
      }
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
      return;
    }

    var active = document.activeElement;

    if (!active) {
      return;
    }

    var item = active.closest('.menu-item-has-children');

    if (item) {
      var parentLink = item.querySelector(':scope > a');

      if (parentLink) {
        parentLink.focus();
      }
    }
  });
})();
