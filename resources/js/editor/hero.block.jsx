/**
 * Hero block editor (radicle/hero). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/Hero.php) and picked up from the server, so they are not repeated here.
 *
 * Canvas: title, subtitle and button text are edited inline.
 * Sidebar: hero type (video / slider), media, links, overlay, slides list.
 */
import { __ } from "@wordpress/i18n";
import { useState } from "@wordpress/element";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  Button,
  PanelBody,
  RangeControl,
  TextControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { cover } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/hero";
export const title = __("Hero", "radicle");
export const category = "design";
export const icon = cover;

const INLINE = ["core/bold", "core/italic"];

/** Shared canvas markup — mirrors resources/views/blocks/hero.blade.php. */
function Copy({ data, onChange, isFirst }) {
  return (
    <div className="hero__content">
      <div className="hero__copy">
        <span className="hero__bar" />
        <RichText
          tagName={isFirst ? "h1" : "h2"}
          className={`hero__title ${isFirst ? "" : "h1"}`}
          value={data.title}
          allowedFormats={INLINE}
          placeholder={__("Hero title…", "radicle")}
          onChange={(title) => onChange({ title })}
        />
        <RichText
          tagName="p"
          className="hero__subtitle"
          value={data.subtitle}
          allowedFormats={INLINE}
          placeholder={__("Subtitle…", "radicle")}
          onChange={(subtitle) => onChange({ subtitle })}
        />
        <RichText
          tagName="span"
          className="btn btn-light hero__btn"
          value={data.buttonText}
          allowedFormats={[]}
          withoutInteractiveFormatting
          placeholder={__("Button text…", "radicle")}
          onChange={(buttonText) => onChange({ buttonText })}
        />
      </div>
    </div>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { mode, videoId, videoUrl, posterId, overlay, autoplaySeconds } = attributes;
  const slides = attributes.slides || [];
  const [active, setActive] = useState(0);
  const current = Math.min(active, Math.max(slides.length - 1, 0));

  const posterUrl = useMediaUrl(posterId);
  const slideUrl = useMediaUrl(slides[current]?.imageId);

  const blockProps = useBlockProps({
    className: `hero hero--${mode}`,
    style: { "--hero-overlay": overlay / 100 },
  });

  const updateSlide = (index, patch) =>
    setAttributes({ slides: slides.map((s, i) => (i === index ? { ...s, ...patch } : s)) });

  const moveSlide = (index, dir) => {
    const next = [...slides];
    const [item] = next.splice(index, 1);
    next.splice(index + dir, 0, item);
    setAttributes({ slides: next });
    setActive(index + dir);
  };

  const addSlide = () => {
    setAttributes({
      slides: [
        ...slides,
        { imageId: 0, title: "", subtitle: "", buttonText: "", buttonUrl: "", mobileFocus: 50 },
      ],
    });
    setActive(slides.length);
  };

  const removeSlide = (index) => {
    setAttributes({ slides: slides.filter((_, i) => i !== index) });
    setActive(Math.max(0, index - 1));
  };

  const bg = mode === "video" ? posterUrl : slideUrl;

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Hero type", "radicle")}>
          <ToggleGroupControl
            label={__("Show", "radicle")}
            value={mode}
            isBlock
            onChange={(value) => setAttributes({ mode: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="video" label={__("Video", "radicle")} />
            <ToggleGroupControlOption value="slider" label={__("Slider", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>

        {mode === "video" ? (
          <PanelBody title={__("Video", "radicle")}>
            <MediaPicker
              label={__("Video file (MP4/WebM)", "radicle")}
              type="video"
              id={videoId}
              onChange={(id) => setAttributes({ videoId: id })}
              help={__("Muted, looping background. Keep it short and under ~10 MB.", "radicle")}
            />
            {!videoId && (
              <TextControl
                label={__("…or video URL", "radicle")}
                value={videoUrl}
                onChange={(value) => setAttributes({ videoUrl: value })}
                __nextHasNoMarginBottom
                __next40pxDefaultSize
              />
            )}
            <MediaPicker
              label={__("Poster image", "radicle")}
              id={posterId}
              onChange={(id) => setAttributes({ posterId: id })}
              help={__(
                "Shows instantly while the video loads (and instead of it for reduced-motion users).",
                "radicle",
              )}
            />
            <TextControl
              label={__("Button link", "radicle")}
              value={attributes.buttonUrl}
              onChange={(value) => setAttributes({ buttonUrl: value })}
              help={__("A page path like /about-us/ or a full URL.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          </PanelBody>
        ) : (
          <PanelBody title={__("Slides", "radicle")}>
            {slides.map((slide, i) => (
              <div
                key={i}
                style={{ display: "flex", alignItems: "center", gap: 4, marginBottom: 8 }}
              >
                <Button
                  variant={i === current ? "primary" : "secondary"}
                  onClick={() => setActive(i)}
                  style={{ flex: 1, minWidth: 0 }}
                  label={(slide.title || "").replace(/<[^>]+>/g, "")}
                  showTooltip
                >
                  <span
                    style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}
                  >
                    {`${i + 1}. ${(slide.title || __("Untitled", "radicle")).replace(/<[^>]+>/g, "")}`}
                  </span>
                </Button>
                <Button
                  icon="arrow-up-alt2"
                  label={__("Move up", "radicle")}
                  disabled={i === 0}
                  onClick={() => moveSlide(i, -1)}
                />
                <Button
                  icon="arrow-down-alt2"
                  label={__("Move down", "radicle")}
                  disabled={i === slides.length - 1}
                  onClick={() => moveSlide(i, 1)}
                />
                <Button
                  icon="trash"
                  label={__("Remove slide", "radicle")}
                  isDestructive
                  disabled={slides.length <= 1}
                  onClick={() => removeSlide(i)}
                />
              </div>
            ))}
            <Button variant="secondary" onClick={addSlide}>
              {__("Add slide", "radicle")}
            </Button>
          </PanelBody>
        )}

        {mode === "slider" && slides[current] && (
          <PanelBody title={`${__("Slide", "radicle")} ${current + 1}`}>
            <MediaPicker
              label={__("Background image", "radicle")}
              id={slides[current].imageId}
              onChange={(id) => updateSlide(current, { imageId: id })}
            />
            <RangeControl
              label={__("Mobile image focus (%)", "radicle")}
              value={slides[current].mobileFocus ?? 50}
              min={0}
              max={100}
              onChange={(value) => updateSlide(current, { mobileFocus: value })}
              help={__(
                "Phones show a narrow part of the photo: 0 = left edge, 50 = centre, 100 = right edge.",
                "radicle",
              )}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <TextControl
              label={__("Button link", "radicle")}
              value={slides[current].buttonUrl}
              onChange={(value) => updateSlide(current, { buttonUrl: value })}
              help={__("A page path like /about-us/ or a full URL.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          </PanelBody>
        )}

        <PanelBody title={__("Appearance", "radicle")} initialOpen={false}>
          <RangeControl
            label={__("Dark overlay (%)", "radicle")}
            value={overlay}
            min={0}
            max={90}
            onChange={(value) => setAttributes({ overlay: value })}
            help={__("Keeps the white text readable. Figma: 55%.", "radicle")}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
          {mode === "slider" && (
            <RangeControl
              label={__("Seconds per slide", "radicle")}
              value={autoplaySeconds}
              min={2}
              max={15}
              onChange={(value) => setAttributes({ autoplaySeconds: value })}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          )}
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="hero__media" aria-hidden="true">
          {bg && <img className="hero__img" src={bg} alt="" />}
          <span className="hero__overlay" />
        </div>

        {mode === "video" ? (
          <Copy data={attributes} onChange={setAttributes} isFirst />
        ) : (
          slides[current] && (
            <>
              <Copy
                data={slides[current]}
                onChange={(patch) => updateSlide(current, patch)}
                isFirst={current === 0}
              />
              {slides.length > 1 && (
                <div className="slider-dots hero__dots">
                  {slides.map((_, i) => (
                    <button
                      key={i}
                      type="button"
                      className={`slider-dot ${i === current ? "is-active" : ""}`}
                      aria-label={`${__("Edit slide", "radicle")} ${i + 1}`}
                      onClick={() => setActive(i)}
                    />
                  ))}
                </div>
              )}
            </>
          )
        )}
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/Hero.php).
export const save = () => null;
