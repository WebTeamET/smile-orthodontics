/**
 * Image popup 
 */
const TRIGGER = "[data-image-zoom]";

export default function initImageZoom() {
  const dialog = document.querySelector("[data-image-zoom-dialog]");
  if (!dialog || typeof dialog.showModal !== "function" || !document.querySelector(TRIGGER)) return;

  const frame = dialog.querySelector("[data-image-zoom-frame]");
  let opener = null;

  // The hint only when the image is wider than the frame (checked again on rotate / resize).
  const updateHint = () => {
    dialog.classList.toggle("is-scrollable", frame.scrollWidth > frame.clientWidth + 1);
  };

  const setSize = (img, width, height) => {
    if (!width || !height) return;
    img.style.setProperty("--zoom-w", `${width}px`);
    img.style.setProperty("--zoom-ratio", String(width / height));
    updateHint();
  };

  const open = (link) => {
    const source = link.querySelector("img");
    const img = document.createElement("img");
    img.className = "image-zoom-dialog__img";
    img.alt = source?.alt ?? "";
    img.decoding = "async";
    img.src = link.href;

    setSize(img, Number(link.dataset.width), Number(link.dataset.height));
    img.addEventListener("load", () => setSize(img, img.naturalWidth, img.naturalHeight), { once: true });

    frame.replaceChildren(img);
    opener = link;
    dialog.showModal();
    frame.scrollTo(0, 0);
    updateHint();
  };


  document.addEventListener("click", (e) => {
    const link = e.target.closest(TRIGGER);

    if (!link || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    open(link);
  });

  dialog.querySelector("[data-image-zoom-close]")?.addEventListener("click", () => dialog.close());


  // image does not.
  let downOutside = false;
  const isOutside = (target) => target === dialog || target === frame;
  dialog.addEventListener("pointerdown", (e) => (downOutside = isOutside(e.target)));
  dialog.addEventListener("click", (e) => {
    if (downOutside && isOutside(e.target)) dialog.close();
  });

  window.addEventListener("resize", () => dialog.open && updateHint());

  dialog.addEventListener("close", () => {
    frame.replaceChildren();
    dialog.classList.remove("is-scrollable");
    opener?.focus();
    opener = null;
  });
}
