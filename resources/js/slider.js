/**
 * Swiper sliders 
 */
import Swiper from "swiper";
import { A11y, Autoplay, EffectFade, Keyboard, Navigation, Pagination, Thumbs } from "swiper/modules";
import "swiper/css";
import "swiper/css/effect-fade";

const REDUCED_MOTION = window.matchMedia("(prefers-reduced-motion: reduce)");

/**
 * Glide after a swipe or arrow click on the card and gallery sliders, in ms (was 500; client QA
 * 2026-11-30, "lateral scrolls … not smooth on mobile"). The curve is --ease-swipe (component.css).
 */
const SWIPE_SPEED = 350;


const COPIES_EACH_SIDE = 3;


const pagination = (root) => ({
  el: root.querySelector("[data-slider-dots]"),
  clickable: true,
  bulletElement: "button",
  bulletClass: "slider-dot",
  bulletActiveClass: "is-active",
});

export function initHeroSliders() {
  document.querySelectorAll("[data-hero-slider]").forEach((el) => {
    const delay = Number(el.dataset.autoplay) || 4000;
    const multiple = el.querySelectorAll(".swiper-slide").length > 1;

    new Swiper(el, {
      modules: [A11y, Autoplay, EffectFade, Keyboard, Pagination],
      effect: "fade",
      fadeEffect: { crossFade: true },
      speed: REDUCED_MOTION.matches ? 0 : 800,
      loop: multiple,
      allowTouchMove: multiple,
      keyboard: { enabled: true, onlyInViewport: true },
      autoplay:
        multiple && !REDUCED_MOTION.matches ? { delay, disableOnInteraction: false } : false,
      pagination: pagination(el),
      a11y: { paginationBulletMessage: "Go to slide {{index}}", slideRole: "group" },
      on: {
      
        slideChangeTransitionStart(swiper) {
          document.dispatchEvent(
            new CustomEvent("hero:slide-change", {
              detail: { slide: swiper.slides[swiper.activeIndex] },
            }),
          );
        },
        init(swiper) {
          // Pause while keyboard focus is inside the slider (WCAG 2.2.2).
          el.addEventListener("focusin", () => swiper.autoplay?.running && swiper.autoplay.pause());
          el.addEventListener(
            "focusout",
            () => swiper.autoplay?.paused && swiper.autoplay.resume(),
          );
        },
      },
    });
  });
}

/**
 * Footer trust logos
 */
