(function () {
  "use strict";

  // Set to false and refresh to restore the original end-frame circle position.
  var LOCK_FINAL_FRAME = true;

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
    var green = root.querySelector(".ros-ring-fill--green");
    var yellow = root.querySelector(".ros-ring-fill--yellow");
    var title = root.querySelector(".ros-stage-title");
    var narrative = root.querySelector(".ros-narrative");
    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    var GREEN = 4.3 / 100;
    var RED = 66 / 100;
    var GREEN_RINGS = [0, GREEN / 3, (GREEN * 2) / 3, GREEN, GREEN, GREEN, GREEN];
    var RED_RINGS = [0, 0, 0, 0, 0, RED, RED];
    var EDGES = [0.13, 0.26, 0.39, 0.52, 0.64, 0.76];
    var HYST = 0.012;

    var cache = { top: 0, range: 1 };
    var lastBeat = -1;
    var lastLit = -1;
    var lastSlide = -1;
    var scheduled = false;
    var needsMeasure = true;
    var finalLocked = false;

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

    function paint(el, amount) {
      if (!el) return;
      el.style.strokeDashoffset = String(100 * (1 - amount));
      el.style.opacity = amount > 0 ? "1" : "0";
    }

    function setRing(beat) {
      paint(green, GREEN_RINGS[beat]);
      paint(yellow, RED_RINGS[beat]);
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

    function targetSplitWidth() {
      var probe = document.createElement("div");
      probe.style.cssText = "position:absolute;left:0;top:0;width:min(32vw,42dvh,400px);height:0;visibility:hidden;pointer-events:none;";
      root.appendChild(probe);
      var width = probe.getBoundingClientRect().width;
      root.removeChild(probe);
      return width;
    }

    function scrollInstant(target) {
      var style = document.documentElement.style;
      var previous = style.scrollBehavior;
      style.scrollBehavior = "auto";
      window.scrollTo(0, target < 0 ? 0 : target);
      style.scrollBehavior = previous;
    }

    function lockFinalFrame() {
      if (!LOCK_FINAL_FRAME || finalLocked || reduce) return;
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      var sticky = root.querySelector(".ros-sticky-viewport");
      if (!ring || !bar || !sticky) return;

      var desktop = window.matchMedia("(min-width: 861px)").matches;
      var barBottom = bar.getBoundingClientRect().bottom;
      var visualTop = sticky.getBoundingClientRect().top;
      var barH = bar.getBoundingClientRect().height;
      var size = desktop ? targetSplitWidth() : ring.getBoundingClientRect().width;
      if (desktop && size < 40) return;

      root.style.setProperty("--ros-locked-top", "40px");
      root.style.setProperty("--ros-locked-gap", "40px");
      root.style.setProperty("--ros-locked-bar", Math.round(barH) + "px");
      root.style.setProperty("--ros-locked-size", Math.round(size) + "px");
      root.classList.add("is-final-locked");
      finalLocked = true;

      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      var docTop = root.getBoundingClientRect().top + y;
      var height = root.getBoundingClientRect().height;
      var target = docTop - visualTop;
      if (desktop && height + 1 < window.innerHeight) {
        target = docTop + height - barBottom;
      }
      scrollInstant(target);
      root.setAttribute("data-ros-settled", "1");
    }

    function syncLockedGaps() {
      if (!finalLocked || !root.hasAttribute("data-ros-settled")) return;
      if (!window.matchMedia("(min-width: 861px)").matches) return;
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      if (!ring || !bar) return;
      var size = ring.getBoundingClientRect().width;
      if (size < 40) return;
      root.style.setProperty("--ros-locked-size", Math.round(size) + "px");
      root.style.setProperty("--ros-locked-bar", Math.round(bar.getBoundingClientRect().height) + "px");
    }

    function apply(beat) {
      if (beat === lastBeat) return;
      lastBeat = beat;
      setSlide(beat > 5 ? 5 : beat);
      setRing(beat);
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
      if (finalLocked) return;
      if (needsMeasure) {
        needsMeasure = false;
        measure();
      }
      var beat = beatFor(progress());
      apply(beat);
      if (beat >= 6) lockFinalFrame();
    }

    function schedule() {
      if (scheduled) return;
      scheduled = true;
      window.requestAnimationFrame(frame);
    }

    function requestMeasure() {
      needsMeasure = true;
      syncLockedGaps();
      schedule();
    }

    if (reduce) {
      setSlide(5);
      setRing(6);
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
