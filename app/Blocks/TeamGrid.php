<?php

namespace App\Blocks;

use App\PostTypes\TeamMember;

/**
 * radicle/team-grid: blue band (photo texture), title + subtitle + intro, and a grid of staff
 * cards (photo, name, role, "Learn More") — Figma: Meet Our Team "Section 2" 2:5821.
 * The cards come from the Team Members posts (admin → Team Members, in their Order); "Learn More"
 * opens each member's own page (Figma: "Member Landing Page").
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class TeamGrid
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        return [
            'title' => ['type' => 'string', 'default' => 'Meet the Team'],
            'subtitle' => ['type' => 'string', 'default' => 'Your Expert Barrington & Portsmouth Orthodontic Staff'],
            'content' => [
                'type' => 'string',
                'default' => 'smile Orthodontics is committed to offering outstanding orthodontic care in a friendly, welcoming, and comfortable environment you can trust. We are proud to be a leading Barrington, Portsmouth, and Bristol, RI orthodontics office, and are always striving to increase the breadth of our professional knowledge base and treatment techniques. Whether we are providing metal braces, clear braces, or Invisalign, we would be nothing without our fantastic team of orthodontic professionals who have been dedicated staff members for seven to thirty-five years! Learn more out about the team here, and feel free to contact us with any questions you may have, or find the answer you are looking for on our FAQ page!',
            ],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['faq_bg'] ?? 0)],
            'buttonText' => ['type' => 'string', 'default' => 'Learn More'],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $members = array_map(fn (\WP_Post $p) => [
            'name' => get_the_title($p),
            'role' => (string) get_post_meta($p->ID, TeamMember::ROLE_META, true),
            'imageId' => (int) get_post_thumbnail_id($p),
            'url' => get_permalink($p),
        ], TeamMember::ordered());

        return view('blocks.team-grid', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'content' => $a['content'],
            'bgImageId' => (int) $a['bgImageId'],
            'buttonText' => $a['buttonText'],
            'members' => $members,
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
