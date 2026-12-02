/**
 * Image gallery editor (radicle/image-gallery). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/ImageGallery.php).
 *
 * Canvas: title and text inline, the first photo and the thumbnail row (the slider runs on the page).
 * Sidebar: background, texture, photos (add / reorder / remove).
 */
import { __, sprintf } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, SelectControl } from "@wordpress/components";
import { gallery } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/image-gallery";
export const title = __("Image Gallery", "radicle");
export const category = "design";
export const icon = gallery;

const INLINE = ["core/bold", "core/italic"];

function Thumb({ id }) {
  const url = useMediaUrl(id);
  return url ? <img className="image-gallery__thumb-img" src={url} alt="" /> : null;
}

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, background, textureId } = attributes;
  const images = attributes.images || [];
  const setImages = (next) => setAttributes({ images: next });
  const firstUrl = useMediaUrl(images[0] || 0);
  const textureUrl = useMediaUrl(textureId);
  const blockProps = useBlockProps({
    className: `image-gallery image-gallery--${background} section-y`,
    style: textureUrl ? { "--band-texture": `url(${textureUrl})` } : undefined,
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <SelectControl
            label={__("Background", "radicle")}
            value={background}
            options={[
              { value: "snow", label: __("Light blue with texture", "radicle") },
              { value: "white", label: __("White", "radicle") },
            ]}
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          {background === "snow" && (
            <MediaPicker
              label={__("Texture (tiled)", "radicle")}
              id={textureId}
              onChange={(id) => setAttributes({ textureId: id })}
            />
          )}
        </PanelBody>
        <PanelBody title={__("Photos", "radicle")}>
          {images.map((id, i) => (
            <div key={i} style={{ marginBottom: 16 }}>
              <MediaPicker
                label={sprintf(__("Photo %d", "radicle"), i + 1)}
                id={id}
                onChange={(next) => setImages(images.map((v, j) => (j === i ? next : v)))}
              />
              <ItemControls items={images} index={i} onChange={setImages} min={0} />
            </div>
          ))}
          <Button variant="secondary" onClick={() => setImages([...images, 0])}>
            {__("Add photo", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container">
          <div className="image-gallery__inner">
            <div className="image-gallery__copy">
              <RichText
                tagName="h2"
                className="section-title image-gallery__title"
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
            {firstUrl && (
              <div className="image-gallery__gallery">
                <div className="image-gallery__main">
                  <div className="image-gallery__slide">
                    <img className="image-gallery__img" src={firstUrl} alt="" />
                  </div>
                </div>
                <div style={{ display: "flex", gap: 12, justifyContent: "center", flexWrap: "wrap" }}>
                  {images.map((id, i) => (
                    <div key={i} className="image-gallery__thumb">
                      <Thumb id={id} />
                    </div>
                  ))}
                </div>
              </div>
            )}
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImageGallery.php).
export const save = () => null;
