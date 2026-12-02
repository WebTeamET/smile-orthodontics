/**
 * Contact Form 7 ZIP code fields 
 */
const isZipField = (el) => el instanceof HTMLInputElement && el.classList.contains("us-zip");

// Digits only, no longer than the field allows.
const clean = (input, text) => text.replace(/\D+/g, "").slice(0, input.maxLength > 0 ? input.maxLength : undefined);

export default function initZipFields() {
  // Delegated, so forms added later (e.g. inside the appointment popup) are covered too.
  document.addEventListener("beforeinput", (event) => {
    const input = event.target;
    if (!isZipField(input) || !event.inputType.startsWith("insert")) return;

    const text = event.data ?? event.dataTransfer?.getData("text/plain") ?? "";
    if (/^\d*$/.test(text)) return; // digits: let the browser insert them (maxlength still applies)

    event.preventDefault();

    // Paste / drop: insert only the digits, at the caret, within maxlength.
    if (event.inputType === "insertFromPaste" || event.inputType === "insertFromDrop") {
      const { selectionStart: start, selectionEnd: end, value } = input;
      const room = (input.maxLength > 0 ? input.maxLength : Infinity) - (value.length - (end - start));
      const digits = text.replace(/\D+/g, "").slice(0, Math.max(0, room));
      if (!digits) return;
      input.setRangeText(digits, start, end, "end");
      input.dispatchEvent(new Event("input", { bubbles: true })); // let CF7 re-check the field
    }
  });

  // Safety net for changes that skip beforeinput (browser autofill, some mobile keyboards).
  document.addEventListener("input", (event) => {
    const input = event.target;
    if (!isZipField(input)) return;

    const cleaned = clean(input, input.value);
    if (cleaned !== input.value) input.value = cleaned;
  });
}
