/**
 * Scroll animations (GSAP + ScrollTrigger)
 */
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

const FROM = { y: 50, opacity: 0 };
const TO = { y: 0, opacity: 1, duration: 0.4, stagger: 0.1, delay: 0.2, ease: "power2.out" };

const targetsOf = (el) => (el.dataset.fadeUp === "self" ? [el] : [...el.children]);

const revealSlides = (el, early) => {
  const width = document.documentElement.clientWidth;
  let turn = 0;

  [...el.children].forEach((slide) => {
    const { left, right } = slide.getBoundingClientRect();
    const delay = right > 0 && left < width ? (early ? 0 : TO.delay) + TO.stagger * turn++ : 0;
    slide.style.setProperty("--fade-delay", `${delay.toFixed(2)}s`);
  });

  el.classList.remove("is-fade-pending");
};

export default function initAnimations() {
  const root = document.documentElement;
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (reduceMotion) {
    root.classList.remove("js-anim");
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  document.querySelectorAll("[data-fade-up]").forEach((el) => {
    if (el.closest(".hero__slide:not(:first-child)")) {
      gsap.set(targetsOf(el), FROM);
      return;
    }

    const onFirstScreen = el.getBoundingClientRect().top < window.innerHeight;

    const early = el.hasAttribute("data-fade-early");
    const start = onFirstScreen || early ? "top bottom" : "top 80%";

    if (el.dataset.fadeUp === "slides") {
      el.classList.add("is-fade-pending");
      ScrollTrigger.create({ trigger: el, start, once: true, onEnter: () => revealSlides(el, early) });
      return;
    }

    const tween = gsap.fromTo(targetsOf(el), FROM, { ...TO, ...(early ? { delay: 0 } : {}), paused: true });
    ScrollTrigger.create({
      trigger: el,
      start,
      animation: tween,
      toggleActions: "play none none none",
    });
  });


  window.__smileAnimReady = true;
  root.classList.remove("js-anim");

  document.addEventListener("hero:slide-change", (e) => {
    const copy = e.detail?.slide?.querySelector("[data-fade-up]");
    if (copy) gsap.fromTo(targetsOf(copy), FROM, TO);
  });

  window.addEventListener("load", () => ScrollTrigger.refresh(), { once: true });
}
