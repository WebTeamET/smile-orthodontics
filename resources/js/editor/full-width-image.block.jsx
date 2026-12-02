/**
 * Full-width image editor (radicle/full-width-image). Attributes are registered in PHP
 * (app/Blocks/FullWidthImage.php).
 *
 * Canvas: the photo at its desktop height. Sidebar: photo, desktop / phone height, focal point.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, Placeholder, RangeControl } from "@wordpress/components";
import { image as icon_ } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/full-width-image";
export const title = __("Full Width Image", "radicle");
export const category = "design";
export const icon = icon_;

export const edit = ({ attributes, setAttributes }) => {
  const { imageId, height, mobileHeight, focusX, focusY } = attributes;
  const url = useMediaUrl(imageId);
  const blockProps = useBlockProps({
    className: "full-width-image",
    style: {
      "--strip-h": `${height}px`,
      "--strip-h-m": `${mobileHeight}px`,
      "--strip-focus": `${focusX}% ${focusY}%`,
    },
  });
  const range = (label, key, min, max, help) => (
    <RangeControl
      label={label}
      value={attributes[key]}
      min={min}
      max={max}
      onChange={(value) => setAttributes({ [key]: value ?? min })}
      help={help}
      __nextHasNoMarginBottom
      __next40pxDefaultSize
    />
  );

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Photo", "radicle")}>
          <MediaPicker
            label={__("Photo", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__("Wide photo, at least 1920px. Alt text comes from the media library.", "radicle")}
          />
          {range(__("Height (px)", "radicle"), "height", 80, 1200, __("From 769px wide. Figma: 370.", "radicle"))}
          {range(__("Phone height (px)", "radicle"), "mobileHeight", 80, 800)}
          {range(__("Focus left → right (%)", "radicle"), "focusX", 0, 100, __("Which part stays in view when cropped.", "radicle"))}
          {range(__("Focus top → bottom (%)", "radicle"), "focusY", 0, 100)}
        </PanelBody>
      </InspectorControls>

      <figure {...blockProps}>
        {url ? (
          <img className="full-width-image__img" src={url} alt="" />
        ) : (
          <Placeholder icon={icon_} label={__("Full Width Image", "radicle")}>
            {__("Choose a photo in the sidebar.", "radicle")}
          </Placeholder>
        )}
      </figure>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/FullWidthImage.php).
export const save = () => null;
