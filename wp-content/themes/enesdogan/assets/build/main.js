(() => {
  // wp-content/themes/enesdogan/assets/js/modules/announcement.js
  var STORAGE_KEY = "enesdogan:announcement:dismissed";
  function readDismissed() {
    try {
      return window.localStorage.getItem(STORAGE_KEY);
    } catch (error) {
      return null;
    }
  }
  function writeDismissed(campaign) {
    try {
      window.localStorage.setItem(STORAGE_KEY, campaign);
    } catch (error) {
    }
  }
  function initAnnouncement() {
    const bar = document.querySelector(".announcement");
    if (!bar) {
      return;
    }
    const campaign = bar.dataset.campaign;
    if (!campaign || readDismissed() === campaign) {
      bar.remove();
      return;
    }
    bar.hidden = false;
    document.body.classList.add("has-announcement");
    const publishHeight = () => {
      document.documentElement.style.setProperty(
        "--announce-h",
        `${Math.round(bar.getBoundingClientRect().height)}px`
      );
    };
    publishHeight();
    if ("ResizeObserver" in window) {
      new ResizeObserver(publishHeight).observe(bar);
    } else {
      window.addEventListener("resize", publishHeight);
    }
    bar.querySelector(".announcement__dismiss")?.addEventListener("click", () => {
      writeDismissed(campaign);
      bar.hidden = true;
      document.body.classList.remove("has-announcement");
      document.documentElement.style.removeProperty("--announce-h");
      bar.remove();
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/header.js
  function initHeader(header) {
    if (!header || header.classList.contains("site-header--static")) {
      return;
    }
    const hero = document.querySelector(".hero, .bio-banner");
    const PIN_AFTER = 80;
    const PINNED_HEIGHT = 60;
    let pinned = false;
    let solid = false;
    let ticking = false;
    function applyPinned(next) {
      if (next === pinned) {
        return;
      }
      pinned = next;
      header.classList.toggle("is-pinned", pinned);
    }
    function applySolid(next) {
      if (next === solid) {
        return;
      }
      solid = next;
      header.classList.toggle("is-solid", solid);
    }
    let heroBottom = 0;
    function measure() {
      heroBottom = hero ? hero.offsetTop + hero.offsetHeight - PINNED_HEIGHT : PIN_AFTER;
    }
    function update() {
      const y = window.scrollY;
      applyPinned(y > PIN_AFTER);
      applySolid(y >= heroBottom);
    }
    function onScroll() {
      if (ticking) {
        return;
      }
      ticking = true;
      window.requestAnimationFrame(() => {
        update();
        ticking = false;
      });
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", () => {
      measure();
      update();
    });
    measure();
    update();
  }

  // wp-content/themes/enesdogan/assets/js/modules/capture.js
  function isPrintCapture() {
    try {
      return new URLSearchParams(window.location.search).get("print") === "1";
    } catch (error) {
      return false;
    }
  }

  // wp-content/themes/enesdogan/assets/js/modules/kudos.js
  var ROTATE_MS = 9e3;
  function initKudos(root) {
    const slides = Array.from(root.querySelectorAll("[data-kudos-slide]"));
    const nav = root.querySelector("[data-kudos-nav]");
    const dots = Array.from(root.querySelectorAll("[data-kudos-dot]"));
    if (slides.length < 2) {
      return;
    }
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let index = 0;
    let timer = null;
    function show(next) {
      index = (next + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.hidden = i !== index;
      });
      dots.forEach((dot, i) => {
        dot.setAttribute("aria-selected", String(i === index));
      });
    }
    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }
    function start() {
      if (reducedMotion.matches || isPrintCapture()) {
        return;
      }
      stop();
      timer = window.setInterval(() => show(index + 1), ROTATE_MS);
    }
    if (nav) {
      nav.hidden = false;
    }
    dots.forEach((dot, i) => {
      dot.addEventListener("click", () => {
        show(i);
        stop();
        start();
      });
    });
    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);
    root.addEventListener("focusin", stop);
    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stop();
      } else {
        start();
      }
    });
    reducedMotion.addEventListener?.("change", () => {
      stop();
      start();
    });
    show(0);
    start();
  }

  // wp-content/themes/enesdogan/assets/js/modules/logo-contrast.js
  var DARK_THRESHOLD = 0.5;
  var cache = /* @__PURE__ */ new Map();
  function sampleLuminance(img, box, region) {
    const nw = img.naturalWidth;
    const nh = img.naturalHeight;
    if (!nw || !nh || !box.width || !box.height) {
      return null;
    }
    const scale = Math.max(box.width / nw, box.height / nh);
    const offsetX = (nw - box.width / scale) / 2;
    const offsetY = (nh - box.height / scale) / 2;
    const sx = offsetX + (region.left - box.left) / scale;
    const sy = offsetY + (region.top - box.top) / scale;
    const sw = Math.max(1, region.width / scale);
    const sh = Math.max(1, region.height / scale);
    const canvas = document.createElement("canvas");
    canvas.width = 16;
    canvas.height = 8;
    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    if (!ctx) {
      return null;
    }
    try {
      ctx.drawImage(img, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);
      const { data } = ctx.getImageData(0, 0, canvas.width, canvas.height);
      let total = 0;
      for (let i = 0; i < data.length; i += 4) {
        total += (0.2126 * data[i] + 0.7152 * data[i + 1] + 0.0722 * data[i + 2]) / 255;
      }
      return total / (data.length / 4);
    } catch (error) {
      return null;
    }
  }
  function initLogoContrast(header) {
    const wordmark = header.querySelector(".wordmark");
    const hero = document.querySelector(".hero");
    if (!wordmark || !hero) {
      return;
    }
    function apply(isDark) {
      header.classList.toggle("is-on-dark", isDark);
    }
    function update() {
      const slide = hero.querySelector(".hero__slide.is-active") || hero.querySelector(".hero__slide");
      const img = slide && slide.querySelector("img");
      if (!img) {
        return;
      }
      if (cache.has(img.currentSrc || img.src)) {
        apply(cache.get(img.currentSrc || img.src));
        return;
      }
      if (!img.complete || !img.naturalWidth) {
        img.addEventListener("load", update, { once: true });
        return;
      }
      const luminance = sampleLuminance(
        img,
        img.getBoundingClientRect(),
        wordmark.getBoundingClientRect()
      );
      if (luminance === null) {
        return;
      }
      const isDark = luminance < DARK_THRESHOLD;
      cache.set(img.currentSrc || img.src, isDark);
      apply(isDark);
    }
    hero.addEventListener("enesdogan:slidechange", update);
    window.addEventListener("resize", update);
    update();
  }

  // wp-content/themes/enesdogan/assets/js/modules/navigation.js
  function initNavigation() {
    const toggle = document.querySelector(".nav-toggle");
    const nav = document.querySelector(".nav-primary");
    if (!nav) {
      return;
    }
    const i18n = window.enesdoganData?.i18n ?? {};
    function setOverlay(open) {
      if (!toggle) {
        return;
      }
      toggle.setAttribute("aria-expanded", String(open));
      nav.classList.toggle("is-open", open);
      document.documentElement.style.overflow = open ? "hidden" : "";
      const label = toggle.querySelector(".screen-reader-text");
      if (label) {
        label.textContent = open ? i18n.closeMenu ?? "Fermer le menu" : i18n.openMenu ?? "Ouvrir le menu";
      }
      if (open) {
        nav.querySelector("a")?.focus();
      }
    }
    toggle?.addEventListener("click", () => {
      setOverlay(toggle.getAttribute("aria-expanded") !== "true");
    });
    const submenuToggles = Array.from(nav.querySelectorAll(".nav-primary__submenu-toggle"));
    function closeAllSubmenus(except = null) {
      submenuToggles.forEach((btn) => {
        if (btn === except) {
          return;
        }
        btn.setAttribute("aria-expanded", "false");
        btn.closest("li")?.classList.remove("is-open");
      });
    }
    submenuToggles.forEach((btn) => {
      btn.addEventListener("click", (event) => {
        event.preventDefault();
        const item = btn.closest("li");
        const open = btn.getAttribute("aria-expanded") === "true";
        closeAllSubmenus(btn);
        btn.setAttribute("aria-expanded", String(!open));
        item?.classList.toggle("is-open", !open);
      });
    });
    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape") {
        return;
      }
      if (nav.classList.contains("is-open")) {
        setOverlay(false);
        toggle?.focus();
        return;
      }
      const openToggle = submenuToggles.find((btn) => btn.getAttribute("aria-expanded") === "true");
      if (openToggle) {
        closeAllSubmenus();
        openToggle.focus();
      }
    });
    document.addEventListener("click", (event) => {
      if (!nav.contains(event.target) && !toggle?.contains(event.target)) {
        closeAllSubmenus();
      }
    });
    nav.addEventListener("keydown", (event) => {
      if (event.key !== "Tab" || !nav.classList.contains("is-open")) {
        return;
      }
      const focusable = Array.from(
        nav.querySelectorAll("a[href], button:not([disabled])")
      ).filter((el) => el.offsetParent !== null);
      if (focusable.length === 0) {
        return;
      }
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });
    window.matchMedia("(min-width: 62em)").addEventListener?.("change", (event) => {
      if (event.matches) {
        setOverlay(false);
        closeAllSubmenus();
      }
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/reveal.js
  function initReveal() {
    const elements = Array.from(document.querySelectorAll("[data-reveal]"));
    if (elements.length === 0) {
      return;
    }
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    function finish(el) {
      el.classList.add("is-finished");
    }
    if (reducedMotion.matches || isPrintCapture() || !("IntersectionObserver" in window)) {
      elements.forEach((el) => {
        el.classList.add("is-animated", "is-finished");
      });
      return;
    }
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            return;
          }
          const el = entry.target;
          observer.unobserve(el);
          el.classList.add("is-animated");
          let settled = false;
          const done = () => {
            if (settled) {
              return;
            }
            settled = true;
            finish(el);
          };
          el.addEventListener("transitionend", done, { once: true });
          const delay = parseFloat(getComputedStyle(el).getPropertyValue("--reveal-delay")) || 0;
          window.setTimeout(done, 700 + delay * 1e3);
        });
      },
      {
        // Start the reveal slightly before the element reaches the fold.
        rootMargin: "0px 0px -12% 0px",
        threshold: 0.05
      }
    );
    elements.forEach((el) => observer.observe(el));
    window.setTimeout(() => {
      elements.forEach((el) => {
        if (!el.classList.contains("is-animated")) {
          observer.unobserve(el);
          el.classList.add("is-animated", "is-finished");
        }
      });
    }, 3e3);
  }

  // wp-content/themes/enesdogan/assets/js/modules/slideshow.js
  var FADE_MS = 500;
  function initSlideshow(root) {
    const slides = Array.from(root.querySelectorAll(".hero__slide"));
    if (slides.length === 0) {
      return;
    }
    const prevBtn = root.querySelector(".hero__arrow--prev");
    const nextBtn = root.querySelector(".hero__arrow--next");
    const counterCurrent = root.querySelector(".hero__counter-current");
    const live = root.querySelector(".hero__live");
    const autoplay = root.dataset.autoplay === "true";
    const interval = Number(root.dataset.interval) || 5e3;
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let index = 0;
    let timer = null;
    function hydrate(slideIndex) {
      const slide = slides[(slideIndex + slides.length) % slides.length];
      const img = slide && slide.querySelector("img[data-src]");
      if (!img) {
        return;
      }
      const srcset = img.getAttribute("data-srcset");
      if (srcset) {
        img.setAttribute("srcset", srcset);
        img.removeAttribute("data-srcset");
      }
      img.setAttribute("src", img.getAttribute("data-src"));
      img.removeAttribute("data-src");
    }
    function render(nextIndex, { announce = false } = {}) {
      const previous = index;
      index = (nextIndex + slides.length) % slides.length;
      hydrate(index);
      hydrate(index + 1);
      slides.forEach((slide, i) => {
        const isActive = i === index;
        slide.classList.toggle("is-active", isActive);
        slide.setAttribute("aria-hidden", isActive ? "false" : "true");
        slide.querySelectorAll("a, button").forEach((el) => {
          el.tabIndex = isActive ? 0 : -1;
        });
      });
      if (counterCurrent) {
        counterCurrent.textContent = String(index + 1).padStart(2, "0");
      }
      if (announce && live && previous !== index) {
        live.textContent = `${index + 1} / ${slides.length}`;
      }
      root.dispatchEvent(new CustomEvent("enesdogan:slidechange", { detail: { index } }));
    }
    function go(delta) {
      render(index + delta, { announce: true });
      restart();
    }
    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }
    function start() {
      if (!autoplay || reducedMotion.matches || isPrintCapture() || slides.length < 2) {
        return;
      }
      stop();
      timer = window.setInterval(() => render(index + 1), Math.max(interval, FADE_MS * 2));
    }
    function restart() {
      stop();
      start();
    }
    prevBtn?.addEventListener("click", () => go(-1));
    nextBtn?.addEventListener("click", () => go(1));
    root.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") {
        event.preventDefault();
        go(-1);
      } else if (event.key === "ArrowRight") {
        event.preventDefault();
        go(1);
      }
    });
    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stop();
      } else {
        start();
      }
    });
    reducedMotion.addEventListener?.("change", restart);
    render(0);
    start();
  }

  // wp-content/themes/enesdogan/assets/js/main.js
  function initScrollTop() {
    document.querySelectorAll("[data-scroll-top]").forEach((button) => {
      button.addEventListener("click", () => {
        const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        window.scrollTo({
          top: 0,
          behavior: reduced ? "auto" : "smooth"
        });
        document.querySelector(".wordmark")?.focus?.();
      });
    });
  }
  function boot() {
    initAnnouncement();
    initHeader(document.getElementById("site-header"));
    initNavigation();
    initReveal();
    initScrollTop();
    document.querySelectorAll(".hero").forEach(initSlideshow);
    initLogoContrast(document.getElementById("site-header"));
    document.querySelectorAll("[data-kudos]").forEach(initKudos);
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot, { once: true });
  } else {
    boot();
  }
})();
