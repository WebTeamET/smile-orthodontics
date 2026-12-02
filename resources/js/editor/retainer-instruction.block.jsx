/**
 * Instruction card groups editor (radicle/retainer-instruction). Attributes are registered in PHP
 * (app/Blocks/RetainerInstruction.php).
 *
 * Canvas: title, intro, each group heading, each card's title and text, the closing note — inline.
 * Sidebar: background texture; per group: reorder / remove, its cards (icons, add / reorder /
 * remove); "Add group".
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { Button, PanelBody, RangeControl, SelectControl } from "@wordpress/components";
import { listView } from "@wordpress/icons";
import { IconCardItem, IconCardsPanels, ItemControls, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/retainer-instruction";
export const title = __("Retainer Instruction", "radicle");
export const category = "design";
export const icon = listView;

const INLINE = ["core/bold", "core/italic"];
const plain = (html) => (html || "").replace(/<[^>]+>/g, "");

export const edit = ({ attributes, setAttributes }) => {
  const {
    title: heading,
    content,
    noteTitle,
    noteContent,
    footnote,
    bgImageId,
    textureOpacity,
    cardLayout = "stacked",
  } = attributes;
  const groups = attributes.groups || [];
  const bgUrl = useMediaUrl(bgImageId);
  const blockProps = useBlockProps({
    className: `retainer-instruction retainer-instruction--cards-${cardLayout} section-y`,
    style: { "--texture-opacity": textureOpacity / 100 },
  });
  const setGroups = (next) => setAttributes({ groups: next });
  const updateGroup = (i, patch) =>
    setGroups(groups.map((g, j) => (j === i ? { ...g, ...patch } : g)));
  const updateCard = (gi, ci, patch) =>
    updateGroup(gi, {
      cards: (groups[gi].cards || []).map((c, j) => (j === ci ? { ...c, ...patch } : c)),
    });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background texture", "radicle")}>
          <MediaPicker
            label={__("Texture image", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Blended faintly into the light blue. Optional.", "radicle")}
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
          <SelectControl
            label={__("Card layout", "radicle")}
            value={cardLayout}
            options={[
              { value: "stacked", label: __("Icon above the text", "radicle") },
              { value: "row", label: __("Icon beside the text", "radicle") },
            ]}
            onChange={(value) => setAttributes({ cardLayout: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Groups", "radicle")}>
          {groups.map((g, i) => (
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
                {`${i + 1}. ${plain(g.title) || __("Untitled group", "radicle")}`}
              </span>
              <ItemControls items={groups} index={i} onChange={setGroups} min={0} />
            </div>
          ))}
          <Button
            variant="secondary"
            onClick={() => setGroups([...groups, { title: "", cards: [] }])}
          >
            {__("Add group", "radicle")}
          </Button>
        </PanelBody>
        {groups.map((g, i) => (
          <IconCardsPanels
            key={i}
            label={plain(g.title) || `${__("Group", "radicle")} ${i + 1}`}
            cards={g.cards || []}
            onChange={(cards) => updateGroup(i, { cards })}
          />
        ))}
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && (
          <img className="retainer-instruction__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container retainer-instruction__inner">
          <div className="retainer-instruction__copy">
            <RichText
              tagName="h2"
              className="section-title retainer-instruction__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Section title…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <RichText
              tagName="p"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro (optional)…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          {groups.map((g, gi) => (
            <div key={gi} className="retainer-instruction__group">
              <RichText
                tagName="h3"
                className="retainer-instruction__group-title"
                value={g.title}
                allowedFormats={INLINE}
                placeholder={__("Group heading…", "radicle")}
                onChange={(value) => updateGroup(gi, { title: value })}
              />
              <ul className="retainer-instruction__list">
                {(g.cards || []).map((card, ci) => (
                  <IconCardItem
                    key={ci}
                    card={card}
                    variant="white"
                    onChange={(patch) => updateCard(gi, ci, patch)}
                  />
                ))}
              </ul>
            </div>
          ))}
          <div className="retainer-instruction__note">
            <RichText
              tagName="h3"
              className="retainer-instruction__note-title"
              value={noteTitle}
              allowedFormats={INLINE}
              placeholder={__("Note title (optional)…", "radicle")}
              onChange={(value) => setAttributes({ noteTitle: value })}
            />
            <RichText
              tagName="p"
              value={noteContent}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Note text (optional)…", "radicle")}
              onChange={(value) => setAttributes({ noteContent: value })}
            />
            <RichText
              tagName="p"
              className="retainer-instruction__footnote"
              value={footnote}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Closing line (optional)…", "radicle")}
              onChange={(value) => setAttributes({ footnote: value })}
            />
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/RetainerInstruction.php).
export const save = () => null;
