(function () {
  "use strict";

  function boot(left) {
    var roots = document.querySelectorAll(".ros-scroll-story");
    var i;
    if (!roots.length) {
      if (left > 0) window.setTimeout(function () { boot(left - 1); }, 40);
      return;
    }
    for (i = 0; i < roots.length; i++) {
      if (roots[i].getAttribute("data-ros-ready") === "1") continue;
      roots[i].setAttribute("data-ros-ready", "1");
      init(roots[i]);
    }
  }

  function init(root) {
    var stage = root.querySelector(".ros-story-stage");
    var slides = root.querySelectorAll(".ros-circle-slide");
    var stats = root.querySelectorAll(".ros-stat");
    var fill = root.querySelector(".ros-ring-fill");
    var title = root.querySelector(".ros-stage-title");
    var narrative = root.querySelector(".ros-narrative");
    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    var BASE = 4.3 / 66;
    var RINGS = [0, BASE / 3, (BASE * 2) / 3, BASE, BASE, 1, 1];
    var EDGES = [0.13, 0.26, 0.39, 0.52, 0.64, 0.76];
    var HYST = 0.012;

    var cache = { top: 0, range: 1 };
    var lastBeat = -1;
    var lastLit = -1;
    var lastSlide = -1;
    var scheduled = false;
    var needsMeasure = true;

    function measure() {
      var rect = root.getBoundingClientRect();
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      cache.top = rect.top + y;
      cache.range = Math.max(1, rect.height - window.innerHeight);
    }

    function progress() {
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      var p = (y - cache.top) / cache.range;
      if (p < 0) return 0;
      if (p > 1) return 1;
      return p;
    }

    function beatFor(p) {
      var beat = 0;
      var i;
      for (i = 0; i < EDGES.length; i++) {
        var edge = EDGES[i];
        if (lastBeat > i) edge -= HYST;
        if (p + 1e-6 >= edge) beat = i + 1;
        else break;
      }
      return beat;
    }

    function setSlide(index) {
      if (index === lastSlide) return;
      lastSlide = index;
      var n;
      for (n = 0; n < slides.length; n++) {
        var on = n === index;
        slides[n].classList.toggle("is-active", on);
        if (on) slides[n].removeAttribute("aria-hidden");
        else slides[n].setAttribute("aria-hidden", "true");
      }
    }

    function setRing(amount) {
      fill.style.strokeDashoffset = String(100 * (1 - amount));
      fill.style.opacity = amount > 0 ? "1" : "0";
    }

    function litFor(beat) {
      if (beat < 1) return 0;
      if (beat > 3) return 3;
      return beat;
    }

    function setStats(lit) {
      if (lit === lastLit) return;
      lastLit = lit;
      var s;
      for (s = 0; s < stats.length; s++) {
        var on = s < lit;
        stats[s].classList.toggle("is-on", on);
        if (on) stats[s].removeAttribute("aria-hidden");
        else stats[s].setAttribute("aria-hidden", "true");
      }
    }

    function apply(beat) {
      if (beat === lastBeat) return;
      lastBeat = beat;
      setSlide(beat > 5 ? 5 : beat);
      setRing(RINGS[beat]);
      setStats(litFor(beat));
      var split = beat >= 6;
      stage.classList.toggle("is-split", split);
      if (split) {
        narrative.removeAttribute("aria-hidden");
        title.setAttribute("aria-hidden", "true");
      } else {
        narrative.setAttribute("aria-hidden", "true");
        title.removeAttribute("aria-hidden");
      }
    }

    function frame() {
      scheduled = false;
      if (needsMeasure) {
        needsMeasure = false;
        measure();
      }
      apply(beatFor(progress()));
    }

    function schedule() {
      if (scheduled) return;
      scheduled = true;
      window.requestAnimationFrame(frame);
    }

    function requestMeasure() {
      needsMeasure = true;
      schedule();
    }

    if (reduce) {
      setSlide(5);
      setRing(1);
      setStats(3);
      stage.classList.add("is-split");
      narrative.removeAttribute("aria-hidden");
      title.removeAttribute("aria-hidden");
      return;
    }

    setRing(0);
    schedule();
    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(function () {
        root.classList.add("is-ready");
      });
    });
    window.addEventListener("scroll", schedule, { passive: true });
    window.addEventListener("resize", requestMeasure, { passive: true });
    if (window.visualViewport) {
      window.visualViewport.addEventListener("resize", requestMeasure, { passive: true });
    }
    if (typeof window.ResizeObserver === "function") {
      new window.ResizeObserver(requestMeasure).observe(root);
    }
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(requestMeasure);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () { boot(25); });
  } else {
    boot(25);
  }
})();
