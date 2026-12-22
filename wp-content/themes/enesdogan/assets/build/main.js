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
    document.body.classList.add("has-announcement");
    function syncHeight() {
      document.documentElement.style.setProperty("--announce-h", `${bar.offsetHeight}px`);
    }
    syncHeight();
    if ("ResizeObserver" in window) {
      new ResizeObserver(syncHeight).observe(bar);
    } else {
      window.addEventListener("resize", syncHeight);
    }
    document.fonts?.ready?.then(syncHeight);
    bar.querySelector(".announcement__dismiss")?.addEventListener("click", () => {
      writeDismissed(campaign);
      document.body.classList.remove("has-announcement");
      document.documentElement.classList.add("announcement-dismissed");
      bar.remove();
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/audience-toggle.js
  function initAudienceToggle() {
    document.querySelectorAll(".audience-toggle").forEach((toggle) => {
      const tabs = Array.from(toggle.querySelectorAll("[data-audience-tab]"));
      if (tabs.length === 0) return;
      tabs.forEach((tab) => {
        tab.addEventListener("click", () => {
          const target = tab.getAttribute("aria-controls");
          tabs.forEach((t) => {
            const active = t === tab;
            t.classList.toggle("is-active", active);
            t.setAttribute("aria-selected", String(active));
            t.tabIndex = active ? 0 : -1;
          });
          document.querySelectorAll(".audience-panel").forEach((panel) => {
            panel.hidden = panel.id !== target;
          });
        });
      });
      const wanted = window.location.hash.replace("#", "");
      const initial = tabs.find((t) => t.getAttribute("data-audience-tab") === wanted);
      if (initial && !initial.classList.contains("is-active")) {
        initial.click();
        toggle.scrollIntoView({ block: "center" });
      }
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/contact-form.js
  function initContactForms() {
    document.querySelectorAll(".cform").forEach((form) => {
      form.addEventListener("submit", () => {
        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) {
          return;
        }
        const sendingLabel = button.dataset.sendingLabel;
        button.disabled = true;
        form.setAttribute("aria-busy", "true");
        if (sendingLabel) {
          button.textContent = sendingLabel;
        }
      });
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/contact-service-picker.js
  function initContactServicePicker() {
    const picker = document.querySelector(".service-picker");
    if (!picker) return;
    const options = Array.from(picker.querySelectorAll("[data-service-picker-option]"));
    const formSection = document.querySelector("[data-service-picker-target]");
    if (options.length === 0 || !formSection) return;
    options.forEach((option) => {
      option.addEventListener("click", () => {
        const isBookable = option.dataset.quote !== "1" && option.dataset.url;
        if (!isBookable) {
          options.forEach((o) => o.classList.remove("is-active"));
          formSection.hidden = false;
          formSection.scrollIntoView({ behavior: "smooth", block: "start" });
          return;
        }

        if (option.dataset.packages && !option.dataset.packagesOpen) {
          let packages = null;
          try {
            packages = JSON.parse(option.dataset.packages);
          } catch (e) {
            packages = null;
          }
          if (Array.isArray(packages) && packages.length > 1) {
            option.dataset.packagesOpen = "1";
            const list = document.createElement("div");
            list.className = "service-picker__packages";
            packages.forEach((pkg) => {
              const btn = document.createElement("button");
              btn.type = "button";
              btn.className = "service-picker__package";
              btn.textContent = `${pkg.name} — ${pkg.label}`;
              btn.addEventListener("click", (event) => {
                event.stopPropagation();
                const separator = option.dataset.url.includes("?") ? "&" : "?";
                window.location.href = `${option.dataset.url}${separator}package=${pkg.index}`;
              });
              list.appendChild(btn);
            });
            option.insertAdjacentElement("afterend", list);
            return;
          }
        }

        option.classList.add("is-active");
        window.location.href = option.dataset.url;
      });
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/faq-search.js
  var DIACRITICS_RE = /[̀-ͯ]/g;
  function slugify(text) {
    return text.toLowerCase().normalize("NFD").replace(DIACRITICS_RE, "").replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "");
  }
  function normalize(text) {
    return text.toLowerCase().normalize("NFD").replace(DIACRITICS_RE, "");
  }
  function highlight(text, query) {
    const normalizedText = normalize(text);
    const normalizedQuery = normalize(query);
    const index = normalizedText.indexOf(normalizedQuery);
    if (index === -1) return text;
    const before = text.slice(0, index);
    const match = text.slice(index, index + query.length);
    const after = text.slice(index + query.length);
    return `${before}<mark>${match}</mark>${after}`;
  }
  function buildItems(list) {
    const items = [];
    const usedIds = /* @__PURE__ */ new Set();
    let current = null;
    Array.from(list.children).forEach((el) => {
      if (el.tagName === "H2") {
        let id = slugify(el.textContent || "");
        if (!id) id = "question";
        let unique = id;
        let n = 2;
        while (usedIds.has(unique)) {
          unique = `${id}-${n}`;
          n += 1;
        }
        usedIds.add(unique);
        el.id = unique;
        current = {
          id: unique,
          questionEl: el,
          questionText: el.textContent || "",
          answerText: ""
        };
        items.push(current);
        return;
      }
      if (current) {
        current.answerText += ` ${el.textContent || ""}`;
      }
    });
    return items;
  }
  function initFaqSearch() {
    const search = document.querySelector("[data-faq-search]");
    const list = document.querySelector("[data-faq-list]");
    if (!search || !list) return;
    const input = search.querySelector(".live-search__input");
    const results = search.querySelector(".live-search__results");
    if (!input || !results) return;
    const items = buildItems(list);
    const noResultsText = input.dataset.noResults || "No matching questions";
    const closeResults = () => {
      results.hidden = true;
      results.innerHTML = "";
    };
    const renderResults = (query) => {
      const trimmed = query.trim();
      if (!trimmed) {
        closeResults();
        return;
      }
      const normalizedQuery = normalize(trimmed);
      const matches = items.filter(
        (item) => normalize(item.questionText).includes(normalizedQuery) || normalize(item.answerText).includes(normalizedQuery)
      );
      results.innerHTML = "";
      if (matches.length === 0) {
        const li = document.createElement("li");
        li.className = "faq-search__empty";
        li.textContent = noResultsText;
        results.appendChild(li);
        results.hidden = false;
        return;
      }
      matches.forEach((item) => {
        const li = document.createElement("li");
        const button = document.createElement("button");
        button.type = "button";
        button.setAttribute("role", "option");
        button.innerHTML = highlight(item.questionText, trimmed);
        button.addEventListener("click", () => {
          closeResults();
          input.value = "";
          item.questionEl.scrollIntoView({ behavior: "smooth", block: "center" });
          item.questionEl.classList.add("is-highlighted");
          window.setTimeout(() => item.questionEl.classList.remove("is-highlighted"), 1600);
        });
        li.appendChild(button);
        results.appendChild(li);
      });
      results.hidden = false;
    };
    input.addEventListener("input", () => renderResults(input.value));
    input.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        closeResults();
        input.blur();
      }
    });
    document.addEventListener("click", (event) => {
      if (!search.contains(event.target)) {
        closeResults();
      }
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

  // wp-content/themes/enesdogan/assets/js/modules/journal-search.js
  var DIACRITICS_RE2 = /[̀-ͯ]/g;
  function normalize2(text) {
    return text.toLowerCase().normalize("NFD").replace(DIACRITICS_RE2, "");
  }
  function highlight2(text, query) {
    const normalizedText = normalize2(text);
    const normalizedQuery = normalize2(query);
    const index = normalizedText.indexOf(normalizedQuery);
    if (index === -1) return text;
    const before = text.slice(0, index);
    const match = text.slice(index, index + query.length);
    const after = text.slice(index + query.length);
    return `${before}<mark>${match}</mark>${after}`;
  }
  function initJournalSearch() {
    const search = document.querySelector("[data-journal-search]");
    const dataEl = document.getElementById("journal-search-data");
    if (!search || !dataEl) return;
    const input = search.querySelector(".live-search__input");
    const results = search.querySelector(".live-search__results");
    if (!input || !results) return;
    let items = [];
    try {
      items = JSON.parse(dataEl.textContent);
    } catch (e) {
      return;
    }
    if (!Array.isArray(items) || items.length === 0) return;
    const noResultsText = input.dataset.noResults || "No matching articles";
    const closeResults = () => {
      results.hidden = true;
      results.innerHTML = "";
    };
    const renderResults = (query) => {
      const trimmed = query.trim();
      if (!trimmed) {
        closeResults();
        return;
      }
      const normalizedQuery = normalize2(trimmed);
      const matches = items.filter(
        (item) => normalize2(item.title).includes(normalizedQuery) || normalize2(item.excerpt || "").includes(normalizedQuery)
      );
      results.innerHTML = "";
      if (matches.length === 0) {
        const li = document.createElement("li");
        li.className = "live-search__empty";
        li.textContent = noResultsText;
        results.appendChild(li);
        results.hidden = false;
        return;
      }
      matches.slice(0, 8).forEach((item) => {
        const li = document.createElement("li");
        const button = document.createElement("button");
        button.type = "button";
        button.setAttribute("role", "option");
        button.innerHTML = highlight2(item.title, trimmed);
        button.addEventListener("click", () => {
          window.location.href = item.url;
        });
        li.appendChild(button);
        results.appendChild(li);
      });
      results.hidden = false;
    };
    input.addEventListener("input", () => renderResults(input.value));
    input.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        closeResults();
        input.blur();
      }
    });
    document.addEventListener("click", (event) => {
      if (!search.contains(event.target)) {
        closeResults();
      }
    });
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
    const hero = document.querySelector(".hero") || document.querySelector(".bio-banner");
    if (!wordmark || !hero) {
      return;
    }
    function apply(isDark) {
      header.classList.toggle("is-on-dark", isDark);
    }
    function update() {
      const slide = hero.querySelector(".hero__slide.is-active") || hero.querySelector(".hero__slide");
      const img = slide && slide.querySelector("img") || hero.querySelector("img");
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
    window.matchMedia("(min-width: 75em)").addEventListener?.("change", (event) => {
      if (event.matches) {
        setOverlay(false);
        closeAllSubmenus();
      }
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/reservation-addons.js
  function writeAddonsCookie(selected) {
    const value = selected.join(",");
    const maxAge = 15 * 60;
    document.cookie = `enesdogan_addons=${encodeURIComponent(value)}; path=/; max-age=${maxAge}; SameSite=Lax`;
  }
  function initReservationAddons() {
    document.querySelectorAll(".merged-reservation__addons").forEach((fieldset) => {
      const checkboxes = Array.from(fieldset.querySelectorAll('input[type="checkbox"][data-price]'));
      const totalWrap = fieldset.querySelector("[data-addons-total-wrap]");
      const totalEl = fieldset.querySelector("[data-addons-total]");
      if (checkboxes.length === 0) return;
      const update = () => {
        const selected = checkboxes.filter((box) => box.checked);
        const sum = selected.reduce((acc, box) => acc + (parseFloat(box.dataset.price) || 0), 0);
        if (totalWrap && totalEl) {
          totalWrap.hidden = sum <= 0;
          totalEl.textContent = `+${sum.toLocaleString("fr-FR")} \u20AC`;
        }
        writeAddonsCookie(selected.map((box) => box.value));
      };
      checkboxes.forEach((box) => box.addEventListener("change", update));
      update();
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/package-picker.js
  function writePackageCookie(index) {
    const maxAge = 15 * 60;
    document.cookie = `enesdogan_package=${encodeURIComponent(index)}; path=/; max-age=${maxAge}; SameSite=Lax`;
  }
  function initPackagePicker() {
    document.querySelectorAll(".merged-reservation__packages").forEach((fieldset) => {
      const radios = Array.from(fieldset.querySelectorAll('input[type="radio"][data-price-label]'));
      const priceEl = document.querySelector("[data-booking-price-from]");
      if (radios.length === 0) return;
      const update = () => {
        const selected = radios.find((radio) => radio.checked);
        if (!selected) return;
        if (priceEl) priceEl.textContent = selected.dataset.priceLabel;
        writePackageCookie(selected.value);
      };
      radios.forEach((radio) => radio.addEventListener("change", update));
      update();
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
    let hydrateAhead = false;
    function hydrate(slideIndex) {
      const slide = slides[(slideIndex + slides.length) % slides.length];
      slide?.querySelectorAll("source[data-srcset]").forEach((source) => {
        source.setAttribute("srcset", source.getAttribute("data-srcset"));
        source.removeAttribute("data-srcset");
      });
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
      if (hydrateAhead) {
        hydrate(index + 1);
      }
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
    if (document.readyState === "complete") {
      hydrateAhead = true;
      hydrate(index + 1);
    } else {
      window.addEventListener(
        "load",
        () => {
          hydrateAhead = true;
          hydrate(index + 1);
        },
        { once: true }
      );
    }
    start();
  }

  // wp-content/themes/enesdogan/assets/js/modules/view-counter.js
  function initViewCounter() {
    const el = document.querySelector("[data-view-track]");
    if (!el || typeof window.enesdoganData === "undefined") return;
    const postId = el.dataset.viewTrack;
    if (!postId) return;
    const flag = `enesdogan_viewed_${postId}`;
    if (window.sessionStorage.getItem(flag)) return;
    fetch(`${window.enesdoganData.restUrl}enesdogan/v1/view/${postId}`, {
      method: "POST",
      headers: { "X-WP-Nonce": window.enesdoganData.nonce },
      keepalive: true
    }).then(() => window.sessionStorage.setItem(flag, "1")).catch(() => {
    });
  }

  // wp-content/themes/enesdogan/assets/js/modules/portfolio-filter.js
  /**
   * Portfolio category filter.
   *
   * Shows only the gallery items whose data-category matches the pressed
   * button; "all" shows everything. Filters in place — never navigates.
   */
  function initPortfolioFilter() {
    document.querySelectorAll('.portfolio-filter').forEach((bar) => {
      const gallery = bar.nextElementSibling;
      if (!gallery) return;

      const buttons = Array.from(bar.querySelectorAll('[data-filter]'));
      const items = Array.from(gallery.children);

      buttons.forEach((button) => {
        button.addEventListener('click', () => {
          const filter = button.dataset.filter;

          buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));

          items.forEach((item) => {
            item.hidden = filter !== 'all' && item.dataset.category !== filter;
          });
        });
      });
    });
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
    initAudienceToggle();
    initContactForms();
    initContactServicePicker();
    initFaqSearch();
    initHeader(document.getElementById("site-header"));
    initJournalSearch();
    initNavigation();
    initPackagePicker();
    initPortfolioFilter();
    initReservationAddons();
    initReveal();
    initScrollTop();
    initViewCounter();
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