export function initTrustSliders() {
  const mobile = window.matchMedia("(max-width: 1199px)");

  document.querySelectorAll("[data-trust-slider]").forEach((el) => {
    const wrapper = el.querySelector(".swiper-wrapper");
    const dotsEl = el.querySelector("[data-slider-dots]");
    const originals = [...el.querySelectorAll(".swiper-slide")];
    const count = originals.length;
    const loops = count > 2;
    const first = loops ? COPIES_EACH_SIDE * count : 0;
    let swiper = null;
    let dots = [];

    const copySet = () =>
      originals.map((slide) => {
        const copy = slide.cloneNode(true);
        copy.classList.add("is-copy");
        copy.setAttribute("aria-hidden", "true");
        copy.querySelectorAll("a").forEach((a) => a.setAttribute("tabindex", "-1"));
        return copy;
      });
    const addCopies = () => {
      if (!loops) return;
      for (let i = 0; i < COPIES_EACH_SIDE; i++) {
        wrapper.prepend(...copySet());
        wrapper.append(...copySet());
      }
    };
    const removeCopies = () =>
      el.querySelectorAll(".swiper-slide.is-copy").forEach((c) => c.remove());

    const realIndex = (sw) => (((sw.activeIndex - first) % count) + count) % count;
    const updateDots = (sw) =>
      dots.forEach((d, i) => d.classList.toggle("is-active", i === realIndex(sw)));
    const recentre = () => {
      if (!loops || !swiper) return;
      const i = swiper.activeIndex;
      // runCallbacks true: autoplay waits for the transition-end event before its next step.
      if (i < first || i >= first + count) swiper.slideTo(first + realIndex(swiper), 0, true);
    };

    const buildDots = () => {
      if (!dotsEl) return;
      dotsEl.innerHTML = "";
      dots = originals.map((_, i) => {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.className = "slider-dot";
        dot.setAttribute("aria-label", `Go to logo ${i + 1}`);
        dot.addEventListener("click", () => swiper?.slideTo(first + i));
        dotsEl.append(dot);
        return dot;
      });
    };

    const create = () => {
      addCopies();
      buildDots();
      swiper = new Swiper(el, {
        modules: [A11y, Autoplay],
        slidesPerView: "auto",
        spaceBetween: 32,
        initialSlide: first,
        speed: REDUCED_MOTION.matches ? 0 : 600,
        
        autoplay: REDUCED_MOTION.matches
          ? false
          : { delay: 3000, disableOnInteraction: false, waitForTransition: false },
        on: {
          
          slideChange: (sw) => {
            updateDots(sw);
            if (REDUCED_MOTION.matches) requestAnimationFrame(recentre);
          },
          slideChangeTransitionEnd: recentre,
          touchEnd: () => setTimeout(recentre, 700),
        },
      });
      updateDots(swiper);
      swiper.autoplay?.start();
    };

    const destroy = () => {
      swiper.destroy(true, true);
      swiper = null;
      removeCopies();
      if (dotsEl) dotsEl.innerHTML = "";
      dots = [];
    };

    const sync = () => {
      if (mobile.matches && !swiper) create();
      else if (!mobile.matches && swiper) destroy();
    };

    sync();
    mobile.addEventListener("change", sync);

    el.addEventListener("load", () => swiper?.update(), true);
  });
}

/**
 * Notice bar announcements 
 */
export function initNoticeSliders() {
  document.querySelectorAll("[data-notice-slider]").forEach((el) => {
    const slides = el.querySelectorAll(".swiper-slide");

    const fit = () => {
      el.style.height = "";
      slides.forEach((slide) => (slide.style.height = ""));
     
      el.style.height = `${Math.max(...Array.from(slides, (slide) => slide.offsetHeight))}px`;
      
      el.style.height = `${el.parentElement.offsetHeight}px`;
    };
    fit();

    const swiper = new Swiper(el, {
      modules: [Autoplay],
      direction: "vertical",
      slidesPerView: 1,
      loop: true,
      speed: REDUCED_MOTION.matches ? 0 : 600,
      allowTouchMove: false,
      autoplay: REDUCED_MOTION.matches
        ? false
        : { delay: 4000, disableOnInteraction: false, pauseOnMouseEnter: true },
    });

    const refresh = () => {
      fit();
      swiper.update();
    };
    document.fonts?.ready.then(refresh);
    window.addEventListener("resize", refresh, { passive: true });
  });
}

/**
 * Card 
 */
