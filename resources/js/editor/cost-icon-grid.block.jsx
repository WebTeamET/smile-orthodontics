/**
 * Cost icon grid editor (radicle/cost-icon-grid). Attributes + Figma defaults are registered in
 * PHP (app/Blocks/CostIconGrid.php).
 *
 * Canvas: title, each card's amount and label, the note and its footnote — all inline.
 * Sidebar: band colour, texture + strength, one panel per card (icon, reorder / remove), add card.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import {
  PanelBody,
  RangeControl,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { currencyDollar } from "@wordpress/icons";
import { IconCardsPanels, MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/cost-icon-grid";
export const title = __("Cost Icon Grid", "radicle");
export const category = "design";
export const icon = currencyDollar;

const INLINE = ["core/bold", "core/italic"];

/** One card on the canvas: icon tile, amount (bold) and label (uppercase). */
function CostCard({ item, onChange }) {
  const url = useMediaUrl(item.iconId);

  return (
    <li className="cost-icon-grid__card">
      <span className="cost-icon-grid__icon">
        {url && <img src={url} alt="" aria-hidden="true" />}
      </span>
      <div className="cost-icon-grid__body">
        <RichText
          tagName="p"
          className="cost-icon-grid__value"
          value={item.title}
          allowedFormats={INLINE}
          placeholder={__("Amount, e.g. $5,000…", "radicle")}
          onChange={(value) => onChange({ title: value })}
        />
        <RichText
          tagName="p"
          className="cost-icon-grid__label"
          value={item.content}
          allowedFormats={INLINE}
          placeholder={__("Label, e.g. Down Payment…", "radicle")}
          onChange={(value) => onChange({ content: value })}
        />
      </div>
    </li>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, background = "snow", bgImageId, textureOpacity, note, footnote } =
    attributes;
  const items = attributes.items || [];
  const bgUrl = useMediaUrl(bgImageId);
  const setItems = (next) => setAttributes({ items: next });
  const updateItem = (i, patch) =>
    setItems(items.map((it, j) => (j === i ? { ...it, ...patch } : it)));
  const blockProps = useBlockProps({
    className: `cost-icon-grid cost-icon-grid--${background} section-y`,
    style: { "--texture-opacity": textureOpacity / 100 },
  });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Background", "radicle")}>
          <ToggleGroupControl
            label={__("Colour", "radicle")}
            value={background}
            isBlock
            onChange={(value) => setAttributes({ background: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          >
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
        {background === "snow" && (
          <PanelBody title={__("Background texture", "radicle")}>
            <MediaPicker
              label={__("Texture image", "radicle")}
              id={bgImageId}
              onChange={(id) => setAttributes({ bgImageId: id })}
              help={__("Blended into the light band (multiply). Optional.", "radicle")}
            />
            <RangeControl
              label={__("Texture strength (%)", "radicle")}
              value={textureOpacity}
              min={0}
              max={100}
              onChange={(value) => setAttributes({ textureOpacity: value ?? 0 })}
              help={__("Figma dots: 5.", "radicle")}
              __nextHasNoMarginBottom
              __next40pxDefaultSize
            />
          </PanelBody>
        )}
        <IconCardsPanels cards={items} onChange={setItems} label={__("Card", "radicle")} />
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && background === "snow" && (
          <img className="cost-icon-grid__bg" src={bgUrl} alt="" aria-hidden="true" />
        )}
        <div className="site-container cost-icon-grid__inner">
          <RichText
            tagName="h2"
            className="section-title cost-icon-grid__title"
            value={heading}
            allowedFormats={INLINE}
            placeholder={__("Section title…", "radicle")}
            onChange={(value) => setAttributes({ title: value })}
          />
          <ul className="cost-icon-grid__list">
            {items.map((item, i) => (
              <CostCard key={i} item={item} onChange={(patch) => updateItem(i, patch)} />
            ))}
          </ul>
          <div className="cost-icon-grid__note">
            <RichText
              tagName="p"
              className="cost-icon-grid__note-text"
              value={note}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Note under the cards (optional)…", "radicle")}
              onChange={(value) => setAttributes({ note: value })}
            />
            <RichText
              tagName="p"
              className="cost-icon-grid__footnote"
              value={footnote}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Small print (optional)…", "radicle")}
              onChange={(value) => setAttributes({ footnote: value })}
            />
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/CostIconGrid.php).
export const save = () => null;
