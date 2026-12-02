/**
 * Image left + content card block editor (radicle/image-left-content-card). Attributes +
 * Figma defaults are registered in PHP (app/Blocks/ImageLeftContentCard.php).
 *
 * Canvas: title, paragraphs (Shift+Enter twice for a new paragraph) and button text inline.
 * Sidebar: photo + side, bulleted list, button link.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, RangeControl, SelectControl, TextControl } from "@wordpress/components";
import { mediaAndText } from "@wordpress/icons";
import { BulletList, BulletListControls, ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/image-left-content-card";
export const title = __("Image Left Content Card", "radicle");
export const category = "design";
export const icon = mediaAndText;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    title: heading,
    content,
    buttonText,
    buttonUrl,
    imageId,
    bgImageId,
    textureOpacity = 0,
    textureBlend = "multiply",
    imagePosition = "left",
    imageWidth = 0,
  } = attributes;
  const listItems = attributes.listItems || [];
  const moreButtons = attributes.moreButtons || [];
  const setMoreButtons = (next) => setAttributes({ moreButtons: next });
  const updateButton = (i, patch) =>
    setMoreButtons(moreButtons.map((b, j) => (j === i ? { ...b, ...patch } : b)));
  const setListItems = (next) => setAttributes({ listItems: next });
  const url = useMediaUrl(imageId);
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `image-left-content-card image-left-content-card--image-${imagePosition} image-left-content-card--texture-${textureBlend} ${
      imageWidth ? "image-left-content-card--narrow-image" : ""
    }`,
    style: {
      ...(textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : {}),
      ...(imageWidth ? { "--img-w": `${imageWidth}%` } : {}),
    },
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Photo", "radicle")}>
          <MediaPicker
            label={__("Image", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__(
              "Desktop: fills the left half of the card (cropped to fit). Tablet/phone: shown whole, full width, at its own proportions. Alt text comes from the media library.",
              "radicle",
            )}
          />
        </PanelBody>
        <PanelBody title={__("Layout & list", "radicle")} initialOpen={listItems.length > 0}>
          <SelectControl
            label={__("Photo side", "radicle")}
            value={imagePosition}
            options={[
              { value: "left", label: __("Left", "radicle") },
              { value: "right", label: __("Right", "radicle") },
            ]}
            onChange={(value) => setAttributes({ imagePosition: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <RangeControl
            label={__("Photo width on desktop (% of the card)", "radicle")}
            value={imageWidth}
            min={0}
            max={60}
            onChange={(value) => setAttributes({ imageWidth: value ?? 0 })}
            help={__("0 = half. 36 = the narrow photo of Comprehensive Treatment.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <BulletListControls items={listItems} onChange={setListItems} />
        </PanelBody>
        <PanelBody title={__("Background texture", "radicle")} initialOpen={false}>
          <MediaPicker
            label={__("Texture image", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__(
              "Optional. Blended into the blue band (e.g. the polygon texture on Treatments pages). Remove for plain blue.",
              "radicle",
            )}
          />
          <RangeControl
            label={__("Texture strength (%)", "radicle")}
            value={textureOpacity}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
            help={__("0 = default (77%).", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          {bgImageId > 0 && (
            <SelectControl
              label={__("Texture blend", "radicle")}
              value={textureBlend}
              options={[
                { value: "multiply", label: __("Blend into the background colour", "radicle") },
                { value: "normal", label: __("Show as is (colours already final)", "radicle") },
              ]}
              onChange={(value) => setAttributes({ textureBlend: value })}
              help={__("Show as is: set the strength to 100%.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          )}
        </PanelBody>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__("A page path like /about-us/ or a full URL.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          {moreButtons.map((b, i) => (
            <div key={i} style={{ marginTop: 16 }}>
              <TextControl
                label={`${__("Extra button", "radicle")} ${i + 1} — ${__("text", "radicle")}`}
                value={b.text}
                onChange={(value) => updateButton(i, { text: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <TextControl
                label={__("Link", "radicle")}
                value={b.url}
                onChange={(value) => updateButton(i, { url: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <ItemControls items={moreButtons} index={i} onChange={setMoreButtons} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            style={{ marginTop: 12 }}
            onClick={() => setMoreButtons([...moreButtons, { text: "", url: "" }])}
          >
            {__("Add button", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && (
          <img className="image-left-content-card__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container">
          <div className="image-left-content-card__card">
            {url && (
              <div className="image-left-content-card__media">
                <img className="image-left-content-card__img" src={url} alt="" />
              </div>
            )}
            <div className="image-left-content-card__content">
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
                  value={content}
                  allowedFormats={[...INLINE, "core/link"]}
                  placeholder={__("Paragraphs…", "radicle")}
                  onChange={(value) => setAttributes({ content: value })}
                />
                <BulletList
                  items={listItems}
                  onChange={setListItems}
                  className="image-left-content-card__list"
                />
              </div>
              <div className="image-left-content-card__buttons">
                <RichText
                  tagName="span"
                  className="btn btn-primary"
                  value={buttonText}
                  allowedFormats={[]}
                  withoutInteractiveFormatting
                  placeholder={__("Button text…", "radicle")}
                  onChange={(value) => setAttributes({ buttonText: value })}
                />
                {moreButtons.map((b, i) => (
                  <span key={i} className="btn btn-primary">
                    {b.text || __("Button", "radicle")}
                  </span>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImageLeftContentCard.php).
export const save = () => null;
