/**
 * Four icon cards editor (radicle/four-icon-card-grid). Attributes are registered in PHP
 * (app/Blocks/FourIconCardGrid.php).
 *
 * Canvas: title, subtitle, intro, each card's title and text, closing paragraph — all inline.
 * Sidebar: background texture, each card's icon, add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  PanelBody,
  RangeControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { grid } from "@wordpress/icons";
import { IconCardItem, IconCardsPanels, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/four-icon-card-grid";
export const title = __("Four Icon Card Grid", "radicle");
export const category = "design";
export const icon = grid;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    background = "blue",
    title: heading,
    subtitle,
    content,
    closing,
    bgImageId,
    textureOpacity,
    cardBorder = "blue",
  } = attributes;
  const cards = attributes.cards || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `four-icon-card-grid four-icon-card-grid--${background} four-icon-card-grid--border-${cardBorder} section-y`,
    style: { "--texture-opacity": textureOpacity / 100 },
  });
  const setCards = (next) => setAttributes({ cards: next });
  const updateCard = (i, patch) =>
    setCards(cards.map((c, j) => (j === i ? { ...c, ...patch } : c)));

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <ToggleGroupControl
            label={__("Colour", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
          </ToggleGroupControl>
          <ToggleGroupControl
            label={__("Card outline", "radicle")}
            value={cardBorder}
            isBlock
            onChange={(value) => setAttributes({ cardBorder: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
        <PanelBody title={__("Background texture", "radicle")} initialOpen={background === "blue"}>
          <MediaPicker
            label={__("Texture image", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Blended into the blue band. Optional.", "radicle")}
          />
          <RangeControl
            label={__("Texture strength (%)", "radicle")}
            value={textureOpacity}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ textureOpacity: value ?? 40 })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <IconCardsPanels cards={cards} onChange={setCards} />
      </InspectorControls>

      <section {...blockProps}>
        {background === "blue" && bgUrl && (
          <img className="four-icon-card-grid__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container four-icon-card-grid__inner">
          <div className="four-icon-card-grid__copy">
            <div className="four-icon-card-grid__heading">
              <RichText
                tagName="h2"
                className="section-title four-icon-card-grid__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="section-subtitle four-icon-card-grid__subtitle"
                value={subtitle}
                allowedFormats={INLINE}
                placeholder={__("Subtitle (optional)…", "radicle")}
                onChange={(value) => setAttributes({ subtitle: value })}
              />
            </div>
            <RichText
              tagName="p"
              className="four-icon-card-grid__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ul className="four-icon-card-grid__list">
            {cards.map((card, i) => (
              <IconCardItem key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
          <RichText
            tagName="p"
            className="four-icon-card-grid__text four-icon-card-grid__closing"
            value={closing}
            allowedFormats={[...INLINE, "core/link"]}
            placeholder={__("Paragraph under the cards (optional)…", "radicle")}
            onChange={(value) => setAttributes({ closing: value })}
          />
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/FourIconCardGrid.php).
export const save = () => null;
