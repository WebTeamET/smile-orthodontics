{{--
  Appearance → Branding (rendered by App\Providers\BrandingServiceProvider::renderAdminPage).
  One Alpine component, branding(), holds every card's settings. Fields are bound with x-model and each
  card's Save button posts only its own keys (App\Branding\Branding::SECTIONS) into the single
  `smile_branding` option, the same storage as smileorthodontics.com. Images are attachment IDs;
  `media` maps ID → preview URL for display only.
--}}

<div class="branding-wrap" x-data="branding()">
    <h1>{{ __('Branding Settings', 'sage') }}</h1>
    <p class="branding-intro">{{ __('Header and footer content shown on every page. Each card saves on its own. Menus are edited in Appearance → Menus.', 'sage') }}</p>

    {{-- ── Logo ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon"><span class="dashicons dashicons-format-image"></span></div>
            <div>
                <h2>{{ __('Branding Logo', 'sage') }}</h2>
                <p>{{ __('Shown in the header and the footer. SVG recommended; WebP/PNG also work.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="logo-card">
                <div class="logo-card-title"><span class="dashicons dashicons-tag"></span>{{ __('Site Logo', 'sage') }}</div>
                <div class="logo-upload-zone">
                    <template x-if="logoSettings.logo_id && media[logoSettings.logo_id]">
                        <img :src="media[logoSettings.logo_id]" alt="{{ __('Current logo', 'sage') }}">
                    </template>
                    <template x-if="!logoSettings.logo_id">
                        <div class="logo-empty-state">
                            <span class="dashicons dashicons-format-image"></span>
                            <span>{{ __('No logo uploaded', 'sage') }}</span>
                        </div>
                    </template>
                </div>
                <div class="logo-card-actions">
                    <button type="button" class="button button-primary" @click="openLogoMedia()">
                        <span x-show="!logoSettings.logo_id">{{ __('Upload Logo', 'sage') }}</span>
                        <span x-show="logoSettings.logo_id" x-cloak>{{ __('Change Logo', 'sage') }}</span>
                    </button>
                    <button type="button" class="button-link button-link-delete" x-show="logoSettings.logo_id" x-cloak
                            @click="logoSettings.logo_id = 0">{{ __('Remove', 'sage') }}</button>
                </div>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'logo', 'label' => __('Save Logo Settings', 'sage')])
    </div>

    {{-- ── Header ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#1a7e39;"><span class="dashicons dashicons-megaphone"></span></div>
            <div>
                <h2>{{ __('Header Settings', 'sage') }}</h2>
                <p>{{ __('Notice bar messages, header buttons and the search placeholder.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-format-status"></span>{{ __('Notice Bar', 'sage') }}</div>
                <label class="toggle-field">
                    <input type="checkbox" x-model="headerSettings.notice_enabled">
                    <span>{{ __('Show the notice bar', 'sage') }}</span>
                </label>

                <div class="row-list" x-show="headerSettings.announcements.length > 0">
                    <template x-for="(text, index) in headerSettings.announcements" :key="index">
                        <div class="list-row">
                            <span class="row-index" x-text="index + 1"></span>
                            <input type="text" class="row-grow" x-model="headerSettings.announcements[index]"
                                   placeholder="{{ __('Enter announcement text…', 'sage') }}"
                                   :aria-label="'{{ __('Announcement', 'sage') }} ' + (index + 1)">
                            @include('admin.partials.branding-row-actions', ['list' => 'headerSettings.announcements', 'item' => __('announcement', 'sage')])
                        </div>
                    </template>
                </div>
                <div class="row-empty" x-show="headerSettings.announcements.length === 0" x-cloak>{{ __('No announcements yet. Click “Add Announcement” to get started.', 'sage') }}</div>
                <div>
                    <button type="button" class="button btn-add" @click="headerSettings.announcements.push('')">
                        <span class="dashicons dashicons-plus-alt2"></span>{{ __('Add Announcement', 'sage') }}
                    </button>
                </div>
                <p class="field-desc">{{ __('More than one rotates every 4 seconds (vertical slide).', 'sage') }}</p>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-admin-links"></span>{{ __('Header Buttons', 'sage') }}</div>
                <div class="field-grid">
                    <label class="field-row"><span class="field-label">{{ __('Notice bar button — text', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="headerSettings.referral_text"></label>
                    <label class="field-row"><span class="field-label">{{ __('Notice bar button — link', 'sage') }}</span>
                        <input type="text" class="regular-text code" x-model="headerSettings.referral_url" placeholder="/page-slug/"></label>
                    <label class="field-row"><span class="field-label">{{ __('Main button — text', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="headerSettings.cta_text"></label>
                    <label class="field-row"><span class="field-label">{{ __('Main button — link', 'sage') }}</span>
                        <input type="text" class="regular-text code" x-model="headerSettings.cta_url" placeholder="/page-slug/"></label>
                </div>
                <p class="field-desc">{{ __('Links can be a site path such as /contact-us/ or a full URL.', 'sage') }}</p>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-calendar-alt"></span>{{ __('Appointment Popup', 'sage') }}</div>
                <div class="field-grid">
                    <label class="field-row"><span class="field-label">{{ __('Contact Form 7 form', 'sage') }}</span>
                        <select x-model.number="headerSettings.appointment_form_id">
                            <option value="0">{{ __('— No popup (the button opens its link) —', 'sage') }}</option>
                            @foreach ($forms as $id => $title)
                                <option value="{{ $id }}">{{ $title }}</option>
                            @endforeach
                        </select></label>
                    <label class="field-row"><span class="field-label">{{ __('Popup title', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="headerSettings.appointment_title"></label>
                    <label class="field-row field-row--full"><span class="field-label">{{ __('Popup intro', 'sage') }}</span>
                        <textarea rows="4" class="large-text" x-model="headerSettings.appointment_text"></textarea></label>
                </div>
                <p class="field-desc">{{ __('With a form chosen, the main button opens it in a popup. Any other link set to #appointment opens it too. Without JavaScript the button still goes to its link.', 'sage') }}</p>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-search"></span>{{ __('Search', 'sage') }}</div>
                <div class="field-grid">
                    <label class="field-row"><span class="field-label">{{ __('Search placeholder', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="headerSettings.search_placeholder"></label>
                </div>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'header', 'label' => __('Save Header Settings', 'sage')])
    </div>

    {{-- ── Footer: trust logos ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#b26200;"><span class="dashicons dashicons-awards"></span></div>
            <div>
                <h2>{{ __('Footer: “Why Our Patients Love Us”', 'sage') }}</h2>
                <p>{{ __('The blue band of association logos above the footer.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="field-group">
                <label class="field-row"><span class="field-label">{{ __('Title', 'sage') }}</span>
                    <textarea rows="2" class="regular-text" x-model="trustSettings.trust_title"></textarea></label>
                <p class="field-desc">{{ __('Press Enter for a line break (desktop only).', 'sage') }}</p>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-format-gallery"></span>{{ __('Logos', 'sage') }}</div>
                <div class="row-list" x-show="trustSettings.trust_logos.length > 0">
                    <template x-for="(row, index) in trustSettings.trust_logos" :key="index">
                        <div class="list-row">
                            <span class="row-index" x-text="index + 1"></span>
                            <div class="row-thumb row-thumb--dark"><img :src="media[row.id]" alt=""></div>
                            <button type="button" class="button" @click="replaceTrustLogo(index)">{{ __('Replace', 'sage') }}</button>
                            <label class="row-field row-field--small">{{ __('Mobile height (px)', 'sage') }}
                                <input type="number" min="0" max="80" step="1" x-model.number="row.mobile_h" placeholder="40"></label>
                            <label class="row-field">{{ __('Link (optional)', 'sage') }}
                                <input type="url" class="code" x-model="row.url" placeholder="https://"></label>
                            @include('admin.partials.branding-row-actions', ['list' => 'trustSettings.trust_logos', 'item' => __('logo', 'sage')])
                        </div>
                    </template>
                </div>
                <div class="row-empty" x-show="trustSettings.trust_logos.length === 0" x-cloak>{{ __('No logos yet. Click “Add Logos”.', 'sage') }}</div>
                <div>
                    <button type="button" class="button btn-add" @click="addTrustLogos()">
                        <span class="dashicons dashicons-plus-alt2"></span>{{ __('Add Logos', 'sage') }}
                    </button>
                </div>
                <p class="field-desc">{{ __('White logos on the blue band; SVG recommended. Mobile height = logo height on phones in px (0 = 40; Figma: AAO 34, Invisalign 40, ADA 32, ABO 32).', 'sage') }}</p>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'trust', 'label' => __('Save Logo Band', 'sage')])
    </div>

    {{-- ── Footer: Instagram ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#c13584;"><span class="dashicons dashicons-instagram"></span></div>
            <div>
                <h2>{{ __('Footer: Instagram', 'sage') }}</h2>
                <p>{{ __('Title, profile link and the photo row above the footer.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="field-group">
                <div class="field-grid">
                    <label class="field-row"><span class="field-label">{{ __('Title', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="instagramSettings.instagram_title"></label>
                    <label class="field-row"><span class="field-label">{{ __('Profile link', 'sage') }}</span>
                        <input type="url" class="regular-text code" x-model="instagramSettings.instagram_url" placeholder="https://"></label>
                </div>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-format-image"></span>{{ __('Photos', 'sage') }}</div>
                <div class="photo-grid" x-show="instagramSettings.instagram_images.length > 0">
                    <template x-for="(id, index) in instagramSettings.instagram_images" :key="index">
                        <div class="photo-item">
                            <img :src="media[id]" :alt="'{{ __('Photo', 'sage') }} ' + (index + 1)">
                            <div class="photo-actions">
                                <button type="button" class="icon-btn" @click="move(instagramSettings.instagram_images, index, -1)" :disabled="index === 0"
                                        aria-label="{{ __('Move photo left', 'sage') }}" title="{{ __('Move left', 'sage') }}"><span class="dashicons dashicons-arrow-left-alt2"></span></button>
                                <button type="button" class="icon-btn" @click="move(instagramSettings.instagram_images, index, 1)" :disabled="index === instagramSettings.instagram_images.length - 1"
                                        aria-label="{{ __('Move photo right', 'sage') }}" title="{{ __('Move right', 'sage') }}"><span class="dashicons dashicons-arrow-right-alt2"></span></button>
                                <button type="button" class="icon-btn icon-btn--remove" @click="instagramSettings.instagram_images.splice(index, 1)"
                                        aria-label="{{ __('Remove photo', 'sage') }}" title="{{ __('Remove', 'sage') }}"><span class="dashicons dashicons-trash"></span></button>
                            </div>
                        </div>
                    </template>
                </div>
                <div>
                    <button type="button" class="button btn-add" @click="addInstagramImages()">
                        <span class="dashicons dashicons-plus-alt2"></span>{{ __('Add Photos', 'sage') }}
                    </button>
                </div>
                <p class="field-desc">{{ __('5 photos on desktop, the first 4 on mobile.', 'sage') }}</p>
            </div>

            <div class="field-group">
                <label class="field-row"><span class="field-label">{{ __('Feed shortcode (optional)', 'sage') }}</span>
                    <input type="text" class="regular-text code" x-model="instagramSettings.instagram_shortcode" placeholder="[instagram-feed]"></label>
                <p class="field-desc">{{ __('If a live Instagram feed plugin is installed, paste its shortcode here. It replaces the photos above.', 'sage') }}</p>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'instagram', 'label' => __('Save Instagram Settings', 'sage')])
    </div>

    {{-- ── Footer: Offices ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#d63638;"><span class="dashicons dashicons-location"></span></div>
            <div>
                <h2>{{ __('Footer: Offices', 'sage') }}</h2>
                <p>{{ __('Office names, addresses and links shown in the footer.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="row-list" x-show="officesSettings.offices.length > 0">
                <template x-for="(row, index) in officesSettings.offices" :key="index">
                    <div class="list-row">
                        <span class="row-index" x-text="index + 1"></span>
                        <label class="row-field">{{ __('Name', 'sage') }}
                            <input type="text" x-model="row.name"></label>
                        <label class="row-field">{{ __('Address', 'sage') }}
                            <input type="text" x-model="row.address"></label>
                        <label class="row-field">{{ __('Link', 'sage') }}
                            <input type="text" class="code" x-model="row.url" placeholder="/contact-us/office/"></label>
                        <label class="row-field">{{ __('Address map link', 'sage') }}
                            <input type="text" class="code" x-model="row.map_url" placeholder="https://maps.app.goo.gl/…"></label>
                        @include('admin.partials.branding-row-actions', ['list' => 'officesSettings.offices', 'item' => __('office', 'sage')])
                    </div>
                </template>
            </div>
            <div class="row-empty" x-show="officesSettings.offices.length === 0" x-cloak>{{ __('No offices yet. Click “Add Office”.', 'sage') }}</div>
            <p class="field-desc" x-show="officesSettings.offices.length > 0">{{ __('Clicking an address opens its map link in a new tab. In Google Maps use Share → Copy link. Leave it empty to search Google Maps for the address.', 'sage') }}</p>
            <div class="row-add">
                <button type="button" class="button btn-add" @click="officesSettings.offices.push({ name: '', address: '', url: '', map_url: '' })">
                    <span class="dashicons dashicons-plus-alt2"></span>{{ __('Add Office', 'sage') }}
                </button>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'offices', 'label' => __('Save Offices', 'sage')])
    </div>

    {{-- ── Footer: Bottom bar ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#2c3338;"><span class="dashicons dashicons-editor-insertmore"></span></div>
            <div>
                <h2>{{ __('Footer: Bottom Bar', 'sage') }}</h2>
                <p>{{ __('Copyright line, credit and social profile links.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="field-group">
                <div class="field-grid">
                    <label class="field-row"><span class="field-label">{{ __('Copyright name', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="bottomSettings.copyright_text">
                        <span class="field-desc">{{ __('Shown as “© [current year], [name]”. The year updates automatically.', 'sage') }}</span></label>
                    <div></div>
                    <label class="field-row"><span class="field-label">{{ __('Credit — text', 'sage') }}</span>
                        <input type="text" class="regular-text" x-model="bottomSettings.credit_text"></label>
                    <label class="field-row"><span class="field-label">{{ __('Credit — link', 'sage') }}</span>
                        <input type="url" class="regular-text code" x-model="bottomSettings.credit_url" placeholder="https://"></label>
                </div>
            </div>

            <div class="field-group">
                <div class="field-group-title"><span class="dashicons dashicons-share"></span>{{ __('Social Links', 'sage') }}</div>
                <div class="field-grid">
                    @foreach ($networks as $key => $label)
                        <label class="field-row"><span class="field-label">{{ $label }}</span>
                            <input type="url" class="regular-text code" x-model="bottomSettings.social['{{ $key }}']" placeholder="https://"></label>
                    @endforeach
                </div>
                <p class="field-desc">{{ __('Use the practice’s profile URL. Leave empty to hide that icon.', 'sage') }}</p>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'bottom', 'label' => __('Save Footer Settings', 'sage')])
    </div>

    {{-- ── Blog: banner photos of the blog listings and search results, and the default card photo (not in smileorthodontics.com) ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#0099c4;"><span class="dashicons dashicons-welcome-write-blog"></span></div>
            <div>
                <h2>{{ __('Blog & Search Banners', 'sage') }}</h2>
                <p>{{ __('Banner photos at the top of the blog pages and the search results, and the photo for cards that have none.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="banner-grid">
                @foreach ([
                    'blog_banner_id' => [__('Blog page', 'sage'), __('The Posts page (Settings → Reading). Archives without their own photo use it too. Empty = a plain grey banner.', 'sage'), __('No banner photo', 'sage'), false],
                    'blog_category_banner_id' => [__('Category and tag pages', 'sage'), __('e.g. /category/braces/. Empty = the Blog page photo.', 'sage'), __('Uses the Blog page photo', 'sage'), false],
                    'blog_author_banner_id' => [__('Author pages', 'sage'), __('e.g. /author/name/. Empty = the Blog page photo.', 'sage'), __('Uses the Blog page photo', 'sage'), false],
                    'search_banner_id' => [__('Search results', 'sage'), __('The site search (/?s=…). Empty = the Blog page photo.', 'sage'), __('Uses the Blog page photo', 'sage'), false],
                    'blog_card_image_id' => [__('Default post photo', 'sage'), __('Every blog post without a featured image shows it, on its card and at the top of the post. Search results use it for pages with no photo of their own (image in the text or page banner). Empty = the logo on blue, and no photo on the post.', 'sage'), __('Logo on blue', 'sage'), true],
                ] as $key => [$label, $help, $empty, $isCard])
                    <div class="banner-tile">
                        <div class="logo-card-title"><span class="dashicons dashicons-format-image"></span>{{ $label }}</div>
                        <div @class(['banner-preview', 'banner-preview--card' => $isCard])>
                            <template x-if="blogSettings.{{ $key }} && media[blogSettings.{{ $key }}]">
                                <img :src="media[blogSettings.{{ $key }}]" alt="{{ sprintf(__('Current photo: %s', 'sage'), $label) }}">
                            </template>
                            <template x-if="!blogSettings.{{ $key }}">
                                <div class="logo-empty-state">
                                    <span class="dashicons dashicons-format-image"></span>
                                    <span>{{ $empty }}</span>
                                </div>
                            </template>
                        </div>
                        <div class="logo-card-actions">
                            <button type="button" class="button button-primary" @click="pickBlogImage('{{ $key }}')"
                                    aria-label="{{ sprintf(__('Choose photo: %s', 'sage'), $label) }}">
                                <span x-show="!blogSettings.{{ $key }}">{{ __('Upload Photo', 'sage') }}</span>
                                <span x-show="blogSettings.{{ $key }}" x-cloak>{{ __('Change Photo', 'sage') }}</span>
                            </button>
                            <button type="button" class="button-link button-link-delete" x-show="blogSettings.{{ $key }}" x-cloak
                                    @click="blogSettings.{{ $key }} = 0"
                                    aria-label="{{ sprintf(__('Remove photo: %s', 'sage'), $label) }}">{{ __('Remove', 'sage') }}</button>
                        </div>
                        <p class="field-desc banner-help">{{ $help }}</p>
                    </div>
                @endforeach
            </div>
            <p class="field-desc">{{ __('Banner photos are shown about 1512 × 560 on desktop (wider than tall, the subject in the middle); 1600 px wide or more works best.', 'sage') }}</p>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'blog', 'label' => __('Save Banners', 'sage')])
    </div>

    {{-- ── 404 page: photo, text and button (not in smileorthodontics.com) ── --}}
    <div class="branding-card">
        <div class="branding-card-header">
            <div class="card-icon" style="background:#d63638;"><span class="dashicons dashicons-warning"></span></div>
            <div>
                <h2>{{ __('404 Page', 'sage') }}</h2>
                <p>{{ __('The page visitors see when a link is broken or a page no longer exists.', 'sage') }}</p>
            </div>
        </div>

        <div class="branding-card-body">
            <div class="error-card">
                <div class="banner-tile error-card__photo">
                    <div class="logo-card-title"><span class="dashicons dashicons-format-image"></span>{{ __('Photo', 'sage') }}</div>
                    <div class="banner-preview banner-preview--error">
                        <template x-if="errorSettings.error_image_id && media[errorSettings.error_image_id]">
                            <img :src="media[errorSettings.error_image_id]" alt="{{ __('Current 404 page photo', 'sage') }}">
                        </template>
                        <template x-if="!errorSettings.error_image_id">
                            <div class="logo-empty-state">
                                <span class="dashicons dashicons-format-image"></span>
                                <span>{{ __('No photo (text only)', 'sage') }}</span>
                            </div>
                        </template>
                    </div>
                    <div class="logo-card-actions">
                        <button type="button" class="button button-primary" @click="pickImage((id) => { errorSettings.error_image_id = id; })"
                                aria-label="{{ __('Choose the 404 page photo', 'sage') }}">
                            <span x-show="!errorSettings.error_image_id">{{ __('Upload Photo', 'sage') }}</span>
                            <span x-show="errorSettings.error_image_id" x-cloak>{{ __('Change Photo', 'sage') }}</span>
                        </button>
                        <button type="button" class="button-link button-link-delete" x-show="errorSettings.error_image_id" x-cloak
                                @click="errorSettings.error_image_id = 0"
                                aria-label="{{ __('Remove the 404 page photo', 'sage') }}">{{ __('Remove', 'sage') }}</button>
                    </div>
                    <p class="field-desc banner-help">{{ __('Shown 550 × 400 (cropped to fill). Its alt text comes from the Media Library.', 'sage') }}</p>
                </div>

                <div class="field-group error-card__fields">
                    <div class="field-grid">
                        <label class="field-row"><span class="field-label">{{ __('Title', 'sage') }}</span>
                            <input type="text" class="regular-text" x-model="errorSettings.error_title" placeholder="404 Error"></label>
                        <label class="field-row"><span class="field-label">{{ __('Subtitle', 'sage') }}</span>
                            <input type="text" class="regular-text" x-model="errorSettings.error_subtitle" placeholder="Page Not Found"></label>
                        <label class="field-row field-row--full"><span class="field-label">{{ __('Text (optional)', 'sage') }}</span>
                            <textarea rows="4" class="large-text" x-model="errorSettings.error_text"></textarea></label>
                        <label class="field-row"><span class="field-label">{{ __('Button — text', 'sage') }}</span>
                            <input type="text" class="regular-text" x-model="errorSettings.error_button_text" placeholder="Home"></label>
                        <label class="field-row"><span class="field-label">{{ __('Button — link', 'sage') }}</span>
                            <input type="text" class="regular-text code" x-model="errorSettings.error_button_url" placeholder="/"></label>
                    </div>
                    <p class="field-desc">{{ __('An empty title shows “404 Error”. Leave the button text empty to hide the button; an empty link goes to the home page. Links can be a site path such as /contact-us/ or a full URL.', 'sage') }}</p>
                </div>
            </div>
        </div>

        @include('admin.partials.branding-card-footer', ['section' => 'error', 'label' => __('Save 404 Page', 'sage')])
    </div>

    {{-- ── Header / body / footer code: printed unescaped on every page, so only users with unfiltered_html see these cards (the save handler checks again). ── --}}
    @if ($canEditCode)
        @foreach ([
            'header_script' => [__('Header Script Code', 'sage'), __('Code injected inside <head> on every page. Use for analytics, fonts, or meta tags.', 'sage'), __('Save Header Script', 'sage'), '#6d3fc0'],
            'body_script' => [__('Body Script Code', 'sage'), __('Code injected right after <body> on every page. Use for tag managers, heatmaps, or body-level integrations.', 'sage'), __('Save Body Script', 'sage'), '#0f766e'],
            'footer_script' => [__('Footer Script Code', 'sage'), __('Code injected before </body> on every page. Use for tracking pixels, chat widgets, or deferred scripts.', 'sage'), __('Save Footer Script', 'sage'), '#b26a00'],
        ] as $key => [$title, $description, $saveLabel, $color])
            @php($state = \Illuminate\Support\Str::camel($key))
            <div class="branding-card">
                <div class="branding-card-header">
                    <div class="card-icon" style="background:{{ $color }};"><span class="dashicons dashicons-editor-code"></span></div>
                    <div>
                        <h2>{{ $title }}</h2>
                        <p>{{ $description }}</p>
                    </div>
                </div>

                <div class="branding-card-body" style="padding:0;">
                    <div class="code-editor-toolbar">
                        <span class="code-editor-label">{{ __('HTML / Script', 'sage') }}</span>
                        <span class="code-editor-hint">{{ __('Paste <script>, <noscript>, <link>, <meta> or any valid HTML.', 'sage') }}</span>
                    </div>
                    <textarea x-model="{{ $state }}Settings.{{ $key }}" class="code-editor-field" rows="12"
                              spellcheck="false" autocomplete="off" autocorrect="off" autocapitalize="off"
                              aria-label="{{ $title }}"></textarea>
                </div>

                @include('admin.partials.branding-card-footer', ['section' => $state, 'label' => $saveLabel])
            </div>
        @endforeach
    @endif
</div>

<style>
[x-cloak] { display: none !important; }

.branding-wrap { max-width: 1400px; margin-top: 24px; }
.branding-wrap h1 { font-size: 23px; font-weight: 600; color: #1d2327; margin: 0 0 4px; }
.branding-intro { color: #646970; margin: 0 0 24px; padding-bottom: 16px; border-bottom: 1px solid #dcdcde; }

/* ── Cards ── */
.branding-card { background: #fff; border: 1px solid #dcdcde; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,.04); margin-bottom: 24px; overflow: hidden; }
.branding-card-header { display: flex; align-items: center; gap: 10px; padding: 16px 24px; border-bottom: 1px solid #f0f0f1; background: #f6f7f7; }
.branding-card-header .card-icon { width: 32px; height: 32px; border-radius: 6px; background: #2271b1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.branding-card-header .card-icon .dashicons { color: #fff; font-size: 18px; width: 18px; height: 18px; }
.branding-card-header h2 { margin: 0; padding: 0; font-size: 15px; font-weight: 600; color: #1d2327; border: none; }
.branding-card-header p { margin: 2px 0 0; color: #646970; font-size: 12px; }
.branding-card-body { padding: 24px; display: flex; flex-direction: column; gap: 24px; }
.branding-card-footer { padding: 16px 24px; background: #f6f7f7; border-top: 1px solid #f0f0f1; display: flex; align-items: center; gap: 12px; }

/* ── Field groups ── */
.field-group { display: flex; flex-direction: column; gap: 12px; padding-bottom: 24px; border-bottom: 1px solid #f0f0f1; }
.branding-card-body > .field-group:last-child { padding-bottom: 0; border-bottom: 0; }
.field-group-title { display: flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #1d2327; }
.field-group-title .dashicons { font-size: 16px; width: 16px; height: 16px; color: #2271b1; }
.field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 20px; }
@media (max-width: 782px) { .field-grid { grid-template-columns: 1fr; } }
.field-row { display: flex; flex-direction: column; gap: 5px; }
.field-label { font-size: 12px; font-weight: 600; color: #50575e; }
.field-row .regular-text { width: 100%; max-width: 560px; }
.field-row--full { grid-column: 1 / -1; }
.field-row select { width: 100%; max-width: 560px; }
.field-desc { margin: 0; font-size: 12px; color: #646970; }
.toggle-field { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; }

/* ── Logo tile ── */
.logo-card { border: 1px solid #dcdcde; border-radius: 4px; overflow: hidden; max-width: 420px; }
.logo-card-title { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #646970; padding: 10px 14px; background: #f6f7f7; border-bottom: 1px solid #f0f0f1; }
.logo-card-title .dashicons { font-size: 14px; width: 14px; height: 14px; color: #2271b1; }
.logo-upload-zone { min-height: 130px; display: flex; align-items: center; justify-content: center; padding: 16px; background: #004f87; border-bottom: 1px solid #f0f0f1; }
.logo-upload-zone img { max-width: 100%; max-height: 100px; object-fit: contain; }
.logo-empty-state { display: flex; flex-direction: column; align-items: center; gap: 6px; color: #c3d6e6; font-size: 12px; }
.logo-empty-state .dashicons { font-size: 32px; width: 32px; height: 32px; }
.logo-card-actions { padding: 10px 14px; display: flex; gap: 8px; align-items: center; }

/* ── Repeater rows ── */
.row-list { display: flex; flex-direction: column; gap: 8px; }
.list-row { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 4px; padding: 10px 12px; }
.list-row:focus-within { border-color: #2271b1; background: #fff; box-shadow: 0 0 0 1px #2271b1; }
.row-index { width: 22px; height: 22px; border-radius: 50%; background: #2271b1; color: #fff; font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.row-grow { flex: 1; min-width: 160px; }
.row-field { display: flex; flex-direction: column; gap: 4px; flex: 1; min-width: 140px; font-size: 12px; color: #50575e; }
.row-field input { width: 100%; }
.row-field--small { flex: 0 0 120px; min-width: 0; }
.row-thumb { width: 72px; height: 44px; border-radius: 4px; display: flex; align-items: center; justify-content: center; padding: 4px; flex-shrink: 0; }
.row-thumb--dark { background: #004f87; }
.row-thumb img { max-width: 100%; max-height: 100%; object-fit: contain; }
.row-actions { display: flex; gap: 2px; margin-left: auto; }
.row-empty { text-align: center; padding: 24px; color: #646970; border: 2px dashed #dcdcde; border-radius: 4px; }
.btn-add { display: inline-flex !important; align-items: center; gap: 6px; }
.btn-add .dashicons { font-size: 16px; width: 16px; height: 16px; }

/* Icon buttons (move / remove) */
.icon-btn { border: 0; background: transparent; padding: 4px; cursor: pointer; color: #50575e; border-radius: 3px; display: flex; align-items: center; justify-content: center; }
.icon-btn:hover:not(:disabled), .icon-btn:focus-visible { color: #2271b1; background: #e5f0fa; }
.icon-btn:disabled { color: #c3c4c7; cursor: default; }
.icon-btn--remove:hover:not(:disabled), .icon-btn--remove:focus-visible { color: #d63638; background: #fce8e8; }
.icon-btn .dashicons { font-size: 16px; width: 16px; height: 16px; }

/* ── Instagram photos ── */
.photo-grid { display: flex; flex-wrap: wrap; gap: 10px; }
.photo-item { width: 120px; border: 1px solid #dcdcde; border-radius: 4px; overflow: hidden; background: #fff; }
.photo-item img { width: 120px; height: 120px; object-fit: cover; display: block; }
.photo-actions { display: flex; justify-content: center; gap: 2px; padding: 4px; }

/* ── Blog banners ── */
.banner-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
.banner-tile { display: flex; flex-direction: column; border: 1px solid #dcdcde; border-radius: 4px; overflow: hidden; }
.banner-preview { aspect-ratio: 1512 / 560; display: flex; align-items: center; justify-content: center; background: #747474; border-bottom: 1px solid #f0f0f1; }
.banner-preview--card { aspect-ratio: 379 / 267; background: #004f87; }
.banner-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
.banner-preview .logo-empty-state { color: #fff; text-align: center; padding: 0 12px; }
.banner-help { padding: 0 14px 12px; }

/* ── 404 page ── */
.error-card { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: 24px; align-items: start; }
@media (max-width: 960px) { .error-card { grid-template-columns: 1fr; } .error-card__photo { max-width: 300px; } }
.banner-preview--error { aspect-ratio: 550 / 400; }
.error-card__fields { padding-bottom: 0; border-bottom: 0; }

/* ── Code editor ── */
.code-editor-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 16px; background: #1e1e2e; border-bottom: 1px solid #313145; }
.code-editor-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #a6adc8; }
.code-editor-hint { font-size: 11px; color: #a6adc8; }
.code-editor-field { width: 100%; display: block; margin: 0; background: #1e1e2e; color: #cdd6f4; font: 13px/1.7 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace; padding: 16px; border: 0; border-radius: 0; box-shadow: none; resize: vertical; tab-size: 2; box-sizing: border-box; }
.code-editor-field:focus { outline: 2px solid #72aee6; outline-offset: -2px; box-shadow: none; }

/* ── Save notice ── */
.save-notice { display: inline-flex; align-items: center; font-size: 13px; font-weight: 500; padding: 4px 10px; border-radius: 3px; }
.save-notice.is-success { color: #1a7e39; background: #edfaef; }
.save-notice.is-error { color: #d63638; background: #fce8e8; }
</style>

<script>
function branding() {
    return {
        // Attachment ID → preview URL (display only; the option stores IDs)
        media: @json((object) $media),

        logoSettings: @json($sections['logo']),
        savingLogo: false,
        logoMessage: '',
        logoMessageType: 'success',

        headerSettings: @json($sections['header']),
        savingHeader: false,
        headerMessage: '',
        headerMessageType: 'success',

        trustSettings: @json($sections['trust']),
        savingTrust: false,
        trustMessage: '',
        trustMessageType: 'success',

        instagramSettings: @json($sections['instagram']),
        savingInstagram: false,
        instagramMessage: '',
        instagramMessageType: 'success',

        officesSettings: @json($sections['offices']),
        savingOffices: false,
        officesMessage: '',
        officesMessageType: 'success',

        bottomSettings: @json($sections['bottom']),
        savingBottom: false,
        bottomMessage: '',
        bottomMessageType: 'success',

        blogSettings: @json($sections['blog']),
        savingBlog: false,
        blogMessage: '',
        blogMessageType: 'success',

        errorSettings: @json($sections['error']),
        savingError: false,
        errorMessage: '',
        errorMessageType: 'success',

        headerScriptSettings: @json($sections['header_script']),
        savingHeaderScript: false,
        headerScriptMessage: '',
        headerScriptMessageType: 'success',

        bodyScriptSettings: @json($sections['body_script']),
        savingBodyScript: false,
        bodyScriptMessage: '',
        bodyScriptMessageType: 'success',

        footerScriptSettings: @json($sections['footer_script']),
        savingFooterScript: false,
        footerScriptMessage: '',
        footerScriptMessageType: 'success',

        /** Open the WordPress media library (images only); remembers each preview and returns the attachment ID. */
        pickImage(onSelect, multiple = false) {
            const frame = wp.media({
                title: multiple ? 'Select Images' : 'Select Image',
                button: { text: multiple ? 'Add images' : 'Use this image' },
                multiple: multiple ? 'add' : false,
                library: { type: 'image' },
            });
            frame.on('select', () => {
                frame.state().get('selection').each((model) => {
                    const att = model.toJSON();
                    this.media[att.id] = att.sizes?.medium?.url || att.url;
                    onSelect(att.id);
                });
            });
            frame.open();
        },

        /** Move a list item up (step -1) or down (step 1). */
        move(list, index, step) {
            const target = index + step;
            if (target < 0 || target >= list.length) return;
            list.splice(target, 0, list.splice(index, 1)[0]);
        },

        openLogoMedia() {
            this.pickImage((id) => { this.logoSettings.logo_id = id; });
        },

        addTrustLogos() {
            this.pickImage((id) => { this.trustSettings.trust_logos.push({ id, url: '', mobile_h: 0 }); }, true);
        },

        replaceTrustLogo(index) {
            this.pickImage((id) => { this.trustSettings.trust_logos[index].id = id; });
        },

        addInstagramImages() {
            this.pickImage((id) => { this.instagramSettings.instagram_images.push(id); }, true);
        },

        /** Blog card: `key` is one of Branding::SECTIONS['blog'] (an attachment ID field). */
        pickBlogImage(key) {
            this.pickImage((id) => { this.blogSettings[key] = id; });
        },

        /**
         * Post one card's settings (as JSON) to its AJAX handler and show the result in that card.
         * `section` is the camelCase name behind {section}Settings, saving{Section},
         * {section}Message and {section}MessageType above.
         */
        async submit(section, action, nonce) {
            const savingKey = 'saving' + section.charAt(0).toUpperCase() + section.slice(1);
            this[savingKey] = true;
            this[section + 'Message'] = '';

            try {
                const formData = new FormData();
                formData.append('action', action);
                formData.append('nonce', nonce);
                formData.append('settings', JSON.stringify(this[section + 'Settings']));

                const response = await fetch(ajaxurl, { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    this[section + 'Message'] = data.data.message;
                    this[section + 'MessageType'] = 'success';
                    // Show what the server kept (empty rows dropped, values cleaned).
                    if (data.data.settings) {
                        this[section + 'Settings'] = data.data.settings;
                    }
                } else {
                    this[section + 'Message'] = data.data?.message || 'An error occurred while saving.';
                    this[section + 'MessageType'] = 'error';
                }
            } catch (error) {
                this[section + 'Message'] = 'An error occurred while saving. Reload the page and try again.';
                this[section + 'MessageType'] = 'error';
                console.error('Save error:', error);
            } finally {
                this[savingKey] = false;
                setTimeout(() => { this[section + 'Message'] = ''; }, 3000);
            }
        },

        saveLogoSettings() {
            return this.submit('logo', 'save_branding_logo_settings', '{{ wp_create_nonce('branding_logo_settings_nonce') }}');
        },

        saveHeaderSettings() {
            return this.submit('header', 'save_branding_header_settings', '{{ wp_create_nonce('branding_header_settings_nonce') }}');
        },

        saveTrustSettings() {
            return this.submit('trust', 'save_branding_trust_settings', '{{ wp_create_nonce('branding_trust_settings_nonce') }}');
        },

        saveInstagramSettings() {
            return this.submit('instagram', 'save_branding_instagram_settings', '{{ wp_create_nonce('branding_instagram_settings_nonce') }}');
        },

        saveOfficesSettings() {
            return this.submit('offices', 'save_branding_offices_settings', '{{ wp_create_nonce('branding_offices_settings_nonce') }}');
        },

        saveBottomSettings() {
            return this.submit('bottom', 'save_branding_bottom_settings', '{{ wp_create_nonce('branding_bottom_settings_nonce') }}');
        },

        saveBlogSettings() {
            return this.submit('blog', 'save_branding_blog_settings', '{{ wp_create_nonce('branding_blog_settings_nonce') }}');
        },

        saveErrorSettings() {
            return this.submit('error', 'save_branding_error_settings', '{{ wp_create_nonce('branding_error_settings_nonce') }}');
        },

        saveHeaderScriptSettings() {
            return this.submit('headerScript', 'save_branding_header_script_settings', '{{ wp_create_nonce('branding_header_script_settings_nonce') }}');
        },

        saveBodyScriptSettings() {
            return this.submit('bodyScript', 'save_branding_body_script_settings', '{{ wp_create_nonce('branding_body_script_settings_nonce') }}');
        },

        saveFooterScriptSettings() {
            return this.submit('footerScript', 'save_branding_footer_script_settings', '{{ wp_create_nonce('branding_footer_script_settings_nonce') }}');
        },
    };
}
</script>
