<?php

namespace App\Blocks;

/**
 * radicle/faq-item: one accordion inside radicle/faq-accordions. The question is an attribute;
 * the answer is the block's inner blocks (saved HTML, passed in as $content).
 * Behaviour: resources/js/accordion.js ([data-accordion-toggle]).
 */
class FaqItem
{
    public static function attributes(): array
    {
        return [
            'question' => ['type' => 'string', 'default' => ''],
            // Starts expanded on page load.
            'open' => ['type' => 'boolean', 'default' => false],
        ];
    }

    /** @param \WP_Block|null $block Gives the parent's `radicle/faqCheckIcon` context. */
    public function render(array $attributes, string $content = '', $block = null): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        // An empty question would render an unlabeled toggle button.
        if (trim(wp_strip_all_tags((string) $a['question'])) === '') {
            return '';
        }

        return view('blocks.faq-item', [
            'question' => $a['question'],
            'open' => (bool) $a['open'],
            'checkIcon' => (bool) ($block->context['radicle/faqCheckIcon'] ?? false),
            'answer' => $content,
            'uid' => wp_unique_id('faq-item-'),
        ])->render();
    }
}
