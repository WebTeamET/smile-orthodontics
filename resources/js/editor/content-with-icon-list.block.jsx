/**
 * Content + icon list block editor (radicle/content-with-icon-list). Attributes + Figma
 * defaults are registered in PHP (app/Blocks/ContentWithIconList.php) and picked up from the server.
 *
 * Canvas: title, paragraphs (Shift+Enter twice for a new paragraph), button text and
 * every card's title + text are edited inline.
 * Sidebar: button link, plus add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, TextControl } from "@wordpress/components";
import { postList } from "@wordpress/icons";
import { ItemControls } from "./shared";
import toothSvg from "../../images/icons/tooth.svg?raw";

export const name = "radicle/content-with-icon-list";
export const title = __("Content With Icon List", "radicle");
export const category = "design";
export const icon = postList;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_CARD = { title: "", text: "" };

/** The same file the front end uses (resources/images/icons/tooth.svg), inlined by Vite. */
const Tooth = () => (
  <span
    className="content-with-icon-list__icon"
    style={{ display: "block" }}
    // Trusted theme file, not user input.
    dangerouslySetInnerHTML={{ __html: toothSvg }}
  />
);

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, buttonText, buttonUrl } = attributes;
  const cards = attributes.cards || [];
  const blockProps = useBlockProps({ className: "content-with-icon-list section-y" });
  const setCards = (next) => setAttributes({ cards: next });
  const updateCard = (index, patch) =>
    setCards(cards.map((c, i) => (i === index ? { ...c, ...patch } : c)));
  const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__("A page path like /technology/ or a full URL.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Cards", "radicle")}>
          {cards.map((card, i) => (
            <div key={i} style={{ display: "flex", alignItems: "center", gap: 8, marginBottom: 8 }}>
              <span
                style={{
                  flex: 1,
                  minWidth: 0,
                  overflow: "hidden",
                  textOverflow: "ellipsis",
                  whiteSpace: "nowrap",
                }}
              >
                {`${i + 1}. ${plain(card.title) || __("Untitled card", "radicle")}`}
              </span>
              <ItemControls items={cards} index={i} onChange={setCards} />
            </div>
          ))}
          <Button variant="secondary" onClick={() => setCards([...cards, { ...EMPTY_CARD }])}>
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container content-with-icon-list__inner">
          <div className="content-with-icon-list__content">
            <div className="flex flex-col gap-28">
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
                className="content-with-icon-list__text"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Paragraphs…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            <RichText
              tagName="span"
              className="btn btn-primary"
              value={buttonText}
              allowedFormats={[]}
              withoutInteractiveFormatting
              placeholder={__("Button text…", "radicle")}
              onChange={(value) => setAttributes({ buttonText: value })}
            />
          </div>
          <ul className="content-with-icon-list__list">
            {cards.map((card, i) => (
              <li key={i} className="content-with-icon-list__card">
                <Tooth />
                <RichText
                  tagName="h3"
                  className="content-with-icon-list__card-title"
                  value={card.title}
                  allowedFormats={INLINE}
                  placeholder={__("Card title…", "radicle")}
                  onChange={(value) => updateCard(i, { title: value })}
                />
                <RichText
                  tagName="p"
                  className="content-with-icon-list__card-text"
                  value={card.text}
                  allowedFormats={INLINE}
                  placeholder={__("Card text…", "radicle")}
                  onChange={(value) => updateCard(i, { text: value })}
                />
              </li>
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ContentWithIconList.php).
export const save = () => null;
