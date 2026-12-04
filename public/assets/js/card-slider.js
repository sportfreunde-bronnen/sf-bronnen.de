/**
 * Card slider ([data-card-slider], see components/_slide-card.scss and snippets/card-slider.php)
 *
 * The row of cards is a plain scroll container with scroll snapping, so touch devices and trackpads swipe it natively.
 * This script adds what the browser does not: arrow buttons and arrow keys (one card at a time), a progress bar and
 * dragging with the mouse. The controls are hidden in the markup and only revealed here (and only if the cards do not
 * fit next to each other), so without JavaScript the visitor simply scrolls the row.
 *
 * Used for the news and the events on the start page and for "Auch interessant" on the article and event pages.
 * The filter of the news (home.js) fires "cards:change" on the row after it has shown or hidden cards.
 */
(function () {

  'use strict';

  var reducedMotion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

  function behavior() {
    return reducedMotion && reducedMotion.matches ? 'auto' : 'smooth';
  }

  function init(slider) {
    var track = slider.querySelector('[data-card-track]');
    var controls = slider.querySelector('[data-card-controls]');
    var prev = slider.querySelector('[data-card-prev]');
    var next = slider.querySelector('[data-card-next]');
    var bar = slider.querySelector('[data-card-bar]');
    if (!track || !controls || !prev || !next || !bar) {
      return;
    }

    var ticking = false;

    function visibleItems() {
      return Array.prototype.filter.call(track.children, function (item) {
        return !item.hidden;
      });
    }

    // distance from one card to the next (width of a card plus the gap)
    function pitch() {
      var items = visibleItems();
      if (items.length > 1) {
        return items[1].offsetLeft - items[0].offsetLeft;
      }
      return items.length ? items[0].offsetWidth : 0;
    }

    function update() {
      ticking = false;

      var max = track.scrollWidth - track.clientWidth;
      var scrollable = max > 1;
      controls.hidden = !scrollable;
      if (!scrollable) {
        return;
      }

      var share = track.clientWidth / track.scrollWidth;
      var left = Math.max(0, Math.min(max, track.scrollLeft));

      prev.disabled = left <= 1;
      next.disabled = left >= max - 1;
      bar.style.width = (share * 100).toFixed(2) + '%';
      bar.style.left = ((left / max) * (1 - share) * 100).toFixed(2) + '%';
    }

    function request() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }

    function go(direction) {
      var step = pitch();
      if (step > 0) {
        track.scrollTo({ left: Math.round(track.scrollLeft / step + direction) * step, behavior: behavior() });
      }
    }

    prev.addEventListener('click', function () {
      go(-1);
    });

    next.addEventListener('click', function () {
      go(1);
    });

    track.addEventListener('keydown', function (event) {
      if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
        return;
      }
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
        go(event.key === 'ArrowLeft' ? -1 : 1);
      }
    });

    // Dragging with the mouse (touch and pen scroll natively). A drag must not open the card it ends on.
    var drag = null;
    var dragged = false;

    track.addEventListener('pointerdown', function (event) {
      if (event.pointerType === 'mouse' && event.button === 0) {
        drag = { x: event.clientX, left: track.scrollLeft, moved: false };
      }
    });

    track.addEventListener('pointermove', function (event) {
      if (!drag) {
        return;
      }
      var distance = event.clientX - drag.x;
      if (!drag.moved) {
        if (Math.abs(distance) < 6) {
          return;
        }
        drag.moved = true;
        dragged = true;
        track.classList.add('is-dragging');
        if (track.setPointerCapture) {
          track.setPointerCapture(event.pointerId);
        }
      }
      track.scrollLeft = drag.left - distance;
    });

    function endDrag() {
      if (!drag) {
        return;
      }
      var moved = drag.moved;
      drag = null;
      if (!moved) {
        return;
      }
      track.classList.remove('is-dragging');
      // settle on the nearest card (the click which ends the drag is swallowed below, then the flag is reset)
      var step = pitch();
      if (step > 0) {
        track.scrollTo({ left: Math.round(track.scrollLeft / step) * step, behavior: behavior() });
      }
      window.setTimeout(function () {
        dragged = false;
      }, 0);
    }

    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);

    track.addEventListener('click', function (event) {
      if (dragged) {
        event.preventDefault();
        event.stopPropagation();
      }
    }, true);

    // the browser would start dragging the links and photos itself instead of scrolling the row
    track.addEventListener('dragstart', function (event) {
      event.preventDefault();
    });

    // the filter shows other cards: start at the first one again
    track.addEventListener('cards:change', function () {
      track.scrollLeft = 0;
      update();
    });

    track.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    window.addEventListener('load', request);

    update();
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-card-slider]'), init);

})();
