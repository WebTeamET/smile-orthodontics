import initHeader from "./header.js";
import initFooter from "./footer.js";
import initHeroVideo from "./hero-video.js";
import initAnimations from "./animation.js";
import initBeforeAfter, { initBeforeAfterCases } from "./before-after.js";
import initAccordions, { initStableBackgrounds } from "./accordion.js";
import initAppointmentModal from "./appointment-modal.js";
import initNumberFields from "./number-fields.js";
import initZipFields from "./zip-fields.js";
import initPhoneFields from "./phone-fields.js";
import initFormFeedback from "./form-feedback.js";
import initFileFields from "./file-fields.js";
import initVideoTours from "./video-tour.js";
import initVideoEmbeds from "./video-embed.js";
import initVideoSliders from "./video-slider.js";
import initRecaptchaLabel from "./recaptcha-label.js";
import initBlogFilters from "./blog-filter.js";
import initImageZoom from "./image-zoom.js";
import initDeferredScripts from "./deferred-scripts.js";


initHeader();
initFooter();
initHeroVideo();
initAnimations();
initBeforeAfter();
initBeforeAfterCases();
initAccordions();
initStableBackgrounds();
initDeferredScripts(); // before the popup: a #appointment URL opens it (and focuses it) right away
initAppointmentModal();
initNumberFields();
initZipFields();
initPhoneFields();
initFormFeedback();
initFileFields();
initVideoTours();
initVideoEmbeds();
initVideoSliders();
initRecaptchaLabel();
initBlogFilters();
initImageZoom();


if (
  document.querySelector(
    "[data-hero-slider], [data-trust-slider], [data-notice-slider], [data-cards-slider], [data-gallery-slider]",
  )
) {
  import("./slider.js").then(
    ({ initHeroSliders, initTrustSliders, initNoticeSliders, initCardsSliders, initGallerySliders }) => {
      initNoticeSliders();
      initHeroSliders();
      initTrustSliders();
      initCardsSliders();
      initGallerySliders();
    },
  );
}
