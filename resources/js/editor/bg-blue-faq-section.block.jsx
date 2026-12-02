/**
 * Blue FAQ section editor (radicle/bg-blue-faq-section). Attributes + defaults are registered
 * in PHP (app/Blocks/BgBlueFaqSection.php).
 *
 * Canvas: title, subtitle, intro and every question + answer inline (all shown open here;
 * Shift+Enter for a line break). Sidebar: background texture, add / reorder / remove items.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, ToggleControl } from "@wordpress/components";
import { list } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/bg-blue-faq-section";
export const title = __("Bg Blue FAQ Section", "radicle");
export const category = "design";
export const icon = list;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, subtitle, content, bgImageId, firstOpen } = attributes;
  const items = attributes.items || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({ className: "bg-blue-faq-section section-y" });
  const setItems = (next) => setAttributes({ items: next });
  const updateItem = (i, patch) =>
    setItems(items.map((it, j) => (j === i ? { ...it, ...patch } : it)));
  const plain = (html) => (html || "").replace(/<[^>]+>/g, " ");

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <MediaPicker
            label={__("Texture photo", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Shown at 30% over the blue (multiply). Optional.", "radicle")}
          />
        </PanelBody>
        <PanelBody title={__("Questions", "radicle")}>
          <ToggleControl
            label={__("First question open", "radicle")}
            checked={firstOpen}
            onChange={(value) => setAttributes({ firstOpen: value })}
            __nextHasNoMarginBottom
          />
          {items.map((it, i) => (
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
                {`${i + 1}. ${plain(it.title) || __("Untitled", "radicle")}`}
              </span>
              <ItemControls items={items} index={i} onChange={setItems} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setItems([...items, { title: "", content: "" }])}
          >
            {__("Add question", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="bg-blue-faq-section__bg" src={bgUrl} alt="" />}
        <div className="site-container">
          <div className="bg-blue-faq-section__inner">
            <div className="bg-blue-faq-section__copy">
              <div className="flex flex-col gap-10">
                <RichText
                  tagName="h2"
                  className="section-title bg-blue-faq-section__title"
                  value={heading}
                  allowedFormats={INLINE}
                  placeholder={__("Section title…", "radicle")}
                  onChange={(value) => setAttributes({ title: value })}
                />
                <RichText
                  tagName="p"
                  className="section-subtitle bg-blue-faq-section__subtitle"
                  value={subtitle}
                  allowedFormats={INLINE}
                  placeholder={__("Subtitle…", "radicle")}
                  onChange={(value) => setAttributes({ subtitle: value })}
                />
              </div>
              <RichText
                tagName="p"
                className="bg-blue-faq-section__text"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Intro…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            <div className="bg-blue-faq-section__list">
              {items.map((it, i) => (
                <div key={i} className="bg-blue-faq-section__item is-open">
                  <div className="bg-blue-faq-section__toggle">
                    <RichText
                      tagName="span"
                      className="bg-blue-faq-section__question"
                      value={it.title}
                      allowedFormats={INLINE}
                      placeholder={__("Question…", "radicle")}
                      onChange={(value) => updateItem(i, { title: value })}
                    />
                  </div>
                  <div className="bg-blue-faq-section__answer">
                    <RichText
                      tagName="p"
                      value={it.content}
                      allowedFormats={[...INLINE, "core/link"]}
                      placeholder={__("Answer…", "radicle")}
                      onChange={(value) => updateItem(i, { content: value })}
                    />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/BgBlueFaqSection.php).
export const save = () => null;
