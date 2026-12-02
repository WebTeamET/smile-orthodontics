<?php

namespace App\Providers;

use App\Blocks\BeforeAfterWrap;
use App\Blocks\BgBlueFaqSection;
use App\Blocks\BlueLeftImgWithContent;
use App\Blocks\CommonContent;
use App\Blocks\ContentListsImage;
use App\Blocks\ContentWithIconList;
use App\Blocks\ContentWithImageCards;
use App\Blocks\ContentWithTwoCards;
use App\Blocks\Core\Button;
use App\Blocks\Core\ImageZoom;
use App\Blocks\CostIconGrid;
use App\Blocks\DownloadCards;
use App\Blocks\FaqAccordions;
use App\Blocks\FaqItem;
use App\Blocks\FourColumnPhotoCards;
use App\Blocks\FourIconCardGrid;
use App\Blocks\FullBgImgContent;
use App\Blocks\FullWidthImage;
use App\Blocks\Hero;
use App\Blocks\IconWithThreeCard;
use App\Blocks\ImageContentCards;
use App\Blocks\ImageContentZigzag;
use App\Blocks\ImageGallery;
use App\Blocks\ImageLeftContentCard;
use App\Blocks\ImageTitleCards;
use App\Blocks\ImgLeftContentButtons;
use App\Blocks\InnerBanner;
use App\Blocks\LocationMap;
use App\Blocks\RetainerInstruction;
use App\Blocks\StepsProcess;
use App\Blocks\TabWithVideoSlider;
use App\Blocks\TeamGrid;
use App\Blocks\Testimonials;
use App\Blocks\TextContent;
use App\Blocks\VideoTour;
use Illuminate\Support\ServiceProvider;

class BlocksServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        /**
         * Render `core/button` block with Blade template
         */
        add_filter('render_block_core/button', [new Button, 'render'], 10, 2);

        /**
         * Image block "Expand on click": the theme's image popup instead of WordPress's lightbox.
         */
        $imageZoom = new ImageZoom;
        add_filter('render_block_data', [$imageZoom, 'prepare']);
        add_filter('render_block_core/image', [$imageZoom, 'render'], 10, 2);

        /**
         * Register dynamic `radicle/*` blocks.
         * `wp acorn make:block <name>` inserts new registrations here.
         */
        add_action('init', function () {
            //
            register_block_type('radicle/hero', [
                'api_version' => 3,
                'title' => __('Hero', 'radicle'),
                'category' => 'design',
                'attributes' => Hero::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new Hero, 'render'],
            ]);

            register_block_type('radicle/content-with-image-cards', [
                'api_version' => 3,
                'title' => __('Content With Image Cards', 'radicle'),
                'category' => 'design',
                'attributes' => ContentWithImageCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ContentWithImageCards, 'render'],
            ]);

            register_block_type('radicle/blue-left-img-with-content', [
                'api_version' => 3,
                'title' => __('Blue: Image Left + Content', 'radicle'),
                'category' => 'design',
                'attributes' => BlueLeftImgWithContent::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new BlueLeftImgWithContent, 'render'],
            ]);

            register_block_type('radicle/image-title-cards', [
                'api_version' => 3,
                'title' => __('Image Title Cards', 'radicle'),
                'category' => 'design',
                'attributes' => ImageTitleCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImageTitleCards, 'render'],
            ]);

            register_block_type('radicle/content-with-icon-list', [
                'api_version' => 3,
                'title' => __('Content With Icon List', 'radicle'),
                'category' => 'design',
                'attributes' => ContentWithIconList::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ContentWithIconList, 'render'],
            ]);

            register_block_type('radicle/image-left-content-card', [
                'api_version' => 3,
                'title' => __('Image Left Content Card', 'radicle'),
                'category' => 'design',
                'attributes' => ImageLeftContentCard::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImageLeftContentCard, 'render'],
            ]);

            register_block_type('radicle/before-after-wrap', [
                'api_version' => 3,
                'title' => __('Before After Wrap', 'radicle'),
                'category' => 'design',
                'attributes' => BeforeAfterWrap::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new BeforeAfterWrap, 'render'],
            ]);

            register_block_type('radicle/full-bg-img-content', [
                'api_version' => 3,
                'title' => __('Full Bg Img Content', 'radicle'),
                'category' => 'design',
                'attributes' => FullBgImgContent::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new FullBgImgContent, 'render'],
            ]);

            register_block_type('radicle/inner-banner', [
                'api_version' => 3,
                'title' => __('Inner Banner', 'radicle'),
                'category' => 'design',
                'attributes' => InnerBanner::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => false],
                'render_callback' => [new InnerBanner, 'render'],
            ]);

            register_block_type('radicle/img-left-content-buttons', [
                'api_version' => 3,
                'title' => __('Img Left Content Buttons', 'radicle'),
                'category' => 'design',
                'attributes' => ImgLeftContentButtons::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImgLeftContentButtons, 'render'],
            ]);

            register_block_type('radicle/bg-blue-faq-section', [
                'api_version' => 3,
                'title' => __('Bg Blue FAQ Section', 'radicle'),
                'category' => 'design',
                'attributes' => BgBlueFaqSection::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new BgBlueFaqSection, 'render'],
            ]);

            register_block_type('radicle/common-content', [
                'api_version' => 3,
                'title' => __('Common Content', 'radicle'),
                'category' => 'design',
                'attributes' => CommonContent::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new CommonContent, 'render'],
            ]);

            register_block_type('radicle/image-content-cards', [
                'api_version' => 3,
                'title' => __('Image Content Cards', 'radicle'),
                'category' => 'design',
                'attributes' => ImageContentCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImageContentCards, 'render'],
            ]);

            register_block_type('radicle/image-content-zigzag', [
                'api_version' => 3,
                'title' => __('Image Content Zigzag', 'radicle'),
                'category' => 'design',
                'attributes' => ImageContentZigzag::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImageContentZigzag, 'render'],
            ]);

            register_block_type('radicle/team-grid', [
                'api_version' => 3,
                'title' => __('Team Grid', 'radicle'),
                'category' => 'design',
                'attributes' => TeamGrid::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new TeamGrid, 'render'],
            ]);

            register_block_type('radicle/faq-accordions', [
                'api_version' => 3,
                'title' => __('FAQ Accordions', 'radicle'),
                'category' => 'design',
                'attributes' => FaqAccordions::attributes(),
                'provides_context' => ['radicle/faqCheckIcon' => 'checkIcon'],
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new FaqAccordions, 'render'],
            ]);

            // Child of radicle/faq-accordions only; its answer is inner blocks.
            register_block_type('radicle/faq-item', [
                'api_version' => 3,
                'title' => __('FAQ Question', 'radicle'),
                'category' => 'design',
                'parent' => ['radicle/faq-accordions'],
                'attributes' => FaqItem::attributes(),
                'uses_context' => ['radicle/faqCheckIcon'],
                'supports' => ['html' => false, 'align' => false, 'className' => false, 'reusable' => false],
                'render_callback' => [new FaqItem, 'render'],
            ]);

            // Not in smileorthodontics.com: cost cards + note (Financial Information 2:25343).
            register_block_type('radicle/cost-icon-grid', [
                'api_version' => 3,
                'title' => __('Cost Icon Grid', 'radicle'),
                'category' => 'design',
                'attributes' => CostIconGrid::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new CostIconGrid, 'render'],
            ]);

            // Not in smileorthodontics.com: directions / numbered lists beside a tall photo (Barrington Office 2:23138).
            register_block_type('radicle/content-lists-image', [
                'api_version' => 3,
                'title' => __('Content Lists Image', 'radicle'),
                'category' => 'design',
                'attributes' => ContentListsImage::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ContentListsImage, 'render'],
            ]);

            // Not in smileorthodontics.com: office photo slider with thumbnails (Barrington Office 2:23012).
            register_block_type('radicle/image-gallery', [
                'api_version' => 3,
                'title' => __('Image Gallery', 'radicle'),
                'category' => 'design',
                'attributes' => ImageGallery::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ImageGallery, 'render'],
            ]);

            // Not in smileorthodontics.com: live Google map with the office card (Barrington Office 2:22784).
            register_block_type('radicle/location-map', [
                'api_version' => 3,
                'title' => __('Location Map', 'radicle'),
                'category' => 'design',
                'attributes' => LocationMap::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new LocationMap, 'render'],
            ]);

            // Not in smileorthodontics.com: quote cards on textured blue (Barrington Office 2:23047).
            register_block_type('radicle/testimonials', [
                'api_version' => 3,
                'title' => __('Testimonials', 'radicle'),
                'category' => 'design',
                'attributes' => Testimonials::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new Testimonials, 'render'],
            ]);

            // Not in smileorthodontics.com: office video with play / pause (Barrington Office 2:23116).
            register_block_type('radicle/video-tour', [
                'api_version' => 3,
                'title' => __('Video Tour', 'radicle'),
                'category' => 'design',
                'attributes' => VideoTour::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new VideoTour, 'render'],
            ]);

            // Not in smileorthodontics.com: photo + title + text cards, 4 per row (Common Orthodontic Problems 2:27660).
            register_block_type('radicle/four-column-photo-cards', [
                'api_version' => 3,
                'title' => __('Four Column Photo Cards', 'radicle'),
                'category' => 'design',
                'attributes' => FourColumnPhotoCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new FourColumnPhotoCards, 'render'],
            ]);

            // Not in smileorthodontics.com: long text (core heading / paragraph / list inner blocks) in a
            // 1000px column, e.g. a policy page (Privacy Policy 2:33184).
            register_block_type('radicle/text-content', [
                'api_version' => 3,
                'title' => __('Text Content', 'radicle'),
                'category' => 'design',
                'attributes' => TextContent::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new TextContent, 'render'],
            ]);

            // Not in smileorthodontics.com: video tabs + looping video slider (Patient Care Videos 2:29776).
            register_block_type('radicle/tab-with-video-slider', [
                'api_version' => 3,
                'title' => __('Tab With Video Slider', 'radicle'),
                'category' => 'design',
                'attributes' => TabWithVideoSlider::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new TabWithVideoSlider, 'render'],
            ]);

            // Not in smileorthodontics.com: title + intro over two wide cards (Comprehensive Treatment 2:27106).
            register_block_type('radicle/content-with-two-cards', [
                'api_version' => 3,
                'title' => __('Content With Two Cards', 'radicle'),
                'category' => 'design',
                'attributes' => ContentWithTwoCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new ContentWithTwoCards, 'render'],
            ]);

            // Not in smileorthodontics.com: file download cards (New Patient Forms 2:25882).
            register_block_type('radicle/download-cards', [
                'api_version' => 3,
                'title' => __('Download Cards', 'radicle'),
                'category' => 'design',
                'attributes' => DownloadCards::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new DownloadCards, 'render'],
            ]);

            // Not in smileorthodontics.com: full-width photo strip (First Visit 2:21605).
            register_block_type('radicle/full-width-image', [
                'api_version' => 3,
                'title' => __('Full Width Image', 'radicle'),
                'category' => 'design',
                'attributes' => FullWidthImage::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new FullWidthImage, 'render'],
            ]);

            register_block_type('radicle/steps-process', [
                'api_version' => 3,
                'title' => __('Steps Process', 'radicle'),
                'category' => 'design',
                'attributes' => StepsProcess::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new StepsProcess, 'render'],
            ]);

            register_block_type('radicle/icon-with-three-card', [
                'api_version' => 3,
                'title' => __('Icon With Three Card', 'radicle'),
                'category' => 'design',
                'attributes' => IconWithThreeCard::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new IconWithThreeCard, 'render'],
            ]);

            register_block_type('radicle/four-icon-card-grid', [
                'api_version' => 3,
                'title' => __('Four Icon Card Grid', 'radicle'),
                'category' => 'design',
                'attributes' => FourIconCardGrid::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new FourIconCardGrid, 'render'],
            ]);

            register_block_type('radicle/retainer-instruction', [
                'api_version' => 3,
                'title' => __('Retainer Instruction', 'radicle'),
                'category' => 'design',
                'attributes' => RetainerInstruction::attributes(),
                'supports' => ['html' => false, 'align' => false, 'className' => true, 'multiple' => true],
                'render_callback' => [new RetainerInstruction, 'render'],
            ]);
        });
    }
}
