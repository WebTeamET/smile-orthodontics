<?php

namespace App\Blocks;

/**
 * radicle/bg-blue-faq-section: blue band with a faint photo texture, centred title + subtitle,
 * intro paragraph and a list of accordions (Figma: Inner Page - About Us "Section 1" 2:5735;
 * open state from the "FAQ Accordion" component). Behaviour: resources/js/accordion.js.
 *
 * Answers are the client's own text from the live site (smileorthodontics.com, About Us →
 * What Sets Us Apart); Figma only shows the closed questions.
 *
 * Attributes are defined only here; the editor reads them from the server registration.
 */
class BgBlueFaqSection
{
    public static function attributes(): array
    {
        $media = (array) get_option(Hero::SEED_OPTION, []);
        $item = fn (string $title, string $content) => ['title' => $title, 'content' => $content];

        return [
            'title' => ['type' => 'string', 'default' => 'What Sets Us Apart'],
            'subtitle' => [
                'type' => 'string',
                'default' => 'Learn Why Our Bristol, Barrington & Portsmouth, RI Orthodontist Offices Are Different',
            ],
            'content' => [
                'type' => 'string',
                'default' => 'Here at smile Orthodontics, we strive to provide the best patient experience possible in Barrington and Portsmouth, RI, and to its surrounding locations like Bristol, RI. From the moment you enter into our front office, our amazing team will warmly greet you. Our exceptional patient care does not stop at the front desk, either. Our dedicated orthodontist, Dr. Jordan P. smile, will provide attentive care when it is your turn to be seen. Because we believe our orthodontic practice is special, we have provided a few more of the things that set us apart from other orthodontic practices!',
            ],
            'bgImageId' => ['type' => 'number', 'default' => (int) ($media['faq_bg'] ?? 0)],
            // First question starts open.
            'firstOpen' => ['type' => 'boolean', 'default' => true],
            // <br> = Figma's line breaks in the two-line questions.
            'items' => [
                'type' => 'array',
                'default' => [
                    $item(
                        'We Hold Ourselves To The Highest Standards<br>In The Orthodontic Profession',
                        'As your local Barrington, Portsmouth and Bristol orthodontist, Dr. smile takes a lot of pride in delivering the highest possible level of orthodontic care for the communities he calls home. In fact, Dr. smile is one of only a handful of Board Certified orthodontists in the state of Rhode Island. Completion of the certification process requires objective demonstration of skill and proficiency. Our orthodontic team combined has over 150 years of experience, so you can be assured an experienced professional is delivering quality care to you!',
                    ),
                    $item(
                        'We Provide Care In A Fun And Relaxed Environment<br>When You Visit smile Orthodontics',
                        'Something is always going on at our Barrington and Portsmouth orthodontic offices. We have a variety of contests and events which help make office visits a pleasurable experience. We love chatting with our patients and finding out about them, not just their teeth. We even have an annual patient appreciation ice cream party!',
                    ),
                    $item(
                        'We Encourage Parents To Observe<br>Their Child’s Appointments',
                        'Unlike other orthodontic practices that require parents to wait in the reception area, we have an open door policy. We love getting to know not only our patients, but also their parents. We really like it when parents take an active role in their child’s orthodontic treatment and encourage ongoing questions and dialogue with their Barrington, Bristol and Portsmouth orthodontist.',
                    ),
                    $item(
                        'We Are Local People',
                        'We are truly your neighborhood Barrington, Bristol and Portsmouth orthodontist office. We care so much about our patients because they truly are our friends, family and neighbors. Just like most of our patients, we live in Barrington, Bristol, Riverside, Swansea and surrounding towns. Believe it or not, there are orthodontic practices run by orthodontists who live in other states, or worse yet, by management organizations. They hire young orthodontists fresh out of school who might be gone within a year. Not us! We live here because we care about our reputation and stand behind the results we provide.',
                    ),
                    $item(
                        'We Support The Community',
                        'Everyone who is familiar with our practice knows how much we give back to the community. Whether you live in Barrington, Bristol, Warren or Portsmouth, you have probably seen our logo and possibly us at a fundraising event. In addition to LEAP, road races, duck races and spelling bees, we also patronize local businesses, thus support the local economy.',
                    ),
                    $item(
                        'Our Practices Are Up-To-Date On The Latest Technology',
                        'Committed to giving our patients the best care, we want to also provide them with the safest and latest technological orthodontic advancements that make a big difference in their treatment with Dr. smile. We use digital X-rays, which reduce the amount of radiation exposure, a digital scanner, which eliminates the need for messy molds for Invisalign patients, digital imaging to enhance communication with your general dentist, and a diode laser to avoid expensive trips to the oral surgeon or periodontist.',
                    ),
                    $item(
                        'We Offer Flexible Payment Options',
                        'We pride ourselves on offering the best orthodontic results, not the “cheapest” braces. We do understand in this day and age that finances are a major concern for many people. That is why we will work with you to help establish a payment plan in line with your budget.',
                    ),
                ],
            ],
        ];
    }

    public function render(array $attributes): string
    {
        $a = array_merge(array_map(fn ($def) => $def['default'], self::attributes()), $attributes);

        $items = array_values(array_filter(
            array_map(
                fn ($i) => array_merge(['title' => '', 'content' => ''], is_array($i) ? $i : []),
                is_array($a['items']) ? $a['items'] : [],
            ),
            fn ($i) => $i['title'] !== '',
        ));

        return view('blocks.bg-blue-faq-section', [
            'title' => $a['title'],
            'subtitle' => $a['subtitle'],
            'content' => $a['content'],
            'bgImageId' => (int) $a['bgImageId'],
            'items' => $items,
            'firstOpen' => (bool) $a['firstOpen'],
            'className' => $a['className'] ?? '',
        ])->render();
    }
}
