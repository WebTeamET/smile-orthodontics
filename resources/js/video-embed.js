/**
 * Click-to-play videos 
 */
export default function initVideoEmbeds() {
  document.querySelectorAll("[data-video-embed]").forEach((box) => {
    const button = box.querySelector("[data-video-play]");
    if (!button) return;

    button.addEventListener("click", () => {
      const { embedType, embedSrc, embedTitle } = box.dataset;
      let player;

      if (embedType === "youtube") {
        player = document.createElement("iframe");
        player.src = embedSrc;
        player.title = embedTitle ? `Video: ${embedTitle}` : "Video";
        player.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
        player.allowFullscreen = true;
      } else {
        player = document.createElement("video");
        player.src = embedSrc;
        player.controls = true;
        player.autoplay = true;
        player.playsInline = true;
      }

      player.className = "video-embed__frame";
      box.append(player);
      button.remove();
      player.focus?.();
    });
  });
}
