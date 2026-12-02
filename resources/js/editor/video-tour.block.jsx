/**
 * Video tour editor (radicle/video-tour). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/VideoTour.php).
 *
 * Canvas: title and text inline, the poster with the play button. Sidebar: video, poster, background.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, SelectControl, TextControl } from "@wordpress/components";
import { video } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/video-tour";
export const title = __("Video Tour", "radicle");
export const category = "design";
export const icon = video;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, videoId, videoUrl, posterId, background, textureId } =
    attributes;
  const posterUrl = useMediaUrl(posterId);
  const textureUrl = useMediaUrl(textureId);
  const blockProps = useBlockProps({
    className: `video-tour video-tour--${background} section-y`,
    style: textureUrl ? { "--band-texture": `url(${textureUrl})` } : undefined,
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Video", "radicle")}>
          <MediaPicker
            label={__("Video (MP4)", "radicle")}
            type="video"
            id={videoId}
            onChange={(id) => setAttributes({ videoId: id })}
            help={__("MP4 (H.264) plays everywhere, including iPhone.", "radicle")}
          />
          {!videoId && (
            <TextControl
              label={__("…or video file link", "radicle")}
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
            help={__("Shown until the video plays. With no video, the photo is shown on its own.", "radicle")}
          />
        </PanelBody>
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
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container">
          <div className="video-tour__inner">
            <div className="video-tour__copy">
              <RichText
                tagName="h2"
                className="section-title video-tour__title"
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
            <div className="video-tour__player">
              {posterUrl && <img className="video-tour__video" src={posterUrl} alt="" />}
              {(videoId || videoUrl) && (
                <span className="video-tour__toggle">
                  <span
                    className="video-tour__play"
                    style={{ borderRadius: "50%", background: "#0099c4" }}
                  />
                </span>
              )}
            </div>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/VideoTour.php).
export const save = () => null;
