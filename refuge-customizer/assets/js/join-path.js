/**
 * Align Join Path flowers to the dashed path at each step title’s vertical center.
 * HTML flowers stay round; this only sets left/top so they sit on the dash.
 */
(function () {
  function placeFlowers(section) {
    var svg = section.querySelector('.refuge-join-path__trail--desktop');
    var path = svg && svg.querySelector('.refuge-join-path__dash');
    if (!svg || !path || typeof path.getTotalLength !== 'function') {
      return;
    }

    // Mobile uses the left rail (CSS already centers flowers).
    if (window.matchMedia('(max-width: 899px)').matches) {
      section.querySelectorAll('.refuge-join-path__flower').forEach(function (flower) {
        flower.style.left = '';
        flower.style.top = '';
      });
      return;
    }

    var vb = svg.viewBox.baseVal;
    var svgRect = svg.getBoundingClientRect();
    if (!vb || vb.width <= 0 || vb.height <= 0 || svgRect.width <= 0 || svgRect.height <= 0) {
      return;
    }

    var pathLen = path.getTotalLength();
    var steps = section.querySelectorAll('.refuge-join-path__step');
    var sampleCount = 240;

    steps.forEach(function (step) {
      var flower = step.querySelector('.refuge-join-path__flower');
      var heading = step.querySelector('.refuge-join-path__heading');
      var rail = step.querySelector('.refuge-join-path__rail');
      if (!flower || !heading || !rail) {
        return;
      }

      var headingRect = heading.getBoundingClientRect();
      var targetY = headingRect.top + headingRect.height / 2;
      var bestLen = 0;
      var bestDist = Infinity;
      var i;

      for (i = 0; i <= sampleCount; i++) {
        var pt = path.getPointAtLength((pathLen * i) / sampleCount);
        var screenY = svgRect.top + ((pt.y - vb.y) / vb.height) * svgRect.height;
        var dist = Math.abs(screenY - targetY);
        if (dist < bestDist) {
          bestDist = dist;
          bestLen = (pathLen * i) / sampleCount;
        }
      }

      var point = path.getPointAtLength(bestLen);
      var screenX = svgRect.left + ((point.x - vb.x) / vb.width) * svgRect.width;
      var screenY2 = svgRect.top + ((point.y - vb.y) / vb.height) * svgRect.height;
      var railRect = rail.getBoundingClientRect();
      if (railRect.width <= 0 || railRect.height <= 0) {
        return;
      }

      flower.style.left = ((screenX - railRect.left) / railRect.width) * 100 + '%';
      flower.style.top = ((screenY2 - railRect.top) / railRect.height) * 100 + '%';
      flower.style.transform = 'translate(-50%, -50%)';
    });
  }

  function placeAll() {
    document.querySelectorAll('.refuge-join-path').forEach(placeFlowers);
  }

  var scheduled = false;
  function schedule() {
    if (scheduled) {
      return;
    }
    scheduled = true;
    window.requestAnimationFrame(function () {
      scheduled = false;
      placeAll();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', placeAll);
  } else {
    placeAll();
  }

  window.addEventListener('resize', schedule);
  window.addEventListener('load', placeAll);

  if (typeof ResizeObserver !== 'undefined') {
    document.querySelectorAll('.refuge-join-path').forEach(function (section) {
      new ResizeObserver(schedule).observe(section);
    });
  }
})();
