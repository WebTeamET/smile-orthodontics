<?php

namespace App\Seed;

use App\Blocks\Hero;
use App\Branding\Branding;
use Closure;

/**
 * Imports the Figma images into the media library and fills empty Branding
 * image fields. Re-running only adds what is missing.
 */
class MediaSeeder
{
    /** Source files in resources/images/defaults → media library. key => [file, alt text] */
    private const MEDIA = [
        'logo' => ['smile-logo.webp', 'smile Orthodontics'],
        'trust_aao' => ['trust-aao.svg', 'American Association of Orthodontists'],
        'trust_ada' => ['trust-ada.svg', 'American Dental Association'],
        'trust_invisalign' => ['trust-invisalign.svg', 'Invisalign'],
        'trust_abo' => ['trust-abo.svg', 'Diplomate, American Board of Orthodontics'],
        'instagram_1' => ['instagram-1.webp', 'smile Orthodontics Annual Ice Cream Social flyer'],
        'instagram_2' => ['instagram-2.webp', 'The smile Orthodontics team in front of the ice cream truck'],
        'instagram_3' => ['instagram-3.webp', 'smile Orthodontics team selfie'],
        'instagram_4' => ['instagram-4.webp', 'Ice cream truck at the smile Orthodontics Barrington office'],
        'instagram_5' => ['instagram-5.webp', 'smile Orthodontics Ice Cream Social flyer'],
        'hero_slide_1' => ['hero-slide-1.webp', 'Patient checking their smile in a hand mirror'],
        'hero_slide_2' => ['hero-slide-2.webp', 'Smiling young patient at smile Orthodontics'],
        'hero_slide_3' => ['hero-slide-3.webp', 'smile Orthodontics office building'],
        'card_invisalign' => ['card-invisalign.webp', 'Team member showing a patient an Invisalign aligner'],
        'card_invisalign_teen' => ['card-invisalign-teen.webp', 'Smiling teen sitting on the floor'],
        'card_metal_braces' => ['card-metal-braces.webp', 'Two smiling brothers outdoors'],
        'card_ceramic_braces' => ['card-ceramic-braces.webp', 'Smiling young woman outdoors'],
        'why_choose' => ['why-choose.webp', 'Kids brushing their teeth at the smile Orthodontics brushing station'],
        'treatment_children' => ['treatment-children.webp', 'Smiling boy with braces'],
        'treatment_teen' => ['treatment-teen.webp', 'Smiling girl in a navy number 86 T-shirt'],
        'treatment_adult' => ['treatment-adult.webp', 'Smiling adult man in a navy polo shirt'],
        'personalized_care' => ['personalized-care.webp', 'Dr. smile treating a patient in the orthodontic chair'],
        'before_after_before' => ['before-after-before.webp', 'Patient teeth before orthodontic treatment'],
        'before_after_after' => ['before-after-after.webp', 'Patient teeth after orthodontic treatment'],
        'visit_bg' => ['visit-bg.webp', ''],
        'visit_bg_mobile' => ['visit-bg-mobile.webp', ''],
        'inner_banner_about' => ['inner-banner-about.webp', 'smile Orthodontics reception and waiting area'],
        'about_intro' => ['about-intro.webp', 'smile Orthodontics treatment area with patient chairs'],
        'faq_bg' => ['faq-bg.webp', ''],
        'about_outro' => ['about-outro.webp', 'Bright, modern orthodontic treatment room'],
        'inner_banner_team' => ['inner-banner-team.webp', 'smile Orthodontics team members with a patient'],
        'team_dr_smile' => ['team-dr-smile.webp', 'Dr. Jordan P. smile, orthodontist'],
        'team_outro' => ['team-outro.webp', 'Orthodontist treating a patient'],
        'team_1' => ['team-2.webp', 'Gail G., office manager at smile Orthodontics'],
        'team_2' => ['team-2.webp', 'Joyce, treatment coordinator at smile Orthodontics'],
        'team_3' => ['team-3.webp', 'Chantelle, treatment coordinator at smile Orthodontics'],
        'team_4' => ['team-4.webp', 'Gail M., scheduling coordinator at smile Orthodontics'],
        'team_5' => ['team-5.webp', 'Cindy, administrative assistant at smile Orthodontics'],
        'team_6' => ['team-6.webp', 'Ashley, lead clinical assistant at smile Orthodontics'],
        'team_7' => ['team-7.webp', 'Jennifer, orthodontic assistant at smile Orthodontics'],
        'team_8' => ['team-8.webp', 'Sherry, orthodontic assistant at smile Orthodontics'],
        'team_9' => ['team-9.webp', 'Corina, orthodontic assistant at smile Orthodontics'],
        'team_10' => ['team-10.webp', 'Tiffany, orthodontic assistant at smile Orthodontics'],
        'team_11' => ['team-11.webp', 'Ashley, insurance coordinator at smile Orthodontics'],
        'team_12' => ['team-12.webp', 'Brianna, sterilization technologist at smile Orthodontics'],
        'inner_banner_community' => [
            'inner-banner-community.webp',
            'smile Orthodontics front desk team greeting a patient',
        ],
        'community_intro' => [
            'community-intro.webp',
            'Two smiling girls sitting in the smile Orthodontics waiting area',
        ],
        'community_outro' => ['community-outro.webp', 'Gloved hand holding an orthodontic dental tool'],
        // Light wave texture behind snow sections (Figma: Community Involvement form section).
        'snow_texture' => ['snow-texture.webp', ''],
        'inner_banner_treatments' => [
            'inner-banner-treatments.webp',
            'Dr. smile and a team member talking with a family at the front desk',
        ],
        'treatments_intro' => ['treatments-intro.webp', 'Orthodontic team treating a patient in the clinic'],
        'treatments_outro' => ['treatments-outro.webp', 'Dentist checking a smiling patient’s teeth with a mirror'],
        // Background textures (Figma: Treatments "Our Treatments" blue band, "Techniques" snow band).
        'texture_polygon' => ['texture-polygon.webp', ''],
        'texture_lines' => ['texture-lines.webp', ''],
        'card_invisalign_first' => ['card-invisalign-first.webp', 'Team member scanning a young patient’s teeth'],
        'card_all_ages' => ['card-all-ages.webp', 'Smiling father giving his daughter a piggyback ride'],
        'technique_interceptive' => ['technique-interceptive.webp', 'Smiling boy showing his teeth'],
        'technique_adult' => ['technique-adult.webp', 'Smiling adult woman'],
        'technique_surgery' => ['technique-surgery.webp', '3D scan of a skull and jaw'],
        'technique_appliance' => ['technique-appliance.webp', '3D side-view scan of the jaw and teeth'],
        // Inner Page - Treatments - Traditional Braces (Figma 2:6423).
        'inner_banner_traditional_braces' => [
            'inner-banner-traditional-braces.webp',
            'Orthodontic assistant adjusting a young patient’s braces',
        ],
        'traditional_braces_intro' => ['traditional-braces-intro.webp', 'Smiling girl with metal braces'],
        'traditional_braces_how' => ['traditional-braces-how.webp', 'Dr. smile fitting braces on a patient'],
        'traditional_braces_benefits' => ['traditional-braces-benefits.webp', 'Dental model with metal braces'],
        'traditional_braces_outro' => [
            'traditional-braces-outro.webp',
            'Orthodontist placing metal braces on a patient’s teeth',
        ],
        'elastics_chart' => [
            'elastics-chart.webp',
            'Tooth chart numbering the upper and lower teeth 1 to 7 from the centre on each side',
        ],
        // Inner Page - Treatments - Ceramic Braces (Figma 2:6847). Intro/subtle = cut-out portraits
        // composited onto the Snow backing at 2x, as in Figma.
        'inner_banner_ceramic_braces' => [
            'inner-banner-ceramic-braces.webp',
            'Orthodontic team member with a patient in the treatment chair',
        ],
        'ceramic_braces_intro' => ['ceramic-braces-intro.webp', 'Smiling woman in a purple top'],
        'ceramic_braces_subtle' => ['ceramic-braces-subtle.webp', 'Smiling young woman with long dark hair'],
        'ceramic_braces_consider' => ['ceramic-braces-consider.webp', 'Dental model with tooth-colored ceramic braces'],
        'ceramic_braces_outro' => [
            'ceramic-braces-outro.webp',
            'Dental model with ceramic braces and orthodontic tools',
        ],
        // Inner Page - Treatments - Invisalign (Figma 2:7459). Straighten = transparent cut-out,
        // shown on the card's Snow backing.
        'inner_banner_invisalign' => [
            'inner-banner-invisalign.webp',
            'Orthodontist fitting a clear Invisalign aligner on a patient',
        ],
        'invisalign_intro' => [
            'invisalign-intro.webp',
            'Orthodontic assistant checking a patient’s Invisalign aligner',
        ],
        'invisalign_how' => ['invisalign-how.webp', 'Model of teeth with a clear aligner'],
        'invisalign_straighten' => ['invisalign-straighten.webp', 'Smiling young woman with curly hair'],
        'invisalign_outro' => ['invisalign-outro.webp', 'Patient holding a clear Invisalign aligner'],
        // Inner Page - Treatments - Invisalign First (Figma 2:8873).
        'inner_banner_invisalign_first' => [
            'inner-banner-invisalign-first.webp',
            'Orthodontic assistant showing a smiling young patient her treatment on a screen',
        ],
        'invisalign_first_intro' => [
            'invisalign-first-intro.webp',
            'Smiling girl with safety glasses in the orthodontic chair',
        ],
        'invisalign_first_different' => [
            'invisalign-first-different.webp',
            'smile Orthodontics team treating young patients in the open-bay clinic',
        ],
        'invisalign_first_comfortable' => [
            'invisalign-first-comfortable.webp',
            'Gloved hands fitting a clear aligner on a patient’s teeth',
        ],
        'invisalign_first_outro' => [
            'invisalign-first-outro.webp',
            'Orthodontist and assistant smiling with a young patient',
        ],
        // Inner Page - Treatments - Invisalign Teen (Figma 2:8164). Intro photo = invisalign_intro.
        // Provider/clincheck = composited at 2x onto their Figma backing (Snow / grey).
        'inner_banner_invisalign_teen' => [
            'inner-banner-invisalign-teen.webp',
            'Smiling teenage girl sitting against a white background',
        ],
        'invisalign_teen_provider' => ['invisalign-teen-provider.webp', 'Invisalign Provider for kids and teens'],
        'invisalign_teen_clincheck' => [
            'invisalign-teen-clincheck.webp',
            'Invisalign ClinCheck treatment plan showing the aligners on upper and lower teeth',
        ],
        'invisalign_teen_outro' => ['invisalign-teen-outro.webp', 'Bright, modern orthodontic treatment chair'],
        // Inner Page - Treatments - Appliances (Figma 2:9577); card photos cropped to the Figma framing.
        'inner_banner_appliances' => [
            'inner-banner-appliances.webp',
            'Dental models with orthodontic braces on a table',
        ],
        'appliance_rapid_palatal_expander' => [
            'appliance-rapid-palatal-expander.webp',
            'Rapid palatal expander fitted to the upper teeth',
        ],
        'appliance_space_maintainer' => ['appliance-space-maintainer.webp', 'Space maintainer on the lower teeth'],
        'appliance_herbst' => ['appliance-herbst.webp', 'Herbst appliance on a patient’s teeth'],
        'appliance_mara' => ['appliance-mara.webp', 'MARA appliance on a patient’s teeth'],
        'appliance_retainer' => ['appliance-retainer.webp', 'Clear plastic retainer'],
        'appliance_carriere' => ['appliance-carriere.webp', 'Carriere Motion appliance on a patient’s teeth'],
        'appliance_tads' => ['appliance-tads.webp', 'Model of the lower gum with temporary anchorage devices'],
        'appliance_elastics' => ['appliance-elastics.webp', 'Dental model with braces and colorful elastics'],
        'appliance_forsus' => ['appliance-forsus.webp', 'Dental model with a Forsus appliance'],
        // Appliance pages (Figma: Rapid Palatal Expander 2:10382). Textures: smoke on the blue band
        // (40%), waves on the Snow bands (20%).
        'texture_smoke' => ['texture-smoke.webp', ''],
        'texture_waves' => ['texture-waves.webp', ''],
        'inner_banner_rpe' => [
            'inner-banner-rpe.webp',
            'Rapid palatal expander side by side: in a patient’s mouth and on a dental model',
        ],
        'rpe_model' => ['rpe-model.webp', 'Rapid palatal expander on a dental model of the upper arch'],
        'rpe_expect' => ['rpe-expect.webp', 'Rapid palatal expander fitted to a patient’s upper teeth'],
        'rpe_hygiene' => ['rpe-hygiene.webp', 'Smiling boy with braces brushing his teeth'],
        // Phase 1 Space Maintainer (Figma 2:11116). Banner = appliance_space_maintainer.
        // Care icons: white SVGs on the Blue 3 tiles of radicle/icon-with-three-card.
        'space_maintainer_model' => [
            'space-maintainer-model.webp',
            '3D illustration of a space maintainer on the lower teeth',
        ],
        'space_maintainer_outro' => [
            'space-maintainer-outro.webp',
            'Space maintainer on a dental model with a mirror and probe',
        ],
        'icon_sugar' => ['icon-sugar.svg', ''],
        'icon_case' => ['icon-case.svg', ''],
        'icon_no_pets' => ['icon-no-pets.svg', ''],
        'icon_tooth' => ['icon-tooth.svg', ''],
        'icon_retainer' => ['icon-retainer.svg', ''],
        'icon_money' => ['icon-money.svg', ''],
        // Herbst (Figma 2:12103) and MARA (2:12943) appliance pages. Herbst intro photo =
        // appliance_herbst; MARA "What To Expect" photo = appliance_mara.
        'inner_banner_herbst' => [
            'inner-banner-herbst.webp',
            'Herbst appliance on a dental model, shown from three sides',
        ],
        'herbst_expect' => ['herbst-expect.webp', 'Dental model with a Herbst appliance holding the lower jaw forward'],
        'herbst_outro' => ['herbst-outro.webp', 'Close-up of a Herbst appliance on a patient’s teeth'],
        'inner_banner_mara' => ['inner-banner-mara.webp', 'MARA appliance on a dental model, shown from three sides'],
        'mara_intro' => ['mara-intro.webp', 'Front view of a patient’s teeth with braces'],
        'mara_outro' => ['mara-outro.webp', '3D illustration of an orthodontic appliance on a dental model'],
        // Retainer (Figma 2:13783). Timeline = cut-out on Snow at 2x; final = photo on black (Figma).
        'inner_banner_retainer' => [
            'inner-banner-retainer.webp',
            'Clear retainers on dental models, shown from three angles',
        ],
        'retainer_intro' => ['retainer-intro.webp', 'Clear plastic retainer'],
        'retainer_timeline' => ['retainer-timeline.webp', 'Smiling girl in a blue T-shirt with her hands on her hips'],
        'retainer_final' => ['retainer-final.webp', 'Clear retainer for the upper teeth on a black background'],
        'retainer_outro' => ['retainer-outro.webp', 'Clear retainer in a blue retainer case'],
        'icon_garbage' => ['icon-garbage.svg', ''],
        'icon_backpack' => ['icon-backpack.svg', ''],
        'icon_toothbrush' => ['icon-toothbrush.svg', ''],
        'icon_mouthwash' => ['icon-mouthwash.svg', ''],
        // Carriere Motion (Figma 2:15644) and TADs (2:16511) appliance pages.
        'inner_banner_carriere' => [
            'inner-banner-carriere.webp',
            'Carriere Motion appliance on a dental model, before and with elastics',
        ],
        'carriere_intro' => ['carriere-intro.webp', 'Carriere Motion appliance on a patient’s upper teeth'],
        'carriere_treatment' => [
            'carriere-treatment.webp',
            'Carriere Motion appliance with an elastic on a patient’s teeth',
        ],
        'carriere_after' => ['carriere-after.webp', 'Close-up of a Carriere Motion appliance on the upper teeth'],
        'carriere_outro' => ['carriere-outro.webp', 'Patient with braces and colorful elastics during a check-up'],
        'inner_banner_tads' => ['inner-banner-tads.webp', 'Temporary anchorage devices in a dental model'],
        'tads_intro' => ['tads-intro.webp', 'Dental model showing temporary anchorage devices'],
        'tads_placement' => ['tads-placement.webp', 'Temporary anchorage devices placed in a patient’s upper jaw'],
        'tads_stay' => ['tads-stay.webp', 'Model of the lower gum with temporary anchorage devices'],
        'tads_outro' => ['tads-outro.webp', 'Smiling patient with braces'],
        // Elastics (Figma 2:17382) and Forsus (2:18520) appliance pages; Elastics tip icons.
        'inner_banner_elastics' => [
            'inner-banner-elastics.webp',
            'Dental model with braces and colorful orthodontic elastics',
        ],
        'elastics_intro' => ['elastics-intro.webp', 'Dental model with braces and pink and blue elastics'],
        'elastics_important' => [
            'elastics-important.webp',
            'Dental model with braces and elastics connecting the upper and lower teeth',
        ],
        'elastics_outro' => ['elastics-outro.webp', 'Smiling patient holding an orthodontic elastic'],
        'icon_elastics' => ['icon-elastics.svg', ''],
        'icon_24_hours' => ['icon-24-hours.svg', ''],
        'icon_no_double' => ['icon-no-double.svg', ''],
        'icon_elastics_teeth' => ['icon-elastics-teeth.svg', ''],
        'inner_banner_forsus' => [
            'inner-banner-forsus.webp',
            'Forsus appliance on a dental model, shown from three sides',
        ],
        'forsus_intro' => ['forsus-intro.webp', 'Forsus appliance spring on a patient’s braces'],
        'forsus_wear' => ['forsus-wear.webp', 'Close-up of a Forsus appliance with braces and pink ties'],
        'forsus_right' => ['forsus-right.webp', 'Dental model with a Forsus appliance'],
        'forsus_outro' => ['forsus-outro.webp', 'Smiling young woman with braces'],
        // Technology (Figma 2:19392). Textures: "tech" burst on blue bands (100%), hexagons on Snow
        // (pre-tiled at the Figma scale, 20%). Clincheck = diagram on its grey panel.
        'texture_tech' => ['texture-tech.webp', ''],
        'texture_hex' => ['texture-hex.webp', ''],
        'inner_banner_technology' => [
            'inner-banner-technology.webp',
            'Team member scanning a patient’s teeth with an intra-oral scanner wand',
        ],
        'technology_clincheck' => [
            'technology-clincheck.webp',
            'Invisalign ClinCheck treatment plan showing the aligners on upper and lower teeth',
        ],
        'technology_invisible' => [
            'technology-invisible.webp',
            'Orthodontic assistant examining a smiling patient’s teeth',
        ],
        'technology_itero' => ['technology-itero.webp', 'Team member working with a patient in the treatment room'],
        'technology_icat' => [
            'technology-icat.webp',
            'Team member positioning a young patient in the i-CAT 3D imaging scanner',
        ],
        'technology_intraoral' => [
            'technology-intraoral.webp',
            'Team member scanning a patient’s teeth with an intra-oral scanner wand',
        ],
        'technology_visual' => ['technology-visual.webp', 'Smiling woman in a navy cardigan'],
        'technology_outro' => ['technology-outro.webp', 'Dental instruments at a treatment chair'],
        // iTero Scanner (Figma 2:19601). Textures as Technology. Banner = the Figma crop
        // (photo at 100% width / 180% height, top −57.6%) pre-cut to 900×334 like the others.
        'inner_banner_itero' => [
            'inner-banner-itero.webp',
            'Team member scanning a young patient’s teeth with the iTero scanner wand',
        ],
        'itero_intro' => [
            'itero-intro.webp',
            'Team member scanning a patient’s teeth with the iTero intraoral scanner wand',
        ],
        'itero_outro' => ['itero-outro.webp', 'Bright treatment room with a navy orthodontic chair'],
        // 3D Printing Technology (Figma 2:19858). Banner = top 67% of the ClinCheck screen
        // (Figma h 149.38%, top 0), pre-cut to the banner ratio.
        'inner_banner_3d_printing' => [
            'inner-banner-3d-printing.webp',
            'ClinCheck treatment plan with simulated tooth movements and a tooth movements table',
        ],
        'printing_intro' => ['printing-intro.webp', 'Rows of clear 3D-printed dental models'],
        'printing_outro' => ['printing-outro.webp', 'Bright treatment room with a blue chair by the window'],
        // iCat 3D Imaging (Figma 2:20156). Banner = the technology_icat photo, centred crop.
        'inner_banner_icat' => [
            'inner-banner-icat.webp',
            'Team member positioning a young patient in the i-CAT 3D imaging scanner',
        ],
        'icat_intro' => ['icat-intro.webp', '3D cone beam scan of a skull, jaws and teeth'],
        'icat_outro' => ['icat-outro.webp', 'Dental instruments and a stethoscope beside a large tooth model'],
        // First Days with Braces (Figma 2:26428). Not in smileorthodontics.com (its page is still empty).
        // Photos pre-cut to the Figma framing: banner 2.7:1, the 616 × 440 slots 1.4:1. The intro is the
        // traditional_braces_intro photo, cut higher (Figma crop) so the face is in frame.
        'inner_banner_first_days' => [
            'inner-banner-first-days.webp',
            'Orthodontic team treating young patients in the smile Orthodontics office',
        ],
        'first_days_intro' => ['first-days-intro.webp', 'Smiling girl with braces'],
        'first_days_soreness' => ['first-days-soreness.webp', 'Smiling girl in safety glasses in the treatment chair'],
        'first_days_brackets' => ['first-days-brackets.webp', 'Orthodontic assistant working on a patient’s braces'],
        'first_days_foods' => ['first-days-foods.webp', 'Soda, popcorn, gummy candy and chocolate bars'],
        'first_days_hygiene' => [
            'first-days-hygiene.webp',
            'Young patients brushing their teeth at the sinks in the smile Orthodontics office',
        ],
        'first_days_outro' => ['first-days-outro.webp', 'Smiling woman showing her braces'],
        // Textures from the same frame. texture_hex_blue: the Figma dark hex, brightened so its lightest
        // cells are white; multiplied over Blue 1 it matches Figma's colour blend. texture_wave_lines: the
        // "Loose Brackets" Snow band at 10%.
        'texture_hex_blue' => ['texture-hex-blue.webp', ''],
        'texture_wave_lines' => ['texture-wave-lines.webp', ''],
        // New Patients - First Visit (Figma 2:21427). Not in smileorthodontics.com (its page is empty).
        // Banner = the Figma crop (photo at 180% height, top −29.45%) pre-cut to 900 × 333; "Discussing the
        // Plan" = the right part of the photo (Figma: 187.93% wide, left −75.35%), as in the card.
        'inner_banner_first_visit' => [
            'inner-banner-first-visit.webp',
            'Mother and son checking in at the smile Orthodontics front desk',
        ],
        'first_visit_intro' => ['first-visit-intro.webp', 'Smiling girl in the 3D imaging scanner'],
        'first_visit_expect' => [
            'first-visit-expect.webp',
            'Team member photographing a smiling girl’s teeth with a cheek retractor',
        ],
        'first_visit_plan' => [
            'first-visit-plan.webp',
            'Treatment coordinator reviewing a 3D scan on screen with a young patient and his mother',
        ],
        'first_visit_fun' => [
            'first-visit-fun.webp',
            'Orthodontist going over a treatment plan with a young patient and his mother',
        ],
        'first_visit_office' => [
            'first-visit-office.webp',
            'Open treatment area of the smile Orthodontics office beside a logo wall',
        ],
        'first_visit_outro' => [
            'first-visit-outro.webp',
            'Modern treatment chair and imaging screen in a bright treatment room',
        ],
        // Same frame: triangles multiplied over Blue 1 at full strength; dots on Snow at 5%.
        'texture_triangles' => ['texture-triangles.webp', ''],
        'texture_dots' => ['texture-dots.webp', ''],
        // New Patients - What To Expect As A New Patient (Figma 2:24499). Not in smileorthodontics.com.
        // Banner = centre crop at the banner ratio; intro = the Figma crop (209.97% tall, top −38.73%).
        // The blue band reuses texture_triangles.
        'inner_banner_what_to_expect' => [
            'inner-banner-what-to-expect.webp',
            'Team member handing paperwork to a patient and his mother at the front desk',
        ],
        'what_to_expect_intro' => ['what-to-expect-intro.webp', 'Smiling boy with glasses in the treatment chair'],
        'what_to_expect_outro' => [
            'what-to-expect-outro.webp',
            'Gloved hand holding a dental mirror over a tray of instruments',
        ],
        // "What To Expect" card icons (white, 72px; message and search placed as in Figma).
        'icon_heart' => ['icon-heart.svg', ''],
        'icon_handshake' => ['icon-handshake.svg', ''],
        'icon_party' => ['icon-party.svg', ''],
        'icon_info' => ['icon-info.svg', ''],
        'icon_message' => ['icon-message.svg', ''],
        'icon_search' => ['icon-search.svg', ''],
        'icon_box' => ['icon-box.svg', ''],
        'icon_team' => ['icon-team.svg', ''],
        // New Patients - Financial Information (Figma 2:25283). Not in smileorthodontics.com.
        // Banner and intro pre-cut to the Figma crops; the bands reuse texture_triangles and texture_dots.
        'inner_banner_financial' => [
            'inner-banner-financial.webp',
            'Treatment coordinator smiling at her desk while a patient fills in paperwork',
        ],
        'financial_intro' => ['financial-intro.webp', 'Smiling treatment coordinator at her desk'],
        'financial_insurance' => ['financial-insurance.webp', 'smile Orthodontics logo sign in the office'],
        'financial_outro' => [
            'financial-outro.webp',
            'Smiling patient in the treatment chair giving a thumbs up with her orthodontist',
        ],
        // radicle/cost-icon-grid card icons (white, 72px). icon_dollar = Figma dashicons money-alt
        // (icon_money is a different, older icon used by the appliance pages).
        'icon_dollar' => ['icon-dollar.svg', ''],
        'icon_arrow_down' => ['icon-arrow-down.svg', ''],
        'icon_calendar' => ['icon-calendar.svg', ''],
        // New Patients - FAQs (Figma 2:25650). Not in smileorthodontics.com. Banner = centre crop at the
        // banner ratio; the FAQ band reuses texture_dots (5%).
        'inner_banner_faqs' => [
            'inner-banner-faqs.webp',
            'Smiling boy in safety glasses in the treatment chair',
        ],
        'faqs_intro' => ['faqs-intro.webp', 'Smiling team member at the front desk computer'],
        // Client banner video (smile Ortho_Web Banner_FULL), 20s, re-encoded to 1600×900
        // H.264, no audio, ~2.8 MB (source: 1920×1080, 28 MB). Poster = frame at 1.5s.
        'hero_video' => ['hero-video.mp4', ''],
        'hero_poster' => ['hero-video-poster.webp', 'smile Orthodontics treatment room with patients and staff'],
        // New Patients - Appointments (Figma 2:21984). Not in smileorthodontics.com (its page is empty).
        // Banner = centre crop at the banner ratio; intro, policies, emergency and outro pre-cut to the
        // Figma crops (2×). The blue band reuses texture_triangles. Consultation = the whole portrait
        // photo behind the form, which crops it to the section's height.
        'inner_banner_appointments' => [
            'inner-banner-appointments.webp',
            'Smiling team member on the phone at the smile Orthodontics front desk',
        ],
        'appointments_intro' => [
            'appointments-intro.webp',
            'Team member scheduling at the front desk computer while a colleague looks on',
        ],
        'appointments_policies' => ['appointments-policies.webp', 'Two smiling team members at the front desk'],
        'appointments_emergency' => [
            'appointments-emergency.webp',
            'Mother and son checking in at the front desk',
        ],
        'appointments_consultation' => [
            'appointments-consultation.webp',
            'Treatment chair in a bright treatment room',
        ],
        'appointments_outro' => [
            'appointments-outro.webp',
            'Team member answering a call at the front desk',
        ],
        // New Patients - New Patient Forms (Figma 2:25878). Not in smileorthodontics.com (its page is empty).
        // Banner = the Figma crop (photo 180% tall, top −73.91%) pre-cut to 1600 × 593. texture_grunge =
        // the grey scan Figma multiplies over Blue 1 on the radicle/download-cards cards; icon_pdf = their
        // 55px file icon (2×).
        'inner_banner_new_patient_forms' => [
            'inner-banner-new-patient-forms.webp',
            'Team member helping a young patient fill in a form',
        ],
        'texture_grunge' => ['texture-grunge.webp', ''],
        'icon_pdf' => ['icon-pdf.webp', ''],
        // New Patients - Doctor Referral Form (Figma 2:26149). Not in smileorthodontics.com (its page is
        // empty). Banner = the Figma crop (centre band at the banner ratio) pre-cut to 1600 × 593.
        'inner_banner_doctor_referral' => [
            'inner-banner-doctor-referral.webp',
            'Dr. smile smiling while working on a laptop at his desk',
        ],
        // Contact Us (Figma 2:22389). Not in smileorthodontics.com (its page is empty). Banner = the
        // Figma crop pre-cut to 1600 × 593; intro pre-cut to the 616 × 550 frame (2×); outro = the whole
        // photo (the form block crops it). texture_contact_blue = Figma's band (photo texture under a
        // Blue 1 "Color" fill, with the fill's contrast/saturation filters) baked into one image, drawn
        // as is (common-content textureBlend "normal").
        'inner_banner_contact' => [
            'inner-banner-contact.webp',
            'smile Orthodontics team member welcoming a visitor at the front desk',
        ],
        'contact_intro' => ['contact-intro.webp', 'Smiling team member working at the front desk'],
        'texture_contact_blue' => ['texture-contact-blue.webp', ''],
        'contact_outro' => ['contact-outro.webp', 'Orthodontist showing a patient a model of teeth'],
        // Contact Us - Barrington Office (Figma 2:22752). Not in smileorthodontics.com. Banner = the Figma
        // crop pre-cut to 1600 × 593; office_barrington_1–7 = the gallery photos (800 × 533 originals, as in
        // Figma), also used for the video poster (7), the directions photo (3) and the form photo (2).
        // texture_crosshatch = the tiled Snow band texture (Figma TILE at 20%, kept at 2× of its 819px tile).
        'inner_banner_barrington' => ['inner-banner-barrington.webp', 'smile Orthodontics Barrington office'],
        'office_barrington_1' => ['office-barrington-1.webp', 'Barrington office X-ray room with a patient chair and workstation'],
        'office_barrington_2' => ['office-barrington-2.webp', 'Barrington office reception desk and waiting area'],
        'office_barrington_3' => ['office-barrington-3.webp', 'Barrington office waiting room'],
        'office_barrington_4' => ['office-barrington-4.webp', 'Barrington office tooth-brushing station with sinks'],
        'office_barrington_5' => ['office-barrington-5.webp', 'Barrington office consultation desk'],
        'office_barrington_6' => ['office-barrington-6.webp', 'Barrington office treatment area with several chairs'],
        'office_barrington_7' => ['office-barrington-7.webp', 'Barrington office treatment area with chairs and monitors'],
        'texture_crosshatch' => ['texture-crosshatch.webp', ''],
        // Contact Us - Portsmouth Office (Figma 2:23539): banner = the Figma crop pre-cut to 1600 × 593;
        // gallery = the 800 × 533 originals (as in Figma); video poster 5, directions photo 2, form photo 3.
        'inner_banner_portsmouth' => ['inner-banner-portsmouth.webp', 'smile Orthodontics sign outside the Portsmouth office'],
        'office_portsmouth_1' => ['office-portsmouth-1.webp', 'Outside the Portsmouth office in the King’s Grant Plaza'],
        'office_portsmouth_2' => ['office-portsmouth-2.webp', 'Portsmouth office reception desk seen through a glass door'],
        'office_portsmouth_3' => ['office-portsmouth-3.webp', 'Portsmouth office waiting room'],
        'office_portsmouth_4' => ['office-portsmouth-4.webp', 'Portsmouth office X-ray room'],
        'office_portsmouth_5' => ['office-portsmouth-5.webp', 'Portsmouth office treatment area'],
        'office_portsmouth_6' => ['office-portsmouth-6.webp', 'Portsmouth office sterilization area'],
        'office_portsmouth_7' => ['office-portsmouth-7.webp', 'Portsmouth office consultation room'],
        // Contact Us - Swansea Office (Figma 2:24030): the new office's photos (portrait, 1800 × 2400; 7 is
        // 800 × 533); banner = the Figma crop of photo 4. Video poster 4, directions photo 3, form photo 6.
        'inner_banner_swansea' => ['inner-banner-swansea.webp', 'Treatment chairs at the Swansea office'],
        'office_swansea_1' => ['office-swansea-1.webp', 'Swansea office treatment area with patient chairs'],
        'office_swansea_2' => ['office-swansea-2.webp', 'Swansea office treatment chairs and monitors'],
        'office_swansea_3' => ['office-swansea-3.webp', 'Row of treatment chairs at the Swansea office'],
        'office_swansea_4' => ['office-swansea-4.webp', 'Open treatment area at the Swansea office'],
        'office_swansea_5' => ['office-swansea-5.webp', 'Swansea office sterilization area'],
        'office_swansea_6' => ['office-swansea-6.webp', 'Swansea office X-ray room with a patient chair'],
        'office_swansea_7' => ['office-swansea-7.webp', 'Swansea office waiting area'],
        // Current Patients - Oral Hygiene (Figma 2:29039). Not in smileorthodontics.com (its page is empty).
        // Banner = the Figma crop pre-cut to 1600 × 593; photos at 1600px on the long side (Figma crops are
        // centred, so the blocks' object-cover matches). Bands reuse texture_hex_blue / texture_wave_lines.
        'inner_banner_oral_hygiene' => ['inner-banner-oral-hygiene.webp', 'Orthodontic assistant caring for a young patient in the treatment chair'],
        'oral_hygiene_intro' => ['oral-hygiene-intro.webp', 'Orthodontic assistant checking a patient’s braces'],
        'oral_hygiene_basic' => ['oral-hygiene-basic.webp', 'Children brushing their teeth at the office brushing station'],
        'oral_hygiene_brush' => ['oral-hygiene-brush.webp', 'New toothbrushes in their wrappers'],
        'oral_hygiene_contact' => ['oral-hygiene-contact.webp', 'Smiling patient checking her teeth in a mirror'],
        'oral_hygiene_tools' => ['oral-hygiene-tools.webp', 'Water flosser cleaning between teeth'],
        'oral_hygiene_toothbrushing' => ['oral-hygiene-toothbrushing.webp', 'Woman brushing her teeth in front of a mirror'],
        'oral_hygiene_flosser' => ['oral-hygiene-flosser.webp', 'Woman using a water flosser'],
        'oral_hygiene_interdental' => ['oral-hygiene-interdental.webp', 'Interdental brush cleaning between braces'],
        'oral_hygiene_fluoride' => ['oral-hygiene-fluoride.webp', 'Fluoride being applied to a patient’s teeth'],
        'oral_hygiene_mouthwash' => ['oral-hygiene-mouthwash.webp', 'Woman rinsing with mouthwash'],
        'oral_hygiene_outro' => ['oral-hygiene-outro.webp', 'Orthodontist examining a smiling young patient'],
        // Current Patients - Before & After (Figma 2:30507). Not in smileorthodontics.com (its page is
        // empty). Banner = the Figma crop pre-cut to 1600 × 593; the 5 distinct cases in Figma's 8 bands
        // (the photos are the small originals, 500–900px wide, as in Figma).
        // Current Patients - Ortho Emergency (Figma 2:30959). Not in smileorthodontics.com (its page is empty).
        'inner_banner_ortho_emergency' => ['inner-banner-ortho-emergency.webp', 'Orthodontic assistant caring for a patient in the treatment chair'],
        'ortho_emergency_intro' => ['ortho-emergency-intro.webp', 'Front desk team member answering the phone'],
        'ortho_emergency_non_urgent' => ['ortho-emergency-non-urgent.webp', 'Two smiling girls in the waiting room'],
        'ortho_emergency_outro' => ['ortho-emergency-outro.webp', 'Tooth model and instruments in a treatment room'],
        // Current Patients - Patient Care Videos (Figma 2:29745). Not in smileorthodontics.com (its page is
        // empty). Banner = the Figma crop pre-cut to 1600 × 593. patient_video_* = the videos' YouTube
        // thumbnails (480 × 360, the largest YouTube has for these old videos; same images as Figma),
        // used as posters by radicle/tab-with-video-slider. The blue band reuses texture_hex_blue.
        'inner_banner_patient_care_videos' => ['inner-banner-patient-care-videos.webp', 'Team member photographing a smiling girl’s teeth with cheek retractors'],
        'patient_care_videos_intro' => ['patient-care-videos-intro.webp', 'Orthodontic assistant with a young patient wearing safety glasses'],
        'patient_care_videos_outro' => ['patient-care-videos-outro.webp', 'Orthodontist checking a patient’s braces with a dental mirror'],
        'patient_video_lip_bumper' => ['patient-video-lip-bumper.webp', 'Lip bumper on a model of the lower teeth'],
        'patient_video_poking_ligature' => ['patient-video-poking-ligature.webp', 'Braces with a loose ligature wire on a teeth model'],
        'patient_video_loose_brace' => ['patient-video-loose-brace.webp', 'Loose brace on a teeth model'],
        'patient_video_long_wire' => ['patient-video-long-wire.webp', 'Archwire extending past the last brace on a teeth model'],
        'patient_video_palate_expander' => ['patient-video-palate-expander.webp', 'Palate expander being adjusted with its key'],
        // Common Orthodontic Problems (Figma 2:27581). Not in smileorthodontics.com. Banner and intro =
        // the Figma crops pre-cut (the intro's crop is off-centre); problem_* = the old site's 200 × 150
        // photos (the only size it has; Figma uses the same). Blue bands reuse texture_circles_gray, the
        // Snow band texture_hex_lines (tiled at 819, 10%).
        'inner_banner_common_problems' => ['inner-banner-common-problems.webp', 'Dr. smile and an assistant treating a patient'],
        'common_problems_intro' => ['common-problems-intro.webp', 'Orthodontic assistant treating a patient in the chair'],
        'common_problems_types' => ['common-problems-types.webp', 'Orthodontist checking a teeth model with a dental mirror'],
        'common_problems_outro' => ['common-problems-outro.webp', 'Tooth model and dental instruments on a treatment tray'],
        'problem_crossbite' => ['problem-crossbite.webp', 'Teeth with a crossbite'],
        'problem_crowding' => ['problem-crowding.webp', 'Crowded front teeth'],
        'problem_midlines' => ['problem-midlines.webp', 'Upper and lower midlines out of line, marked with arrows'],
        'problem_openbite' => ['problem-openbite.webp', 'Teeth with an open bite'],
        'problem_overbite' => ['problem-overbite.webp', 'Teeth with an overbite'],
        'problem_protrusion' => ['problem-protrusion.webp', 'Upper front teeth sticking out'],
        'problem_spacing' => ['problem-spacing.webp', 'Gaps between the teeth'],
        'problem_underbite' => ['problem-underbite.webp', 'Teeth with an underbite'],
        // What Is Board Certified (Figma 2:26616). Not in smileorthodontics.com. texture_circles_gray = the
        // blue band's circles texture, grey as Figma's saturation −1 (multiplied over Blue 1 at 100%);
        // texture_hex_lines = one tile of the light band's pattern (repeated at 819px, 10%).
        'inner_banner_board_certified' => ['inner-banner-board-certified.webp', 'American Board of Orthodontics certified seal'],
        'board_certified_intro' => ['board-certified-intro.webp', 'Dr. smile treating a young patient'],
        'board_certified_education' => ['board-certified-education.webp', 'Dr. smile working at his laptop'],
        'board_certified_abo' => ['board-certified-abo.webp', 'Officially ABO Board Certified: American Board of Orthodontics seal'],
        'board_certified_outro' => ['board-certified-outro.webp', 'Dental instruments in a treatment room'],
        'texture_circles_gray' => ['texture-circles-gray.webp', ''],
        'texture_hex_lines' => ['texture-hex-lines.webp', ''],
        'inner_banner_before_after' => ['inner-banner-before-after.webp', 'Smile shown half before and half after treatment'],
        'before_after_case_1_before' => ['before-after-case-1-before.webp', 'Teeth before orthodontic treatment, case 1'],
        'before_after_case_1_after' => ['before-after-case-1-after.webp', 'Teeth after orthodontic treatment, case 1'],
        'before_after_case_2_before' => ['before-after-case-2-before.webp', 'Teeth before orthodontic treatment, case 2'],
        'before_after_case_2_after' => ['before-after-case-2-after.webp', 'Teeth after orthodontic treatment, case 2'],
        'before_after_case_3_before' => ['before-after-case-3-before.webp', 'Teeth before orthodontic treatment, case 3'],
        'before_after_case_3_after' => ['before-after-case-3-after.webp', 'Teeth after orthodontic treatment, case 3'],
        'before_after_case_4_before' => ['before-after-case-4-before.webp', 'Teeth before orthodontic treatment, case 4'],
        'before_after_case_4_after' => ['before-after-case-4-after.webp', 'Teeth after orthodontic treatment, case 4'],
        'before_after_case_5_before' => ['before-after-case-5-before.webp', 'Teeth before orthodontic treatment, case 5'],
        'before_after_case_5_after' => ['before-after-case-5-after.webp', 'Teeth after orthodontic treatment, case 5'],
        // Comprehensive Orthodontics Treatment (Figma 2:26944). Not in smileorthodontics.com.
        // comprehensive_adults / _how_long are cut-outs flattened onto Figma's backdrop (white / Snow).
        'inner_banner_comprehensive' => ['inner-banner-comprehensive.webp', 'Orthodontic assistant treating a patient'],
        'comprehensive_intro' => ['comprehensive-intro.webp', 'Team member chatting with a young patient in the treatment chair'],
        'comprehensive_what' => ['comprehensive-what.webp', 'Dr. smile and an assistant treating a patient'],
        'comprehensive_how' => ['comprehensive-how.webp', 'Patient in the treatment chair during an appointment'],
        'comprehensive_metal' => ['comprehensive-metal.webp', 'Smiling girl wearing metal braces'],
        'comprehensive_ceramic' => ['comprehensive-ceramic.webp', 'Smiling teenager wearing ceramic braces'],
        'comprehensive_invisalign' => ['comprehensive-invisalign.webp', 'Patient checking his smile in a hand mirror'],
        'comprehensive_invisalign_teen' => ['comprehensive-invisalign-teen.webp', 'Team member showing a patient her aligners in a mirror'],
        'comprehensive_teens' => ['comprehensive-teens.webp', 'Two smiling boys wearing braces'],
        'comprehensive_adults' => ['comprehensive-adults.webp', 'Smiling adult patient'],
        'comprehensive_compare' => ['comprehensive-compare.webp', 'Two young brothers standing side by side'],
        'comprehensive_how_long' => ['comprehensive-how-long.webp', 'Smiling girl wearing braces'],
        'comprehensive_why' => ['comprehensive-why.webp', 'Two smile Orthodontics team members talking'],
        'comprehensive_schedule' => ['comprehensive-schedule.webp', 'Front desk team member on the phone'],
        'comprehensive_outro' => ['comprehensive-outro.webp', 'Young girl smiling during a dental check'],
        // Airway-friendly Orthodontics (Figma 2:26763). Not in smileorthodontics.com. Banner = Figma's
        // 1512 × 560 crop, pre-cut; the scans are Figma's originals (the only size it has). The blue band
        // reuses texture_circles_gray, the Snow band texture_hex_lines (tiled at 819, 10%), as Board Certified.
        'inner_banner_airway' => ['inner-banner-airway.webp', 'Girl with a cheek retractor smiling while an assistant photographs her teeth'],
        'airway_intro' => ['airway-intro.webp', '3D CT scan of a patient’s skull with the airway highlighted in colour'],
        'airway_meaning' => ['airway-meaning.webp', 'Side-view CT scan of a patient’s face showing the airway volume'],
        'airway_appliances' => ['airway-appliances.webp', 'CT scan of the upper jaw seen from above, showing the dental arch'],
        'airway_outro' => ['airway-outro.webp', 'Smiling young girl during a dental check-up'],
        // Treatment for All Ages (Figma 2:20451). Not in smileorthodontics.com. Banner, cards and outro are
        // Figma's crops, pre-cut (cards 1.26 : 1, the Adult cut-out flattened onto Figma's white).
        // texture_streaks_blue = the card band's texture with Figma's Blue 1 "Color" blend baked in (drawn
        // as is); texture_circles_light = the zig-zag band's texture (multiplied over Snow at 70%).
        'inner_banner_all_ages' => ['inner-banner-all-ages.webp', 'Smiling father carrying his daughter on his back outdoors'],
        'all_ages_two_phase' => ['all-ages-two-phase.webp', 'Two smiling brothers standing side by side'],
        'all_ages_early' => ['all-ages-early.webp', 'Young girl in safety glasses sitting in the treatment chair'],
        'all_ages_teen' => ['all-ages-teen.webp', 'Smiling teenage girl wearing braces'],
        'all_ages_adult' => ['all-ages-adult.webp', 'Smiling adult woman'],
        'all_ages_surgical' => ['all-ages-surgical.webp', '3D CT scan of a patient’s skull, jaws and teeth'],
        'all_ages_children' => ['all-ages-children.webp', 'Young girl in safety glasses waving from the treatment chair'],
        'all_ages_teens' => ['all-ages-teens.webp', 'Teenage boy checking his teeth in a hand mirror while an assistant looks on'],
        'all_ages_adults' => ['all-ages-adults.webp', 'Adult patient checking his smile in a hand mirror'],
        'all_ages_outro' => ['all-ages-outro.webp', 'Mother and young daughter laughing together'],
        'texture_streaks_blue' => ['texture-streaks-blue.webp', ''],
        'texture_circles_light' => ['texture-circles-light.webp', ''],
        // Two Phase Treatment (Figma 2:31252). Not in smileorthodontics.com. Banner = Figma's crop, pre-cut;
        // the bands reuse texture_streaks_blue and texture_circles_light.
        'inner_banner_two_phase' => ['inner-banner-two-phase.webp', 'Young patients brushing their teeth at the office sinks'],
        'two_phase_intro' => ['two-phase-intro.webp', 'Smiling girl in the treatment chair holding colourful elastic bands'],
        'two_phase_phase_1' => ['two-phase-phase-1.webp', 'Freckled boy smiling with braces'],
        'two_phase_rest' => ['two-phase-rest.webp', 'Smiling boy wearing sunglasses'],
        'two_phase_phase_2' => ['two-phase-phase-2.webp', 'Smiling teenage girl with braces leaning on a wooden wall'],
        'two_phase_visit' => ['two-phase-visit.webp', 'Dr. smile reviewing scans on screen with a young patient and his mother'],
        'two_phase_outro' => ['two-phase-outro.webp', 'Dentist pointing to a model of the teeth with a dental mirror'],
        // Early Treatment For Children (Figma 2:31498). Not in smileorthodontics.com. Banner = Figma's crop,
        // pre-cut; the intro photo is all_ages_children (same file); the bands reuse texture_streaks_blue
        // and texture_circles_light.
        'inner_banner_early_treatment' => ['inner-banner-early-treatment.webp', 'Smiling girl pointing at a lit display of retainers'],
        'early_treatment_why' => ['early-treatment-why.webp', 'Dr. smile reviewing scans on screen with a young patient and his mother'],
        'early_treatment_look_for' => ['early-treatment-look-for.webp', 'Girl with a cheek retractor smiling while an assistant photographs her teeth'],
        'early_treatment_expect' => ['early-treatment-expect.webp', 'Assistant chatting with a young boy in the treatment chair'],
        'early_treatment_outro' => ['early-treatment-outro.webp', 'Treatment room with a dental chair and instruments'],
        // Teen Orthodontics (Figma 2:31658). Not in smileorthodontics.com. Banner and the portrait intro photo
        // are Figma's crops, pre-cut; the bands reuse texture_streaks_blue and texture_circles_light.
        'inner_banner_teen' => ['inner-banner-teen.webp', 'Two smiling boys wearing braces'],
        'teen_intro' => ['teen-intro.webp', 'Smiling teenage girl in a grey hoodie'],
        'teen_options' => ['teen-options.webp', 'Models of teeth with braces on a table'],
        'teen_first_visit' => ['teen-first-visit.webp', 'Team member showing a boy and his mother a 3D scan on screen'],
        'teen_outro' => ['teen-outro.webp', 'Dental instruments standing in a glass'],
        // Adult Orthodontics (Figma 2:31805). Not in smileorthodontics.com. Banner = all_ages_adults' photo in
        // Figma's crop; adult_intro / _never_too_late / _why are cut-outs flattened onto Figma's Snow
        // backdrop, in Figma's crops. The icons are Figma's white 72px SVGs (icon cards).
        'inner_banner_adult' => ['inner-banner-adult.webp', 'Adult patient checking his smile in a hand mirror'],
        'adult_intro' => ['adult-intro.webp', 'Smiling adult woman'],
        'adult_never_too_late' => ['adult-never-too-late.webp', 'Smiling woman with her arms crossed'],
        'adult_why' => ['adult-why.webp', 'Smiling man in a navy polo shirt'],
        'adult_differs' => ['adult-differs.webp', 'Father and daughter hugging and smiling'],
        'adult_outro' => ['adult-outro.webp', 'Smiling man in the dental chair during a check-up'],
        'icon_height_growth' => ['icon-height-growth.svg', ''],
        'icon_gums' => ['icon-gums.svg', ''],
        'icon_tooth_xray' => ['icon-tooth-xray.svg', ''],
        // Surgical Orthodontic Treatment (Figma 2:32400). Not in smileorthodontics.com. Banner = Figma's crop,
        // pre-cut; surgical_right_for_you = the wide scan letterboxed on black as Figma shows it (616 × 440).
        'inner_banner_surgical' => ['inner-banner-surgical.webp', 'CT scan slices of the jaws on screen'],
        'surgical_intro' => ['surgical-intro.webp', '3D CT scan of a patient’s skull, jaws and teeth'],
        'surgical_team' => ['surgical-team.webp', '3D CT scan of the face and jaws from the front'],
        'surgical_right_for_you' => ['surgical-right-for-you.webp', 'CT scan views of a patient’s skull and jaws'],
        'surgical_outro' => ['surgical-outro.webp', 'Assistant talking with a smiling teenage patient in the treatment chair'],
        // Privacy Policy (Figma 2:33184): banner = Figma's centred crop, pre-cut.
        'inner_banner_privacy' => ['inner-banner-privacy.webp', 'Team member working at a computer in the office'],
        // Accessibility Statement (Figma 2:33552): banner = Figma's centred crop, pre-cut.
        'inner_banner_accessibility' => ['inner-banner-accessibility.webp', 'smile Orthodontics waiting room with blue walls and colourful chairs'],
        // Blog listings (Figma 2:28434). Not in smileorthodontics.com. Figma's crop of its 4096px photo,
        // pre-cut; seedBranding() puts it in Branding → Blog → Blog page banner.
        'inner_banner_blog' => ['inner-banner-blog.webp', 'Smiling man working on a laptop at the office front desk'],
        // Search results (Figma 2:33633), same: Figma's crop, pre-cut; Branding → search_banner_id.
        'inner_banner_search' => ['inner-banner-search.webp', 'Dental assistant smiling at a laptop in a treatment room'],
        // Default post photo (client 2026-12-01): the old site's blog banner (1440 × 330, the largest it
        // has), WebP q95; Branding → blog_card_image_id (blog cards and the top of posts without a featured image).
        'blog_default' => ['blog-default.webp', 'Smiling girl on a beach path between wooden fences'],
        // 404 page (Figma 2:33908): the full photo (CSS crops it to 550 × 400); Branding → error_image_id.
        'error_404' => ['error-404.webp', 'Empty orthodontic treatment room with a blue dental chair'],
    ];

