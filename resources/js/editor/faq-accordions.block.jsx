/**
 * FAQ accordions editor (radicle/faq-accordions). Attributes are registered in PHP
 * (app/Blocks/FaqAccordions.php). Questions are radicle/faq-item child blocks.
 *
 * Canvas: title, optional intro text and list heading inline, then the questions (add more
 * with the + below the last one).
 * Sidebar: background colour + texture, check icons.
 */
import { __ } from "@wordpress/i18n";
import {
  InnerBlocks,
  InspectorControls,
  RichText,
  useBlockProps,
  useInnerBlocksProps,
} from "@wordpress/block-editor";
import {
  PanelBody,
  RangeControl,
  ToggleControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { help } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/faq-accordions";
export const title = __("FAQ Accordions", "radicle");
export const category = "design";
export const icon = help;

const TEMPLATE = [["radicle/faq-item", { open: true }]];

export const edit = ({ attributes, setAttributes }) => {
  const {
    background,
    title: heading,
    content,
    listTitle,
    checkIcon,
    afterContent,
    bgImageId,
    textureOpacity = 0,
    itemStyle = "light",
  } = attributes;
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `faq-accordions faq-accordions--${background} ${itemStyle === "blue" ? "faq-accordions--items-blue" : ""} ${textureOpacity ? "faq-accordions--texture-set" : ""} section-y`,
    style: textureOpacity ? { "--texture-opacity": textureOpacity / 100 } : undefined,
  });
  const innerBlocksProps = useInnerBlocksProps(
    { className: "faq-accordions__list" },
    {
      allowedBlocks: ["radicle/faq-item"],
      template: TEMPLATE,
      renderAppender: InnerBlocks.ButtonBlockAppender,
    },
  );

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
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
          </ToggleGroupControl>
          <ToggleGroupControl
            label={__("Question style", "radicle")}
            value={itemStyle}
            isBlock
            onChange={(value) => setAttributes({ itemStyle: value })}
            help={__(
              "Light: Snow question bars (every other FAQ). Blue: Blue question bars with a white outline (Comprehensive Treatment).",
              "radicle",
            )}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="light" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="blue" label={__("Blue", "radicle")} />
          </ToggleGroupControl>
          <ToggleControl
            label={__("Check icon before each question", "radicle")}
            checked={checkIcon}
            onChange={(value) => setAttributes({ checkIcon: value })}
            __nextHasNoMarginBottom
          />
        </PanelBody>
        <PanelBody title={__("Background texture", "radicle")}>
          <MediaPicker
            label={__("Texture image", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__(
              "Light: blended faintly (10%). Blue: multiplied at full strength. Optional.",
              "radicle",
            )}
          />
          <RangeControl
            label={__("Texture strength (%)", "radicle")}
            value={textureOpacity}
            min={0}
            max={100}
            onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
            help={__("0 = default. Set, the texture covers the whole band (FAQs dots: 5).", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="faq-accordions__bg" src={bgUrl} alt="" aria-hidden="true" />}
        <div className="site-container">
          <div className={`faq-accordions__inner ${content ? "faq-accordions__inner--intro" : ""}`}>
            <div className="faq-accordions__header">
              <RichText
                tagName="h2"
                className="section-title faq-accordions__title"
                value={heading}
                allowedFormats={["core/bold", "core/italic"]}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="faq-accordions__text"
                value={content}
                allowedFormats={["core/bold", "core/italic", "core/link"]}
                placeholder={__("Intro text (optional)…", "radicle")}
                onChange={(value) => setAttributes({ content: value })}
              />
            </div>
            <div className="faq-accordions__group">
              <RichText
                tagName="h3"
                className="faq-accordions__list-title"
                value={listTitle}
                allowedFormats={["core/bold", "core/italic"]}
                placeholder={__("Heading above the questions (optional)…", "radicle")}
                onChange={(value) => setAttributes({ listTitle: value })}
              />
              <div {...innerBlocksProps} />
            </div>
            <RichText
              tagName="p"
              className="faq-accordions__text faq-accordions__after"
              value={afterContent}
              allowedFormats={["core/bold", "core/italic", "core/link"]}
              placeholder={__("Text after the questions (optional)…", "radicle")}
              onChange={(value) => setAttributes({ afterContent: value })}
            />
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP; only the child blocks are saved.
export const save = () => <InnerBlocks.Content />;
