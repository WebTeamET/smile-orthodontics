/**
 * Contact Form 7 number fields ([number] tags
 */
const isCf7NumberField = (el) =>
  el instanceof HTMLInputElement && el.type === "number" && el.closest(".wpcf7");

export default function initNumberFields() {
  // Delegated, so forms added later (e.g. inside the appointment popup) are covered too.
  document.addEventListener("beforeinput", (event) => {
    const input = event.target;
    if (!isCf7NumberField(input) || !event.inputType.startsWith("insert")) {
      return;
    }

    const text = event.data ?? event.dataTransfer?.getData("text/plain") ?? "";
    if (/^[\d.]*$/.test(text)) {
      return;
    }

    event.preventDefault();

    if (event.inputType === "insertFromPaste" || event.inputType === "insertFromDrop") {
      const [whole, ...decimals] = text.replace(/[^\d.]/g, "").split(".");
      const cleaned = decimals.length ? `${whole}.${decimals.join("")}` : whole;
      if (cleaned) {
        input.value = cleaned;
        input.dispatchEvent(new Event("input", { bubbles: true })); // let CF7 re-check the field
      }
    }
  });
}
