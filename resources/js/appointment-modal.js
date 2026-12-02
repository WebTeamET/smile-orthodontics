/**
 * "Request An Appointment" popup
 */
const TRIGGERS = '[data-appointment-open], a[href="#appointment"]';

export default function initAppointmentModal() {
  const modal = document.querySelector("[data-appointment-modal]");
  if (!modal || typeof modal.showModal !== "function") return;

  const menuToggle = document.querySelector("[data-menu-toggle]");
  let opener = null;

  document.querySelectorAll(TRIGGERS).forEach((link) => link.setAttribute("aria-haspopup", "dialog"));

  const open = (trigger) => {
    opener = trigger;
    if (menuToggle?.getAttribute("aria-expanded") === "true") menuToggle.click();
    modal.showModal();
  };

  document.addEventListener("click", (e) => {
    const link = e.target.closest(TRIGGERS);
    if (!link || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    open(link);
  });

  modal.querySelector("[data-appointment-close]")?.addEventListener("click", () => modal.close());


  let downOnBackdrop = false;
  modal.addEventListener("pointerdown", (e) => (downOnBackdrop = e.target === modal));
  modal.addEventListener("click", (e) => {
    if (downOnBackdrop && e.target === modal) modal.close();
  });

  modal.addEventListener("close", () => {
    const target = opener?.offsetParent !== null ? opener : menuToggle;
    target?.focus();
    opener = null;
  });

  if (window.location.hash === "#appointment") modal.showModal();
}
