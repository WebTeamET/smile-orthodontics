/**
 * Inner page banner editor (radicle/inner-banner). Attributes are registered in PHP
 * (app/Blocks/InnerBanner.php) and picked up from the server.
 *
 * Canvas: title inline (leave empty to use the page title).
 * Sidebar: background photo, dark overlay, mobile image focus.
 */
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, RangeControl } from "@wordpress/components";
import { cover } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/inner-banner";
export const title = __("Inner Banner", "radicle");
export const category = "design";
export const icon = cover;

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, imageId, overlay, mobileFocus } = attributes;
  const url = useMediaUrl(imageId);
  const pageTitle = useSelect(
    (select) => select("core/editor")?.getEditedPostAttribute("title") || "",
    [],
  );
  const blockProps = useBlockProps({
    className: "inner-banner",
    style: { "--inner-overlay": overlay / 100 },
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <MediaPicker
            label={__("Photo", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__(
              "Wide photo, at least 1920px. Shown behind the title with a dark overlay.",
              "radicle",
            )}
          />
          <RangeControl
            label={__("Dark overlay (%)", "radicle")}
            value={overlay}
            min={0}
            max={90}
            onChange={(value) => setAttributes({ overlay: value })}
            help={__("Keeps the white title readable. Figma: 55%.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <RangeControl
            label={__("Mobile image focus (%)", "radicle")}
            value={mobileFocus}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ mobileFocus: value })}
            help={__(
              "Phones show a narrow part of the photo: 0 = left edge, 50 = centre, 100 = right edge.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="inner-banner__media" aria-hidden="true">
          {url && <img className="inner-banner__img" src={url} alt="" />}
          <span className="inner-banner__overlay" />
        </div>
        <div className="site-container inner-banner__content">
          <div className="inner-banner__copy">
            <span className="inner-banner__bar" />
            <RichText
              tagName="h1"
              className="inner-banner__title"
              value={heading}
              allowedFormats={["core/bold", "core/italic"]}
              placeholder={pageTitle || __("Page title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/InnerBanner.php).
export const save = () => null;
