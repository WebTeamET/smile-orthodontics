/**
 * Blue image-left + content block editor (radicle/blue-left-img-with-content). Attributes + Figma defaults are
 * registered in PHP (app/Blocks/BlueLeftImgWithContent.php) and picked up from the server.
 *
 * Canvas: title, paragraph and button text are edited inline.
 * Sidebar: photo and button link.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, TextControl } from "@wordpress/components";
import { mediaAndText } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/blue-left-img-with-content";
export const title = __("Blue: Image Left + Content", "radicle");
export const category = "design";
export const icon = mediaAndText;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, buttonText, buttonUrl, imageId } = attributes;
  const url = useMediaUrl(imageId);
  const blockProps = useBlockProps({ className: "blue-left-img-with-content section-y" });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Photo", "radicle")}>
          <MediaPicker
            label={__("Image", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__(
              "Shown 600px tall on desktop and cropped to fit. Alt text comes from the media library.",
              "radicle",
            )}
          />
        </PanelBody>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__("A page path like /new-patients/appointments/ or a full URL.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container blue-left-img-with-content__inner">
          {url && (
            <div className="blue-left-img-with-content__media">
              <img className="blue-left-img-with-content__img" src={url} alt="" />
            </div>
          )}
          <div className="blue-left-img-with-content__content">
            <div className="flex flex-col gap-28">
              <RichText
                tagName="h2"
                className="section-title blue-left-img-with-content__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="blue-left-img-with-content__text"
                value={content}
                allowedFormats={INLINE}
                placeholder={__("Paragraph…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            <RichText
              tagName="span"
              className="btn btn-light blue-left-img-with-content__btn"
              value={buttonText}
              allowedFormats={[]}
              withoutInteractiveFormatting
              placeholder={__("Button text…", "radicle")}
              onChange={(value) => setAttributes({ buttonText: value })}
            />
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/BlueLeftImgWithContent.php).
export const save = () => null;
