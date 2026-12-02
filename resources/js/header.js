/**
 * Site header: measured heights, sticky (scrolled) state, desktop dropdowns,
 * mobile menu + accordion, search panel. Markup: resources/views/sections/header.blade.php
 */

const DESKTOP = window.matchMedia("(min-width: 1200px)");

export default function initHeader() {
  const header = document.querySelector("[data-header]");
  if (!header) return;

  initHeights(header);
  initScrolled(header);
  initDropdowns(header);
  const menu = initMobileMenu(header);
  initSearch(header, menu);
}

/** Expose real notice/nav heights to CSS (hero offset, spacer, mobile menu top). */
function initHeights(header) {
  const notice = header.querySelector("[data-header-notice]");
  const nav = header.querySelector("[data-header-nav]");
  const root = document.documentElement.style;

  const update = () => {
    const n = notice ? notice.offsetHeight : 0;
    root.setProperty("--notice-h", `${n}px`);
    root.setProperty("--nav-h", `${nav.offsetHeight}px`);
    root.setProperty("--header-h", `${n + nav.offsetHeight}px`);
  };

  update();
  new ResizeObserver(update).observe(header);
}

/**
 * Sticky (scrolled) state. The whole header stays pinned, sitewide notice included: the notice no
 * longer slides up out of view on scroll (it used to, via --topbar-offset).
 */
function initScrolled(header) {
  let ticking = false;

  const update = () => {
    const scrolled = window.scrollY > 0;
    if (scrolled !== header.classList.contains("is-scrolled")) {
      // No colour fade on the nav links for the sticky switch (layout.css); removed once the
      // new colours are drawn, so hovering still fades.
      header.classList.add("is-switching");
      header.classList.toggle("is-scrolled", scrolled);
      requestAnimationFrame(() =>
        requestAnimationFrame(() => header.classList.remove("is-switching")),
      );
    }
    ticking = false;
  };

  const onScroll = () => {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  };

  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", onScroll, { passive: true });
  update();
}

/**
 * Dropdowns open with CSS (:hover / :focus-within), so they work for mouse and
 * keyboard. JS keeps aria-expanded in sync and lets Escape close the open one.
 */
function initDropdowns(header) {
  header.querySelectorAll("[data-dropdown]").forEach((item) => {
    // A link, or a button for a menu label (nav-desktop-item.blade.php).
    const link = item.querySelector(":scope > .site-nav__link");
    const sync = () => {
      const open =
        !item.classList.contains("is-dismissed") &&
        (item.matches(":hover") || item.matches(":focus-within"));
      link.setAttribute("aria-expanded", String(open));
    };

    item.addEventListener("mouseenter", sync);
    item.addEventListener("focusin", sync);
    item.addEventListener("mouseleave", () => {
      item.classList.remove("is-dismissed");
      sync();
    });
    item.addEventListener("focusout", () => {
      requestAnimationFrame(() => {
        if (!item.contains(document.activeElement)) item.classList.remove("is-dismissed");
        sync();
      });
    });
    item.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        item.classList.add("is-dismissed");
        link.focus();
        sync();
      }
    });
  });
}

function initMobileMenu(header) {
  const toggle = header.querySelector("[data-menu-toggle]");
  const panel = header.querySelector("[data-mobile-menu]");
  if (!toggle || !panel) return { close() {} };

  const isOpen = () => !panel.hidden;

  const open = () => {
    panel.hidden = false;
    toggle.setAttribute("aria-expanded", "true");
    header.classList.add("is-menu-open");
    document.documentElement.classList.add("is-menu-open");
    panel.querySelector("a, button")?.focus();
  };

  const close = ({ returnFocus = false } = {}) => {
    if (!isOpen()) return;
    panel.hidden = true;
    toggle.setAttribute("aria-expanded", "false");
    header.classList.remove("is-menu-open");
    document.documentElement.classList.remove("is-menu-open");
    if (returnFocus) toggle.focus();
  };

  toggle.addEventListener("click", () => (isOpen() ? close() : open()));

  // Escape closes; Tab stays inside the header while the menu is open.
  header.addEventListener("keydown", (e) => {
    if (!isOpen()) return;
    if (e.key === "Escape") close({ returnFocus: true });
    if (e.key === "Tab") trapFocus(e, header);
  });

  DESKTOP.addEventListener("change", (e) => e.matches && close());

  initAccordion(panel);

  return { close, isOpen };
}

/** One submenu open at a time (Figma mobile navigation). */
function initAccordion(panel) {
  const items = [...panel.querySelectorAll("[data-accordion]")];

  const set = (item, open) => {
    item.classList.toggle("is-open", open);
    item.querySelector("[data-accordion-toggle]").setAttribute("aria-expanded", String(open));
    item.querySelector("[data-accordion-panel]").hidden = !open;
  };

  items.forEach((item) => {
    item.querySelector("[data-accordion-toggle]").addEventListener("click", () => {
      const willOpen = !item.classList.contains("is-open");
      items.forEach((other) => other !== item && set(other, false));
      set(item, willOpen);
    });
    if (item.hasAttribute("data-open-initially")) set(item, true);
  });
}

function initSearch(header, menu) {
  const wrap = header.querySelector("[data-search]");
  if (!wrap) return;

  const toggle = wrap.querySelector("[data-search-toggle]");
  const panel = wrap.querySelector("[data-search-panel]");
  const input = panel.querySelector("[data-search-input]");
  const pointer = panel.querySelector("[data-search-pointer]");

  // Desktop: place the pointer triangle under the search icon.
  const placePointer = () => {
    if (!pointer || !DESKTOP.matches) return;
    const icon = toggle.getBoundingClientRect();
    const box = panel.getBoundingClientRect();
    pointer.style.setProperty("--pointer-x", `${icon.left + icon.width / 2 - box.left}px`);
  };

  const open = () => {
    menu.close();
    panel.hidden = false;
    toggle.setAttribute("aria-expanded", "true");
    // Mobile/tablet (Figma "Search - Mobile"): header turns white with its shadow while open.
    header.classList.add("is-search-open");
    placePointer();
    input.focus();
  };

  const close = ({ returnFocus = false } = {}) => {
    if (panel.hidden) return;
    panel.hidden = true;
    toggle.setAttribute("aria-expanded", "false");
    header.classList.remove("is-search-open");
    if (returnFocus) toggle.focus();
  };

  toggle.addEventListener("click", () => (panel.hidden ? open() : close()));
  panel.addEventListener("keydown", (e) => e.key === "Escape" && close({ returnFocus: true }));
  document.addEventListener("click", (e) => {
    if (!panel.hidden && !wrap.contains(e.target)) close();
  });
  window.addEventListener("resize", placePointer, { passive: true });

  // Opening the mobile menu closes search.
  header.querySelector("[data-menu-toggle]")?.addEventListener("click", () => close());
}

function trapFocus(e, container) {
  const focusable = [
    ...container.querySelectorAll(
      'a[href], button:not([disabled]), input, [tabindex]:not([tabindex="-1"])',
    ),
  ].filter((el) => el.offsetParent !== null);
  const first = focusable[0];
  const last = focusable[focusable.length - 1];
  if (e.shiftKey && document.activeElement === first) {
    e.preventDefault();
    last.focus();
  } else if (!e.shiftKey && document.activeElement === last) {
    e.preventDefault();
    first.focus();
  }
}
