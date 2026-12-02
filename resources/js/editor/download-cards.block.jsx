/**
 * Download cards editor (radicle/download-cards). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/DownloadCards.php).
 *
 * Canvas: title, intro (Shift+Enter twice for a new paragraph) and each card's name, inline.
 * Sidebar: file icon and card texture, then one panel per card (file or link, reorder / remove), add card.
 */
import { __, sprintf } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, TextControl } from "@wordpress/components";
import { download } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/download-cards";
export const title = __("Download Cards", "radicle");
export const category = "design";
export const icon = download;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, iconId, textureId } = attributes;
  const items = attributes.items || [];
  const iconUrl = useMediaUrl(iconId);
  const textureUrl = useMediaUrl(textureId);
  const setItems = (next) => setAttributes({ items: next });
  const updateItem = (i, patch) =>
    setItems(items.map((it, j) => (j === i ? { ...it, ...patch } : it)));
  const blockProps = useBlockProps({ className: "download-cards section-y" });
  const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Cards", "radicle")}>
          <MediaPicker
            label={__("File icon", "radicle")}
            id={iconId}
            onChange={(id) => setAttributes({ iconId: id })}
            help={__("Shown on every card (Figma: PDF icon, 55px).", "radicle")}
          />
          <MediaPicker
            label={__("Card texture", "radicle")}
            id={textureId}
            onChange={(id) => setAttributes({ textureId: id })}
            help={__("Blended into the blue cards (multiply). Optional.", "radicle")}
          />
        </PanelBody>
        {items.map((item, i) => (
          <PanelBody
            key={i}
            title={plain(item.title) || sprintf(__("Card %d", "radicle"), i + 1)}
            initialOpen={false}
          >
            <MediaPicker
              label={__("File (PDF)", "radicle")}
              type="application/pdf"
              id={item.fileId}
              onChange={(id) => updateItem(i, { fileId: id })}
              help={__("The card downloads this file.", "radicle")}
            />
            <TextControl
              label={__("Or a link", "radicle")}
              value={item.url || ""}
              onChange={(value) => updateItem(i, { url: value })}
              help={__(
                "Used when no file is picked; opens in a new tab. With neither, the card shows without a link.",
                "radicle",
              )}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <ItemControls items={items} index={i} onChange={setItems} min={0} />
          </PanelBody>
        ))}
        <PanelBody>
          <Button
            variant="secondary"
            onClick={() => setItems([...items, { title: "", fileId: 0, url: "" }])}
          >
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container">
          <div className="download-cards__inner">
            <div className="download-cards__copy">
              <RichText
                tagName="h2"
                className="section-title download-cards__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Intro text…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            <ul
              className="download-cards__list"
              style={textureUrl ? { "--card-texture": `url("${textureUrl}")` } : undefined}
            >
              {items.map((item, i) => (
                <li key={i}>
                  <div className="download-cards__card">
                    <span className="download-cards__icons">
                      {iconUrl && <img className="download-cards__file-icon" src={iconUrl} alt="" />}
                    </span>
                    <RichText
                      tagName="span"
                      className="download-cards__name"
                      value={item.title}
                      allowedFormats={INLINE}
                      placeholder={__("File name…", "radicle")}
                      onChange={(value) => updateItem(i, { title: value })}
                    />
                  </div>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/DownloadCards.php).
export const save = () => null;
