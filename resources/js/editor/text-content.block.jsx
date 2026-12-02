/**
 * Text content block editor (radicle/text-content). Attributes are registered in PHP
 * (app/Blocks/TextContent.php).
 *
 * Canvas: the text itself as core heading / paragraph / list blocks.
 * Sidebar: background colour. Figma spacing helpers are classes on the inner blocks
 * (Advanced → Additional CSS class): is-gap-40 / is-nested on lists, is-indented on paragraphs.
 */
import { __ } from "@wordpress/i18n";
import {
  InnerBlocks,
  InspectorControls,
  useBlockProps,
  useInnerBlocksProps,
} from "@wordpress/block-editor";
import {
  PanelBody,
  __experimentalToggleGroupControl as ToggleGroupControl,
  __experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from "@wordpress/components";
import { alignLeft } from "@wordpress/icons";

export const name = "radicle/text-content";
export const title = __("Text Content", "radicle");
export const category = "design";
export const icon = alignLeft;
export const description = __(
  "Long text such as a policy page: headings, paragraphs and lists in a 1000px column.",
  "radicle",
);

const ALLOWED = ["core/heading", "core/paragraph", "core/list", "core/list-item"];
const TEMPLATE = [
  ["core/heading", { level: 2, placeholder: __("Section heading…", "radicle") }],
  ["core/paragraph", { placeholder: __("Text…", "radicle") }],
];

export const edit = ({ attributes, setAttributes }) => {
  const { background = "white" } = attributes;
  const blockProps = useBlockProps({
    className: `text-content text-content--${background} section-y`,
  });
  const innerBlocksProps = useInnerBlocksProps(
    { className: "text-content__body" },
    { allowedBlocks: ALLOWED, template: TEMPLATE },
  );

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
            <ToggleGroupControlOption value="white" label={__("White", "radicle")} />
            <ToggleGroupControlOption value="snow" label={__("Light", "radicle")} />
          </ToggleGroupControl>
        </PanelBody>
      </InspectorControls>

      <section {...blockProps}>
        <div className="site-container">
          <div {...innerBlocksProps} />
        </div>
      </section>
    </>
  );
};

// Dynamic block: rendered by PHP (app/Blocks/TextContent.php); the inner blocks are saved.
export const save = () => <InnerBlocks.Content />;
