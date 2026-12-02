/**
 * One FAQ question (radicle/faq-item), only inside radicle/faq-accordions. Attributes are
 * registered in PHP (app/Blocks/FaqItem.php).
 *
 * Canvas: question inline; the answer is normal blocks (paragraph, list, heading, columns, image).
 * For side-by-side lists ("Hard Foods" / "Sticky & Chewy Foods"…) use Columns with a
 * Heading (H4) + List in each column. The answer is always shown in the editor.
 * Sidebar: "Open on page load".
 */
import { __ } from "@wordpress/i18n";
import {
  InnerBlocks,
  InspectorControls,
  RichText,
  useBlockProps,
  useInnerBlocksProps,
} from "@wordpress/block-editor";
import { PanelBody, ToggleControl } from "@wordpress/components";
import { chevronDown } from "@wordpress/icons";

export const name = "radicle/faq-item";
export const title = __("FAQ Question", "radicle");
export const category = "design";
export const icon = chevronDown;

const ALLOWED = ["core/paragraph", "core/list", "core/heading", "core/columns", "core/image"];
const TEMPLATE = [["core/paragraph", { placeholder: __("Answer…", "radicle") }]];

export const edit = ({ attributes, setAttributes, context }) => {
  const { question, open } = attributes;
  // Parent radicle/faq-accordions "Check icon" setting (block context).
  const checkIcon = !!context?.["radicle/faqCheckIcon"];
  const blockProps = useBlockProps({ className: "faq-accordions__item is-open" });
  const innerBlocksProps = useInnerBlocksProps(
    { className: "faq-accordions__answer" },
    { allowedBlocks: ALLOWED, template: TEMPLATE },
  );

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Accordion", "radicle")}>
          <ToggleControl
            label={__("Open on page load", "radicle")}
            checked={open}
            onChange={(value) => setAttributes({ open: value })}
            help={__(
              "Visitors can still close it. Usually only the first question starts open.",
              "radicle",
            )}
            __nextHasNoMarginBottom
          />
        </PanelBody>
      </InspectorControls>

      <div {...blockProps}>
        <div className="faq-accordions__toggle">
          {checkIcon && (
            <svg className="faq-accordions__check" viewBox="0 0 30 30" aria-hidden="true">
              <path
                d="M11.9375 22.5L4.8125 15.375L6.59375 13.5937L11.9375 18.9375L23.4062 7.46875L25.1875 9.25L11.9375 22.5Z"
                fill="currentColor"
              />
            </svg>
          )}
          <RichText
            tagName="span"
            className="faq-accordions__question"
            value={question}
            allowedFormats={["core/bold", "core/italic"]}
            placeholder={__("Question…", "radicle")}
            onChange={(value) => setAttributes({ question: value })}
          />
        </div>
        <div {...innerBlocksProps} />
      </div>
    </>
  );
};

// Dynamic block: rendered by PHP; the answer blocks are saved as inner content.
export const save = () => <InnerBlocks.Content />;
