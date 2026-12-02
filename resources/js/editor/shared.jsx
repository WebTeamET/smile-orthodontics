/**
 * Editor helpers shared by the radicle/* blocks.
 */
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { useEffect, useState } from "@wordpress/element";
import apiFetch from "@wordpress/api-fetch";
import { MediaUpload, MediaUploadCheck, RichText } from "@wordpress/block-editor";
import { BaseControl, Button, ButtonGroup, PanelBody } from "@wordpress/components";

/**
 * Contact Form 7 forms from its REST API, as SelectControl options ({value: id, label: title}).
 * null while loading; [] when CF7 is off or the user can't read forms (wpcf7_read_contact_forms).
 * Used by the `formId` setting of common-content and full-bg-img-content.
 */
export function useForms() {
  const [forms, setForms] = useState(null);
  useEffect(() => {
    apiFetch({ path: "/contact-form-7/v1/contact-forms?per_page=100" })
      .then((list) => setForms(list.map((f) => ({ value: String(f.id), label: f.title }))))
      .catch(() => setForms([]));
  }, []);
  return forms;
}

/** Preview URL of a media-library image (large size when available). */
export const useMediaUrl = (id) =>
  useSelect(
    (select) => {
      if (!id) return "";
      const media = select("core").getMedia(id, { context: "view" });
      return media?.media_details?.sizes?.large?.source_url || media?.source_url || "";
    },
    [id],
  );

export function MediaPicker({ label, id, type = "image", onChange, help }) {
  const url = useMediaUrl(type === "image" ? id : 0);
  // Non-image picks (video, PDF…) show their file name instead of a preview.
  const file = useSelect(
    (select) => (type !== "image" && id ? select("core").getMedia(id) : null),
    [id, type],
  );

  return (
    <BaseControl label={label} help={help} __nextHasNoMarginBottom>
      <MediaUploadCheck>
        <MediaUpload
          allowedTypes={[type]}
          value={id}
          onSelect={(media) => onChange(media.id)}
          render={({ open }) => (
            <div style={{ display: "grid", gap: 8 }}>
              {url && <img src={url} alt="" style={{ width: "100%", borderRadius: 4 }} />}
              {file && (
                <code style={{ wordBreak: "break-all" }}>{file.source_url.split("/").pop()}</code>
              )}
              <ButtonGroup>
                <Button variant="secondary" onClick={open}>
                  {id ? __("Replace", "radicle") : __("Select", "radicle")}
                </Button>
                {!!id && (
                  <Button variant="tertiary" isDestructive onClick={() => onChange(0)}>
                    {__("Remove", "radicle")}
                  </Button>
                )}
              </ButtonGroup>
            </div>
          )}
        />
      </MediaUploadCheck>
    </BaseControl>
  );
}

/** Move up / move down / remove buttons for one item of a repeater attribute. */
export function ItemControls({ items, index, onChange, min = 1 }) {
  const move = (dir) => {
    const next = [...items];
    const [item] = next.splice(index, 1);
    next.splice(index + dir, 0, item);
    onChange(next);
  };

  return (
    <div style={{ display: "flex", gap: 4 }}>
      <Button
        icon="arrow-up-alt2"
        label={__("Move up", "radicle")}
        disabled={index === 0}
        onClick={() => move(-1)}
      />
      <Button
        icon="arrow-down-alt2"
        label={__("Move down", "radicle")}
        disabled={index === items.length - 1}
        onClick={() => move(1)}
      />
      <Button
        icon="trash"
        label={__("Remove", "radicle")}
        isDestructive
        disabled={items.length <= min}
        onClick={() => onChange(items.filter((_, i) => i !== index))}
      />
    </div>
  );
}

/**
 * Bulleted list (`listItems` attribute, array of inline-HTML strings) edited on the canvas.
 * Renders nothing while empty; add the first item from BulletListControls in the sidebar.
 */
export function BulletList({ items = [], onChange, className = "", ordered = false }) {
  if (!items.length) return null;
  const List = ordered ? "ol" : "ul";

  return (
    <List className={`${ordered ? "number-list" : "bullet-list"} ${className}`.trim()}>
      {items.map((item, i) => (
        <RichText
          key={i}
          tagName="li"
          value={item}
          allowedFormats={["core/bold", "core/italic", "core/link"]}
          placeholder={__("List item…", "radicle")}
          onChange={(value) => onChange(items.map((it, j) => (j === i ? value : it)))}
        />
      ))}
    </List>
  );
}

/** Sidebar panel body for a BulletList: reorder / remove items and add new ones. */
export function BulletListControls({ items = [], onChange }) {
  const plain = (html) => html.replace(/<[^>]+>/g, "");

  return (
    <>
      {items.map((item, i) => (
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
            {`${i + 1}. ${plain(item) || __("Empty", "radicle")}`}
          </span>
          <ItemControls items={items} index={i} onChange={onChange} min={0} />
        </div>
      ))}
      <Button variant="secondary" onClick={() => onChange([...items, ""])}>
        {__("Add list item", "radicle")}
      </Button>
    </>
  );
}

const ICON_CARD_INLINE = ["core/bold", "core/italic"];
const plainText = (html) => (html || "").replace(/<[^>]+>/g, "");

/**
 * One icon card on the canvas (shared by the icon card blocks): Blue 3 tile with the icon,
 * optional title and text, edited inline. Markup matches partials/icon-card.blade.php.
 */
export function IconCardItem({ card, onChange, variant = "snow" }) {
  const url = useMediaUrl(card.iconId);

  return (
    <li className={`icon-card icon-card--${variant}`}>
      <span className="icon-card__icon">{url && <img src={url} alt="" aria-hidden="true" />}</span>
      <div className="icon-card__body">
        <RichText
          tagName="h3"
          className="icon-card__title"
          value={card.title}
          allowedFormats={ICON_CARD_INLINE}
          placeholder={__("Card title (optional)…", "radicle")}
          onChange={(value) => onChange({ title: value })}
        />
        <RichText
          tagName="p"
          value={card.content}
          allowedFormats={[...ICON_CARD_INLINE, "core/link"]}
          placeholder={__("Card text…", "radicle")}
          onChange={(value) => onChange({ content: value })}
        />
      </div>
    </li>
  );
}

/**
 * Sidebar panels for a list of icon cards: one panel per card (icon picker, reorder / remove)
 * and an "Add card" button. `label` prefixes the panel titles (e.g. a group name).
 */
export function IconCardsPanels({ cards = [], onChange, label = "" }) {
  const update = (i, patch) => onChange(cards.map((c, j) => (j === i ? { ...c, ...patch } : c)));
  const prefix = label ? `${label} · ` : "";

  return (
    <>
      {cards.map((card, i) => (
        <PanelBody
          key={i}
          title={`${prefix}${i + 1}. ${plainText(card.title || card.content).slice(0, 36) || __("Empty card", "radicle")}`}
          initialOpen={false}
        >
          <MediaPicker
            label={__("Icon", "radicle")}
            id={card.iconId}
            onChange={(id) => update(i, { iconId: id })}
            help={__("White icon (SVG or PNG), shown 72px on the blue tile.", "radicle")}
          />
          <div style={{ marginTop: 12 }}>
            <ItemControls items={cards} index={i} onChange={onChange} min={0} />
          </div>
        </PanelBody>
      ))}
      <PanelBody title={`${prefix}${__("Add card", "radicle")}`} initialOpen={!cards.length}>
        <Button
          variant="secondary"
          onClick={() => onChange([...cards, { iconId: 0, title: "", content: "" }])}
        >
          {__("Add card", "radicle")}
        </Button>
      </PanelBody>
    </>
  );
}