    /** @param Closure(string): void $log */
    public function __construct(
        private Closure $log,
    ) {}

    public function run(): void
    {
        $this->enableSvgUploads();
        $this->seedBranding($this->seedMedia());
    }

    /** SVG logos need roots/allow-svg (it validates SVGs and rejects ones with scripts). */
    private function enableSvgUploads(): void
    {
        if (! is_plugin_active('allow-svg/allow-svg.php')) {
            activate_plugin('allow-svg/allow-svg.php');
            ($this->log)('Activated plugin: Allow SVG');
        }

        // The plugin hooks in on its own next request; allow our trusted repo SVGs in this one.
        add_filter('upload_mimes', fn ($mimes) => $mimes + ['svg' => 'image/svg+xml']);
        add_filter(
            'wp_check_filetype_and_ext',
            fn ($data, $file, $filename) => (
                str_ends_with(strtolower($filename), '.svg')
                    ? ['ext' => 'svg', 'type' => 'image/svg+xml', 'proper_filename' => false]
                    : $data
            ),
            10,
            3,
        );
    }

    /** @return array<string, int> */
    private function seedMedia(): array
    {
        $ids = (array) get_option(Hero::SEED_OPTION, []);

        foreach (self::MEDIA as $key => [$file, $alt]) {
            if (! empty($ids[$key]) && get_post($ids[$key])) {
                continue;
            }

            $id = $this->import($file, $alt);
            if ($id) {
                $ids[$key] = $id;
            }
        }

        update_option(Hero::SEED_OPTION, $ids, false);

        return $ids;
    }

