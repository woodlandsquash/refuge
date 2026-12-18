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
    var inSettle = false;
    var SETTLE = 0.76;
    var largeSize = 0;
    var splitSize = 0;
    var restH = 0;
    var barH = 0;
    var startRingTop = -1;
    var barStart = -1;
    var narrCached = 0;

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

    function commitScroll(y) {
      var html = document.documentElement;
      var max = Math.max(0, (html.scrollHeight || 0) - window.innerHeight);
      if (y > max) y = max;
      if (y < 0) y = 0;
      var prevBehavior = html.style.scrollBehavior;
      html.style.scrollBehavior = "auto";
      window.scrollTo(0, y);
      if (document.scrollingElement) document.scrollingElement.scrollTop = y;
      html.style.scrollBehavior = prevBehavior;
    }

    function captureSizes() {
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      if (!ring || !bar) return;
      if (!root.classList.contains("is-settling") && !stage.classList.contains("is-split")) {
        var ringBox = ring.getBoundingClientRect();
        if (largeSize < 40 && ringBox.width > 40) largeSize = ringBox.width;
        if (startRingTop < 0 && ringBox.top >= 0 && ringBox.bottom <= window.innerHeight + 1 && ringBox.width > 40) {
          startRingTop = ringBox.top - stage.getBoundingClientRect().top;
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
        nodes[i].style.margin = "";
        nodes[i].style.maxWidth = "";
        nodes[i].style.transform = "";
        nodes[i].style.transition = "";
        nodes[i].style.opacity = "";
        nodes[i].style.maxHeight = "";
      }
    }

    function placeBar(bar, originTop, u, endBarTop) {
      if (!bar) return;
      if (barStart < 0) barStart = bar.getBoundingClientRect().top - originTop;
      var barTop = barStart + (endBarTop - barStart) * u;
      bar.style.top = barTop + "px";
      bar.style.bottom = "auto";
      bar.style.transition = "none";
    }

    function layoutDesktop(u) {
      var rail = root.querySelector(".ros-scroll-rail");
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      var origin = stage.getBoundingClientRect();
      var size = largeSize + (splitSize - largeSize) * u;
      var startTop = startRingTop >= 0 ? startRingTop : (origin.height * 0.5 + 10 - largeSize / 2);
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
      narrative.style.bottom = "auto";
      narrative.style.height = splitSize + "px";
      narrative.style.left = "50%";
      narrative.style.right = "56px";
      narrative.style.width = "auto";
      narrative.style.maxHeight = "none";
      placeBar(bar, origin.top, u, 40 + splitSize + 40);
    }

    function layoutMobile(u) {
      var rail = root.querySelector(".ros-scroll-rail");
      var ring = root.querySelector(".ros-ring-wrap");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      var origin = stage.getBoundingClientRect();
      narrative.style.left = "20px";
      narrative.style.right = "20px";
      narrative.style.width = "auto";
      narrative.style.bottom = "auto";
      narrative.style.maxHeight = "none";
      narrative.style.height = "auto";
      if (!narrCached) narrCached = narrative.scrollHeight || narrative.offsetHeight || 160;
      var endRing = Math.min(window.innerWidth * 0.46, 220);
      var from = largeSize > 40 ? largeSize : endRing;
      var size = from + (endRing - from) * u;
      ring.style.width = size + "px";
      ring.style.transition = "none";
      var startTop = startRingTop >= 0 ? startRingTop : Math.round(origin.height * 0.44 - from / 2);
      var top = startTop + (20 - startTop) * u;
      if (top < 12) top = 12;
      rail.style.left = "50%";
      rail.style.top = (top + size / 2) + "px";
      rail.style.transform = "translate(-50%, -50%)";
      rail.style.transition = "none";
      narrative.style.top = (top + size + 18) + "px";
      narrative.style.height = narrCached + "px";
      narrative.style.transform = "none";
      narrative.style.transition = "none";
      narrative.style.opacity = String(Math.min(1, u / 0.35));
      title.style.opacity = String(Math.max(0, 1 - u / 0.4));
      title.style.transform = "none";
      title.style.transition = "none";
      placeBar(bar, origin.top, u, 20 + endRing + 18 + narrCached + 18);
    }

    function pinBox(el, origin) {
      if (!el) return;
      var r = el.getBoundingClientRect();
      if (r.width < 1 && r.height < 1) return;
      el.style.position = "absolute";
      el.style.margin = "0";
      el.style.transform = "none";
      el.style.transition = "none";
      el.style.right = "auto";
      el.style.bottom = "auto";
      el.style.maxWidth = "none";
      el.style.maxHeight = "none";
      el.style.left = (r.left - origin.left) + "px";
      el.style.top = (r.top - origin.top) + "px";
      el.style.width = r.width + "px";
      el.style.height = r.height + "px";
    }

    function tighten(el, marker, targetTop, targetLeft) {
      if (!el || !marker) return;
      var now = marker.getBoundingClientRect();
      var top = parseFloat(el.style.top);
      var left = parseFloat(el.style.left);
      if (top !== top || left !== left) return;
      el.style.top = (top + targetTop - now.top) + "px";
      el.style.left = (left + targetLeft - now.left) + "px";
    }

    function releaseSettle(preserveView) {
      if (finalLocked) return;
      var sticky = root.querySelector(".ros-sticky-viewport");
      var track = root.querySelector(".ros-scroll-track");
      var rail = root.querySelector(".ros-scroll-rail");
      var bar = root.querySelector(".ros-bottom-stats-bar");
      var ring = root.querySelector(".ros-ring-wrap");
      if (!sticky || !ring || !bar) return;
      var ringBox = ring.getBoundingClientRect();
      var barBox = bar.getBoundingClientRect();
      var titleBox = title.getBoundingClientRect();
      var narrBox = narrative.getBoundingClientRect();
      var ringBefore = ringBox.top;
      var barBefore = barBox.top;
      var titleBefore = titleBox.top;
      var stickyBefore = sticky.getBoundingClientRect().top;
      var titleOpacity = title.style.opacity;
      var origin = stage.getBoundingClientRect();
      var gutter = window.innerWidth - document.documentElement.clientWidth;
      pinBox(rail, origin);
      pinBox(title, origin);
      pinBox(narrative, origin);
      pinBox(bar, origin);
      if (titleOpacity) title.style.opacity = titleOpacity;
      var pass;
      for (pass = 0; pass < 3; pass++) {
        tighten(rail, ring, ringBefore, ringBox.left);
        tighten(title, title, titleBefore, titleBox.left);
        tighten(narrative, narrative, narrBox.top, narrBox.left);
        tighten(bar, bar, barBefore, barBox.left);
      }
      var pinRing = ring.getBoundingClientRect().top;
      if (Math.abs(pinRing - ringBefore) > 0.5 || Math.abs(bar.getBoundingClientRect().top - barBefore) > 0.5) {
        if (desktopMode()) layoutDesktop(1);
        else layoutMobile(1);
        return;
      }
      var boxH = Math.ceil(bar.getBoundingClientRect().bottom - stage.getBoundingClientRect().top);
      if (boxH < 40) return;
      finalLocked = true;
      document.documentElement.style.overflowAnchor = "none";
      document.body.style.overflowAnchor = "none";
      root.classList.add("is-held");
      root.classList.remove("is-settling");
      // Park the scroll while the track is still tall. WebKit jumps about
      // two screens when this track shrinks, then ignores scrollTo and
      // lands at the top of the page. Moving first keeps the ring put.
      // An in-page jump sets preserveView false so this park does not
      // pull the page back to the circle.
      var ringWithin = ring.getBoundingClientRect().top - stage.getBoundingClientRect().top;
      var ringTarget = ringBefore - stickyBefore;
      if (stickyBefore >= -0.2 || stickyBefore <= -window.innerHeight) ringTarget = ringBefore;
      if (preserveView !== false) {
        var sectionDoc = root.getBoundingClientRect().top + scrollY();
        commitScroll(sectionDoc + ringWithin - ringTarget);
        var drift = ring.getBoundingClientRect().top - ringTarget;
        if (Math.abs(drift) > 0.5) commitScroll(scrollY() + drift);
        if (gutter > 0 && window.innerWidth - document.documentElement.clientWidth < gutter - 0.5) {
          document.documentElement.style.overflowY = "scroll";
        }
      }
      sticky.style.position = "relative";
      sticky.style.top = "0px";
      sticky.style.height = boxH + "px";
      sticky.style.background = "var(--ros-cream, #f7f3ec)";
      sticky.style.transition = "none";
      stage.style.height = boxH + "px";
      if (track) {
        track.style.height = boxH + "px";
        track.style.transition = "none";
      }
      root.setAttribute("data-ros-settled", "1");
      if (preserveView === false) return;
      // A toolbar show can move content above this section. Nudge the ring
      // back if that shift is small. A later touch or wheel means the person
      // is scrolling on purpose.
      var armed = true;
      function disarm() { armed = false; }
      window.addEventListener("touchstart", disarm, { passive: true });
      window.addEventListener("wheel", disarm, { passive: true });
      function nudge() {
        if (!armed) return;
        var left = ring.getBoundingClientRect().top - ringTarget;
        if (Math.abs(left) > 0.5 && Math.abs(left) < 220) commitScroll(scrollY() + left);
      }
      function nudgeSoon() {
        nudge();
        window.requestAnimationFrame(nudge);
      }
      window.requestAnimationFrame(nudge);
      window.addEventListener("resize", nudgeSoon);
      if (window.visualViewport) window.visualViewport.addEventListener("resize", nudgeSoon);
      window.setTimeout(function () {
        armed = false;
        window.removeEventListener("touchstart", disarm);
        window.removeEventListener("wheel", disarm);
        window.removeEventListener("resize", nudgeSoon);
        if (window.visualViewport) window.visualViewport.removeEventListener("resize", nudgeSoon);
      }, 800);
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
      if (p >= SETTLE) inSettle = true;
      else if (p < SETTLE - 0.02) inSettle = false;
      var u = 0;
      if (inSettle) u = (p - SETTLE) / (1 - SETTLE);
      if (u < 0) u = 0;
      if (u > 1) u = 1;
      apply(inSettle ? 6 : beatFor(p));
      if (inSettle) {
        root.classList.add("is-settling");
        root.style.setProperty("--ros-u", String(Math.round(u * 1000) / 1000));
        if (desktopMode()) layoutDesktop(u);
        else layoutMobile(u);
        if (LOCK_FINAL_FRAME && u >= 0.998) releaseSettle(true);
      } else if (root.classList.contains("is-settling")) {
        root.classList.remove("is-settling");
        barStart = -1;
        narrCached = 0;
        var track = root.querySelector(".ros-scroll-track");
        if (track) track.style.height = "";
        clearSettleStyles();
      }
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

    function collapseForAnchor() {
      if (finalLocked || reduce) return;
      captureSizes();
      inSettle = true;
      apply(6);
      root.classList.add("is-settling");
      if (desktopMode()) layoutDesktop(1);
      else layoutMobile(1);
      releaseSettle(false);
      if (!finalLocked) {
        var track = root.querySelector(".ros-scroll-track");
        var sticky = root.querySelector(".ros-sticky-viewport");
        root.classList.add("is-held");
        root.classList.remove("is-settling");
        if (sticky) {
          sticky.style.position = "relative";
          sticky.style.top = "0px";
          sticky.style.height = "auto";
        }
        if (track) {
          track.style.height = "auto";
          track.style.transition = "none";
        }
        finalLocked = true;
        root.setAttribute("data-ros-settled", "1");
      }
    }

    root.rosCollapseForAnchor = collapseForAnchor;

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

  function anchorTarget(hash) {
    if (!hash || hash === "#") return null;
    var id = hash.charAt(0) === "#" ? hash.slice(1) : hash;
    try { id = decodeURIComponent(id); } catch (err) {}
    if (!id) return null;
    return document.getElementById(id);
  }

  function hrefHash(href) {
    if (!href) return "";
    if (href.charAt(0) === "#") return href;
    try {
      var url = new URL(href, window.location.href);
      if (url.pathname === window.location.pathname && url.search === window.location.search) return url.hash;
    } catch (err) {}
    return "";
  }

  function storySitsAbove(root, target) {
    return !!(root.compareDocumentPosition(target) & Node.DOCUMENT_POSITION_FOLLOWING);
  }

  function storyAboveNeedsCollapse(target) {
    var roots = document.querySelectorAll(".ros-scroll-story");
    var i;
    for (i = 0; i < roots.length; i++) {
      if (!storySitsAbove(roots[i], target)) continue;
      if (roots[i].getAttribute("data-ros-settled") !== "1" && typeof roots[i].rosCollapseForAnchor === "function") return true;
    }
    return false;
  }

  function collapseStoriesAbove(target) {
    var roots = document.querySelectorAll(".ros-scroll-story");
    var collapsed = false;
    var i;
    for (i = 0; i < roots.length; i++) {
      if (!storySitsAbove(roots[i], target)) continue;
      if (typeof roots[i].rosCollapseForAnchor === "function") {
        roots[i].rosCollapseForAnchor();
        collapsed = true;
      }
    }
    return collapsed;
  }

  function scrollToTarget(target) {
    var margin = parseFloat(window.getComputedStyle(target).scrollMarginTop) || 0;
    var y = target.getBoundingClientRect().top + (window.pageYOffset || document.documentElement.scrollTop || 0) - margin;
    var html = document.documentElement;
    var max = Math.max(0, (html.scrollHeight || 0) - window.innerHeight);
    if (y > max) y = max;
    if (y < 0) y = 0;
    var prevBehavior = html.style.scrollBehavior;
    html.style.scrollBehavior = "auto";
    window.scrollTo(0, y);
    if (document.scrollingElement) document.scrollingElement.scrollTop = y;
    html.style.scrollBehavior = prevBehavior;
  }

  function landOnTarget(target, updateHash) {
    if (!target) return false;
    var collapsed = collapseStoriesAbove(target);
    if (!collapsed && !updateHash) return false;
    if (updateHash && window.history && window.history.pushState) {
      window.history.pushState(null, "", "#" + target.id);
    }
    scrollToTarget(target);
    window.requestAnimationFrame(function () { scrollToTarget(target); });
    return true;
  }

  function onAnchorClick(event) {
    var link = event.target && event.target.closest ? event.target.closest("a[href]") : null;
    var target;
    if (!link || event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    target = anchorTarget(hrefHash(link.getAttribute("href")));
    if (!target || !storyAboveNeedsCollapse(target)) return;
    event.preventDefault();
    collapseStoriesAbove(target);
    if (window.history && window.history.pushState) window.history.pushState(null, "", "#" + target.id);
    scrollToTarget(target);
    window.requestAnimationFrame(function () { scrollToTarget(target); });
  }

  function onHashLanding() {
    landOnTarget(anchorTarget(window.location.hash), false);
  }

  document.addEventListener("click", onAnchorClick, true);
  window.addEventListener("hashchange", onHashLanding);

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      boot(25);
      window.setTimeout(onHashLanding, 0);
    });
  } else {
    boot(25);
    window.setTimeout(onHashLanding, 0);
  }
})();
