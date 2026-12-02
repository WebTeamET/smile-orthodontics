/**
 * Before/after 
 */
const LABEL_MIN = 30;
const LABEL_MAX = 70;
export default function initBeforeAfter() {
  document.querySelectorAll("[data-before-after]").forEach((el) => {
    const range = el.querySelector("[data-before-after-range]");
    if (!range) return;

    const set = (value) => {
      const pos = Math.max(0, Math.min(100, Math.round(value)));
      el.style.setProperty("--pos", `${pos}%`);
      el.classList.toggle("hide-before", pos < LABEL_MIN);
      el.classList.toggle("hide-after", pos > LABEL_MAX);
      range.value = pos;
      range.setAttribute("aria-valuetext", `${pos}% before photo`);
    };

    const fromPointer = (event) => {
      const rect = el.getBoundingClientRect();
      set(((event.clientX - rect.left) / rect.width) * 100);
    };

    let dragging = false;

    el.addEventListener("pointerdown", (event) => {
      if (event.button !== 0) return;
      dragging = true;
      el.setPointerCapture(event.pointerId);
      el.classList.add("is-dragging");
      fromPointer(event);
    });
    el.addEventListener("pointermove", (event) => dragging && fromPointer(event));
    const stop = () => {
      dragging = false;
      el.classList.remove("is-dragging");
    };
    el.addEventListener("pointerup", stop);
    el.addEventListener("pointercancel", stop);

    range.addEventListener("input", () => set(range.value));
  });
}


export function initBeforeAfterCases() {
  document.querySelectorAll("[data-before-after-cases]").forEach((root) => {
    const track = root.querySelector("[data-cases-track]");
    const cases = [...root.querySelectorAll("[data-before-after]")];
    const status = root.querySelector("[data-cases-status]");
    if (!track || cases.length < 2) return;
    let current = 0;

    const show = (index) => {
      current = (index + cases.length) % cases.length;
      track.style.transform = `translateX(${-100 * current}%)`;
      cases.forEach((el, i) => {
        el.inert = i !== current;
        el.toggleAttribute("aria-hidden", i !== current);
      });
      if (status) status.textContent = `Case ${current + 1} of ${cases.length}`;
    };

    root.querySelector("[data-cases-prev]")?.addEventListener("click", () => show(current - 1));
    root.querySelector("[data-cases-next]")?.addEventListener("click", () => show(current + 1));
  });
}
