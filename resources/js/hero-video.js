/**
 * Hero background video. 
 */
export default function initHeroVideo() {
  const videos = document.querySelectorAll("[data-hero-video]");
  if (!videos.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const start = () => videos.forEach(load);
  const idle = window.requestIdleCallback || ((cb) => setTimeout(cb, 200));

  if (document.readyState === "complete") idle(start, { timeout: 2000 });
  else window.addEventListener("load", () => idle(start, { timeout: 2000 }), { once: true });
}

function load(video) {
  const source = document.createElement("source");
  source.src = video.dataset.src;
  if (video.dataset.type) source.type = video.dataset.type;
  video.append(source);
  video.muted = true; // required for autoplay
  video.load();

  video.addEventListener("playing", () => video.classList.add("is-playing"), { once: true });

  new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) video.play().catch(() => {});
    else video.pause();
  }).observe(video);
}
