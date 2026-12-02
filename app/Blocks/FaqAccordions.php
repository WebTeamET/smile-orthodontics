<?php

namespace App\Blocks;

/**
 * radicle/faq-accordions: snow band with the faint line texture, a centred title and a 1000px
 * stack of accordions (Figma: Inner Page - Treatments - Traditional Braces "Section 8" 2:6773).
 *
 * Unlike radicle/bg-blue-faq-section (plain-text answers), every question is a
 * radicle/faq-item child block whose answer is made of normal editor blocks (paragraphs, lists,
 * columns of lists with headings, images), so rich answers like "Foods to avoid" fit.
 *
 * Optional extras (iTero Scanner "Section 2" 2:19634): Blue 1 background, intro paragraphs, a
 * heading above the list and a check icon before every question (block context
 * `radicle/faqCheckIcon`, read by FaqItem).
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class FaqAccordions
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            // snow = Snow band, faint line texture at 10% (Traditional Braces "Section 8");
            // blue = Blue 1 band, texture multiplied at full strength (iTero Scanner "Section 2" 2:19634).
            'background' => ['type' => 'string', 'default' => 'snow', 'enum' => ['snow', 'blue']],
            'title' => ['type' => 'string', 'default' => 'FAQs'],
            // Optional intro paragraphs under the title (28px below it); the list then sits 55px lower.
            'content' => ['type' => 'string', 'default' => ''],
            // Optional 32px heading right above the accordions ("Advantages of iTero 3D Digital Imaging").
            'listTitle' => ['type' => 'string', 'default' => ''],
            // Check icon before every question; passed to radicle/faq-item as block context.
            'checkIcon' => ['type' => 'boolean', 'default' => false],
            // Optional closing paragraphs under the accordions (iCat 3D Imaging "In short, …").
            'afterContent' => ['type' => 'string', 'default' => ''],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['texture_lines'] ?? 0)],
            // Not in smileorthodontics.com: texture strength in %. 0 = the built-in look (Light: 10%,
            // sized for the line texture; Blue: 100%). Set, the texture covers the whole band at that
            // strength (New Patients - FAQs: dots at 5%, 2:25682).
            'textureOpacity' => ['type' => 'number', 'default' => 0],
            // Not in smileorthodontics.com. Question style: light = Snow bar, Blue 1 text (every other
            // FAQ); blue = Blue 1 bar, white outline and text, white answer card (Comprehensive Treatment
            // FAQs 2:27285, Figma "FAQ Accordion" Variant5 / 6).
            'itemStyle' => ['type' => 'string', 'default' => 'light', 'enum' => ['light', 'blue']],
        ];
    }

    /** @param string $content Rendered radicle/faq-item children. */
    public function render(array $attributes, string $content = ''): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.faq-accordions', [
            'background' => $a['background'] === 'blue' ? 'blue' : 'snow',
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'listTitle' => (string) $a['listTitle'],
            'afterContent' => (string) $a['afterContent'],
            'bgImageId' => (int) $a['bgImageId'],
            'textureOpacity' => max(0, min(100, (int) $a['textureOpacity'])),
            'itemStyle' => $a['itemStyle'] === 'blue' ? 'blue' : 'light',
            'items' => $content,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
