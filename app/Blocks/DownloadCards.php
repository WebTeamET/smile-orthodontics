<?php

namespace App\Blocks;

use App\Branding\Branding;

/**
 * radicle/download-cards: centred title, intro text and a 2-column grid of file cards (PDF icon,
 * download arrow, file name) on textured Blue 1, each linking to a file to download.
 * Figma: New Patients - New Patient Forms "Section 1" (2:25882). Not in smileorthodontics.com.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class DownloadCards
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $item = fn (string $title) => ['title' => $title, 'fileId' => 0, 'url' => ''];

        return [
            'title' => ['type' => 'string', 'default' => 'New Patient Forms'],
            // Paragraphs are separated by an empty line (two <br>), as in Figma.
            'content' => [
                'type' => 'string',
                'default' => 'To ensure that your consultation visit is as efficient as possible, please download, print and fill out the following forms.<br><br>Please bring the completed form with you to your first appointment.',
            ],
            // [{title, fileId = media-library file (PDF), url = link used when no file is picked}], 2 per row.
            // A card with neither shows without a link (until the file is uploaded).
            'items' => [
                'type' => 'array',
                'default' => [
                    $item('Medical History - Adult'),
                    $item('Medical History - Child'),
                    $item('HIPAA'),
                    $item('Acknowledgement of Privacy Policy'),
                ],
            ],
            // File icon on every card (Figma: 55px PDF icon).
            'iconId' => ['type' => 'number', 'default' => (int) ($media['icon_pdf'] ?? 0)],
            // Texture multiplied over Blue 1 on every card.
            'textureId' => ['type' => 'number', 'default' => (int) ($media['texture_grunge'] ?? 0)],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $items = [];
        foreach (is_array($a['items']) ? $a['items'] : [] as $raw) {
            $item = array_merge(['title' => '', 'fileId' => 0, 'url' => ''], is_array($raw) ? $raw : []);
            if (trim(wp_strip_all_tags($item['title'])) === '') {
                continue; // empty rows from the editor
            }

            // A picked file wins over the typed link; a media-library file is downloaded, not opened.
            $fileUrl = $item['fileId'] ? wp_get_attachment_url((int) $item['fileId']) : '';
            $items[] = [
                'title' => $item['title'],
                'href' => $fileUrl ?: Branding::href(trim((string) $item['url'])),
                'download' => (bool) $fileUrl,
            ];
        }

        return view('blocks.download-cards', [
            'title' => $a['title'],
            'content' => (string) $a['content'],
            'items' => $items,
            'iconId' => (int) $a['iconId'],
            'textureUrl' => $a['textureId'] ? (string) wp_get_attachment_image_url((int) $a['textureId'], 'full') : '',
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
