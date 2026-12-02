/**
 * Image card grid editor (radicle/four-column-photo-cards). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/FourColumnPhotoCards.php).
 *
 * Canvas: optional title and intro, and each card's title and text, inline. Sidebar: band, texture
 * and columns, then one panel per card (photo, reorder / remove), add card.
 */
import { __, sprintf } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, RangeControl, SelectControl } from "@wordpress/components";
import { grid } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/four-column-photo-cards";
export const title = __("Four Column Photo Cards", "radicle");
export const category = "design";
export const icon = grid;

const INLINE = ["core/bold", "core/italic"];

const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

function Card({ card, onChange }) {
  const imageUrl = useMediaUrl(card.imageId);

  return (
    <li className="four-column-photo-cards__card">
      {imageUrl && <img className="four-column-photo-cards__img" src={imageUrl} alt="" />}
      <div className="four-column-photo-cards__body">
        <RichText
          tagName="h3"
          className="four-column-photo-cards__card-title"
          value={card.title}
          allowedFormats={INLINE}
          placeholder={__("Card title…", "radicle")}
          onChange={(value) => onChange({ title: value })}
        />
        <RichText
          tagName="p"
          value={card.content}
          allowedFormats={[...INLINE, "core/link"]}
          placeholder={__("Card text…", "radicle")}
          onChange={(value) => onChange({ content: value })}
        />
      </div>
    </li>
  );
}

export const edit = ({ attributes, setAttributes, isSelected }) => {
  const { title: heading, content, background, bgImageId, textureTile, textureOpacity, columns } =
    attributes;
  const cards = attributes.cards || [];
  const snow = background !== "white";
  const textureUrl = useMediaUrl(snow ? bgImageId : 0);
  const setCards = (next) => setAttributes({ cards: next });
  const updateCard = (i, patch) =>
    setCards(cards.map((c, j) => (j === i ? { ...c, ...patch } : c)));
  const blockProps = useBlockProps({
    className: `four-column-photo-cards four-column-photo-cards--${snow ? "snow" : "white"} four-column-photo-cards--cols-${columns === 3 ? 3 : 4} section-y`,
    style: { "--texture-opacity": (textureOpacity ?? 10) / 100 },
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Layout", "radicle")}>
          <SelectControl
            label={__("Background", "radicle")}
            value={background}
            options={[
              { label: __("Snow (texture)", "radicle"), value: "snow" },
              { label: __("White", "radicle"), value: "white" },
            ]}
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <SelectControl
            label={__("Cards per row (desktop)", "radicle")}
            value={String(columns)}
            options={[
              { label: "4", value: "4" },
              { label: "3", value: "3" },
            ]}
            onChange={(value) => setAttributes({ columns: Number(value) })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          {snow && (
            <>
              <MediaPicker
                label={__("Texture", "radicle")}
                id={bgImageId}
                onChange={(id) => setAttributes({ bgImageId: id })}
                help={__("Multiplied over the Snow band.", "radicle")}
              />
              <RangeControl
                label={__("Texture strength (%)", "radicle")}
                value={textureOpacity}
                min={0}
                max={100}
                onChange={(value) => setAttributes({ textureOpacity: value ?? 10 })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <RangeControl
                label={__("Texture tile width (px)", "radicle")}
                help={__("Repeats the texture at this width; 0 stretches one copy over the band.", "radicle")}
                value={textureTile || 0}
                min={0}
                max={2000}
                onChange={(value) => setAttributes({ textureTile: value ?? 0 })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
            </>
          )}
        </PanelBody>
        {cards.map((card, i) => (
          <PanelBody
            key={i}
            title={plain(card.title) || sprintf(__("Card %d", "radicle"), i + 1)}
            initialOpen={false}
          >
            <MediaPicker
              label={__("Photo", "radicle")}
              id={card.imageId}
              onChange={(id) => updateCard(i, { imageId: id })}
              help={__("Alt text comes from the Media Library.", "radicle")}
            />
            <ItemControls items={cards} index={i} onChange={setCards} min={0} />
          </PanelBody>
        ))}
        <PanelBody>
          <Button
            variant="secondary"
            onClick={() => setCards([...cards, { imageId: 0, title: "", content: "" }])}
          >
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {textureUrl &&
          (textureTile ? (
            <span
              className="four-column-photo-cards__bg four-column-photo-cards__bg--tile"
              style={{ backgroundImage: `url("${textureUrl}")`, backgroundSize: `${textureTile}px auto` }}
            />
          ) : (
            <img className="four-column-photo-cards__bg" src={textureUrl} alt="" />
          ))}
        <div className="site-container four-column-photo-cards__inner">
          {/* Title and intro are optional: shown while empty only when the block is selected. */}
          {(heading || content || isSelected) && (
            <div className="four-column-photo-cards__copy">
              <RichText
                tagName="h2"
                className="section-title four-column-photo-cards__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title (optional)…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Intro text (optional)…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
          )}
          <ul className="four-column-photo-cards__list">
            {cards.map((card, i) => (
              <Card key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/FourColumnPhotoCards.php).
export const save = () => null;
