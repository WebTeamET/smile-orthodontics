/**
 * Contact Form 7: feedback from the click to the answer (client QA 2026-11-30: "no success/fail
 * message on button action?").
 * - From the moment a form is sent, its submit button is dimmed and reads "Sending…". That covers
 *   the wait for reCAPTCHA in deferred-scripts.js and CF7's own reCAPTCHA token fetch, during which
 *   CF7 itself shows nothing (its "submitting" state starts only after the token).
 * - When CF7 has its answer (sent, invalid, failed, spam, …) the button comes back, and the message
 *   is scrolled into view if it's off screen.
 * - If CF7 still hasn't started sending 10 s after the click (reCAPTCHA stalled), the form's own
 *   "failed to send" message (data-failed-message, app/filters.php) is shown instead, so a click
 *   never goes unanswered.
 */
const SENDING_LABEL = "Sending…";
const STALL_TIMEOUT = 10000;
const DONE = new Set(["init", "submitting", "resetting"]); // statuses that aren't an answer

const timers = new WeakMap();

const reducedMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches;

function setSending(form, on) {
  form.classList.toggle("is-sending", on);
  form.querySelectorAll(".wpcf7-submit").forEach((button) => {
    if (on) {
      button.dataset.label ??= button.value; // CF7's [submit] is an <input type="submit">
      button.value = SENDING_LABEL;
    } else if (button.dataset.label !== undefined) {
      button.value = button.dataset.label;
      delete button.dataset.label;
    }
  });

  clearTimeout(timers.get(form));
  timers.delete(form);
  if (on) timers.set(form, setTimeout(() => stalled(form), STALL_TIMEOUT));
}

// Scrolls the message into view when part of it is off screen (e.g. the button was at the bottom).
function reveal(form) {
  const output = form.querySelector(".wpcf7-response-output");
  if (!output?.textContent.trim()) return;

  requestAnimationFrame(() => {
    const { top, bottom } = output.getBoundingClientRect();
    if (top >= 0 && bottom <= window.innerHeight) return;
    output.scrollIntoView({ block: "nearest", behavior: reducedMotion() ? "auto" : "smooth" });
  });
}

// CF7 never started sending (still "init"): show the form's failure message the way CF7 shows one.
function stalled(form) {
  timers.delete(form);
  const previous = form.getAttribute("data-status");
  if (previous !== "init") return; // sending or answered: CF7 handles it

  setSending(form, false);
  const message = form.dataset.failedMessage || "There was an error trying to send your message. Please try again later.";
  if (form.wpcf7) form.wpcf7.status = "failed";
  form.setAttribute("data-status", "failed");
  form.classList.remove(previous);
  form.classList.add("failed");
  form.querySelectorAll(".wpcf7-response-output").forEach((output) => (output.innerText = message));
  const status = form.closest(".wpcf7")?.querySelector(".screen-reader-response [role='status']");
  if (status) status.innerText = message; // CF7's live region for screen readers
  reveal(form);
}

export default function initFormFeedback() {
  // On window, in the capture phase: runs before deferred-scripts.js holds a form back for reCAPTCHA.
  window.addEventListener(
    "submit",
    (event) => {
      const form = event.target;
      if (form instanceof HTMLFormElement && form.closest(".wpcf7")) setSending(form, true);
    },
    true,
  );

  document.addEventListener("wpcf7statuschanged", (event) => {
    const form = event.target;
    const status = event.detail?.status ?? form.getAttribute("data-status");
    if (status === "submitting") {
      setSending(form, true);
    } else if (!DONE.has(status)) {
      setSending(form, false);
      reveal(form);
    }
  });
}
