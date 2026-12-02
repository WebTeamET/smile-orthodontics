/**
 * Footer
 */
export default function initFooter() {
  document.querySelectorAll("[data-footer-col]").forEach((col) => {
    const button = col.querySelector("[data-footer-col-toggle]");
    if (!button) return;

    button.addEventListener("click", () => {
      const open = !col.classList.contains("is-open");
      col.classList.toggle("is-open", open);
      button.setAttribute("aria-expanded", String(open));
    });
  });
}
