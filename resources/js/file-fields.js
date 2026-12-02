/**
 * Contact Form 7 file uploads styled as a button + status (.cf7-upload, Doctor Referral Form):
 * the file input is visually hidden, its <label> is the "Choose Files" button, and the status
 * line shows what was picked ("0 Files Uploaded" → "1 File Uploaded: x-ray.pdf"). Reset to the
 * initial text when CF7 clears the form after sending.
 */
export default function initFileFields() {
  document.querySelectorAll(".cf7-upload").forEach((field) => {
    const input = field.querySelector('input[type="file"]');
    const status = field.querySelector(".cf7-upload__status");
    if (!input || !status) return;

    const empty = status.textContent;
    const update = () => {
      const names = [...(input.files ?? [])].map((file) => file.name);
      status.textContent = names.length
        ? `${names.length} ${names.length === 1 ? "File" : "Files"} Uploaded: ${names.join(", ")}`
        : empty;
    };

    input.addEventListener("change", update);
    // form.reset() clears the input after the event, so read it on the next tick.
    input.form?.addEventListener("reset", () => setTimeout(update));
  });
}
