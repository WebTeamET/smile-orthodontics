/**
 * Contact Form 7 US phone fields (tel tags with the `us-phone` option; class and error text added
 * in app/filters.php). Shows the same error as the submit check while the visitor fills the form:
 * - right away when the number gets too many digits (an 11th digit, or a 12th after a leading 1),
 * - when they leave the field with a number that isn't a valid 10-digit US number,
 * and clears it as soon as the number is valid. The submit check stays, so it works without JS.
 */
const isPhoneField = (el) => el instanceof HTMLInputElement && el.classList.contains("us-phone");

// Same rule as $usPhone in app/filters.php: 10 digits (a leading country code 1 is allowed),
// area code and exchange not starting with 0 or 1.
const digitsOf = (value) => value.replace(/\D+/g, "");
const isValid = (value) => {
  let digits = digitsOf(value);
  if (digits.length === 11 && digits[0] === "1") digits = digits.slice(1);
  return /^[2-9]\d{2}[2-9]\d{6}$/.test(digits);
};
const isTooLong = (value) => {
  const digits = digitsOf(value);
  return digits.length > 11 || (digits.length === 11 && digits[0] !== "1");
};

const shown = new WeakSet(); // fields showing this error

// The id CF7 gives a field's error (its screen-reader list item), so CF7's own clean-up removes ours too.
const errorId = (input) =>
  `${input.form?.wpcf7?.unitTag ?? input.form?.querySelector('[name="_wpcf7_unit_tag"]')?.value}-ve-${input.name}`.replaceAll(
    /[^0-9a-z_-]+/gi,
    "",
  );

// Removes the field's error the way CF7 does (whichever message it shows).
function clearError(input) {
  const wrap = input.closest(".wpcf7-form-control-wrap");
  input.closest(".wpcf7")?.querySelector(`.screen-reader-response li#${errorId(input)}`)?.remove();
  wrap?.querySelector(".wpcf7-not-valid-tip")?.remove();
  input.setAttribute("aria-invalid", "false");
  input.removeAttribute("aria-describedby");
  input.classList.remove("wpcf7-not-valid");
  input.setCustomValidity("");
  shown.delete(input);
}

// Shows the error with CF7's markup: the visible tip under the field plus the screen-reader list item.
function showError(input) {
  const wrap = input.closest(".wpcf7-form-control-wrap");
  if (!wrap) return;

  const message = input.dataset.usPhoneError || "Please enter a valid phone number.";
  shown.add(input);
  if (wrap.querySelector(".wpcf7-not-valid-tip")?.textContent === message) return; // already showing

  clearError(input);
  shown.add(input);
  const id = errorId(input);

  const list = input.closest(".wpcf7")?.querySelector(".screen-reader-response ul");
  if (list) {
    const item = document.createElement("li");
    item.id = id;
    if (input.id) {
      const link = document.createElement("a");
      link.href = `#${input.id}`;
      link.textContent = message;
      item.append(link);
    } else {
      item.textContent = message;
    }
    list.append(item);
  }

  const tip = document.createElement("span");
  tip.className = "wpcf7-not-valid-tip";
  tip.setAttribute("aria-hidden", "true");
  tip.textContent = message;
  wrap.append(tip);

  input.setAttribute("aria-invalid", "true");
  input.setAttribute("aria-describedby", id);
  input.classList.add("wpcf7-not-valid");
  input.setCustomValidity(message);
}

// While typing (`live`) only a too-long number gets a new error; on leaving the field any invalid one does.
function check(input, live) {
  const value = input.value.trim();
  if (value === "") {
    if (shown.has(input)) clearError(input); // empty: CF7's own "required" check reports it
    return;
  }
  if (isValid(value)) {
    if (shown.has(input)) clearError(input);
    return;
  }
  if (!live || isTooLong(value) || shown.has(input)) showError(input);
}

export default function initPhoneFields() {
  // Delegated, so forms added later (e.g. inside the appointment popup) are covered too.
  document.addEventListener("input", (event) => {
    if (isPhoneField(event.target)) check(event.target, true);
  });

  // CF7 re-checks every field up to the changed one in its own change listener on the form, and clears
  // errors it doesn't find itself (its tel check passes up to 15 digits). This listener runs after it,
  // so it puts the phone error back for the phone field and any field after it.
  document.addEventListener("change", (event) => {
    const target = event.target;
    const form = target?.form;
    if (!form) return;

    form.querySelectorAll("input.us-phone").forEach((input) => {
      if (input === target || input.compareDocumentPosition(target) & Node.DOCUMENT_POSITION_FOLLOWING) {
        check(input, false);
      }
    });
  });
}
