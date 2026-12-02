/**
 * Team grid editor (radicle/team-grid). Attributes are registered in PHP (app/Blocks/TeamGrid.php).
 *
 * Canvas: title, subtitle and intro inline; the cards preview the Team Members posts
 * (add / edit / reorder people under admin → Team Members — each has its own page).
 * Sidebar: background texture, button text.
 */
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { InspectorControls, RichText, useBlockProps } from "@wordpress/block-editor";
import { ExternalLink, PanelBody, TextControl } from "@wordpress/components";
import { people } from "@wordpress/icons";
import { MediaPicker, useMediaUrl } from "./shared";

export const name = "radicle/team-grid";
export const title = __("Team Grid", "radicle");
export const category = "design";
export const icon = people;

const INLINE = ["core/bold", "core/italic"];

function Card({ member, buttonText }) {
  const url = useMediaUrl(member.featured_media);
  const role = member.meta?.team_role || "";
  return (
    <li className="team-grid__card">
      {url && <img className="team-grid__img" src={url} alt="" />}
      <div className="team-grid__info">
        <h3
          className="team-grid__name"
          dangerouslySetInnerHTML={{ __html: member.title?.rendered || "" }}
        />
        {/* Role is sanitised server-side to text + <br> only. */}
        <p className="team-grid__role" dangerouslySetInnerHTML={{ __html: role }} />
      </div>
      <span className="btn btn-primary">{buttonText}</span>
    </li>
  );
}

export const edit = ({ attributes, setAttributes }) => {
  const { title: heading, subtitle, content, bgImageId, buttonText } = attributes;
  const bgUrl = useMediaUrl(bgImageId);
  const members = useSelect(
    (select) =>
      select("core").getEntityRecords("postType", "team_member", {
        per_page: -1,
        orderby: "menu_order",
        order: "asc",
        status: "publish",
      }) || [],
    [],
  );
  const blockProps = useBlockProps({ className: "team-grid section-y" });

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Section", "radicle")}>
          <MediaPicker
            label={__("Background texture", "radicle")}
            id={bgImageId}
            onChange={(id) => setAttributes({ bgImageId: id })}
            help={__("Shown at 30% over the blue. Optional.", "radicle")}
          />
          <TextControl
            label={__("Button text", "radicle")}
            value={buttonText}
            onChange={(value) => setAttributes({ buttonText: value })}
            __nextHasNoMarginBottom
            __next40pxDefaultSize
          />
        </PanelBody>
        <PanelBody title={__("Team members", "radicle")}>
          <p>
            {__(
              "People, photos, roles, bios and order are managed under Team Members. Each person has their own page.",
              "radicle",
            )}
          </p>
          <ExternalLink href="edit.php?post_type=team_member">
            {__("Manage Team Members", "radicle")}
          </ExternalLink>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        {bgUrl && <img className="team-grid__bg" src={bgUrl} alt="" />}
        <div className="site-container team-grid__inner">
          <div className="team-grid__copy">
            <div className="flex flex-col gap-10">
              <RichText
                tagName="h2"
                className="section-title team-grid__title"
                value={heading}
                allowedFormats={INLINE}
                placeholder={__("Section title…", "radicle")}
                onChange={(value) => setAttributes({ title: value })}
              />
              <RichText
                tagName="p"
                className="section-subtitle team-grid__subtitle"
                value={subtitle}
                allowedFormats={INLINE}
                placeholder={__("Subtitle…", "radicle")}
                onChange={(value) => setAttributes({ subtitle: value })}
              />
            </div>
            <RichText
              tagName="p"
              className="team-grid__text"
              value={content}
              allowedFormats={[...INLINE, "core/link"]}
              placeholder={__("Intro…", "radicle")}
              onChange={(value) => setAttributes({ content: value })}
            />
          </div>
          <ul className="team-grid__list">
            {members.map((m) => (
              <Card key={m.id} member={m} buttonText={buttonText} />
            ))}
          </ul>
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/TeamGrid.php).
export const save = () => null;
