/**
 * Common content block editor (radicle/common-content). Attributes + Figma defaults are
 * registered in PHP (app/Blocks/CommonContent.php).
 *
 * Canvas: title and paragraphs inline (Shift+Enter twice for a new paragraph).
 * Sidebar: background colour + texture, layout, buttons (links), Contact Form 7 form.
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
import { paragraph } from "@wordpress/icons";
import {
  BulletList,
  BulletListControls,
  ItemControls,
  MediaPicker,
  useForms,
  useMediaUrl,
} from "./shared";

export const name = "radicle/common-content";
export const title = __("Common Content", "radicle");
export const category = "design";
export const icon = paragraph;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const {
    background,
    layout,
    bgImageId,
    textureOpacity,
    textureBlend,
    title: heading,
    subtitle,
    content,
    formId,
    listTitle,
    listStyle,
    moreTitleSize,
  } = attributes;
  const listItems = attributes.listItems || [];
  const moreSections = attributes.moreSections || [];
  const setListItems = (next) => setAttributes({ listItems: next });
  const setMoreSections = (next) => setAttributes({ moreSections: next });
  const buttons = attributes.buttons || [];
  const setButtons = (next) => setAttributes({ buttons: next });
  const updateButton = (i, patch) =>
    setButtons(buttons.map((b, j) => (j === i ? { ...b, ...patch } : b)));
  const updateSection = (i, patch) =>
    setMoreSections(moreSections.map((s, j) => (j === i ? { ...s, ...patch } : s)));
  const plain = (html) => (html || "").replace(/<[^>]+>/g, "");
  const bgUrl = useMediaUrl(bgImageId);
  const forms = useForms();
  const form = forms?.find((f) => f.value === String(formId));
  const blockProps = useBlockProps({
    className: `common-content common-content--${background} common-content--${layout} common-content--texture-${textureBlend || "multiply"} section-y`,
    style: textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : undefined,
  });
  const hasTexture = background !== "white";

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Layout", "radicle")}>
          <ToggleGroupControl
            label={__("Background", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
          </ToggleGroupControl>
          <ToggleGroupControl
            label={__("Content width", "radicle")}
            value={layout}
            isBlock
            onChange={(value) => setAttributes({ layout: value })}
            help={__(
              "Full: title on the left, full width. Centred: 1000px column, only the title centred (paragraphs stay left-aligned). Column: 1000px column, title on the left.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="left" label={__("Full", "radicle")} />
            <ToggleGroupControlOption value="center" label={__("Centred", "radicle")} />
            <ToggleGroupControlOption value="column" label={__("Column", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
        {hasTexture && (
          <PanelBody title={__("Background texture", "radicle")}>
            <MediaPicker
              label={__("Texture image", "radicle")}
              id={bgImageId}
              onChange={(id) => setAttributes({ bgImageId: id })}
              help={__("Blended faintly into the background colour. Optional.", "radicle")}
            />
            <RangeControl
              label={__("Texture strength (%)", "radicle")}
              value={textureOpacity}
              min={0}
              max={100}
              onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
              help={__(
                "0 = default (Blue 30%, Light 55%). Treatments polygon texture: 77%.",
                "radicle",
              )}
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
            <SelectControl
              label={__("Texture blend", "radicle")}
              value={textureBlend || "multiply"}
              options={[
                { value: "multiply", label: __("Blend into the background colour", "radicle") },
                { value: "normal", label: __("Show as is (colours already final)", "radicle") },
              ]}
              onChange={(value) => setAttributes({ textureBlend: value })}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          </PanelBody>
        )}
        <PanelBody title={__("List", "radicle")} initialOpen={listItems.length > 0}>
          <ToggleGroupControl
            label={__("List style", "radicle")}
            value={listStyle}
            isBlock
            onChange={(value) => setAttributes({ listStyle: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="bullet" label={__("Bullets", "radicle")} />
            <ToggleGroupControlOption value="number" label={__("Numbers", "radicle")} />
          </ToggleGroupControl>
          <TextControl
            label={__("List intro (optional)", "radicle")}
            help={__(
              "A line right above the list, e.g. “This can help us:”. It sits 28px under the text, with the list 20px under it and its items 10px apart.",
              "radicle"
            )}
            value={plain(listTitle)}
            onChange={(value) => setAttributes({ listTitle: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          <BulletListControls items={listItems} onChange={setListItems} />
        </PanelBody>
        <PanelBody
          title={__("More title + text groups", "radicle")}
          initialOpen={moreSections.length > 0}
        >
          <ToggleGroupControl
            label={__("Title size", "radicle")}
            value={moreTitleSize}
            isBlock
            onChange={(value) => setAttributes({ moreTitleSize: value })}
            help={__("Small: 24px subheading, like “A Better Impression Experience”.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="large" label={__("Section title", "radicle")} />
            <ToggleGroupControlOption value="small" label={__("Subheading", "radicle")} />
          </ToggleGroupControl>
          {moreSections.map((s, i) => (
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
                {`${i + 2}. ${plain(s.title) || __("Untitled", "radicle")}`}
              </span>
              <ItemControls items={moreSections} index={i} onChange={setMoreSections} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setMoreSections([...moreSections, { title: "", content: "" }])}
          >
            {__("Add title + text", "radicle")}
          </Button>
        </PanelBody>
        <PanelBody title={__("Buttons", "radicle")} initialOpen={buttons.length > 0}>
          {buttons.map((b, i) => (
            <div key={i} style={{ marginBottom: 16 }}>
              <TextControl
                label={`${i + 1}. ${plain(b.text) || __("Button", "radicle")} — ${__("link", "radicle")}`}
                value={b.url}
                onChange={(value) => updateButton(i, { url: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
              <ItemControls items={buttons} index={i} onChange={setButtons} min={0} />
            </div>
          ))}
          <Button variant="secondary" onClick={() => setButtons([...buttons, { text: "", url: "" }])}>
            {__("Add button", "radicle")}
          </Button>
        </PanelBody>
        <PanelBody title={__("Form", "radicle")}>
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
              "Shown under the text. Edit the fields in Contact → Contact Forms.",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {hasTexture && bgUrl && (
          attributes.textureTile > 0 ? (
            <span
              className="common-content__bg common-content__bg--tile"
              style={{
                backgroundImage: `url(${bgUrl})`,
                backgroundSize: `${attributes.textureTile}px auto`,
              }}
              aria-hidden="true"
            />
          ) : (
            <img className="common-content__bg" src={bgUrl} alt="" aria-hidden="true" />
          )
        )}
        <div className="site-container">
          <div className="common-content__inner">
            <div className="common-content__copy">
              <div className="common-content__heading">
                <RichText
                  tagName="h2"
                  className="section-title common-content__title"
                  value={heading}
                  allowedFormats={INLINE}
                  placeholder={__("Section title…", "radicle")}
                  onChange={(value) => setAttributes({ title: value })}
                />
                <RichText
                  tagName="p"
                  className="section-subtitle common-content__subtitle"
                  value={subtitle}
                  allowedFormats={INLINE}
                  placeholder={__("Subtitle (optional)…", "radicle")}
                  onChange={(value) => setAttributes({ subtitle: value })}
                />
              </div>
              <RichText
                tagName="p"
                className="common-content__text"
                value={content}
                allowedFormats={[...INLINE, "core/link"]}
                placeholder={__("Paragraphs…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            {listTitle && listItems.length > 0 ? (
              <div className="common-content__list-group">
                <RichText
                  tagName="p"
                  className="common-content__text common-content__list-title"
                  value={listTitle}
                  allowedFormats={[...INLINE, "core/link"]}
                  placeholder={__("List intro…", "radicle")}
                  onChange={(value) => setAttributes({ listTitle: value })}
                />
                <BulletList
                  items={listItems}
                  onChange={setListItems}
                  ordered={listStyle === "number"}
                  className={`common-content__list common-content__list--${listStyle}`}
                />
              </div>
            ) : (
              <BulletList
                items={listItems}
                onChange={setListItems}
                ordered={listStyle === "number"}
                className={`common-content__list common-content__list--${listStyle}`}
              />
            )}
            {moreSections.map((s, i) => (
              <div
                key={i}
                className={`common-content__copy common-content__copy--${moreTitleSize}`}
              >
                <RichText
                  tagName={moreTitleSize === "small" ? "h3" : "h2"}
                  className={
                    moreTitleSize === "small"
                      ? "h4 common-content__subheading"
                      : "section-title common-content__title"
                  }
                  value={s.title}
                  allowedFormats={INLINE}
                  placeholder={__("Section title…", "radicle")}
                  onChange={(value) => updateSection(i, { title: value })}
                />
                <RichText
                  tagName="p"
                  className="common-content__text"
                  value={s.content}
                  allowedFormats={[...INLINE, "core/link"]}
                  placeholder={__("Paragraphs…", "radicle")}
                  onChange={(value) => updateSection(i, { content: value })}
                />
              </div>
            ))}
            {buttons.length > 0 && (
              <div className="common-content__buttons">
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
            )}
            {!!formId && (
              <div className="common-content__form-placeholder">
                {__("Contact Form 7:", "radicle")} <strong>{form?.label || `#${formId}`}</strong>
                <br />
                {__("The form shows on the page (preview to see it).", "radicle")}
              </div>
            )}
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/CommonContent.php).
export const save = () => null;
