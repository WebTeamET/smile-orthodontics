/**
 * Testimonials editor (radicle/testimonials). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/Testimonials.php).
 *
 * Canvas: title, each quote and name inline. Sidebar: band texture, add / reorder / remove quotes.
 */
import { __, sprintf } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody } from "@wordpress/components";
import { quote } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/testimonials";
export const title = __("Testimonials", "radicle");
export const category = "design";
export const icon = quote;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, textureId } = attributes;
  const items = attributes.items || [];
  const setItems = (next) => setAttributes({ items: next });
  const updateItem = (i, patch) =>
    setItems(items.map((it, j) => (j === i ? { ...it, ...patch } : it)));
  const bgUrl = useMediaUrl(textureId);
  const blockProps = useBlockProps({ className: "testimonials section-y" });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <MediaPicker
            label={__("Band texture (shown as is)", "radicle")}
            id={textureId}
            onChange={(id) => setAttributes({ textureId: id })}
          />
        </PanelBody>
        <PanelBody title={__("Quotes", "radicle")}>
          {items.map((item, i) => (
            <div key={i} style={{ marginBottom: 12 }}>
              <strong>{sprintf(__("Quote %d", "radicle"), i + 1)}</strong>
              <ItemControls items={items} index={i} onChange={setItems} min={0} />
            </div>
          ))}
          <Button variant="secondary" onClick={() => setItems([...items, { quote: "", name: "" }])}>
            {__("Add quote", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="testimonials__bg" src={bgUrl} alt="" aria-hidden="true" />}
        <div className="site-container testimonials__inner">
          <RichText
            tagName="h2"
            className="section-title testimonials__title"
            value={heading}
            allowedFormats={INLINE}
            placeholder={__("Section title…", "radicle")}
            onChange={(value) => setAttributes({ title: value })}
          />
          <ul className="testimonials__list">
            {items.map((item, i) => (
              <li key={i} className="testimonials__card">
                <div className="testimonials__figure">
                  <RichText
                    tagName="p"
                    className="testimonials__text"
                    value={item.quote}
                    allowedFormats={INLINE}
                    placeholder={__("Quote…", "radicle")}
                    onChange={(value) => updateItem(i, { quote: value })}
                  />
                  <RichText
                    tagName="p"
                    className="testimonials__name"
                    value={item.name}
                    allowedFormats={[]}
                    placeholder={__("Name…", "radicle")}
                    onChange={(value) => updateItem(i, { name: value })}
                  />
                </div>
              </li>
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/Testimonials.php).
export const save = () => null;
