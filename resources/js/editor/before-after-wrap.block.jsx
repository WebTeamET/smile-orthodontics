/**
 * Before & after block editor (radicle/before-after-wrap). Attributes + Figma defaults are
 * registered in PHP (app/Blocks/BeforeAfterWrap.php).
 *
 * Canvas: title, subtitle, paragraph, photo labels and button text inline; the comparison is
 * shown at its start position (dragging works on the front end).
 * Sidebar: both photos, start position, button link.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, RangeControl, SelectControl, TextControl } from "@wordpress/components";
import { image } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/before-after-wrap";
export const title = __("Before After Wrap", "radicle");
export const category = "design";
export const icon = image;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    title: heading,
    subtitle,
    content,
    beforeImageId,
    afterImageId,
    beforeLabel,
    afterLabel,
    startPosition,
    buttonText,
    buttonUrl,
    background = "snow",
    bgImageId,
    textureOpacity = 0,
  } = attributes;
  const cases = attributes.cases || [];
  const setCases = (next) => setAttributes({ cases: next });
  const updateCase = (i, patch) => setCases(cases.map((c, j) => (j === i ? { ...c, ...patch } : c)));
  // The canvas previews the first case when cases are set, else the single pair.
  const beforeUrl = useMediaUrl(cases[0]?.beforeImageId || beforeImageId);
  const afterUrl = useMediaUrl(cases[0]?.afterImageId || afterImageId);
  const bgUrl = useMediaUrl(textureOpacity ? bgImageId : 0);
  const blockProps = useBlockProps({
    className: `before-after-wrap before-after-wrap--${background} section-y`,
    style: textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : undefined,
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Photos", "radicle")}>
          <MediaPicker
            label={__("Before photo", "radicle")}
            id={beforeImageId}
            onChange={(id) => setAttributes({ beforeImageId: id })}
          />
          <MediaPicker
            label={__("After photo", "radicle")}
            id={afterImageId}
            onChange={(id) => setAttributes({ afterImageId: id })}
            help={__(
              "Use two photos taken from the same angle and crop. Shown at 960 × 460 on desktop.",
              "radicle",
            )}
          />
          <RangeControl
            label={__("Divider start position (%)", "radicle")}
            value={startPosition}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ startPosition: value })}
            help={__("Where the divider sits before anyone drags it. Figma: 88.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("More cases", "radicle")} initialOpen={cases.length > 0}>
          <p>
            {__(
              "Optional. When set, these replace the photos above; with two or more, arrows beside the photo step through them.",
              "radicle",
            )}
          </p>
          {cases.map((c, i) => (
            <div key={i} style={{ marginBottom: 16 }}>
              <strong>{`${__("Case", "radicle")} ${i + 1}`}</strong>
              <MediaPicker
                label={__("Before", "radicle")}
                id={c.beforeImageId}
                onChange={(id) => updateCase(i, { beforeImageId: id })}
              />
              <MediaPicker
                label={__("After", "radicle")}
                id={c.afterImageId}
                onChange={(id) => updateCase(i, { afterImageId: id })}
              />
              <ItemControls items={cases} index={i} onChange={setCases} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setCases([...cases, { beforeImageId: 0, afterImageId: 0 }])}
          >
            {__("Add case", "radicle")}
          </Button>
        </PanelBody>
        <PanelBody title={__("Background", "radicle")} initialOpen={background !== "snow"}>
          <SelectControl
            label={__("Background", "radicle")}
            value={background}
            options={[
              { value: "snow", label: __("Light blue", "radicle") },
              { value: "white", label: __("White", "radicle") },
              { value: "blue", label: __("Blue", "radicle") },
            ]}
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <MediaPicker
            label={__("Texture (optional)", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
          />
          <RangeControl
            label={__("Texture strength (%)", "radicle")}
            value={textureOpacity}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
            help={__("0 = no texture. Blue hex: 100. Light wave lines: 10.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__("A page path like /before-after/ or a full URL.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="before-after-wrap__bg" src={bgUrl} alt="" aria-hidden="true" />}
        <div className="site-container before-after-wrap__inner">
          <div className="before-after-wrap__copy">
            <div className="flex flex-col gap-10">
              <RichText
                tagName="h2"
                className="section-title before-after-wrap__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="section-subtitle before-after-wrap__subtitle"
                value={subtitle}
                allowedFormats={INLINE}
                placeholder={__("Subtitle…", "radicle")}
                onChange={(value) => setAttributes({ subtitle: value })}
              />
            </div>
            <RichText
              tagName="p"
              className="before-after-wrap__text"
              value={content}
              allowedFormats={INLINE}
              placeholder={__("Paragraph…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>

          <div className="before-after-wrap__media">
            <div
              className={`before-after-wrap__compare ${startPosition < 30 ? "hide-before" : ""} ${startPosition > 70 ? "hide-after" : ""}`}
              style={{ "--pos": `${startPosition}%` }}
            >
              <div className="before-after-wrap__layer">
                {afterUrl && <img className="before-after-wrap__img" src={afterUrl} alt="" />}
                <RichText
                  tagName="span"
                  className="before-after-wrap__label before-after-wrap__label--after"
                  value={afterLabel}
                  allowedFormats={[]}
                  placeholder={__("After", "radicle")}
                  onChange={(value) => setAttributes({ afterLabel: value })}
                />
              </div>
              <div className="before-after-wrap__layer before-after-wrap__layer--before">
                {beforeUrl && <img className="before-after-wrap__img" src={beforeUrl} alt="" />}
                <RichText
                  tagName="span"
                  className="before-after-wrap__label"
                  value={beforeLabel}
                  allowedFormats={[]}
                  placeholder={__("Before", "radicle")}
                  onChange={(value) => setAttributes({ beforeLabel: value })}
                />
              </div>
              <span className="before-after-wrap__divider">
                <span className="before-after-wrap__handle" />
              </span>
            </div>
            <RichText
              tagName="span"
              className="btn btn-primary"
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

// Dynamic block: rendered by PHP (app/Blocks/BeforeAfterWrap.php).
export const save = () => null;
