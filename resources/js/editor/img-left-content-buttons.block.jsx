/**
 * Image left + content + buttons editor (radicle/img-left-content-buttons). Attributes +
 * Figma defaults are registered in PHP (app/Blocks/ImgLeftContentButtons.php).
 *
 * Canvas: title, paragraph and button texts inline.
 * Sidebar: photo, and each button's link (add / reorder / remove buttons).
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  RangeControl,
  SelectControl,
  TextControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { mediaAndText } from "@wordpress/icons";
import { BulletList, BulletListControls, ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/img-left-content-buttons";
export const title = __("Img Left Content Buttons", "radicle");
export const category = "design";
export const icon = mediaAndText;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    title: heading,
    subtitle,
    footnote,
    subheading,
    imageLayout,
    imageHeight,
    photoHeight = 0,
    imagePosition,
    background = "white",
    bgImageId,
    textureOpacity = 20,
    textureBlend = "multiply",
    content,
    imageId,
    videoUrl = "",
  } = attributes;
  const bgUrl = useMediaUrl(background !== "white" ? bgImageId : 0);
  const buttons = attributes.buttons || [];
  const listItems = attributes.listItems || [];
  const setListItems = (next) => setAttributes({ listItems: next });
  const url = useMediaUrl(imageId);
  const blockProps = useBlockProps({
    className: `img-left-content-buttons img-left-content-buttons--${imageLayout} img-left-content-buttons--image-${imagePosition} img-left-content-buttons--${background} img-left-content-buttons--texture-${textureBlend} section-y`,
    style: {
      ...(imageLayout === "equal" ? { "--img-h": imageHeight } : {}),
      ...(imageLayout === "landscape" && photoHeight ? { "--photo-h": `${photoHeight}px` } : {}),
      "--texture-opacity": textureOpacity / 100,
    },
  });
  const setButtons = (next) => setAttributes({ buttons: next });
  const updateButton = (i, patch) =>
    setButtons(buttons.map((b, j) => (j === i ? { ...b, ...patch } : b)));

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")} initialOpen={background !== "white"}>
          <ToggleGroupControl
            label={__("Colour", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
          </ToggleGroupControl>
          {background !== "white" && (
            <>
              <MediaPicker
                label={__("Texture image", "radicle")}
                id={bgImageId}
                onChange={(id) => setAttributes({ bgImageId: id })}
                help={__("Blended into the background colour. Optional.", "radicle")}
              />
              <RangeControl
                label={__("Texture strength (%)", "radicle")}
                value={textureOpacity}
                min={0}
                max={100}
                onChange={(value) => setAttributes({ textureOpacity: value ?? 20 })}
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
            </>
          )}
        </PanelBody>
        <PanelBody title={__("Photo", "radicle")}>
          <ToggleGroupControl
            label={__("Photo shape", "radicle")}
            value={imageLayout}
            isBlock
            onChange={(value) => setAttributes({ imageLayout: value })}
            help={__(
              "Landscape: wide photo, 550px tall (About Us). Portrait: tall photo, half the width (Meet Dr. smile). Equal: half the width, height set below.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="landscape" label={__("Landscape", "radicle")} />
            <ToggleGroupControlOption value="portrait" label={__("Portrait", "radicle")} />
            <ToggleGroupControlOption value="equal" label={__("Equal", "radicle")} />
          </ToggleGroupControl>
          <ToggleGroupControl
            label={__("Photo position", "radicle")}
            value={imagePosition}
            isBlock
            onChange={(value) => setAttributes({ imagePosition: value })}
            help={__(
              "Desktop only. On tablets and phones the photo is always above the text.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="left" label={__("Left", "radicle")} />
            <ToggleGroupControlOption value="right" label={__("Right", "radicle")} />
          </ToggleGroupControl>
          {imageLayout === "equal" && (
            <RangeControl
              label={__("Photo height on desktop (px)", "radicle")}
              value={imageHeight}
              min={200}
              max={900}
              step={10}
              onChange={(value) => setAttributes({ imageHeight: value ?? 600 })}
              help={__("Smaller screens keep the same shape.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          )}
          {imageLayout === "landscape" && (
            <RangeControl
              label={__("Photo height on desktop (px)", "radicle")}
              value={photoHeight}
              min={0}
              max={1000}
              step={10}
              onChange={(value) => setAttributes({ photoHeight: value ?? 0 })}
              help={__("0 = default (550px).", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          )}
          <MediaPicker
            label={__("Image", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__(
              "Shown 550px tall on desktop and cropped to fit. Alt text comes from the media library.",
              "radicle",
            )}
          />
          <TextControl
            label={__("Video (optional)", "radicle")}
            value={videoUrl}
            onChange={(value) => setAttributes({ videoUrl: value })}
            help={__(
              "YouTube link or .mp4 file link. The photo gets a play button and the video plays in its place.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Bulleted list", "radicle")} initialOpen={listItems.length > 0}>
          <BulletListControls items={listItems} onChange={setListItems} />
        </PanelBody>
        <PanelBody title={__("Buttons", "radicle")}>
          {buttons.map((b, i) => (
            <div key={i} style={{ marginBottom: 16 }}>
              <TextControl
                label={`${i + 1}. ${(b.text || __("Button", "radicle")).replace(/<[^>]+>/g, "")} — ${__("link", "radicle")}`}
                value={b.url}
                onChange={(value) => updateButton(i, { url: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <ItemControls items={buttons} index={i} onChange={setButtons} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setButtons([...buttons, { text: "", url: "" }])}
          >
            {__("Add button", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && (
          <img className="img-left-content-buttons__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container img-left-content-buttons__inner">
          {url && (
            <div className="img-left-content-buttons__media">
              <img className="img-left-content-buttons__img" src={url} alt="" />
            </div>
          )}
          <div className="img-left-content-buttons__content">
            <div className="flex flex-col gap-28">
              <div className="flex flex-col gap-10">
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
                  className="section-subtitle"
                  value={subtitle}
                  allowedFormats={INLINE}
                  placeholder={__("Subtitle (optional)…", "radicle")}
                  onChange={(value) => setAttributes({ subtitle: value })}
                />
              </div>
              <RichText
                tagName="p"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Paragraph…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
              <BulletList items={listItems} onChange={setListItems} />
              <div className="flex flex-col gap-20">
                <RichText
                  tagName="h3"
                  className="h4"
                  value={subheading}
                  allowedFormats={INLINE}
                  placeholder={__("Subheading (optional)…", "radicle")}
                  onChange={(value) => setAttributes({ subheading: value })}
                />
                <RichText
                  tagName="p"
                  value={footnote}
                  allowedFormats={[...INLINE, "core/link"]}
                  placeholder={__("Closing line (optional), e.g. Sincerely, …", "radicle")}
                  onChange={(value) => setAttributes({ footnote: value })}
                />
              </div>
            </div>
            <div className="img-left-content-buttons__buttons">
              {buttons.map((b, i) => (
                <RichText
                  key={i}
                  tagName="span"
                  className={`btn ${background === "blue" ? "btn-light" : "btn-primary"}`}
                  value={b.text}
                  allowedFormats={[]}
                  withoutInteractiveFormatting
                  placeholder={__("Button text…", "radicle")}
                  onChange={(value) => updateButton(i, { text: value })}
                />
              ))}
            </div>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/ImgLeftContentButtons.php).
export const save = () => null;
