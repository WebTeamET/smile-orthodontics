/**
 * Plugin scripts loaded only when they're needed (PageSpeed, 2026-11-27).
 *
 * app/filters.php prints these as inert placeholders (<script type="text/plain"
 * data-defer-group="…" data-src="…">); their inline data scripts still run as before.
 * - "recaptcha": Google reCAPTCHA v3 (~360 KB) and Contact Form 7's reCAPTCHA module load when a
 *   visitor starts using a form or opens the appointment popup. A form sent before they're ready
 *   waits for them (5 s at most), so every submission still carries a reCAPTCHA token.
 * - "instagram": the Spotlight feed and React load on the first scroll / tap / key press, or when the
 *   footer feed is 1000px from the screen.
 * Both used to run on every page view and were most of the main-thread blocking time.
 */
import { watchRecaptchaLabels } from "./recaptcha-label.js";

const FORM_AREA = '.wpcf7, [data-appointment-modal], [data-appointment-open], a[href="#appointment"]';
const READY_TIMEOUT = 5000; // longest a form waits for reCAPTCHA before it's sent anyway

const placeholders = (group) => [
  ...document.querySelectorAll(`script[type="text/plain"][data-defer-group="${group}"]`),
];

// Swaps a placeholder for the real script and resolves once it has run.
const loadScript = (placeholder) =>
  new Promise((resolve, reject) => {
    const script = document.createElement("script");
    script.src = placeholder.dataset.src;
    script.id = placeholder.id;
    script.onload = resolve;
    script.onerror = reject;
    placeholder.replaceWith(script);
  });

// Loads scripts one after another, in page order (each may need the previous one).
const loadInOrder = (tags) => tags.reduce((chain, tag) => chain.then(() => loadScript(tag)), Promise.resolve());

// Contact Form 7's module starts on DOMContentLoaded, which has already fired when it loads here.
// While it runs, a DOMContentLoaded listener it adds is called straight away instead.
const runAsIfDomReady = (load) => {
  const add = document.addEventListener;
  document.addEventListener = function (type, listener, options) {
    if (type !== "DOMContentLoaded") return add.call(this, type, listener, options);
    const event = new Event(type);
    typeof listener === "function" ? listener.call(document, event) : listener?.handleEvent?.(event);
  };
  return load().finally(() => delete document.addEventListener);
};

function initRecaptcha() {
  const google = document.querySelector('#google-recaptcha-js[type="text/plain"]');
  if (!google) return;

  let loading = null;
  let settled = false;

  const load = () =>
    (loading ??= loadScript(google)
      // grecaptcha.execute only exists once Google's second script has loaded.
      .then(() => new Promise((resolve) => window.grecaptcha.ready(resolve)))
      .then(() => runAsIfDomReady(() => loadInOrder(placeholders("recaptcha"))))
      .then(() => watchRecaptchaLabels())
      // If Google's script is blocked (e.g. an ad blocker), forms behave as they did before.
      .catch(() => {})
      .finally(() => (settled = true)));

  // "click" also covers opening the popup from the keyboard (Enter on the link).
  const TRIGGERS = ["focusin", "pointerdown", "touchstart", "click"];
  const start = (event) => {
    if (!event.target.closest?.(FORM_AREA)) return;
    TRIGGERS.forEach((type) => document.removeEventListener(type, start, true));
    load();
  };
  TRIGGERS.forEach((type) => document.addEventListener(type, start, { capture: true, passive: true }));

  // A #appointment URL opens the popup as the page loads.
  if (window.location.hash === "#appointment") load();

  // A form sent before reCAPTCHA is ready (autofill + Enter, a quick click) waits for it, then sends.
  // It waits READY_TIMEOUT at most: if Google's script stalls or is half blocked (grecaptcha.ready
  // never fires), the form is sent without a token and CF7 answers with its failure message,
  // instead of the click doing nothing (client QA 2026-11-30). form-feedback.js shows "Sending…".
  const held = new WeakSet();
  document.addEventListener(
    "submit",
    (event) => {
      const form = event.target;
      if (settled || !form.closest?.(".wpcf7")) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      if (held.has(form)) return; // already waiting (a second click / Enter): send once
      held.add(form);
      const submitter = event.submitter?.form === form ? event.submitter : undefined;
      Promise.race([load(), new Promise((resolve) => setTimeout(resolve, READY_TIMEOUT))]).then(() => {
        settled = true; // stalled: later forms don't wait either
        held.delete(form);
        form.requestSubmit(submitter);
      });
    },
    true,
  );
}

function initInstagram() {
  const feeds = document.querySelectorAll(".spotlight-instagram-feed");
  if (!feeds.length || !placeholders("instagram").length) return;

  // Starts on the visitor's first scroll / tap / key press (long before they reach the footer, so
  // the feed is ready as it used to be), or when the feed is near the screen without scrolling
  // (short pages, links to the footer).
  const TRIGGERS = ["scroll", "pointerdown", "keydown", "touchstart"];
  let started = false;
  const observer = new IntersectionObserver((entries) => entries.some((e) => e.isIntersecting) && start(), {
    rootMargin: "1000px 0px",
  });
  function start() {
    if (started) return;
    started = true;
    observer.disconnect();
    TRIGGERS.forEach((type) => window.removeEventListener(type, start, true));
    // The feed's own start-up waits for DOMContentLoaded, which has passed, so start it here.
    loadInOrder(placeholders("instagram"))
      .then(() => window.SpotlightInstagram?.init())
      .catch(() => {});
  }
  TRIGGERS.forEach((type) => window.addEventListener(type, start, { capture: true, passive: true }));
  feeds.forEach((feed) => observer.observe(feed.closest("section") ?? feed));
}

export default function initDeferredScripts() {
  initRecaptcha();
  initInstagram();
}