    private function import(string $file, string $alt): int
    {
        $tmp = wp_tempnam($file);
        copy(resource_path("images/defaults/{$file}"), $tmp);

        // Keep the files at their own size: WordPress would otherwise swap anything over 2560px for a
        // "-scaled" copy, and the 4096px dots texture (drawn ~3x the screen width) would turn blurry.
        add_filter('big_image_size_threshold', '__return_false');
        $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $alt);
        remove_filter('big_image_size_threshold', '__return_false');
        if (is_wp_error($id)) {
            if (file_exists($tmp)) {
                unlink($tmp);
            }
            ($this->log)("Media {$file} failed: ".$id->get_error_message());

            return 0;
        }

        if ($alt !== '') {
            update_post_meta($id, '_wp_attachment_image_alt', $alt);
        }
        ($this->log)("Imported media: {$file}");

        return (int) $id;
    }

    /** Fill empty image fields in Branding; never replace what the client set. */
    private function seedBranding(array $media): void
    {
        $data = array_merge(Branding::defaults(), (array) get_option(Branding::OPTION, []));

        $data['logo_id'] = $data['logo_id'] ?: $media['logo'] ?? 0;
        $data['blog_banner_id'] = $data['blog_banner_id'] ?: $media['inner_banner_blog'] ?? 0;
        $data['search_banner_id'] = $data['search_banner_id'] ?: $media['inner_banner_search'] ?? 0;
        $data['blog_card_image_id'] = $data['blog_card_image_id'] ?: $media['blog_default'] ?? 0;
        $data['error_image_id'] = $data['error_image_id'] ?: $media['error_404'] ?? 0;

        if (empty($data['trust_logos'])) {
            // mobile_h: Figma mobile frame sizes each logo separately.
            $mobileH = ['trust_aao' => 34, 'trust_ada' => 32, 'trust_invisalign' => 40, 'trust_abo' => 32];
            $data['trust_logos'] = array_map(fn ($key) => [
                'id' => $media[$key] ?? 0,
                'url' => '',
                'mobile_h' => $mobileH[$key],
            ], [
                'trust_aao',
                'trust_ada',
                'trust_invisalign',
                'trust_abo',
            ]);
        }

        if (empty($data['instagram_images'])) {
            $data['instagram_images'] = array_values(array_filter(array_map(
                fn ($i) => $media["instagram_{$i}"] ?? 0,
                range(1, 5),
            )));
        }

        // Stored directly: the admin sanitize callback expects form input, not this array.
        remove_all_filters('sanitize_option_'.Branding::OPTION);
        update_option(Branding::OPTION, $data);
        Branding::flush();
        ($this->log)('Branding settings ready.');
    }
}
