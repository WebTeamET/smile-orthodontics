/**
 * Accordions
 */
const DURATION = 300; // same as the caret's rotation
const EASING = "cubic-bezier(0.4, 0, 0.2, 1)";
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

const panelOf = (button) => document.getElementById(button.getAttribute("aria-controls"));

export default function initAccordions() {
  document.querySelectorAll("[data-accordion-item] [data-accordion-toggle]").forEach((button) => {
    const item = button.closest("[data-accordion-item]");
    if (!panelOf(button)) return;

    button.addEventListener("click", () => {
      const open = button.getAttribute("aria-expanded") !== "true";
      if (open) closeOthers(item);
      setOpen(item, open).then((done) => done && open && revealQuestion(button));
    });
  });
}


function closeOthers(item) {
  const scope = item.closest("section") ?? item.parentElement;
  scope.querySelectorAll("[data-accordion-item].is-open").forEach((other) => {
    if (other !== item) setOpen(other, false);
  });
}


function setOpen(item, open) {
  const button = item.querySelector("[data-accordion-toggle]");
  const panel = panelOf(button);
  if (!panel) return Promise.resolve(false);

  button.setAttribute("aria-expanded", String(open));
  item.classList.toggle("is-open", open);

  // Start from the height on screen: 0 when hidden, or part-way if it was still sliding.
  const from = panel.hidden ? 0 : panel.getBoundingClientRect().height;
  panel.getAnimations().forEach((animation) => animation.cancel());
  panel.hidden = false;
  const to = open ? panel.scrollHeight : 0;

  if (reducedMotion.matches || Math.abs(to - from) < 1) {
    panel.hidden = !open;
    growStableBackground(item);
    return Promise.resolve(true);
  }

  const slide = panel.animate([{ height: `${from}px` }, { height: `${to}px` }], {
    duration: DURATION,
    easing: EASING,
    fill: "forwards", 
  });

  return slide.finished.then(
    () => {
      if (!open) panel.hidden = true;
      slide.cancel(); 
      growStableBackground(item);
      return true;
    },
    () => false,
  );
}


function revealQuestion(button) {
  const header = document.querySelector(".site-header");
  const headerBottom = Math.max(0, header?.getBoundingClientRect().bottom ?? 0);
  const top = button.getBoundingClientRect().top;
  if (top < headerBottom) {
    window.scrollBy({ top: top - headerBottom - 20, behavior: reducedMotion.matches ? "instant" : "smooth" });
  }
}


function growStableBackground(item) {
  const section = item?.closest("section");
  const img = section?.querySelector(":scope > [data-stable-bg]");
  if (img && section.offsetHeight > img.offsetHeight) {
    img.style.height = `${section.offsetHeight}px`;
  }
}


function stableHeight(img) {
  const section = img.parentElement;
  const min = parseFloat(getComputedStyle(img).getPropertyValue("--bg-min-h")) || 0;
  const panels = [...section.querySelectorAll("[data-accordion-item] [role='region']")];
  const wasHidden = panels.map((panel) => panel.hidden);

  let tallest = section.offsetHeight;
  panels.forEach((open) => {
    panels.forEach((panel) => (panel.hidden = panel !== open));
    tallest = Math.max(tallest, section.offsetHeight);
  });
  panels.forEach((panel, i) => (panel.hidden = wasHidden[i]));

  return Math.max(min, tallest);
}

export function initStableBackgrounds() {
  const images = [...document.querySelectorAll("[data-stable-bg]")];
  if (!images.length) return;

  const fix = () =>
    images.forEach((img) => {
      img.style.height = `${stableHeight(img)}px`;
    });

  fix();
  let width = window.innerWidth;
  window.addEventListener(
    "resize",
    () => {
      if (window.innerWidth === width) return; 
      width = window.innerWidth;
      fix();
    },
    { passive: true },
  );
  document.fonts?.ready.then(fix);
}
