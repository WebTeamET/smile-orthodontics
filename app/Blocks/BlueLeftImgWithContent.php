<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/blue-left-img-with-content: homepage "Why Choose smile Orthodontics?" (Figma: Section 2).
 * Dark blue band: photo on the left, title + paragraph + white button on the right.
 * Stacks (photo on top) below 1024px.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class BlueLeftImgWithContent
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Why Choose smile Orthodontics?'],
            'content' => [
                'type' => 'string',
                'default' => 'Our practice is built around modern orthodontic technology designed to improve efficiency and accuracy throughout treatment, from digital imaging to advanced techniques that create a smoother experience with predictable outcomes, whether you choose Invisalign or traditional braces. We understand that every patient has unique goals and lifestyles, which is why treatment plans are carefully tailored to fit individual needs, timelines, and comfort preferences. With convenient locations in Barrington and Portsmouth, we proudly serve patients throughout Rhode Island with accessible, high-quality orthodontic care, and from your first consultation to your final results, our team is dedicated to making every visit comfortable, efficient, and rewarding.',
            ],
            'buttonText' => ['type' => 'string', 'default' => 'Schedule A Consultation, Today!'],
            'buttonUrl' => ['type' => 'string', 'default' => '/new-patients/appointments/'],
            'imageId' => ['type' => 'number', 'default' => (int) ($media['why_choose'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        return view('blocks.blue-left-img-with-content', [
            'title' => $a['title'],
            'content' => $a['content'],
            'buttonText' => $a['buttonText'],
            'buttonUrl' => Branding::href((string) $a['buttonUrl']),
            'imageId' => (int) $a['imageId'],
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
