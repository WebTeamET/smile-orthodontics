<?php

namespace App\Seed;

use App\Blocks\Hero;
use App\PostTypes\TeamMember;
use Closure;

/**
 * Creates the team members (Figma: Meet Our Team) as Team Member posts — each gets its own page.
 * Bios are the client's own text from the live site (smileorthodontics.com/about-us/meet-our-team/);
 * Ashley (Insurance) and Brianna have no bio there yet. Re-running only adds missing members.
 */
class TeamSeeder
{
    /** [media key, name, role (<br> = card line break), bio (<br><br> = new paragraph)] */
    private const MEMBERS = [
        [
            'team_1',
            'Gail G.',
            'Office<br>Manager',
            'My name is Gail, and I am the office manager. I have had the privilege to work in orthodontics for over 40 years. Working in many capacities within the office has allowed me to be part of the experience from start to finish. It has been really thrilling to see how changing someone’s smile can make such a positive impact in their lives. In my free time, my husband and I enjoy visiting our son and daughter-in-law in New Jersey and taking trips to warm destinations. I enjoy being outdoors, and I’m a big fan of all New England sports teams.',
        ],
        [
            'team_2',
            'Joyce',
            'Treatment<br>Coordinator',
            'My name is Joyce and I have been in the orthodontic field for 23 years. I started as a scheduling coordinator and later moved to the role of treatment coordinator. I have the pleasure of meeting with new patients and their families at their first appointment with us. I educate the patients about orthodontics and their treatment options. My favorite part of the job is meeting new people and I love watching their smiles transform. Outside of work I enjoy spending time with my husband Scott, daughter Brooke and son Collin. I love to travel and spend many weekends in Maine with my family enjoying all the outdoor activities.',
        ],
        [
            'team_3',
            'Chantelle',
            'Treatment<br>Coordinator',
            'My name is Chantelle, and I am a Treatment Coordinator here at smile Orthodontics. In our Portsmouth and Swansea locations I meet with all new patients for their initial consultations, and in the Barrington office you can find me at the front desk. Although I grew up in Massachusetts, I now reside in Barrington Rhode Island. Some things I enjoy doing in my spare time are singing, creating art, and going on nature hikes with my dog Sylvia. Since starting at Dr. smile’s office in 2021 I have grown to love working in orthodontics. Making connections with patients and seeing their smiles transform is the best part of my job.',
        ],
        [
            'team_4',
            'Gail M.',
            'Scheduling Coordinator',
            'My name is Gail and I have been working in orthodontics since 1994. I am a scheduling coordinator, and generally the first face you see when you come to our office. I have really enjoyed building relationships with so many families over the years, and seeing all of the new smiles that we create. I have 2 grown children, Tyler and Cameron, who I enjoy spending time with. I especially enjoy spending time in Maine with my family and going to outdoor concerts.',
        ],
        [
            'team_5',
            'Cindy',
            'Administrative<br>Assistant',
            'My name is Cindy, and I have been working in orthodontics for over 20 years. Although much of what I do is “behind the scenes”, I have the very important (and sometimes difficult) task of keeping Dr. smile organized. I have also at one time or another, performed all of the clerical/administrative duties. Occasionally patients have the opportunity to see my smiling face when I am filling in for someone on their day off. I enjoy spending time with my husband, Bobby, son, Domenic and daughter, Vivian.',
        ],
        [
            'team_6',
            'Ashley',
            'Lead<br>Clinical Assistant',
            'My name is Ashley. I am the lead clinical assistant, aka, “Dr. smile’s right-hand woman”. I supervise all the assistants and keep the clinic (and Dr. smile) running on time. Outside of work I spend most of my time at the dance studio with my daughter Korah who is a competitive dancer. I like to go camping and spend time with friends. Working in the dental field since 2005, I have seen so many amazing smile transformations. I love that orthodontics is always changing and there’s always something new to learn!',
        ],
        [
            'team_7',
            'Jennifer',
            'Orthodontic<br>Assistant',
            'My name is Jenn, and I have been in orthodontics since 2004. I love orthodontics because I care deeply for our patients and relish the opportunity to help them achieve “the love”! When I’m not in the office, I enjoy being by the water, and making memories with my son Jaxson.',
        ],
        [
            'team_8',
            'Sherry',
            'Orthodontic<br>Assistant',
            'My name is Sherry. I started working in orthodontics in 1990 and have actually been working with Dr. smile for over 20 years. I fell in love with orthodontics because we are creating beautiful smiles and I also love that my skills and experience as a dental assistant have an important impact at every single appointment. I married my high school sweetheart in 1997 and am the mother of three grown men. My husband and I enjoy surrounding ourselves with family and music, two things we love very much.',
        ],
        [
            'team_9',
            'Corina',
            'Orthodontic<br>Assistant',
            'Hi, My name is Corina. I love getting to know patients and helping create a welcoming, positive experience at every visit. My favorite part of the job is building relationships with patients and being part of their smile journey.<br><br>Outside the office, I enjoy spending time with my dog Billie, and baking sweet treats for family and friends.',
        ],
        [
            'team_10',
            'Tiffany',
            'Orthodontic<br>Assistant',
            'Hi, I’m Tiffany! I’m an orthodontic assistant and radiology tech with seven years of experience in the dental field. I started out in general dentistry and have been part of the orthodontic world with Dr. smile for the past three years.<br><br>I love helping patients feel comfortable and confident, but my favorite part of the job is definitely the one-on-one conversations—there’s nothing better than sharing laughs and hearing everyone’s stories while making their smile even brighter!<br><br>When I’m not at work, you’ll find me spending time with my family—especially my two beautiful little girls, who are my whole world. We love being outdoors and going on little adventures, whether it’s a trip to New Hampshire or just a fun day at the barn. I’m always up for making memories',
        ],
        ['team_11', 'Ashley', 'Insurance<br>Coordinator'],
        ['team_12', 'Brianna', 'Sterilization<br>Technologist'],
    ];

    /** @param Closure(string): void $log */
    public function __construct(
        private Closure $log,
    ) {}

    public function run(): void
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);

        foreach (self::MEMBERS as $order => $row) {
            [$key, $name, $role] = $row;
            $bio = $row[3] ?? '';
            $slug = sanitize_title($name.($order === 10 ? '-insurance' : ''));

            if (get_page_by_path($slug, OBJECT, TeamMember::TYPE)) {
                continue;
            }

            $paragraphs = array_filter(array_map('trim', preg_split('/<br\s*\/?>\s*<br\s*\/?>/i', $bio)));
            $content = implode("\n\n", array_map(
                fn ($p) => "<!-- wp:paragraph -->\n<p>{$p}</p>\n<!-- /wp:paragraph -->",
                $paragraphs,
            ));

            $id = wp_insert_post([
                'post_type' => TeamMember::TYPE,
                'post_status' => 'publish',
                'post_title' => $name,
                'post_name' => $slug,
                'post_content' => $content,
                'menu_order' => $order,
            ]);
            if (is_wp_error($id) || ! $id) {
                ($this->log)("Team member {$name} failed.");

                continue;
            }

            update_post_meta($id, TeamMember::ROLE_META, $role);
            if (! empty($media[$key])) {
                set_post_thumbnail($id, (int) $media[$key]);
            }
            ($this->log)("Created team member: {$name}");
        }
    }
}
