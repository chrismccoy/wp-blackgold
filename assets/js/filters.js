(function () {
  'use strict';

  var ACTIVE = ['bg-accent', 'text-ink', 'font-semibold'];
  var INACTIVE = ['bg-white/10', 'hover:bg-white/20'];

  function setActivePill(pills, current) {
    Array.prototype.forEach.call(pills, function (pill) {
      var isActive = pill === current;

      ACTIVE.forEach(function (name) {
        pill.classList.toggle(name, isActive);
      });

      INACTIVE.forEach(function (name) {
        pill.classList.toggle(name, !isActive);
      });

      pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
  }

  function initIndexFilters() {
    var group = document.getElementById('blackgold-filters');
    var grid = document.getElementById('blackgold-grid');
    var pagination = document.getElementById('blackgold-pagination');
    var announce = document.getElementById('blackgold-filter-status');

    if (!group || !grid || typeof blackgoldFilters === 'undefined') {
      return;
    }

    var pills = group.querySelectorAll('[data-filter]');
    var request = 0;

    function load(slug, page, label, push, href) {
      var ticket = ++request;
      var url =
        blackgoldFilters.endpoint +
        '?category=' +
        encodeURIComponent(slug) +
        '&page=' +
        encodeURIComponent(page);

      grid.setAttribute('aria-busy', 'true');
      grid.classList.add('opacity-50');

      window
        .fetch(url, {
          credentials: 'same-origin',
          headers: { 'X-WP-Nonce': blackgoldFilters.nonce },
        })
        .then(function (response) {
          if (!response.ok) {
            throw new Error('Request failed');
          }

          return response.json();
        })
        .then(function (data) {
          if (ticket !== request) {
            return;
          }

          grid.innerHTML = data.html;

          if (pagination) {
            pagination.innerHTML = data.pagination || '';
          }

          grid.setAttribute('aria-busy', 'false');
          grid.classList.remove('opacity-50');

          if (announce) {
            announce.textContent = slug
              ? blackgoldFilters.announce
                  .replace('%1$d', data.found)
                  .replace('%2$s', label)
              : blackgoldFilters.announceAll.replace('%d', data.found);
          }

          if (push) {
            window.history.pushState(
              { slug: slug, page: page, label: label },
              '',
              href
            );
          }
        })
        .catch(function () {
          window.location.href = href;
        });
    }

    group.addEventListener('click', function (event) {
      var pill = event.target.closest('[data-filter]');

      if (!pill || !group.contains(pill)) {
        return;
      }

      event.preventDefault();

      setActivePill(pills, pill);

      load(
        pill.getAttribute('data-filter') || '',
        1,
        pill.textContent.trim(),
        true,
        pill.getAttribute('href')
      );
    });

    if (pagination) {
      pagination.addEventListener('click', function (event) {
        var link = event.target.closest('a[href]');

        if (!link) {
          return;
        }

        var active = group.querySelector('[aria-pressed="true"]');
        var slug = active ? active.getAttribute('data-filter') || '' : '';
        var label = active ? active.textContent.trim() : '';
        var page = pageFromUrl(link.getAttribute('href'));

        if (!page) {
          return;
        }

        event.preventDefault();
        load(slug, page, label, true, link.getAttribute('href'));
        grid.scrollIntoView({ block: 'start' });
      });
    }

    window.addEventListener('popstate', function (event) {
      var state = event.state;

      if (!state || typeof state.slug === 'undefined') {
        return;
      }

      var pill = group.querySelector('[data-filter="' + state.slug + '"]');

      if (pill) {
        setActivePill(pills, pill);
      }

      load(state.slug, state.page || 1, state.label || '', false, window.location.href);
    });

    function pageFromUrl(href) {
      var parsed;

      try {
        parsed = new URL(href, window.location.origin);
      } catch (error) {
        return 0;
      }

      var queryPage = parsed.searchParams.get('paged');

      if (queryPage) {
        return parseInt(queryPage, 10) || 0;
      }

      var segments = parsed.pathname.split('/').filter(Boolean);
      var index = segments.lastIndexOf('page');

      if (index !== -1 && segments.length > index + 1) {
        return parseInt(segments[index + 1], 10) || 0;
      }

      return 1;
    }
  }

  function initDownloadFilters() {
    var group = document.getElementById('blackgold-download-filters');
    var grid = document.getElementById('blackgold-download-grid');
    var empty = document.getElementById('blackgold-download-empty');

    if (!group || !grid) {
      return;
    }

    var pills = group.querySelectorAll('[data-filter]');
    var cards = grid.querySelectorAll('[data-cat]');

    group.addEventListener('click', function (event) {
      var pill = event.target.closest('[data-filter]');

      if (!pill || !group.contains(pill)) {
        return;
      }

      var slug = pill.getAttribute('data-filter') || '';
      var visible = 0;

      setActivePill(pills, pill);

      Array.prototype.forEach.call(cards, function (card) {
        var matches = !slug || card.getAttribute('data-cat') === slug;

        card.hidden = !matches;

        if (matches) {
          visible += 1;
        }
      });

      if (empty) {
        empty.hidden = visible !== 0;

        if (visible === 0 && typeof blackgoldFilters !== 'undefined') {
          empty.textContent = blackgoldFilters.emptyText;
        }
      }
    });
  }

  initIndexFilters();
  initDownloadFilters();
})();
