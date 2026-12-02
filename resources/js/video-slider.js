/**
 * Tabs + video slider 
 */
const REDUCED_MOTION = window.matchMedia("(prefers-reduced-motion: reduce)");

/** Horizontal drag in px that counts as a swipe. */
const SWIPE = 50;

export default function initVideoSliders() {
  document.querySelectorAll("[data-video-slider]").forEach(setup);
}

function setup(root) {
  const tabs = [...root.querySelectorAll("[data-video-tab]")];
  const slides = [...root.querySelectorAll("[data-video-slide]")];
  const captions = [...root.querySelectorAll("[data-video-caption]")];
  const stage = root.querySelector("[data-video-stage]");
  const status = root.querySelector("[data-video-status]");
  const count = slides.length;
  let active = 0;

  // Shortest looped distance from `from` to `i` (ties go right). Same sum as the PHP render.
  const offset = (i, from) => {
    const d = (((i - from) % count) + count) % count;
    return d > Math.floor(count / 2) ? d - count : d;
  };

  const play = (slide) => {
    const { embedType, embedSrc, label } = slide.dataset;
    if (!embedSrc || slide.classList.contains("is-playing")) return;

    let player;
    if (embedType === "youtube") {
      player = document.createElement("iframe");
      player.src = embedSrc;
      player.title = `Video: ${label}`;
      player.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
      player.allowFullscreen = true;
    } else {
      player = document.createElement("video");
      player.src = embedSrc;
      player.controls = true;
      player.autoplay = true;
      player.playsInline = true;
    }

    player.className = "tab-with-video-slider__frame";
    player.dataset.videoFrame = "";
    slide.append(player);
    slide.classList.add("is-playing");
    player.focus?.();
  };

  const stop = (slide) => {
    slide.querySelector("[data-video-frame]")?.remove();
    slide.classList.remove("is-playing");
  };

  const goTo = (target, { focusTab = false, announce = false } = {}) => {
    const next = ((target % count) + count) % count;
    if (next === active) return;
    const steps = offset(next, active);

    slides.forEach((slide, i) => {
      const before = offset(i, active);
      const after = offset(i, next);

      // A video that wraps round to the other end would slide right across the stage: it
      // appears in its new place instead (faded in, see .is-entering in utilities.css).
      if (after !== before - steps && !REDUCED_MOTION.matches) slide.classList.add("is-entering");

      if (before === 0) stop(slide);
      slide.dataset.pos = after;

      // Only the current video is exposed to assistive tech and the keyboard.
      const current = after === 0;
      if (current) slide.removeAttribute("aria-hidden");
      else slide.setAttribute("aria-hidden", "true");
      slide.querySelector("[data-video-play]")?.setAttribute("tabindex", current ? "0" : "-1");
    });

    // Apply the jump without a transition, then let the fade-in run.
    if (stage.querySelector(".is-entering")) {
      void stage.offsetWidth;
      slides.forEach((slide) => slide.classList.remove("is-entering"));
    }

    tabs.forEach((tab, i) => {
      tab.setAttribute("aria-selected", String(i === next));
      tab.tabIndex = i === next ? 0 : -1;
    });
    captions.forEach((caption, i) => caption.classList.toggle("is-active", i === next));

    active = next;
    if (focusTab) tabs[next]?.focus();
    // Tabs announce themselves; arrows, swipes and side clicks get a status message.
    if (announce && status) {
      status.textContent = `${slides[next].dataset.label} (${next + 1} / ${count})`;
    }
  };

  // Tabs: click, or arrow keys / Home / End within the tab list (automatic activation).
  tabs.forEach((tab, i) => {
    tab.addEventListener("click", () => goTo(i));
    tab.addEventListener("keydown", (event) => {
      const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: count - 1 };
      if (!(event.key in keys)) return;
      event.preventDefault();
      goTo(keys[event.key], { focusTab: true });
    });
  });

  root.querySelector("[data-video-prev]")?.addEventListener("click", () =>
    goTo(active - 1, { announce: true }),
  );
  root.querySelector("[data-video-next]")?.addEventListener("click", () =>
    goTo(active + 1, { announce: true }),
  );

  // Swipe left / right on the videos (mouse drag too). Vertical drags still scroll the page.
  let start = null;
  let swiped = false;
  stage.addEventListener("pointerdown", (event) => {
    if (event.pointerType === "mouse" && event.button !== 0) return;
    start = { x: event.clientX, y: event.clientY };
    swiped = false;
  });
  stage.addEventListener("pointerup", (event) => {
    if (!start || count < 2) return;
    const dx = event.clientX - start.x;
    const dy = event.clientY - start.y;
    start = null;
    if (Math.abs(dx) < SWIPE || Math.abs(dx) < Math.abs(dy)) return;
    swiped = true;
    goTo(active + (dx < 0 ? 1 : -1), { announce: true });
  });
  stage.addEventListener("pointercancel", () => (start = null));
  stage.addEventListener("dragstart", (event) => event.preventDefault());

  // Click: the current video's play button plays it; a side video becomes the current one.
  stage.addEventListener("click", (event) => {
    if (swiped) {
      swiped = false;
      return;
    }
    const slide = event.target.closest("[data-video-slide]");
    if (!slide) return;
    const index = slides.indexOf(slide);
    if (index !== active) goTo(index, { announce: true });
    else if (event.target.closest("[data-video-play]")) play(slide);
  });
}