export function initCardsSliders() {
  document.querySelectorAll("[data-cards-slider]").forEach((el) => {
    const slider = window.matchMedia(`(max-width: ${Number(el.dataset.breakpoint) || 1199}px)`);
    const phone = window.matchMedia("(max-width: 768px)");
    const count = el.querySelectorAll(".swiper-slide").length;
    const container = el.closest(".site-container") || el.parentElement;
    let swiper = null;

    const offsets = () => {
      const box = container.getBoundingClientRect();
      const css = getComputedStyle(container);
      const viewport = document.documentElement.clientWidth;
      return {
        before: Math.max(0, Math.round(box.left + parseFloat(css.paddingLeft))),
        after: Math.max(0, Math.round(viewport - box.right + parseFloat(css.paddingRight))),
      };
    };

    const centreSnaps = (sw) => {
      const before = sw.params.slidesOffsetBefore;
      const after = sw.params.slidesOffsetAfter;
      const last = sw.slidesGrid.length - 1;
      const min = -before; // first card on the start padding
      const end = sw.slidesGrid[last] + before + sw.slidesSizesGrid[last] + after; // content width
      const max = Math.max(min, end - sw.size);

      el.classList.toggle("is-static", end <= sw.size);
      sw.snapGrid = sw.slidesGrid.map((left, i) => {
        const centred = left + before - (sw.size - sw.slidesSizesGrid[i]) / 2;
        const x = Math.min(max, Math.max(min, centred));

        if (x > min && x < 0) return 0;
        if (x < max && x > max - after) return max - after;
        return x;
      });

      sw.slidesGrid = [...sw.snapGrid];
    };

    const step = (sw, dir) => {
      const now = -sw.translate;
      const stops = sw.snapGrid;
      const target =
        dir > 0 ? stops.findIndex((x) => x > now + 1) : stops.findLastIndex((x) => x < now - 1);
      if (target !== -1) sw.slideTo(target);
    };

    const create = () => {
      el.classList.add("is-bleed");
      const { before, after } = offsets();
      swiper = new Swiper(el, {
        modules: [A11y, Keyboard, Navigation],
        slidesPerView: "auto",
        spaceBetween: Number(el.dataset.gap) || 20,
        slidesOffsetBefore: before,
        slidesOffsetAfter: after,
        initialSlide: phone.matches && count > 2 ? 1 : 0,
        on: { slidesUpdated: centreSnaps },
        watchOverflow: false,
        longSwipesRatio: 0.25,
        speed: REDUCED_MOTION.matches ? 0 : SWIPE_SPEED,
        keyboard: { enabled: true, onlyInViewport: true },
        navigation: {
          prevEl: el.querySelector("[data-slider-prev]"),
          nextEl: el.querySelector("[data-slider-next]"),
        },
        a11y: { slideRole: "group" },
      });
      swiper.slideNext = () => step(swiper, 1);
      swiper.slidePrev = () => step(swiper, -1);
    };

    const destroy = () => {
      swiper.destroy(true, true);
      swiper = null;
      el.classList.remove("is-bleed");
    };

    const sync = () => {
      if (slider.matches && !swiper) create();
      else if (!slider.matches && swiper) destroy();
    };

    let frame = 0;
    window.addEventListener(
      "resize",
      () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => {
          if (!swiper) return;
          const { before, after } = offsets();
          swiper.params.slidesOffsetBefore = before;
          swiper.params.slidesOffsetAfter = after;
          swiper.update();
        });
      },
      { passive: true },
    );

    sync();
    slider.addEventListener("change", sync);
  });
}

/**
 * Office photo gallery 
 */
export function initGallerySliders() {
  document.querySelectorAll("[data-gallery-slider]").forEach((el) => {
    const main = el.querySelector("[data-gallery-main]");
    const thumbsEl = el.querySelector("[data-gallery-thumbs]");
    const speed = REDUCED_MOTION.matches ? 0 : SWIPE_SPEED;

    const thumbs = thumbsEl
      ? new Swiper(thumbsEl, {
          modules: [Thumbs],
          slidesPerView: 4.5,
          spaceBetween: 8,
          centerInsufficientSlides: true,
          watchSlidesProgress: true,
          slideToClickedSlide: true,
          speed,
          breakpoints: {
            481: { slidesPerView: 7, spaceBetween: 12 },
            769: { slidesPerView: 7, spaceBetween: 16 },
            993: { slidesPerView: "auto", spaceBetween: 28 },
          },
        })
      : null;

    new Swiper(main, {
      modules: [A11y, Keyboard, Navigation, Thumbs],
      speed,
      spaceBetween: 0,
      rewind: true,
      keyboard: { enabled: true, onlyInViewport: true },
      navigation: {
        prevEl: main.querySelector("[data-gallery-prev]"),
        nextEl: main.querySelector("[data-gallery-next]"),
      },
      thumbs: thumbs ? { swiper: thumbs } : undefined,
      a11y: { slideRole: "group" },
    });
  });
}
