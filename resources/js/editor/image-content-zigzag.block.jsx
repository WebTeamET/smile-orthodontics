/**
 * Image + content zigzag block editor (radicle/image-content-zigzag). Attributes + Figma
 * defaults are registered in PHP (app/Blocks/ImageContentZigzag.php).
 *
 * Canvas: title, intro, card titles, card text and button texts inline.
 * Sidebar: background, texture, each card's photo and link, add / reorder / remove cards.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  RangeControl,
  SelectControl,
  TextControl,
  ToggleControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { mediaAndText } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/image-content-zigzag";
export const title = __("Image Content Zigzag", "radicle");
export const category = "design";
export const icon = mediaAndText;

const INLINE = ["core/bold", "core/italic"];
const EMPTY_ITEM = { imageId: 0, title: "", content: "", buttonText: "", buttonUrl: "" };
const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

/** One card on the canvas — mirrors the <article> in image-content-zigzag.blade.php. */
function Card({ item, reversed, onChange }) {
  const url = useMediaUrl(item.imageId);

  return (
    <article className={`image-content-zigzag__card ${reversed ? "is-reversed" : ""}`}>
      {url && (
        <div className="image-content-zigzag__media">
          <img className="image-content-zigzag__img" src={url} alt="" />
        </div>
      )}
      <div className="image-content-zigzag__body">
        <RichText
          tagName="h3"
          className="h4 image-content-zigzag__card-title"
          value={item.title}
          allowedFormats={INLINE}
          placeholder={__("Card title…", "radicle")}
          onChange={(value) => onChange({ title: value })}
        />
        <RichText
          tagName="p"
          value={item.content}
          allowedFormats={[...INLINE, "core/link"]}
          placeholder={__("Card text…", "radicle")}
          onChange={(value) => onChange({ content: value })}
        />
        <RichText
          tagName="span"
          className="btn btn-primary"
          value={item.buttonText}
          allowedFormats={[]}
          withoutInteractiveFormatting
          placeholder={__("Button text (optional)…", "radicle")}
          onChange={(value) => onChange({ buttonText: value })}
        />
      </div>
    </article>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const {
    background,
    bgImageId,
    textureOpacity = 0,
    textureBlend = "multiply",
    tallPhotos = false,
    align = "center",
    photoHeight = 0,
    title: heading,
    content,
  } = attributes;
  const items = attributes.items || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `image-content-zigzag image-content-zigzag--${background} image-content-zigzag--texture-${textureBlend} image-content-zigzag--align-${align}${tallPhotos ? " image-content-zigzag--tall-photos" : ""} section-y`,
    style: {
      ...(textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : {}),
      ...(photoHeight ? { "--photo-h": `${photoHeight}px` } : {}),
    },
  });

  const updateItem = (index, patch) =>
    setAttributes({ items: items.map((c, i) => (i === index ? { ...c, ...patch } : c)) });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <ToggleGroupControl
            label={__("Colour", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
          </ToggleGroupControl>
          <MediaPicker
            label={__("Texture image", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Blended faintly into the background. Optional.", "radicle")}
          />
          <RangeControl
            label={__("Texture strength (%)", "radicle")}
            value={textureOpacity}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
            help={__("0 = default (10%).", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <RangeControl
            label={__("Repeat as a tile (px wide, 0 = stretch)", "radicle")}
            value={attributes.textureTile || 0}
            min={0}
            max={1600}
            step={10}
            onChange={(value) => setAttributes({ textureTile: value ?? 0 })}
            help={__("Technology hexagon texture: 819.", "radicle")}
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
          <ToggleControl
            label={__("Photos grow with long text (desktop)", "radicle")}
            checked={tallPhotos}
            onChange={(value) => setAttributes({ tallPhotos: value })}
            help={__(
              "Off: photos are 400px tall. On: a photo next to a long text grows to match it (never under 400px).",
              "radicle",
            )}
            __nextHasNoMarginBottom
          />
          <RangeControl
            label={__("Photo height on desktop (px)", "radicle")}
            value={photoHeight}
            min={0}
            max={900}
            step={10}
            onChange={(value) => setAttributes({ photoHeight: value ?? 0 })}
            help={__("0 = default (400px).", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <ToggleGroupControl
            label={__("Title & intro", "radicle")}
            value={align}
            isBlock
            onChange={(value) => setAttributes({ align: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="center" label={__("Centred", "radicle")} />
            <ToggleGroupControlOption value="left" label={__("Left, full width", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
        {items.map((item, i) => (
          <PanelBody
            key={i}
            title={`${i + 1}. ${plain(item.title) || __("Untitled card", "radicle")}`}
            initialOpen={false}
          >
            <MediaPicker
              label={__("Photo", "radicle")}
              id={item.imageId}
              onChange={(id) => updateItem(i, { imageId: id })}
              help={__(
                "Shown 400px tall, cropped to fit. Cut-out photos sit on a light background.",
                "radicle",
              )}
            />
            <TextControl
              label={__("Button link", "radicle")}
              value={item.buttonUrl}
              onChange={(value) => updateItem(i, { buttonUrl: value })}
              help={__("Leave empty for no button.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <div style={{ marginTop: 12 }}>
              <ItemControls
                items={items}
                index={i}
                onChange={(next) => setAttributes({ items: next })}
              />
            </div>
          </PanelBody>
        ))}
        <PanelBody>
          <Button
            variant="secondary"
            onClick={() => setAttributes({ items: [...items, { ...EMPTY_ITEM }] })}
          >
            {__("Add card", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && (
          attributes.textureTile > 0 ? (
            <span
              className="image-content-zigzag__bg image-content-zigzag__bg--tile"
              style={{
                backgroundImage: `url(${bgUrl})`,
                backgroundSize: `${attributes.textureTile}px auto`,
              }}
              aria-hidden="true"
            />
          ) : (
            <img className="image-content-zigzag__bg" src={bgUrl} alt="" aria-hidden="true" />
          )
        )}
        <div className="site-container flex flex-col gap-55">
          <div className="image-content-zigzag__copy">
            <RichText
              tagName="h2"
              className="section-title image-content-zigzag__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className="image-content-zigzag__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <div className="image-content-zigzag__list">
            {items.map((item, i) => (
              <Card
                key={i}
                item={item}
                reversed={i % 2 === 1}
                onChange={(patch) => updateItem(i, patch)}
              />
            ))}
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImageContentZigzag.php).
export const save = () => null;
