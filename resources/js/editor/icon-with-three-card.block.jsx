/**
 * Icon cards editor (radicle/icon-with-three-card). Attributes are registered in PHP
 * (app/Blocks/IconWithThreeCard.php).
 *
 * Canvas: title, intro, each card's title and text — all inline.
 * Sidebar: background texture, each card's icon, add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, RangeControl } from "@wordpress/components";
import { grid } from "@wordpress/icons";
import { IconCardItem, IconCardsPanels, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/icon-with-three-card";
export const title = __("Icon With Three Card", "radicle");
export const category = "design";
export const icon = grid;

const INLINE = ["core/bold", "core/italic"];
export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, bgImageId, textureOpacity } = attributes;
  const cards = attributes.cards || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: "icon-with-three-card section-y",
    style: { "--texture-opacity": textureOpacity / 100 },
  });
  const setCards = (next) => setAttributes({ cards: next });
  const updateCard = (i, patch) =>
    setCards(cards.map((c, j) => (j === i ? { ...c, ...patch } : c)));

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background texture", "radicle")}>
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
        {bgUrl && (
          <img className="icon-with-three-card__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container icon-with-three-card__inner">
          <div className="icon-with-three-card__copy">
            <RichText
              tagName="h2"
              className="section-title icon-with-three-card__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className="icon-with-three-card__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ul className="icon-with-three-card__list">
            {cards.map((card, i) => (
              <IconCardItem key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/IconWithThreeCard.php).
export const save = () => null;
