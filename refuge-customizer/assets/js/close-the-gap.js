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
    var SETTLE = 0.76;
    var largeSize = 0;
    var splitSize = 0;
    var restH = 0;
    var barH = 0;
    var startRingTop = -1;

    function measure() {
      if (root.classList.contains("is-settling") || finalLocked) return;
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

    function scrollY() {
      return window.pageYOffset || document.documentElement.scrollTop || 0;
    }

    function desktopMode() {
      return window.matchMedia("(min-width: 861px)").matches;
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
      var html = document.documentElement;
      var body = document.body;
      var max = Math.max(0, html.scrollHeight - window.innerHeight);
      if (target > max) target = max;
      if (target < 0) target = 0;
      var prevHtml = html.style.overflow;
      var prevBody = body ? body.style.overflow : "";
      html.style.overflow = "hidden";
      if (body) body.style.overflow = "hidden";
      var previous = html.style.scrollBehavior;
      html.style.scrollBehavior = "auto";
      window.scrollTo(0, target);
      html.style.overflow = prevHtml;
      if (body) body.style.overflow = prevBody;
      html.style.scrollBehavior = previous;
      window.scrollTo(0, target);
      window.requestAnimationFrame(function () {
        window.scrollTo(0, target);
      });
    }

    function captureSizes() {
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      if (!ring || !bar) return;
      if (!root.classList.contains("is-settling") && !stage.classList.contains("is-split")) {
        var ringBox = ring.getBoundingClientRect();
        if (largeSize < 40 && ringBox.width > 40) largeSize = ringBox.width;
        if (startRingTop < 0 && ringBox.top >= 0 && ringBox.bottom <= window.innerHeight + 1 && ringBox.width > 40) {
          startRingTop = ringBox.top;
        }
      }
      if (barH < 20) barH = bar.getBoundingClientRect().height;
      if (splitSize < 40) splitSize = desktopMode() ? targetSplitWidth() : ring.getBoundingClientRect().width;
      restH = 40 + splitSize + 40 + barH;
      root.style.setProperty("--ros-locked-top", "40px");
      root.style.setProperty("--ros-locked-gap", "40px");
      root.style.setProperty("--ros-locked-bar", Math.round(barH) + "px");
      root.style.setProperty("--ros-locked-size", Math.round(splitSize) + "px");
    }

    function clearSettleStyles() {
      var nodes = [
        root.querySelector(".ros-sticky-viewport"),
        root.querySelector(".ros-story-stage"),
        root.querySelector(".ros-scroll-rail"),
        root.querySelector(".ros-ring-wrap"),
        root.querySelector(".ros-bottom-stats-bar"),
        title,
        narrative
      ];
      var i;
      for (i = 0; i < nodes.length; i++) {
        if (!nodes[i]) continue;
        nodes[i].style.position = "";
        nodes[i].style.left = "";
        nodes[i].style.right = "";
        nodes[i].style.top = "";
        nodes[i].style.bottom = "";
        nodes[i].style.width = "";
        nodes[i].style.height = "";
        nodes[i].style.transform = "";
        nodes[i].style.transition = "";
        nodes[i].style.opacity = "";
        nodes[i].style.maxHeight = "";
      }
    }

    function raiseBar(rest, u) {
      var sticky = root.querySelector(".ros-sticky-viewport");
      var track = root.querySelector(".ros-scroll-track");
      var V = window.innerHeight;
      var C = rest < V ? rest : V;
      var y = scrollY();
      var barScreen = V + (C - V) * u;
      document.documentElement.style.overflowAnchor = "none";
      if (track) {
        var nextH = Math.max(V, y + barScreen - cache.top);
        if (Math.abs(track.getBoundingClientRect().height - nextH) > 0.5) track.style.height = nextH + "px";
      }
      sticky.style.top = "0px";
      sticky.style.height = barScreen + "px";
      sticky.style.background = "var(--ros-cream, #f7f3ec)";
      sticky.style.transition = "none";
      stage.style.height = "100%";
      return barScreen;
    }

    function layoutDesktop(u) {
      var rail = root.querySelector(".ros-scroll-rail");
      var ring = root.querySelector(".ros-ring-wrap");
      raiseBar(restH, u);
      var size = largeSize + (splitSize - largeSize) * u;
      var startTop = startRingTop >= 0 ? startRingTop : (window.innerHeight * 0.5 + 10 - largeSize / 2);
      var top = startTop + (40 - startTop) * u;
      ring.style.width = size + "px";
      ring.style.transition = "none";
      rail.style.left = (50 - 26 * u) + "%";
      rail.style.top = (top + size / 2) + "px";
      rail.style.transform = "translate(-50%, -50%)";
      rail.style.transition = "none";
      title.style.opacity = String(Math.max(0, 1 - u / 0.4));
      title.style.transform = "none";
      title.style.transition = "none";
      narrative.style.opacity = String(u < 0.12 ? 0 : Math.min(1, (u - 0.12) / 0.38));
      narrative.style.transition = "none";
      narrative.style.transform = "none";
      narrative.style.top = "40px";
      narrative.style.bottom = (barH + 40) + "px";
      narrative.style.left = "50%";
      narrative.style.right = "56px";
      narrative.style.width = "auto";
      narrative.style.maxHeight = "none";
    }

    function layoutMobile(u) {
      var rail = root.querySelector(".ros-scroll-rail");
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      narrative.style.left = "20px";
      narrative.style.right = "20px";
      narrative.style.width = "auto";
      narrative.style.maxHeight = "none";
      var endRing = Math.min(window.innerWidth * 0.46, 220);
      var size = (largeSize > 40 ? largeSize : endRing) + ((endRing - (largeSize > 40 ? largeSize : endRing)) * u);
      var narrH = narrative.scrollHeight || narrative.offsetHeight || 160;
      var bH = bar.getBoundingClientRect().height || barH || 72;
      var rest = 20 + endRing + 18 + narrH + 18 + bH;
      var barScreen = raiseBar(rest, u);
      ring.style.width = size + "px";
      ring.style.transition = "none";
      var startTop = startRingTop >= 0 ? startRingTop : Math.round(window.innerHeight * 0.44 - size / 2);
      var top = startTop + (20 - startTop) * u;
      if (top < 12) top = 12;
      rail.style.left = "50%";
      rail.style.top = (top + size / 2) + "px";
      rail.style.transform = "translate(-50%, -50%)";
      rail.style.transition = "none";
      var narrTop = top + size + 18;
      var needed = narrTop + narrH + 18 + bH;
      if (needed > barScreen) {
        var sticky = root.querySelector(".ros-sticky-viewport");
        var track = root.querySelector(".ros-scroll-track");
        var y = scrollY();
        sticky.style.height = needed + "px";
        if (track) track.style.height = Math.max(window.innerHeight, y + needed - cache.top) + "px";
      }
      narrative.style.top = narrTop + "px";
      narrative.style.bottom = "auto";
      narrative.style.left = "20px";
      narrative.style.right = "20px";
      narrative.style.width = "auto";
      narrative.style.maxHeight = "none";
      narrative.style.transform = "none";
      narrative.style.transition = "none";
      narrative.style.opacity = String(Math.min(1, u / 0.35));
      title.style.opacity = String(Math.max(0, 1 - u / 0.4));
      title.style.transform = "none";
      title.style.transition = "none";
    }

    function releaseSettle() {
      if (finalLocked) return;
      var bar = root.querySelector(".ros-bottom-stats-bar");
      var track = root.querySelector(".ros-scroll-track");
      var viewH = window.innerHeight;
      var barRect = bar.getBoundingClientRect();
      var heldBottom = barRect.bottom;
      var barOnScreen = barRect.bottom > 8 && barRect.top < viewH - 8;
      document.documentElement.style.overflowAnchor = "none";
      clearSettleStyles();
      if (track) track.style.height = "";
      root.classList.remove("is-settling");
      root.classList.add("is-final-locked");
      finalLocked = true;
      var y = scrollY();
      var docTop = root.getBoundingClientRect().top + y;
      var height = root.getBoundingClientRect().height;
      var target = docTop;
      if (barOnScreen) target = docTop + height - heldBottom;
      // The old tall-track scroll is past the shortened page. Clamping that
      // number would land at the bottom of the page, which is the mobile jump.
      var lowest = docTop + Math.max(0, height - viewH);
      if (target > lowest) target = docTop;
      scrollInstant(target);
      root.setAttribute("data-ros-settled", "1");
    }

    function syncLockedGaps() {
      if (!finalLocked || !root.hasAttribute("data-ros-settled")) return;
      if (!desktopMode()) return;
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
      captureSizes();
      var p = progress();
      var u = 0;
      if (p > SETTLE) u = (p - SETTLE) / (1 - SETTLE);
      if (u < 0) u = 0;
      if (u > 1) u = 1;
      var beat = u > 0 ? 6 : beatFor(p);
      apply(beat);
      if (u > 0) {
        root.classList.add("is-settling");
        root.style.setProperty("--ros-u", String(Math.round(u * 1000) / 1000));
        if (desktopMode()) layoutDesktop(u);
        else layoutMobile(u);
      } else if (root.classList.contains("is-settling")) {
        root.classList.remove("is-settling");
        var track = root.querySelector(".ros-scroll-track");
        if (track) track.style.height = "";
        clearSettleStyles();
      }
      if (LOCK_FINAL_FRAME && u >= 0.998) releaseSettle();
    }

    function schedule() {
      if (scheduled) return;
      scheduled = true;
      window.requestAnimationFrame(frame);
    }

    function requestMeasure() {
      if (finalLocked) {
        syncLockedGaps();
        return;
      }
      if (root.classList.contains("is-settling")) return;
      needsMeasure = true;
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
