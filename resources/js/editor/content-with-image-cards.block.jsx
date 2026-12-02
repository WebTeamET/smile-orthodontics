/**
 * Content + image cards block editor (radicle/content-with-image-cards). Attributes + Figma defaults are
 * registered in PHP (app/Blocks/ContentWithImageCards.php) and picked up from the server.
 *
 * Canvas: title, subtitle, paragraph, card titles and button texts are edited inline.
 * Sidebar: each card's image and link, plus add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, TextControl } from "@wordpress/components";
import { grid } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/content-with-image-cards";
export const title = __("Content With Image Cards", "radicle");
export const category = "design";
export const icon = grid;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_CARD = { imageId: 0, title: "", buttonText: "Learn More", buttonUrl: "" };

/** One card on the canvas — mirrors the <article> in content-with-image-cards.blade.php. */
function Card({ card, onChange }) {
  const url = useMediaUrl(card.imageId);

  return (
    <li className="content-with-image-cards__item">
      <article className="card content-with-image-cards__card">
        {url && <img className="content-with-image-cards__img" src={url} alt="" />}
        <RichText
          tagName="h3"
          className="h4 content-with-image-cards__title"
          value={card.title}
          allowedFormats={INLINE}
          placeholder={__("Card title…", "radicle")}
          onChange={(value) => onChange({ title: value })}
        />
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
  const { title: heading, subtitle, content } = attributes;
  const cards = attributes.cards || [];

  const blockProps = useBlockProps({
    className: "content-with-image-cards content-with-image-cards--editor section-y",
  });

  const updateCard = (index, patch) =>
    setAttributes({ cards: cards.map((c, i) => (i === index ? { ...c, ...patch } : c)) });

  const moveCard = (index, dir) => {
    const next = [...cards];
    const [item] = next.splice(index, 1);
    next.splice(index + dir, 0, item);
    setAttributes({ cards: next });
  };

  const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

  return (
    <>
      <InspectorControls>
        {cards.map((card, i) => (
          <PanelBody
            key={i}
            title={`${i + 1}. ${plain(card.title) || __("Untitled card", "radicle")}`}
            initialOpen={i === 0}
          >
            <MediaPicker
              label={__("Card image", "radicle")}
              id={card.imageId}
              onChange={(id) => updateCard(i, { imageId: id })}
              help={__("Landscape photo, shown 160px tall and cropped to fit.", "radicle")}
            />
            <TextControl
              label={__("Button link", "radicle")}
              value={card.buttonUrl}
              onChange={(value) => updateCard(i, { buttonUrl: value })}
              help={__("A page path like /treatments/invisalign/ or a full URL.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <div style={{ display: "flex", gap: 4, marginTop: 12 }}>
              <Button
                icon="arrow-up-alt2"
                label={__("Move up", "radicle")}
                disabled={i === 0}
                onClick={() => moveCard(i, -1)}
              />
              <Button
                icon="arrow-down-alt2"
                label={__("Move down", "radicle")}
                disabled={i === cards.length - 1}
                onClick={() => moveCard(i, 1)}
              />
              <Button
                icon="trash"
                label={__("Remove card", "radicle")}
                isDestructive
                disabled={cards.length <= 1}
                onClick={() => setAttributes({ cards: cards.filter((_, j) => j !== i) })}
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
        <div className="site-container flex flex-col gap-55">
          <div className="content-with-image-cards__copy">
            <div className="flex flex-col gap-10">
              <RichText
                tagName="h2"
                className="section-title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="section-subtitle"
                value={subtitle}
                allowedFormats={INLINE}
                placeholder={__("Subtitle…", "radicle")}
                onChange={(value) => setAttributes({ subtitle: value })}
              />
            </div>
            <RichText
              tagName="p"
              className="content-with-image-cards__text"
              value={content}
              allowedFormats={INLINE}
              placeholder={__("Intro paragraph…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>

          <ul className="content-with-image-cards__list">
            {cards.map((card, i) => (
              <Card key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ContentWithImageCards.php).
export const save = () => null;
