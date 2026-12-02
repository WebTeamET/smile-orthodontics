/**
 * Numbered steps editor (radicle/steps-process). Attributes + Figma defaults are registered in
 * PHP (app/Blocks/StepsProcess.php).
 *
 * Canvas: title, intro, each step's title and text, button text — all inline.
 * Sidebar: band colour, cards per row, centred intro, background texture + strength, add / reorder /
 * remove steps, button link. Steps are numbered automatically in their order; a step's title is
 * optional (First Visit steps are text only).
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
} from "@wordpress/components";
import { listView } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/steps-process";
export const title = __("Steps Process", "radicle");
export const category = "design";
export const icon = listView;

const INLINE = ["core/bold", "core/italic"];
const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, bgImageId, buttonText, buttonUrl, textureOpacity, centerText } =
    attributes;
  const background = attributes.background || "blue";
  const columns = attributes.columns === 4 ? 4 : 3;
  const steps = attributes.steps || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `steps-process steps-process--${background} steps-process--cols-${columns} section-y`,
    style: textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : undefined,
  });
  const setSteps = (next) => setAttributes({ steps: next });
  const updateStep = (i, patch) =>
    setSteps(steps.map((s, j) => (j === i ? { ...s, ...patch } : s)));

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Layout", "radicle")}>
          <SelectControl
            label={__("Band colour", "radicle")}
            value={background}
            options={[
              { label: __("Blue (Snow cards)", "radicle"), value: "blue" },
              { label: __("Light / Snow (white cards)", "radicle"), value: "snow" },
              { label: __("White (Snow cards, no texture)", "radicle"), value: "white" },
            ]}
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
          />
          <SelectControl
            label={__("Cards per row (desktop)", "radicle")}
            value={String(columns)}
            options={[
              { label: "3", value: "3" },
              { label: "4", value: "4" },
            ]}
            onChange={(value) => setAttributes({ columns: Number(value) })}
            __nextHasNoMarginBottom
          />
          <ToggleControl
            label={__("Centre the intro", "radicle")}
            checked={!!centerText}
            onChange={(value) => setAttributes({ centerText: value })}
            __nextHasNoMarginBottom
          />
        </PanelBody>
        {background !== "white" && (
          <PanelBody title={__("Background texture", "radicle")}>
            <MediaPicker
              label={__("Texture image", "radicle")}
              id={bgImageId}
              onChange={(id) => setAttributes({ bgImageId: id })}
              help={__("Blended into the band (multiply). Optional.", "radicle")}
            />
            <RangeControl
              label={__("Texture strength (%)", "radicle")}
              value={textureOpacity}
              min={0}
              max={100}
              onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
              help={__("0 = default (77%). First Visit dots on Snow: 5.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          </PanelBody>
        )}
        <PanelBody title={__("Steps", "radicle")}>
          {steps.map((s, i) => (
            <div key={i} style={{ display: "flex", alignItems: "center", gap: 8, marginBottom: 8 }}>
              <span
                style={{
                  flex: 1,
                  minWidth: 0,
                  overflow: "hidden",
                  textOverflow: "ellipsis",
                  whiteSpace: "nowrap",
                }}
              >
                {`${i + 1}. ${plain(s.title) || plain(s.content) || __("Untitled", "radicle")}`}
              </span>
              <ItemControls items={steps} index={i} onChange={setSteps} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setSteps([...steps, { title: "", content: "" }])}
          >
            {__("Add step", "radicle")}
          </Button>
        </PanelBody>
        <PanelBody title={__("Button", "radicle")}>
          <TextControl
            label={__("Button link", "radicle")}
            value={buttonUrl}
            onChange={(value) => setAttributes({ buttonUrl: value })}
            help={__(
              "A page path like /contact-us/ or a full URL (e.g. a PDF). Leave empty to hide the button.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && background !== "white" && (
          <img className="steps-process__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container steps-process__inner">
          <div className="steps-process__copy">
            <RichText
              tagName="h2"
              className="section-title steps-process__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className={`steps-process__text ${centerText ? "steps-process__text--center" : ""}`}
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ol className="steps-process__list">
            {steps.map((s, i) => (
              <li key={i} className="steps-process__card">
                <span className="steps-process__number" aria-hidden="true">
                  <span className="steps-process__digit">{i + 1}</span>
                </span>
                <div className="steps-process__body">
                  <RichText
                    tagName="h3"
                    className="steps-process__card-title"
                    value={s.title}
                    allowedFormats={INLINE}
                    placeholder={__("Step title (optional)…", "radicle")}
                    onChange={(value) => updateStep(i, { title: value })}
                  />
                  <RichText
                    tagName="p"
                    value={s.content}
                    allowedFormats={[...INLINE, "core/link"]}
                    placeholder={__("Step text…", "radicle")}
                    onChange={(value) => updateStep(i, { content: value })}
                  />
                </div>
              </li>
            ))}
          </ol>
          <RichText
            tagName="span"
            className="btn btn-light"
            value={buttonText}
            allowedFormats={[]}
            withoutInteractiveFormatting
            placeholder={__("Button text…", "radicle")}
            onChange={(value) => setAttributes({ buttonText: value })}
          />
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/StepsProcess.php).
export const save = () => null;
