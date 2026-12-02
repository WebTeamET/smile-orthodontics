/**
 * Content + numbered lists + photo editor (radicle/content-lists-image). Attributes + Figma defaults
 * are registered in PHP (app/Blocks/ContentListsImage.php).
 *
 * Canvas: title, text, each group's subheading and list items, button texts, inline.
 * Sidebar: photo + side, background, groups (add / reorder / remove), button links.
 */
import { __, sprintf } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, RangeControl, SelectControl, TextControl } from "@wordpress/components";
import { listView } from "@wordpress/icons";
import { BulletList, ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/content-lists-image";
export const title = __("Content Lists Image", "radicle");
export const category = "design";
export const icon = listView;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, imageId, imagePosition, background, imageHeight = 1000 } =
    attributes;
  const groups = attributes.groups || [];
  const buttons = attributes.buttons || [];
  const setGroups = (next) => setAttributes({ groups: next });
  const updateGroup = (i, patch) =>
    setGroups(groups.map((g, j) => (j === i ? { ...g, ...patch } : g)));
  const setButtons = (next) => setAttributes({ buttons: next });
  const updateButton = (i, patch) =>
    setButtons(buttons.map((b, j) => (j === i ? { ...b, ...patch } : b)));
  const url = useMediaUrl(imageId);
  const plain = (html) => (html || "").replace(/<[^>]+>/g, "");
  const blockProps = useBlockProps({
    className: `content-lists-image content-lists-image--image-${imagePosition} content-lists-image--${background} section-y`,
    style: { "--img-h": imageHeight },
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Photo & layout", "radicle")}>
          <MediaPicker
            label={__("Photo", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__("616px wide on desktop, cropped to the height below.", "radicle")}
          />
          <RangeControl
            label={__("Photo height on desktop (px)", "radicle")}
            value={imageHeight}
            min={300}
            max={1200}
            step={10}
            onChange={(value) => setAttributes({ imageHeight: value ?? 1000 })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <SelectControl
            label={__("Photo side", "radicle")}
            value={imagePosition}
            options={[
              { value: "right", label: __("Right", "radicle") },
              { value: "left", label: __("Left", "radicle") },
            ]}
            onChange={(value) => setAttributes({ imagePosition: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <SelectControl
            label={__("Background", "radicle")}
            value={background}
            options={[
              { value: "white", label: __("White", "radicle") },
              { value: "snow", label: __("Light blue", "radicle") },
            ]}
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Lists", "radicle")}>
          {groups.map((g, i) => (
            <div key={i} style={{ marginBottom: 12 }}>
              <strong>{plain(g.title) || sprintf(__("List %d", "radicle"), i + 1)}</strong>
              <ItemControls items={groups} index={i} onChange={setGroups} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setGroups([...groups, { title: "", items: [""] }])}
          >
            {__("Add list", "radicle")}
          </Button>
        </PanelBody>
        <PanelBody title={__("Buttons", "radicle")} initialOpen={false}>
          {buttons.map((b, i) => (
            <div key={i} style={{ marginBottom: 16 }}>
              <TextControl
                label={`${i + 1}. ${plain(b.text) || __("Button", "radicle")} — ${__("link", "radicle")}`}
                value={b.url}
                onChange={(value) => updateButton(i, { url: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <ItemControls items={buttons} index={i} onChange={setButtons} min={0} />
            </div>
          ))}
          <Button variant="secondary" onClick={() => setButtons([...buttons, { text: "", url: "" }])}>
            {__("Add button", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container content-lists-image__inner">
          {url && (
            <div className="content-lists-image__media">
              <img className="content-lists-image__img" src={url} alt="" />
            </div>
          )}
          <div className="content-lists-image__content">
            <div className="content-lists-image__copy">
              <RichText
                tagName="h2"
                className="section-title content-lists-image__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Text…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            {groups.map((g, i) => (
              <div key={i} className="content-lists-image__group">
                <RichText
                  tagName="h3"
                  className="h4 content-lists-image__subheading"
                  value={g.title}
                  allowedFormats={INLINE}
                  placeholder={__("Subheading…", "radicle")}
                  onChange={(value) => updateGroup(i, { title: value })}
                />
                <BulletList
                  items={g.items || []}
                  ordered
                  className="content-lists-image__list"
                  onChange={(items) => updateGroup(i, { items })}
                />
              </div>
            ))}
            {buttons.length > 0 && (
              <div className="content-lists-image__buttons">
                {buttons.map((b, i) => (
                  <RichText
                    key={i}
                    tagName="span"
                    className="btn btn-primary"
                    value={b.text}
                    allowedFormats={[]}
                    withoutInteractiveFormatting
                    placeholder={__("Button text…", "radicle")}
                    onChange={(value) => updateButton(i, { text: value })}
                  />
                ))}
              </div>
            )}
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ContentListsImage.php).
export const save = () => null;
