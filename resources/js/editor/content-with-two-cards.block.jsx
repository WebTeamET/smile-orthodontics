/**
 * Content with two cards block editor (radicle/content-with-two-cards). Attributes + Figma defaults
 * are registered in PHP (app/Blocks/ContentWithTwoCards.php).
 *
 * Canvas: title, intro, card titles, card text (Shift+Enter twice for a new paragraph), button texts.
 * Sidebar: background, texture + strength, intro alignment, each card's photo and link,
 * add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  RangeControl,
  TextControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { columns } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/content-with-two-cards";
export const title = __("Content With Two Cards", "radicle");
export const category = "design";
export const icon = columns;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_CARD = { imageId: 0, title: "", content: "", buttonText: "", buttonUrl: "" };
const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

/** One card on the canvas — mirrors the <article> in content-with-two-cards.blade.php. */
function Card({ card, onChange }) {
  const url = useMediaUrl(card.imageId);

  return (
    <li className="content-with-two-cards__item">
      <article className="card content-with-two-cards__card">
        {url && <img className="content-with-two-cards__img" src={url} alt="" />}
        <div className="content-with-two-cards__body">
          <RichText
            tagName="h3"
            className="h4 content-with-two-cards__card-title"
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
          placeholder={__("Button text (optional)…", "radicle")}
          onChange={(value) => onChange({ buttonText: value })}
        />
      </article>
    </li>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const {
    background,
    bgImageId,
    textureOpacity = 100,
    textAlign,
    title: heading,
    content,
  } = attributes;
  const cards = attributes.cards || [];
  const bgUrl = useMediaUrl(background !== "white" ? bgImageId : 0);
  const blockProps = useBlockProps({
    className: `content-with-two-cards content-with-two-cards--${background} content-with-two-cards--text-${textAlign} section-y`,
    style: { "--texture-opacity": textureOpacity / 100 },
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
            <>
              <MediaPicker
                label={__("Texture image", "radicle")}
                id={bgImageId}
                onChange={(id) => setAttributes({ bgImageId: id })}
                help={__("Blended into the background colour. Optional.", "radicle")}
              />
              <RangeControl
                label={__("Texture strength (%)", "radicle")}
                value={textureOpacity}
                min={0}
                max={100}
                onChange={(value) => setAttributes({ textureOpacity: value ?? 100 })}
                help={__("Blue circles texture: 100. A light band usually needs about 10.", "radicle")}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
            </>
          )}
          <ToggleGroupControl
            label={__("Intro text", "radicle")}
            value={textAlign}
            isBlock
            onChange={(value) => setAttributes({ textAlign: value })}
            help={__("The title stays centred.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="left" label={__("Left", "radicle")} />
            <ToggleGroupControlOption value="center" label={__("Centred", "radicle")} />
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
              help={__("A page path like /treatments/invisalign/ or a full URL. Empty = no button.", "radicle")}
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
        {bgUrl && (
          <img className="content-with-two-cards__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container flex flex-col gap-55">
          <div className="content-with-two-cards__copy">
            <RichText
              tagName="h2"
              className="section-title content-with-two-cards__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className="content-with-two-cards__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ul className="content-with-two-cards__list">
            {cards.map((card, i) => (
              <Card key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ContentWithTwoCards.php).
export const save = () => null;
