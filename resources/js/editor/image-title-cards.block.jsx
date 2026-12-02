/**
 * Image + title cards block editor (radicle/image-title-cards). Attributes + Figma defaults
 * are registered in PHP (app/Blocks/ImageTitleCards.php) and picked up from the server.
 *
 * Canvas: section title, subtitle and card titles are edited inline.
 * Sidebar: each card's image and link, plus add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, TextControl } from "@wordpress/components";
import { gallery } from "@wordpress/icons";
import { MediaPicker, useMediaUrl, ItemControls } from "./shared";

export const name = "radicle/image-title-cards";
export const title = __("Image Title Cards", "radicle");
export const category = "design";
export const icon = gallery;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_CARD = { imageId: 0, title: "", url: "" };

function Card({ card, onChange }) {
  const url = useMediaUrl(card.imageId);

  return (
    <li className="image-title-cards__item">
      <div className="image-title-cards__card">
        {url && <img className="image-title-cards__img" src={url} alt="" />}
        <span className="image-title-cards__bar">
          <RichText
            tagName="span"
            className="image-title-cards__title"
            value={card.title}
            allowedFormats={INLINE}
            placeholder={__("Card title…", "radicle")}
            onChange={(value) => onChange({ title: value })}
          />
        </span>
      </div>
    </li>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, subtitle } = attributes;
  const cards = attributes.cards || [];
  const blockProps = useBlockProps({ className: "image-title-cards section-y" });
  const setCards = (next) => setAttributes({ cards: next });
  const updateCard = (index, patch) =>
    setCards(cards.map((c, i) => (i === index ? { ...c, ...patch } : c)));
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
              help={__(
                "Portrait photo works best (cards are 460px tall). Transparent PNG/WebP cut-outs show the blue fade behind.",
                "radicle",
              )}
            />
            <TextControl
              label={__("Card link", "radicle")}
              value={card.url}
              onChange={(value) => updateCard(i, { url: value })}
              help={__(
                "A page path like /teen-orthodontics/ or a full URL. The whole card is clickable.",
                "radicle",
              )}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <ItemControls items={cards} index={i} onChange={setCards} />
          </PanelBody>
        ))}
        <PanelBody>
          <Button variant="secondary" onClick={() => setCards([...cards, { ...EMPTY_CARD }])}>
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container flex flex-col gap-55 max-768:gap-40">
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
          <ul className="image-title-cards__list">
            {cards.map((card, i) => (
              <Card key={i} card={card} onChange={(patch) => updateCard(i, patch)} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImageTitleCards.php).
export const save = () => null;
