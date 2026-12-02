/**
 * Google reCAPTCHA v3
 */
const SELECTOR = "textarea.g-recaptcha-response:not([aria-label])";

const labelTextareas = () => {
  document.querySelectorAll(SELECTOR).forEach((textarea) => {
    textarea.setAttribute("aria-label", "reCAPTCHA response");
  });
};

// Google's script adds the badge later, at a time we don't control, so watch for it.
// Stop after 30 seconds so the observer doesn't run for the whole visit. Also called by
// deferred-scripts.js once reCAPTCHA loads (on first use of a form, possibly much later).
export function watchRecaptchaLabels() {
  labelTextareas();

  const observer = new MutationObserver(() => {
    if (document.querySelector(SELECTOR)) {
      labelTextareas();
    }
  });
  observer.observe(document.body, { childList: true, subtree: true });
  setTimeout(() => observer.disconnect(), 30000);
}

export default function initRecaptchaLabel() {
  // Only when reCAPTCHA loads with the page; deferred-scripts.js handles the deferred case.
  if (!document.querySelector('script[src*="recaptcha/api.js"]')) {
    return;
  }

  watchRecaptchaLabels();
}
