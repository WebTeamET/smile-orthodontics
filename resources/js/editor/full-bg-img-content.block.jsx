/**
 * Full background image + content block editor (radicle/full-bg-img-content). Attributes +
 * Figma defaults are registered in PHP (app/Blocks/FullBgImgContent.php).
 *
 * Canvas: title, paragraphs (Shift+Enter twice for a new paragraph) and button text inline.
 * Sidebar: desktop + mobile background photos, Contact Form 7 form, button link.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  SelectControl,
  TextControl,
  ToggleControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { cover } from "@wordpress/icons";
import {
  BulletList,
  BulletListControls,
  ItemControls,
  MediaPicker,
  useForms,
  useMediaUrl,
} from "./shared";

export const name = "radicle/full-bg-img-content";
export const title = __("Full Bg Img Content", "radicle");
export const category = "design";
export const icon = cover;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    title: heading,
    subtitle,
    showBar,
    imageStyle,
    background = "white",
    content,
    buttonText,
    buttonUrl,
    imageId,
    mobileImageId,
    formId,
  } = attributes;
  const url = useMediaUrl(imageId);
  const forms = useForms();
  const form = forms?.find((f) => f.value === String(formId));
  const moreButtons = attributes.moreButtons || [];
  const setMoreButtons = (next) => setAttributes({ moreButtons: next });
  const updateButton = (i, patch) =>
    setMoreButtons(moreButtons.map((b, j) => (j === i ? { ...b, ...patch } : b)));
  const listItems = attributes.listItems || [];
  const setListItems = (next) => setAttributes({ listItems: next });
  const blockProps = useBlockProps({
    className: `full-bg-img-content full-bg-img-content--${imageStyle} full-bg-img-content--bg-${background}`,
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Layout", "radicle")}>
          <ToggleGroupControl
            label={__("Photo style", "radicle")}
            value={imageStyle}
            isBlock
            onChange={(value) => setAttributes({ imageStyle: value })}
            help={__(
              "Faded: photo softly behind the text (homepage). Photo right: full photo on the right with a white fade (About Us).",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="faded" label={__("Faded", "radicle")} />
            <ToggleGroupControlOption value="photo" label={__("Photo right", "radicle")} />
          </ToggleGroupControl>
          <ToggleGroupControl
            label={__("Background", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
          </ToggleGroupControl>
          <ToggleControl
            label={__("Blue bar above the title", "radicle")}
            checked={showBar}
            onChange={(value) => setAttributes({ showBar: value })}
            __nextHasNoMarginBottom
          />
        </PanelBody>
        <PanelBody title={__("Background", "radicle")}>
          <MediaPicker
            label={__("Background photo", "radicle")}
            id={imageId}
            onChange={(id) => setAttributes({ imageId: id })}
            help={__(
              "Landscape. Shown faded on the right, behind a white fade (keeps the text readable).",
              "radicle",
            )}
          />
          <MediaPicker
            label={__("Mobile photo (optional)", "radicle")}
            id={mobileImageId}
            onChange={(id) => setAttributes({ mobileImageId: id })}
            help={__(
              "Portrait version for phones, shown at the bottom. Leave empty to use the photo above.",
              "radicle",
            )}
          />
        </PanelBody>
        <PanelBody title={__("Bulleted list", "radicle")} initialOpen={listItems.length > 0}>
          <BulletListControls items={listItems} onChange={setListItems} />
        </PanelBody>
        <PanelBody title={__("Form", "radicle")} initialOpen={!!formId}>
          <SelectControl
            label={__("Contact Form 7 form", "radicle")}
            value={String(formId || "")}
            options={[
              {
                value: "",
                label: forms ? __("— No form —", "radicle") : __("Loading…", "radicle"),
              },
              ...(forms || []),
            ]}
            onChange={(value) => setAttributes({ formId: Number(value) || 0 })}
            help={__(
              "Shown under the text, above the button (clear the button text to hide it). Edit the fields in Contact → Contact Forms.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__("A page path like /contact-us/ or a full URL.", "radicle")}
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
        {url && (
          <div className="full-bg-img-content__bg" aria-hidden="true">
            <img className="full-bg-img-content__img" src={url} alt="" />
          </div>
        )}
        <div className="site-container full-bg-img-content__inner">
          <div className="full-bg-img-content__content">
            <div className="flex flex-col gap-28">
              <div className="flex flex-col items-start gap-20">
                {showBar && <span className="full-bg-img-content__bar" />}
                <div className="flex w-full flex-col gap-10">
                  <RichText
                    tagName="h2"
                    className="section-title full-bg-img-content__title"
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
              </div>
              <RichText
                tagName="p"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Paragraphs…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
              <BulletList items={listItems} onChange={setListItems} />
            </div>
            {!!formId && (
              <div className="common-content__form-placeholder">
                {__("Contact Form 7:", "radicle")} <strong>{form?.label || `#${formId}`}</strong>
                <br />
                {__("The form shows on the page (preview to see it).", "radicle")}
              </div>
            )}
            <div className="full-bg-img-content__buttons">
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
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/FullBgImgContent.php).
export const save = () => null;
