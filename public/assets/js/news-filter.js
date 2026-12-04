/**
 * Topic filter of the article overviews ([data-news-filter], see snippets/news-filter.php and components/_articles.scss)
 *
 * The page itself filters its grid (Shuffle) when a chip is clicked. This script takes care of the filter bar: it marks
 * the clicked chip as active (class "active" and aria-pressed), and on small screens, where the chips are one row to swipe,
 * it brings the active chip into view and tells the style sheet whether more chips are hidden at the start or the end
 * of the row (classes "has-more-start" and "has-more-end" fade the edges).
 */
(function () {

  'use strict';

  var reducedMotion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

  function init(nav) {
    var list = nav.querySelector('.news-filter-list');
    if (!list) {
      return;
    }

    function updateEdges() {
      var max = list.scrollWidth - list.clientWidth;
      nav.classList.toggle('has-more-start', list.scrollLeft > 4);
      nav.classList.toggle('has-more-end', list.scrollLeft < max - 4);
    }

    // scrolls the row (never the page) so that the chip is centered
    function reveal(chip, animate) {
      if (list.scrollWidth <= list.clientWidth) {
        return;
      }
      var left = chip.offsetLeft - (list.clientWidth - chip.offsetWidth) / 2;
      var smooth = animate && !(reducedMotion && reducedMotion.matches);
      list.scrollTo({ left: Math.max(0, left), behavior: smooth ? 'smooth' : 'auto' });
    }

    list.addEventListener('click', function (event) {
      var chip = event.target.closest('[data-group]');
      if (!chip || !list.contains(chip)) {
        return;
      }
      Array.prototype.forEach.call(list.querySelectorAll('[data-group]'), function (other) {
        var active = other === chip;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      reveal(chip, true);
    });

    list.addEventListener('scroll', updateEdges, { passive: true });
    window.addEventListener('resize', updateEdges);
    // the widths change when the web font is loaded
    window.addEventListener('load', function () {
      var current = list.querySelector('.active');
      if (current) {
        reveal(current, false);
      }
      updateEdges();
    });

    var active = list.querySelector('.active');
    if (active) {
      reveal(active, false);
    }
    updateEdges();
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-news-filter]'), init);

})();
