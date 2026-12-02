/**
 * Video tours
 */
export default function initVideoTours() {
  document.querySelectorAll("[data-video-tour]").forEach((player) => {
    const video = player.querySelector("video");
    const button = player.querySelector("[data-video-toggle]");
    if (!video || !button) return;

    const sync = () => {
      const playing = !video.paused && !video.ended;
      player.classList.toggle("is-playing", playing);
      button.setAttribute("aria-label", playing ? button.dataset.labelPause : button.dataset.labelPlay);
    };

    button.addEventListener("click", () => {
      if (video.paused || video.ended) {
        // play() returns a promise; a refusal (e.g. a power-saving mode) just leaves the play icon up.
        video.play()?.catch(sync);
      } else {
        video.pause();
      }
    });

    ["play", "playing", "pause", "ended"].forEach((type) => video.addEventListener(type, sync));
    // Back to the poster frame at the end, ready to play again.
    video.addEventListener("ended", () => {
      video.currentTime = 0;
    });
  });
}
