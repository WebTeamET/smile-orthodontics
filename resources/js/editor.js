import domReady from "@wordpress/dom-ready";
import { registerBlockType } from "@wordpress/blocks";
import * as heroBlock from "./editor/hero.block";
import * as contentWithImageCardsBlock from "./editor/content-with-image-cards.block";
import * as blueLeftImgWithContentBlock from "./editor/blue-left-img-with-content.block";
import * as imageTitleCardsBlock from "./editor/image-title-cards.block";
import * as contentWithIconListBlock from "./editor/content-with-icon-list.block";
import * as imageLeftContentCardBlock from "./editor/image-left-content-card.block";
import * as beforeAfterWrapBlock from "./editor/before-after-wrap.block";
import * as fullBgImgContentBlock from "./editor/full-bg-img-content.block";
import * as innerBannerBlock from "./editor/inner-banner.block";
import * as imgLeftContentButtonsBlock from "./editor/img-left-content-buttons.block";
import * as bgBlueFaqSectionBlock from "./editor/bg-blue-faq-section.block";
import * as teamGridBlock from "./editor/team-grid.block";
import * as commonContentBlock from "./editor/common-content.block";
import * as imageContentCardsBlock from "./editor/image-content-cards.block";
import * as imageContentZigzagBlock from "./editor/image-content-zigzag.block";
import * as faqAccordionsBlock from "./editor/faq-accordions.block";
import * as faqItemBlock from "./editor/faq-item.block";
import * as stepsProcessBlock from "./editor/steps-process.block";
import * as iconWithThreeCardBlock from "./editor/icon-with-three-card.block";
import * as fourIconCardGridBlock from "./editor/four-icon-card-grid.block";
import * as retainerInstructionBlock from "./editor/retainer-instruction.block";
import * as fullWidthImageBlock from "./editor/full-width-image.block";
import * as costIconGridBlock from "./editor/cost-icon-grid.block";
import * as downloadCardsBlock from "./editor/download-cards.block";
import * as locationMapBlock from "./editor/location-map.block";
import * as imageGalleryBlock from "./editor/image-gallery.block";
import * as testimonialsBlock from "./editor/testimonials.block";
import * as videoTourBlock from "./editor/video-tour.block";
import * as contentListsImageBlock from "./editor/content-lists-image.block";
import * as contentWithTwoCardsBlock from "./editor/content-with-two-cards.block";
import * as tabWithVideoSliderBlock from "./editor/tab-with-video-slider.block";
import * as fourColumnPhotoCardsBlock from "./editor/four-column-photo-cards.block";
import * as textContentBlock from "./editor/text-content.block";

domReady(() => {

  const blocks = [
    heroBlock,
    contentWithImageCardsBlock,
    blueLeftImgWithContentBlock,
    imageTitleCardsBlock,
    contentWithIconListBlock,
    imageLeftContentCardBlock,
    beforeAfterWrapBlock,
    fullBgImgContentBlock,
    innerBannerBlock,
    imgLeftContentButtonsBlock,
    bgBlueFaqSectionBlock,
    teamGridBlock,
    commonContentBlock,
    imageContentCardsBlock,
    imageContentZigzagBlock,
    faqAccordionsBlock,
    faqItemBlock,
    stepsProcessBlock,
    iconWithThreeCardBlock,
    fourIconCardGridBlock,
    retainerInstructionBlock,
    fullWidthImageBlock,
    costIconGridBlock,
    downloadCardsBlock,
    locationMapBlock,
    imageGalleryBlock,
    testimonialsBlock,
    videoTourBlock,
    contentListsImageBlock,
    contentWithTwoCardsBlock,
    tabWithVideoSliderBlock,
    fourColumnPhotoCardsBlock,
    textContentBlock,
  ];

  blocks.forEach((block) => {

    const settings = Object.fromEntries(
      Object.entries({
        apiVersion: 3,
        title: block.title,
        category: block.category,
        icon: block.icon,
        attributes: block.attributes,
        supports: block.supports,
        edit: block.edit,
        save: block.save,
      }).filter(([, value]) => value !== undefined),
    );

    registerBlockType(block.name, settings);
  });
});
