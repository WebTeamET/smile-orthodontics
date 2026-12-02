/**
 * Image + content cards block editor (radicle/image-content-cards). Attributes + Figma defaults
 * are registered in PHP (app/Blocks/ImageContentCards.php).
 *
 * Canvas: title, intro, card titles, card text and button texts inline.
 * Sidebar: background, texture, each card's photo and link, add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  SelectControl,
  TextControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { grid } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/image-content-cards";
export const title = __("Image Content Cards", "radicle");
export const category = "design";
export const icon = grid;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_CARD = { imageId: 0, title: "", content: "", buttonText: "Learn More", buttonUrl: "" };
const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

/** One card on the canvas — mirrors the <article> in image-content-cards.blade.php. */
function Card({ card, onChange }) {
  const url = useMediaUrl(card.imageId);

  return (
    <li className="image-content-cards__item">
      <article className="card image-content-cards__card">
        {url && <img className="image-content-cards__img" src={url} alt="" />}
        <div className="image-content-cards__body">
          <RichText
            tagName="h3"
            className="h4 image-content-cards__card-title"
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
        <RichText
          tagName="span"
          className="btn btn-primary"
          value={card.buttonText}
          allowedFormats={[]}
          withoutInteractiveFormatting
          placeholder={__("Button text…", "radicle")}
          onChange={(value) => onChange({ buttonText: value })}
        />
      </article>
    </li>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { background, bgImageId, textureBlend, textAlign, title: heading, content } = attributes;
  const cards = attributes.cards || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `image-content-cards image-content-cards--${background} image-content-cards--text-${textAlign} image-content-cards--texture-${textureBlend || "multiply"} image-content-cards--editor section-y`,
  });

  const updateCard = (index, patch) =>
    setAttributes({ cards: cards.map((c, i) => (i === index ? { ...c, ...patch } : c)) });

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
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
          </ToggleGroupControl>
          {background !== "white" && (
            <MediaPicker
              label={__("Texture image", "radicle")}
              id={bgImageId}
              onChange={(id) => setAttributes({ bgImageId: id })}
              help={__("Blended into the background colour. Optional.", "radicle")}
            />
          )}
          {background !== "white" && bgImageId > 0 && (
            <SelectControl
              label={__("Texture blend", "radicle")}
              value={textureBlend || "multiply"}
              options={[
                { value: "multiply", label: __("Blend into the background colour", "radicle") },
                { value: "normal", label: __("Show as is (colours already final)", "radicle") },
              ]}
              onChange={(value) => setAttributes({ textureBlend: value })}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          )}
          <ToggleGroupControl
            label={__("Intro text", "radicle")}
            value={textAlign}
            isBlock
            onChange={(value) => setAttributes({ textAlign: value })}
            help={__(
              "Centred suits a one-line intro; left suits a longer paragraph. The title stays centred.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="center" label={__("Centred", "radicle")} />
            <ToggleGroupControlOption value="left" label={__("Left", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
        {cards.map((card, i) => (
          <PanelBody
            key={i}
            title={`${i + 1}. ${plain(card.title) || __("Untitled card", "radicle")}`}
            initialOpen={false}
          >
            <MediaPicker
              label={__("Card photo", "radicle")}
              id={card.imageId}
              onChange={(id) => updateCard(i, { imageId: id })}
              help={__("Landscape photo, shown 300px tall and cropped to fit.", "radicle")}
            />
            <TextControl
              label={__("Button link", "radicle")}
              value={card.buttonUrl}
              onChange={(value) => updateCard(i, { buttonUrl: value })}
              help={__(
                "A page path like /treatments/invisalign/ or a full URL. Empty = no button.",
                "radicle",
              )}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <div style={{ marginTop: 12 }}>
              <ItemControls
                items={cards}
                index={i}
                onChange={(next) => setAttributes({ cards: next })}
              />
            </div>
          </PanelBody>
        ))}
        <PanelBody>
          <Button
            variant="secondary"
            onClick={() => setAttributes({ cards: [...cards, { ...EMPTY_CARD }] })}
          >
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {background !== "white" && bgUrl && (
          <img className="image-content-cards__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container flex flex-col gap-55">
          <div className="image-content-cards__copy">
            <RichText
              tagName="h2"
              className="section-title image-content-cards__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className="image-content-cards__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ul className="image-content-cards__list">
            {cards.map((card, i) => (
              <Card key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImageContentCards.php).
export const save = () => null;
