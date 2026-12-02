/**
 * Location map editor (radicle/location-map). Attributes + Figma defaults are registered in PHP
 * (app/Blocks/LocationMap.php).
 *
 * Canvas: the card (title and details inline) over a live map preview.
 * Sidebar: what the map shows, zoom, links.
 */
import { __ } from "@wordpress/i18n";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { PanelBody, RangeControl, TextControl } from "@wordpress/components";
import { mapMarker } from "@wordpress/icons";

export const name = "radicle/location-map";
export const title = __("Location Map", "radicle");
export const category = "design";
export const icon = mapMarker;

const INLINE = ["core/bold", "core/italic"];

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, address, phone, email, profileText, profileUrl, mapQuery, zoom } =
    attributes;
  // Same map as LocationMap::mapUrl(): the Business Profile's ID (red pin with the practice's name)
  // from its link (?cid=… or the hex "0x…:0x…" pair), else the text search.
  const query = mapQuery || address;
  const cidMatch = /[?&]cid=(\d+)/.exec(profileUrl || "");
  const hexMatch = /0x[0-9a-f]+:0x([0-9a-f]+)/i.exec(profileUrl || "");
  const cid = cidMatch ? cidMatch[1] : hexMatch ? BigInt(`0x${hexMatch[1]}`).toString() : "";
  const target = cid ? `cid=${cid}` : query ? `q=${encodeURIComponent(query)}` : "";
  const mapUrl = target ? `https://www.google.com/maps?${target}&z=${zoom || 16}&output=embed` : "";
  const blockProps = useBlockProps({ className: "location-map" });
  const text = (key, label) => (
    <TextControl
      label={label}
      value={attributes[key] || ""}
      onChange={(value) => setAttributes({ [key]: value })}
      __nextHasNoMarginBottom
      __next40pxDefaultSize
    />
  );

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Map", "radicle")}>
          {text("mapQuery", __("Map shows (place name and address)", "radicle"))}
          <RangeControl
            label={__("Zoom", "radicle")}
            value={zoom}
            min={10}
            max={20}
            onChange={(value) => setAttributes({ zoom: value ?? 16 })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Details", "radicle")}>
          {text("address", __("Address", "radicle"))}
          {text("phone", __("Phone", "radicle"))}
          {text("email", __("Email", "radicle"))}
          {text("profileText", __("Profile link text", "radicle"))}
          {text("profileUrl", __("Google Business Profile link", "radicle"))}
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {mapUrl && (
          <div className="location-map__map">
            {/* pointer-events none: clicks select the block instead of dragging the map. */}
            <iframe
              className="location-map__iframe"
              src={mapUrl}
              title={__("Map preview", "radicle")}
              style={{ pointerEvents: "none" }}
            />
            <span className="location-map__tint" />
          </div>
        )}
        <div className="site-container location-map__inner">
          <div className="location-map__card">
            <RichText
              tagName="h2"
              className="section-title location-map__title"
              value={heading}
              allowedFormats={INLINE}
              placeholder={__("Office name…", "radicle")}
              onChange={(value) => setAttributes({ title: value })}
            />
            <ul className="location-map__info">
              {[address, phone, email, profileUrl && profileText]
                .filter(Boolean)
                .map((line) => (
                  <li key={line} className="location-map__item">
                    <span className="location-map__icon" />
                    <span className="location-map__link">{line}</span>
                  </li>
                ))}
            </ul>
          </div>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/LocationMap.php).
export const save = () => null;
