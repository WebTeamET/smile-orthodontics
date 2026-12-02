/**
 * Tabs + video slider editor (radicle/tab-with-video-slider). Attributes + Figma defaults are
 * registered in PHP (app/Blocks/TabWithVideoSlider.php).
 *
 * Canvas: title and intro inline; click a tab (or an arrow / side video) to pick a video, then edit
 * its title (= the tab label) and text under the slider. Sidebar: band texture, then one panel per
 * video (link, poster, reorder / remove), add video.
 */
import { __, sprintf } from "@wordpress/i18n";
import { useState } from "@wordpress/element";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, TextControl } from "@wordpress/components";
import { Icon, chevronLeft, chevronRight, video as videoIcon } from "@wordpress/icons";
import { ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/tab-with-video-slider";
export const title = __("Tab With Video Slider", "radicle");
export const category = "design";
export const icon = videoIcon;

const INLINE = ["core/bold", "core/italic"];

const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

// Shortest looped distance from `from` to `i` (ties go right), as in video-slider.js.
const offset = (i, from, count) => {
  const d = (((i - from) % count) + count) % count;
  return d > Math.floor(count / 2) ? d - count : d;
};

function Slide({ video, pos, onSelect }) {
  const posterUrl = useMediaUrl(video.posterId);

  return (
    <div className="tab-with-video-slider__slide" data-pos={pos} onClick={pos ? onSelect : undefined}>
      {posterUrl && <img className="tab-with-video-slider__poster" src={posterUrl} alt="" />}
      {video.url && (
        <span className="tab-with-video-slider__play">
          <span
            className="tab-with-video-slider__play-icon"
            style={{ borderRadius: "50%", background: "#0099c4" }}
          />
        </span>
      )}
    </div>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, content, bgImageId } = attributes;
  const videos = attributes.videos || [];
  const [picked, setPicked] = useState(0);
  const current = Math.min(picked, Math.max(0, videos.length - 1));
  const active = videos[current];
  const bgUrl = useMediaUrl(bgImageId);
  const setVideos = (next) => setAttributes({ videos: next });
  const updateVideo = (i, patch) =>
    setVideos(videos.map((v, j) => (j === i ? { ...v, ...patch } : v)));
  const step = (dir) => setPicked((current + dir + videos.length) % videos.length);
  const blockProps = useBlockProps({ className: "tab-with-video-slider section-y" });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <MediaPicker
            label={__("Texture", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Multiplied over the Blue 1 band. Optional.", "radicle")}
          />
        </PanelBody>
        {videos.map((video, i) => (
          <PanelBody
            key={i}
            title={plain(video.title) || sprintf(__("Video %d", "radicle"), i + 1)}
            initialOpen={false}
            onToggle={() => setPicked(i)}
          >
            <TextControl
              label={__("Video link", "radicle")}
              value={video.url || ""}
              onChange={(value) => updateVideo(i, { url: value })}
              help={__(
                "YouTube link or .mp4 file link. The player loads only when the play button is pressed.",
                "radicle",
              )}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
            <MediaPicker
              label={__("Poster image", "radicle")}
              id={video.posterId}
              onChange={(id) => updateVideo(i, { posterId: id })}
              help={__("Shown until the video plays (770 × 550 on desktop).", "radicle")}
            />
            <ItemControls items={videos} index={i} onChange={setVideos} />
          </PanelBody>
        ))}
        <PanelBody>
          <Button
            variant="secondary"
            onClick={() => {
              setVideos([...videos, { title: "", content: "", url: "", posterId: 0 }]);
              setPicked(videos.length);
            }}
          >
            {__("Add video", "radicle")}
          </Button>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="tab-with-video-slider__bg" src={bgUrl} alt="" />}
        <div className="site-container tab-with-video-slider__inner">
          <div className="tab-with-video-slider__copy">
            <RichText
              tagName="h2"
              className="section-title tab-with-video-slider__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              className="tab-with-video-slider__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro text…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>

          {active && (
            <div className="tab-with-video-slider__slider">
              {videos.length > 1 && (
                <div className="tab-with-video-slider__tabs">
                  {videos.map((video, i) => (
                    <button
                      key={i}
                      type="button"
                      className="btn tab-with-video-slider__tab"
                      aria-selected={i === current}
                      onClick={() => setPicked(i)}
                    >
                      {plain(video.title) || sprintf(__("Video %d", "radicle"), i + 1)}
                    </button>
                  ))}
                </div>
              )}

              <div className="tab-with-video-slider__stage">
                {videos.map((video, i) => (
                  <Slide
                    key={i}
                    video={video}
                    pos={offset(i, current, videos.length)}
                    onSelect={() => setPicked(i)}
                  />
                ))}
              </div>

              <div className="tab-with-video-slider__footer">
                <div className="tab-with-video-slider__captions">
                  <div className="tab-with-video-slider__caption is-active">
                    <RichText
                      tagName="h3"
                      className="tab-with-video-slider__caption-title"
                      value={active.title}
                      allowedFormats={INLINE}
                      placeholder={__("Video title (tab label)…", "radicle")}
                      onChange={(value) => updateVideo(current, { title: value })}
                    />
                    <RichText
                      tagName="p"
                      value={active.content}
                      allowedFormats={[...INLINE, "core/link"]}
                      placeholder={__("Video text…", "radicle")}
                      onChange={(value) => updateVideo(current, { content: value })}
                    />
                  </div>
                </div>
                {videos.length > 1 && (
                  <>
                    <button
                      type="button"
                      className="tab-with-video-slider__arrow tab-with-video-slider__arrow--prev"
                      aria-label={__("Previous video", "radicle")}
                      onClick={() => step(-1)}
                    >
                      <Icon icon={chevronLeft} />
                    </button>
                    <button
                      type="button"
                      className="tab-with-video-slider__arrow tab-with-video-slider__arrow--next"
                      aria-label={__("Next video", "radicle")}
                      onClick={() => step(1)}
                    >
                      <Icon icon={chevronRight} />
                    </button>
                  </>
                )}
              </div>
            </div>
          )}
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/TabWithVideoSlider.php).
export const save = () => null;
