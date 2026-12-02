<?php

namespace App\Blocks;

/**
 * radicle/text-content (not in smileorthodontics.com): a long text section, e.g. a policy page.
 * The text is ordinary core heading / paragraph / list blocks (inner blocks, saved HTML passed in
 * as $content) in a 1000px column, styled as Figma's policy pages (Privacy Policy 2:33184).
 *
 * Optional classes on the inner blocks (Advanced → Additional CSS class), for Figma's spacing:
 *   list       is-gap-40    40px under the paragraph above instead of 20
 *   list       is-nested    a sub-list on its own, indented 50px (in line with a numbered item's sub-lists)
 *   paragraph  is-indented  indented 30px, in line with a numbered item's text
 * Styles: .text-content in resources/css/utilities.css.
 */
class TextContent
{
    public static function attributes(): array
    {
        return [
            // white (Privacy Policy) or snow band.
            'background' => ['type' => 'string', 'default' => 'white', 'enum' => ['white', 'snow']],
        ];
    }

    public function render(array $attributes, string $content = ''): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.text-content', [
            'background' => $a['background'] === 'snow' ? 'snow' : 'white',
            'content' => $content,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
