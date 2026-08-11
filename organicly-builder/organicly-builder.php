<?php
/**
 * Plugin Name: Organicly Site Builder
 * Description: Builds the complete Organicly website in Elementor with global colors, fonts, header, footer, and all pages.
 * Version: 1.0.0
 * Author: Claude
 *
 * USAGE:
 * 1. Upload the organicly-builder/ folder to wp-content/plugins/
 * 2. Activate the plugin in WordPress admin → Plugins
 * 3. Go to Appearance → Organicly Builder → Click "Build Site"
 * 4. After build completes, DEACTIVATE and DELETE this plugin
 */

if (!defined('ABSPATH')) exit;

class Organicly_Builder {

    private $colors = [];
    private $fonts = [];

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_post_organicly_build', [$this, 'run_build']);
    }

    public function add_admin_menu() {
        add_theme_page(
            'Organicly Builder',
            'Organicly Builder',
            'manage_options',
            'organicly-builder',
            [$this, 'render_admin_page']
        );
    }

    public function render_admin_page() {
        ?>
        <div style="max-width:700px;margin:40px auto;font-family:system-ui;">
            <h1>🟢 Organicly Site Builder</h1>
            <p>This will create:</p>
            <ul>
                <li>✅ Global Colors (10 brand colors)</li>
                <li>✅ Global Fonts (Vazirmatn, 4 weights)</li>
                <li>✅ Header template (logo + nav + CTA)</li>
                <li>✅ Footer template (3-column + social icons)</li>
                <li>✅ Homepage — خانه</li>
                <li>✅ Services page — خدمات ما</li>
                <li>✅ About page — درباره ما</li>
                <li>✅ Contact page — تماس با ما</li>
                <li>✅ Navigation menu</li>
                <li>✅ Static homepage set</li>
            </ul>
            <p><strong>⚠️ Run this only once. Back up your site first.</strong></p>
            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                <?php wp_nonce_field('organicly_build_nonce', '_organicly_nonce'); ?>
                <input type="hidden" name="action" value="organicly_build">
                <button type="submit" style="background:#0C8C7C;color:#fff;border:none;padding:15px 40px;font-size:18px;border-radius:8px;cursor:pointer;">
                    Build Site
                </button>
            </form>
        </div>
        <?php
    }

    public function run_build() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized');
        if (!wp_verify_nonce($_POST['_organicly_nonce'] ?? '', 'organicly_build_nonce')) wp_die('Invalid nonce');

        $this->setup_colors();
        $this->setup_fonts();

        $header_id = $this->create_header();
        $footer_id = $this->create_footer();
        $this->set_header_footer_conditions($header_id, $footer_id);

        $home_id    = $this->create_homepage();
        $services_id = $this->create_services_page();
        $about_id   = $this->create_about_page();
        $contact_id = $this->create_contact_page();

        $this->create_menu($home_id, $services_id, $about_id, $contact_id);
        $this->set_static_homepage($home_id);
        $this->set_astra_fullwidth();

        // Also export native JSON templates for each section!
        $this->export_json_templates();

        echo '<div style="max-width:600px;margin:60px auto;font-family:system-ui;text-align:center;">';
        echo '<h1 style="color:#0C8C7C;">✅ Site Built Successfully!</h1>';
        echo '<p>Global colors, fonts, header, footer, and all 4 pages are ready.</p>';
        echo '<p><strong>Next steps:</strong></p>';
        echo '<ol style="text-align:right;max-width:400px;margin:0 auto;">';
        echo '<li>Deactivate and delete this plugin</li>';
        echo '<li>Go to Appearance → Menus and verify the menu</li>';
        echo '<li>Open each page in Elementor to fine-tune</li>';
        echo '<li>Replace placeholder images with real photos</li>';
        echo '</ol>';
        echo '<p><a href="' . admin_url('plugins.php') . '" style="color:#0C8C7C;">Go to Plugins →</a></p>';
        echo '</div>';
        exit;
    }

    /* ============================================================
       GLOBAL COLORS
       ============================================================ */
    private function setup_colors() {
        $this->colors = [
            'primary'      => '#2E5A3B',
            'secondary'    => '#9CAF88',
            'light'        => '#E8F2EA',
            'dark'         => '#1E2923',
            'bg_main'      => '#F8FAF9',
            'bg_card'      => '#FFFFFF',
            'white'        => '#FFFFFF',
            'gray'         => '#6B6B6B',
            'border_light' => 'rgba(46, 90, 59, 0.1)',
        ];

        $existing = get_option('elementor_colors', []);
        $colors = [];
        foreach ($this->colors as $slug => $hex) {
            $colors[] = [
                'id'    => $slug,
                'title' => $slug,
                'color' => $hex,
            ];
        }
        $existing_merged = array_merge($existing, $colors);
        // Remove duplicates by id
        $seen = [];
        $final = [];
        foreach ($existing_merged as $c) {
            if (!isset($seen[$c['id']])) {
                $seen[$c['id']] = true;
                $final[] = $c;
            }
        }
        update_option('elementor_colors', $final);
    }

    /* ============================================================
       GLOBAL FONTS
       ============================================================ */
    private function setup_fonts() {
        $this->fonts = [
            ['id' => 'primary',   'family' => 'Vazirmatn', 'weight' => '700'],
            ['id' => 'secondary', 'family' => 'Vazirmatn', 'weight' => '600'],
            ['id' => 'text',      'family' => 'Vazirmatn', 'weight' => '400'],
            ['id' => 'accent',    'family' => 'Vazirmatn', 'weight' => '800'],
        ];

        $existing = get_option('elementor_fonts', []);
        $seen = [];
        $final = [];
        foreach (array_merge($existing, $this->fonts) as $f) {
            if (!isset($seen[$f['id']])) {
                $seen[$f['id']] = true;
                $final[] = $f;
            }
        }
        update_option('elementor_fonts', $final);
    }

    /* ============================================================
       EXPORT JSON TEMPLATES
       ============================================================ */
    private function export_json_templates() {
        $export_dir = WP_PLUGIN_DIR . '/organicly-builder/elementor-templates/';
        if (!file_exists($export_dir)) {
            mkdir($export_dir, 0755, true);
        }

        // We re-generate the elements arrays without creating posts
        $templates = [
            'header.json' => ['title' => 'Header', 'type' => 'header', 'content' => $this->get_header_content()],
            'footer.json' => ['title' => 'Footer', 'type' => 'footer', 'content' => $this->get_footer_content()],
            'hero-section.json' => ['title' => 'Hero Section', 'type' => 'section', 'content' => $this->get_home_hero_content()],
            'roi-calculator.json' => ['title' => 'ROI Calculator', 'type' => 'section', 'content' => $this->get_roi_calc_content()],
            'services-grid.json' => ['title' => 'Services Grid', 'type' => 'section', 'content' => $this->get_services_grid_content()],
            'workflow-stepper.json' => ['title' => 'Workflow Stepper', 'type' => 'section', 'content' => $this->get_workflow_stepper_content()],
            'testimonials-section.json' => ['title' => 'Testimonials Section', 'type' => 'section', 'content' => $this->get_testimonials_content()],
        ];

        foreach ($templates as $filename => $data) {
            $json = wp_json_encode([
                'version' => '0.4',
                'title' => $data['title'],
                'type' => $data['type'],
                'content' => $data['content']
            ], JSON_PRETTY_PRINT);
            file_put_contents($export_dir . $filename, $json);
        }
    }

    /* ============================================================
       HELPER: Create an Elementor post with content
       ============================================================ */
    private function create_elementor_post($title, $status = 'draft', $content = [], $template = 'elementor_header_footer') {
        $post_id = wp_insert_post([
            'post_title'   => $title,
            'post_type'    => 'page',
            'post_status'  => $status,
            'post_content' => '',
        ]);

        if (is_wp_error($post_id)) return $post_id;

        // Set page template
        update_post_meta($post_id, '_wp_page_template', $template);

        // Set Elementor data
        if (!empty($content)) {
            update_post_meta($post_id, '_elementor_data', wp_slash(wp_json_encode($content)));
            update_post_meta($post_id, '_elementor_edit_mode', 'builder');
            update_post_meta($post_id, '_elementor_version', '3.25.0');

            // Set as Elementor page
            $document = \Elementor\Plugin::instance()->documents->get($post_id);
            if ($document) {
                $document->save([]);
            }
        }

        return $post_id;
    }

    /* ============================================================
       HELPER: Build a container element
       ============================================================ */
    private function make_container($settings, $elements = [], $id = null) {
        return [
            'id'         => $id ?: $this->uid(),
            'elType'     => 'container',
            'settings'   => $settings,
            'elements'   => $elements,
            'isInner'    => false,
        ];
    }

    /* ============================================================
       HELPER: Build a widget element
       ============================================================ */
    private function make_widget($widget_type, $settings, $id = null) {
        return [
            'id'         => $id ?: $this->uid(),
            'elType'     => 'widget',
            'widgetType' => $widget_type,
            'settings'   => $settings,
            'elements'   => [],
            'isInner'    => false,
        ];
    }

    /* ============================================================
       HELPER: Generate unique ID
       ============================================================ */
    private function uid() {
        return substr(md5(uniqid(mt_rand(), true)), 0, 7);
    }

    /* ============================================================
       HEADER TEMPLATE
       ============================================================ */
    private function get_header_content() {
        $logo_url = $this->get_logo_url();

        $nav_items = [
            ['text' => 'خانه',    'link' => '{{link}}', 'active' => true],
            ['text' => 'خدمات ما', 'link' => '{{link}}'],
            ['text' => 'درباره ما', 'link' => '{{link}}'],
            ['text' => 'تماس با ما', 'link' => '{{link}}'],
        ];

        $nav_links = [];
        foreach ($nav_items as $item) {
            $nav_links[] = [
                'text'    => $item['text'],
                'link'    => '#',
                'is_active' => $item['active'] ?? false,
            ];
        }

        return [
            // Main header container
            $this->make_container([
                'content_width'     => 'boxed',
                'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                'flex_direction'    => 'row',
                'flex_justify'      => 'space-between',
                'flex_align'        => 'center',
                'background_color'  => 'transparent',
                'padding'           => ['unit' => 'px', 'top' => '18', 'right' => '24', 'bottom' => '18', 'left' => '24', 'isLinked' => false],
                'position'          => ['desktop' => 'full_width'],
                'z_index'           => 1000,
            ], [
                // Logo
                $this->make_container([
                    'content_width'    => 'full_width',
                    'flex_direction'   => 'row',
                    'flex_align'       => 'center',
                    'padding'          => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true],
                ], [
                    $this->make_widget('image', [
                        'image'       => ['url' => $logo_url],
                        'image_size'  => 'full',
                        'width'       => ['size' => 140, 'unit' => 'px'],
                    ]),
                ]),

                // Nav links (desktop)
                $this->make_container([
                    'content_width'    => 'full_width',
                    'flex_direction'   => 'row',
                    'flex_align'       => 'center',
                    'gap'              => ['size' => 36, 'unit' => 'px'],
                    '_is_hidden'       => ['desktop' => false, 'tablet' => true, 'mobile' => true],
                ], array_map(function($item) {
                    return $this->make_widget('heading', [
                        'title'     => $item['text'],
                        'header_size' => 'h6',
                        'link'      => ['url' => $item['link'], 'is_external' => '', 'nofollow' => ''],
                        'title_color' => '#B0B0B0',
                        'typography_typography' => 'custom',
                        'typography_font_family' => 'Vazirmatn',
                        'typography_font_weight' => '500',
                        'typography_font_size' => ['unit' => 'px', 'size' => 15],
                    ]);
                }, $nav_links)),

                // CTA button
                $this->make_container([
                    'content_width'    => 'full_width',
                    'flex_direction'   => 'row',
                    'flex_align'       => 'center',
                    '_is_hidden'       => ['desktop' => false, 'tablet' => true, 'mobile' => true],
                ], [
                    $this->make_widget('button', [
                        'text'     => 'مشاوره رایگان',
                        'link'     => ['url' => '#contact'],
                        'button_type' => '',
                        'background_color' => '#0C8C7C',
                        'button_text_color' => '#FFFFFF',
                        'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                        'text_padding' => ['unit' => 'px', 'top' => '10', 'right' => '24', 'bottom' => '10', 'left' => '24', 'isLinked' => false],
                        'button_typography_typography' => 'custom',
                        'button_typography_font_family' => 'Vazirmatn',
                        'button_typography_font_weight' => '600',
                        'button_typography_font_size' => ['unit' => 'px', 'size' => 14],
                    ]),
                ]),

                // Hamburger (mobile only)
                $this->make_container([
                    'content_width'    => 'full_width',
                    'flex_direction'   => 'row',
                    'flex_align'       => 'center',
                    '_is_hidden'       => ['desktop' => true, 'tablet' => false, 'mobile' => false],
                ], [
                    $this->make_widget('icon', [
                        'selected_icon' => ['value' => 'fas fa-bars', 'library' => 'fa-solid'],
                        'align'   => 'left',
                        'icon_color' => '#FFFFFF',
                        'icon_size' => ['unit' => 'px', 'size' => 24],
                    ]),
                ]),
            ]),
        ];
    }

    private function create_header() {
        $content = $this->get_header_content();
        $post_id = $this->create_elementor_post('Header', 'publish', $content);
        return $post_id;
    }

    /* ============================================================
       FOOTER TEMPLATE
       ============================================================ */
    private function get_footer_content() {
        return [
            // Main footer container
            $this->make_container([
                'background_color'  => '#060907',
                'padding'           => ['unit' => 'px', 'top' => '70', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
            ], [
                // Top row - 3 columns
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'row',
                    'flex_wrap'         => 'wrap',
                    'gap'               => ['size' => 0, 'unit' => 'px'],
                    'padding'           => ['unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '50', 'left' => '24', 'isLinked' => false],
                    'border_border'     => 'solid',
                    'border_width'      => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false],
                    'border_color'      => '#1A2420',
                ], [
                    // Col 1: Brand
                    $this->make_container([
                        'content_width'   => 'full_width',
                        'flex_direction'  => 'column',
                        'width'           => ['unit' => '%', 'size' => 33],
                        'padding'         => ['unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                    ], [
                        $this->make_widget('heading', [
                            'title'  => '<span style="color:#0C8C7C;">ارگانیکلی</span>',
                            'header_size' => 'h4',
                            'title_color' => '#FFFFFF',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_weight' => '700',
                            'typography_font_size' => ['unit' => 'px', 'size' => 22],
                        ]),
                        $this->make_widget('text-editor', [
                            'editor' => '<p style="color:#9CA3AF;font-size:14px;line-height:2;">آژانس دیجیتال مارکتینگ ارگانیکلی، شریک قابل اعتماد شما در مسیر رشد دیجیتال کسب‌وکارتان.</p>',
                        ]),
                    ]),

                    // Col 2: Quick links
                    $this->make_container([
                        'content_width'   => 'full_width',
                        'flex_direction'  => 'column',
                        'width'           => ['unit' => '%', 'size' => 33],
                        'padding'         => ['unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false],
                    ], [
                        $this->make_widget('heading', [
                            'title'  => 'لینک‌های سریع',
                            'header_size' => 'h4',
                            'title_color' => '#FFFFFF',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_weight' => '700',
                            'typography_font_size' => ['unit' => 'px', 'size' => 18],
                        ]),
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                ['text' => 'خانه',     'link' => ['url' => '/'], 'selected_icon' => ['value' => '', 'library' => '']],
                                ['text' => 'خدمات ما',  'link' => ['url' => '/services'], 'selected_icon' => ['value' => '', 'library' => '']],
                                ['text' => 'درباره ما', 'link' => ['url' => '/about'], 'selected_icon' => ['value' => '', 'library' => '']],
                                ['text' => 'تماس با ما', 'link' => ['url' => '/contact'], 'selected_icon' => ['value' => '', 'library' => '']],
                            ],
                            'text_color' => '#9CA3AF',
                            'hover_color' => '#0C8C7C',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_size' => ['unit' => 'px', 'size' => 14],
                            'space_between' => ['unit' => 'px', 'size' => 10],
                        ]),
                    ]),

                    // Col 3: Contact
                    $this->make_container([
                        'content_width'   => 'full_width',
                        'flex_direction'  => 'column',
                        'width'           => ['unit' => '%', 'size' => 33],
                        'padding'         => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '24', 'isLinked' => false],
                    ], [
                        $this->make_widget('heading', [
                            'title'  => 'تماس با ما',
                            'header_size' => 'h4',
                            'title_color' => '#FFFFFF',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_weight' => '700',
                            'typography_font_size' => ['unit' => 'px', 'size' => 18],
                        ]),
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                [
                                    'text' => '۰۹۳۷۳۳۲۵۷۴۹',
                                    'link' => ['url' => 'tel:09373325749'],
                                    'selected_icon' => ['value' => 'fas fa-phone-alt', 'library' => 'fa-solid'],
                                ],
                                [
                                    'text' => 'info@organicly.ir',
                                    'link' => ['url' => 'mailto:info@organicly.ir'],
                                    'selected_icon' => ['value' => 'fas fa-envelope', 'library' => 'fa-solid'],
                                ],
                                [
                                    'text' => 'تهران',
                                    'link' => ['url' => '#'],
                                    'selected_icon' => ['value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid'],
                                ],
                            ],
                            'icon_color' => '#0C8C7C',
                            'text_color' => '#9CA3AF',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_size' => ['unit' => 'px', 'size' => 14],
                            'space_between' => ['unit' => 'px', 'size' => 14],
                        ]),
                    ]),
                ]),

                // Bottom row
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'row',
                    'flex_justify'      => 'space-between',
                    'flex_align'        => 'center',
                    'padding'           => ['unit' => 'px', 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'isLinked' => false],
                ], [
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;font-size:13px;margin:0;">© ۱۴۰۵ ارگانیکلی. تمامی حقوق محفوظ است.</p>',
                    ]),
                    $this->make_widget('social-icons', [
                        'social_icon' => [
                            ['link' => ['#' => '#'], 'selected_icon' => ['value' => 'fab fa-telegram', 'library' => 'fa-brands']],
                            ['link' => ['#' => '#'], 'selected_icon' => ['value' => 'fab fa-instagram', 'library' => 'fa-brands']],
                            ['link' => ['#' => '#'], 'selected_icon' => ['value' => 'fab fa-whatsapp', 'library' => 'fa-brands']],
                        ],
                        'icon_primary_color' => '#9CA3AF',
                        'icon_hover_color'   => '#0C8C7C',
                        'icon_bg_hover_color' => 'transparent',
                        'border_color'       => '#1A2420',
                    ]),
                ]),
            ]),
        ];

        return $this->create_elementor_post('Footer', 'publish', $content);
    }

    /* ============================================================
       HEADER/FOOTER DISPLAY CONDITIONS
       ============================================================ */
    private function set_header_footer_conditions($header_id, $footer_id) {
        // Set Elementor header/footer conditions
        $header_conditions = [
            'include' => [
                ['type' => 'page', 'id' => 'all'],
            ],
        ];
        update_post_meta($header_id, '_elementor_conditions', $header_conditions);
        update_post_meta($header_id, '_elementor_template_type', 'header');

        $footer_conditions = [
            'include' => [
                ['type' => 'page', 'id' => 'all'],
            ],
        ];
        update_post_meta($footer_id, '_elementor_conditions', $footer_conditions);
        update_post_meta($footer_id, '_elementor_template_type', 'footer');
    }

    /* ============================================================
       HOMEPAGE
       ============================================================ */
    private function get_home_hero_content() {
        return [
            // HOMEPAGE HERO SECTION
            $this->make_container([
                'background_background'   => 'classic',
                'background_color'        => '#0B0F0D',
                'min_height'              => ['unit' => 'vh', 'size' => 100],
                'flex_direction'          => 'column',
                'flex_justify'            => 'center',
                'flex_align'              => 'stretch',
                'padding'                 => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true],
                'overflow'                => 'hidden',
            ], [
                // Inner content container
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'column',
                    'flex_align'        => 'stretch',
                    'z_index'           => 1,
                    'padding'           => ['unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false],
                ], [
                    // Green accent line
                    $this->make_widget('divider', [
                        'width'       => ['unit' => 'px', 'size' => 60, 'isLinked' => false],
                        'height'      => ['unit' => 'px', 'size' => 4, 'isLinked' => false],
                        'weight'      => ['unit' => 'px', 'size' => 4, 'isLinked' => true],
                        'color'       => '#0C8C7C',
                        'align'       => 'right',
                    ]),

                    // Main heading
                    $this->make_widget('heading', [
                        'title'          => 'کسب‌وکارت رو<br><span style="color:#0C8C7C;">ارگانیک</span> رشد بده',
                        'header_size'    => 'h1',
                        'title_color'    => '#FFFFFF',
                        'typography_typography' => 'custom',
                        'typography_font_family' => 'Vazirmatn',
                        'typography_font_weight' => '800',
                        'typography_font_size' => ['unit' => 'px', 'size' => 52],
                        'typography_line_height' => ['unit' => 'em', 'size' => 1.3],
                        '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false],
                    ]),

                    // Subtitle
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;font-size:18px;max-width:550px;line-height:2;">ما به کسب‌وکارها کمک می‌کنیم تا از طریق استراتژی‌های هوشمندانه دیجیتال مارکتینگ، به رشد پایدار و واقعی برسند — بدون وابستگی به تبلیغات پرهزینه.</p>',
                        '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '40', 'left' => '0', 'isLinked' => false],
                    ]),

                    // Button row
                    $this->make_container([
                        'content_width'    => 'full_width',
                        'flex_direction'   => 'row',
                        'flex_align'       => 'center',
                        'gap'              => ['size' => 16, 'unit' => 'px'],
                        'flex_wrap'        => 'wrap',
                    ], [
                        $this->make_widget('button', [
                            'text' => 'شروع کنید',
                            'link' => ['url' => '#contact-form'],
                            'button_type' => '',
                            'background_color' => '#0C8C7C',
                            'button_text_color' => '#FFFFFF',
                            'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                            'text_padding' => ['unit' => 'px', 'top' => '18', 'right' => '40', 'bottom' => '18', 'left' => '40', 'isLinked' => false],
                            'button_typography_typography' => 'custom',
                            'button_typography_font_family' => 'Vazirmatn',
                            'button_typography_font_weight' => '600',
                            'button_typography_font_size' => ['unit' => 'px', 'size' => 16],
                        ]),
                        $this->make_widget('button', [
                            'text' => 'خدمات ما',
                            'link' => ['url' => '/services'],
                            'button_type' => '',
                            'background_color' => 'transparent',
                            'button_text_color' => '#FFFFFF',
                            'border_border' => 'solid',
                            'border_width' => ['unit' => 'px', 'top' => '2', 'right' => '2', 'bottom' => '2', 'left' => '2', 'isLinked' => true],
                            'border_color' => 'rgba(255,255,255,0.25)',
                            'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                            'text_padding' => ['unit' => 'px', 'top' => '18', 'right' => '40', 'bottom' => '18', 'left' => '40', 'isLinked' => false],
                            'button_typography_typography' => 'custom',
                            'button_typography_font_family' => 'Vazirmatn',
                            'button_typography_font_weight' => '600',
                            'button_typography_font_size' => ['unit' => 'px', 'size' => 16],
                        ]),
                    ]),
                ]),
            ]),

            // ===== SERVICES SECTION =====
            $this->make_container([
                'background_color'  => '#0B0F0D',
                'padding'           => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
            ], [
                // Section header
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'column',
                    'flex_align'        => 'center',
                    'text_align'        => 'center',
                ], [
                    $this->make_widget('heading', [
                        'title'  => 'خدمات ما',
                        'header_size' => 'h2',
                        'title_color' => '#FFFFFF',
                        'typography_typography' => 'custom',
                        'typography_font_family' => 'Vazirmatn',
                        'typography_font_weight' => '700',
                        'typography_font_size' => ['unit' => 'px', 'size' => 36],
                    ]),
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;font-size:16px;">راهکارهای جامع دیجیتال مارکتینگ برای رشد کسب‌وکار شما</p>',
                        'text_align' => 'center',
                    ]),
                ]),

                // Services grid - row 1 (3 cards)
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'row',
                    'flex_wrap'         => 'wrap',
                    'padding'           => ['unit' => 'px', 'top' => '48', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                ], [
                    $this->make_service_card('fa-search',         'سئو و بهینه‌سازی',      'بهینه‌سازی سایت شما برای موتورهای جستجو تا در صفحه اول گوگل دیده شوید.'),
                    $this->make_service_card('fa-layer-group',    'تبلیغات گوگل',          'طراحی و مدیریت کمپین‌های تبلیغاتی گوگل ادز با بازگشت سرمایه بالا.'),
                    $this->make_service_card('fa-desktop',        'طراحی وب‌سایت وردپرسی', 'طراحی وب‌سایت‌های حرفه‌ای، سریع و واکنش‌گرا با وردپرس.'),
                ]),

                // Services grid - row 2 (2 cards)
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'row',
                    'flex_wrap'         => 'wrap',
                    'flex_justify'      => 'center',
                    'padding'           => ['unit' => 'px', 'top' => '24', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                ], [
                    $this->make_service_card('fa-mouse-pointer',  'تبلیغات کلیکی',         'مدیریت حرفه‌ای کمپین‌های PPC با بهینه‌سازی مداوم هزینه و نرخ تبدیل.'),
                    $this->make_service_card('fa-robot',          'اتوماسیون و هوش مصنوعی', 'پیاده‌سازی ابزارهای هوشمند AI برای خودکارسازی فرآیندهای بازاریابی.'),
                ]),
            ]),

            // ===== TESTIMONIALS =====
            $this->make_container([
                'background_color'  => '#0D1210',
                'padding'           => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
            ], [
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'column',
                    'flex_align'        => 'center',
                    'text_align'        => 'center',
                ], [
                    $this->make_widget('heading', [
                        'title'  => 'نظرات مشتریان',
                        'header_size' => 'h2',
                        'title_color' => '#FFFFFF',
                        'typography_typography' => 'custom',
                        'typography_font_family' => 'Vazirmatn',
                        'typography_font_weight' => '700',
                        'typography_font_size' => ['unit' => 'px', 'size' => 36],
                    ]),
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;font-size:16px;">تجربه همکاران ما از کار با ارگانیکلی</p>',
                    ]),
                ]),

                // Testimonial cards
                $this->make_container([
                    'content_width'     => 'boxed',
                    'boxed_width'       => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction'    => 'row',
                    'flex_wrap'         => 'wrap',
                    'padding'           => ['unit' => 'px', 'top' => '48', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                ], [
                    $this->make_testimonial_card('م', 'محمد اسدزاده',   'مدیر دارالترجمه',           'تیم ارگانیکلی با استراتژی سئوی حرفه‌ای‌شون ترافیک سایت ما رو در ۳ ماه به دو برابر رساندن.'),
                    $this->make_testimonial_card('س', 'سارا راحیل‌پور', 'مدیرعامل فروشگاه پوشاک',    'طراحی سایت فروشگاهی ما توسط تیم ارگانیکلی انجام شد. از کیفیت کار بسیار راضی هستم.'),
                    $this->make_testimonial_card('ع', 'علی‌رضا کمالی',  'مدیر برند مدیکال توریسم',    'کمپین تبلیغات گوگل ما توسط ارگانیکلی مدیریت می‌شه. ROI کمپین‌ها به‌طرز چشمگیری بهتر شده.'),
                ]),
            ]),

            // ===== CTA =====
            $this->make_container([
                'background_background' => 'classic',
                'background_color'      => '#0C8C7C',
                'padding'               => ['unit' => 'px', 'top' => '80', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
                'text_align'            => 'center',
            ], [
                $this->make_container([
                    'content_width'  => 'boxed',
                    'boxed_width'    => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction' => 'column',
                    'flex_align'     => 'center',
                    'text_align'     => 'center',
                ], [
                    $this->make_widget('heading', [
                        'title'       => 'آماده‌اید کسب‌وکارتان را متحول کنید؟',
                        'header_size' => 'h2',
                        'title_color' => '#FFFFFF',
                        'typography_typography' => 'custom',
                        'typography_font_family' => 'Vazirmatn',
                        'typography_font_weight' => '700',
                        'typography_font_size' => ['unit' => 'px', 'size' => 36],
                    ]),
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#FFFFFF;opacity:0.9;font-size:17px;max-width:500px;margin:0 auto 36px;">همین الان با ما تماس بگیرید و مشاوره رایگان دریافت کنید.</p>',
                    ]),
                    $this->make_widget('button', [
                        'text' => 'تماس با ما',
                        'link' => ['url' => '/contact'],
                        'button_type' => '',
                        'background_color' => '#FFFFFF',
                        'button_text_color' => '#1D1D1B',
                        'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                        'text_padding' => ['unit' => 'px', 'top' => '18', 'right' => '40', 'bottom' => '18', 'left' => '40', 'isLinked' => false],
                        'button_typography_typography' => 'custom',
                        'button_typography_font_family' => 'Vazirmatn',
                        'button_typography_font_weight' => '600',
                        'button_typography_font_size' => ['unit' => 'px', 'size' => 17],
                    ]),
                ]),
            ]),
        ];

        return $this->create_elementor_post('خانه', 'draft', $content);
    }

    /* ============================================================
       SERVICE CARD BUILDER
       ============================================================ */
    private function make_service_card($icon, $title, $description) {
        return $this->make_container([
            'width'              => ['unit' => '%', 'size' => 33],
            'background_color'   => '#111916',
            'border_border'      => 'solid',
            'border_width'       => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
            'border_color'       => '#1A2420',
            'border_radius'      => ['unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true],
            'padding'            => ['unit' => 'px', 'top' => '36', 'right' => '28', 'bottom' => '36', 'left' => '28', 'isLinked' => false],
            'flex_direction'     => 'column',
        ], [
            // Icon
            $this->make_widget('icon', [
                'selected_icon' => ['value' => 'fas ' . $icon, 'library' => 'fa-solid'],
                'align'         => 'right',
                'icon_color'    => '#0C8C7C',
                'icon_bg_color' => 'rgba(12,140,124,0.15)',
                'icon_bg_radius' => ['unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true],
                'icon_size'     => ['unit' => 'px', 'size' => 28],
                'icon_padding'  => ['unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true],
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false],
            ]),
            // Title
            $this->make_widget('heading', [
                'title'       => $title,
                'header_size' => 'h3',
                'title_color' => '#FFFFFF',
                'typography_typography' => 'custom',
                'typography_font_family' => 'Vazirmatn',
                'typography_font_weight' => '700',
                'typography_font_size' => ['unit' => 'px', 'size' => 20],
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '12', 'left' => '0', 'isLinked' => false],
            ]),
            // Description
            $this->make_widget('text-editor', [
                'editor' => '<p style="color:#9CA3AF;font-size:15px;line-height:1.9;">' . $description . '</p>',
            ]),
        ]);
    }

    /* ============================================================
       TESTIMONIAL CARD BUILDER
       ============================================================ */
    private function make_testimonial_card($initial, $name, $role, $quote) {
        $stars = str_repeat('<svg width="18" height="18" viewBox="0 0 24 24" fill="#E0A526"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>', 5);

        return $this->make_container([
            'width'              => ['unit' => '%', 'size' => 33],
            'background_color'   => '#111916',
            'border_border'      => 'solid',
            'border_width'       => ['unit' => 'px', 'top' => '1', 'right' => '4', 'bottom' => '1', 'left' => '1', 'isLinked' => false],
            'border_color'       => ['#1A2420, #0C8C7C, #1A2420, #1A2420'],
            'border_radius'      => ['unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true],
            'padding'            => ['unit' => 'px', 'top' => '32', 'right' => '28', 'bottom' => '32', 'left' => '28', 'isLinked' => false],
            'flex_direction'     => 'column',
        ], [
            // Stars
            $this->make_widget('text-editor', [
                'editor' => '<div style="display:flex;gap:4px;margin-bottom:16px;">' . $stars . '</div>',
            ]),
            // Quote
            $this->make_widget('text-editor', [
                'editor' => '<p style="color:#D1D5DB;font-size:15px;line-height:2;position:relative;padding-top:16px;">' . $quote . '</p>',
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false],
            ]),
            // Author
            $this->make_container([
                'flex_direction'  => 'row',
                'flex_align'      => 'center',
                'gap'             => ['size' => 14, 'unit' => 'px'],
            ], [
                // Avatar circle
                $this->make_widget('text-editor', [
                    'editor' => '<div style="width:48px;height:48px;border-radius:50%;background:rgba(12,140,124,0.15);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;color:#0C8C7C;">' . $initial . '</div>',
                ]),
                // Name & Role
                $this->make_widget('text-editor', [
                    'editor' => '<div><div style="font-weight:600;font-size:15px;color:#FFFFFF;">' . $name . '</div><div style="font-size:13px;color:#9CA3AF;">' . $role . '</div></div>',
                ]),
            ]),
        ]);
    }

    /* ============================================================
       SERVICES PAGE
       ============================================================ */
    private function create_services_page() {
        $services = [
            [
                'icon'  => 'fa-search',
                'title' => 'سئو و بهینه‌سازی',
                'desc'  => 'سئو یکی از مهم‌ترین سرمایه‌گذاری‌های دیجیتال برای کسب‌وکار شماست. ما با استفاده از تکنیک‌های روز سئوی کلاه‌سفید، سایت شما را به صفحه اول گوگل می‌رسانیم.',
                'bullets' => ['تحقیق و تحلیل کلمات کلیدی', 'بهینه‌سازی on-page و technical', 'لینک‌سازی و off-page SEO', 'تولید محتوای سئو شده', 'گزارش‌دهی ماهانه'],
            ],
            [
                'icon'  => 'fa-layer-group',
                'title' => 'تبلیغات گوگل',
                'desc'  => 'تبلیغات گوگل سریع‌ترین راه رسیدن به مشتریان هدفمند است. ما کمپین‌های شما را از صفر طراحی و مدیریت می‌کنیم.',
                'bullets' => ['طراحی استراتژی کمپین', 'مدیریت و بهینه‌سازی روزانه', 'A/B Testing', 'گزارش‌دهی شفاف و تحلیل ROI'],
            ],
            [
                'icon'  => 'fa-desktop',
                'title' => 'طراحی وب‌سایت وردپرسی',
                'desc'  => 'وب‌سایت شما ویترین دیجیتال کسب‌وکارتان است. ما وب‌سایت‌هایی طراحی می‌کنیم که حرفه‌ای، سریع و سئو بهینه باشند.',
                'bullets' => ['طراحی UI/UX اختصاصی', 'توسعه Responsive', 'بهینه‌سازی سرعت و عملکرد', 'پشتیبانی و بروزرسانی'],
            ],
            [
                'icon'  => 'fa-mouse-pointer',
                'title' => 'تبلیغات کلیکی',
                'desc'  => 'تبلیغات کلیکی (PPC) ابزاری قدرتمند برای جذب ترافیک فوری و هدفمند به سایت شماست.',
                'bullets' => ['کمپین‌های Google Ads و Bing', 'تبلیغات شبکه‌های اجتماعی', 'ریتارگتینگ و ریمارکتینگ', 'بهینه‌سازی مداوم هزینه‌ها'],
            ],
            [
                'icon'  => 'fa-robot',
                'title' => 'اتوماسیون و هوش مصنوعی',
                'desc'  => 'با پیاده‌سازی ابزارهای اتوماسیون و هوش مصنوعی، فرآیندهای بازاریابی خود را خودکار کنید.',
                'bullets' => ['اتوماسیون ایمیل مارکتینگ', 'چت‌بات هوشمند و پشتیبانی AI', 'تحلیل داده و پیش‌بینی رفتار', 'اتوماسیون فرآیندهای فروش'],
            ],
        ];

        $content = [];

        // Page hero
        $content[] = $this->make_container([
            'background_background' => 'classic',
            'background_color'      => '#0B0F0D',
            'padding'               => ['unit' => 'px', 'top' => '160', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'boxed_width'    => ['size' => 1200, 'unit' => 'px'],
                'flex_direction' => 'column',
            ], [
                $this->make_widget('divider', [
                    'width'  => ['unit' => 'px', 'size' => 60, 'isLinked' => false],
                    'height' => ['unit' => 'px', 'size' => 4, 'isLinked' => false],
                    'color'  => '#0C8C7C',
                    'align'  => 'right',
                ]),
                $this->make_widget('heading', [
                    'title'  => 'خدمات ما',
                    'header_size' => 'h1',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom',
                    'typography_font_family' => 'Vazirmatn',
                    'typography_font_weight' => '800',
                    'typography_font_size' => ['unit' => 'px', 'size' => 48],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#9CA3AF;font-size:17px;margin-top:16px;">مجموعه‌ای کامل از راهکارهای دیجیتال مارکتینگ</p>',
                ]),
            ]),
        ]);

        // Service detail blocks
        foreach ($services as $i => $s) {
            $bg = ($i % 2 === 0) ? '#0B0F0D' : '#0D1210';
            $bullets_html = '';
            foreach ($s['bullets'] as $b) {
                $bullets_html .= '<li style="display:flex;align-items:center;gap:10px;margin-bottom:10px;color:#D1D5DB;font-size:15px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0C8C7C" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> ' . $b . '</li>';
            }

            $content[] = $this->make_container([
                'background_color'  => $bg,
                'padding'           => ['unit' => 'px', 'top' => '60', 'right' => '0', 'bottom' => '60', 'left' => '0', 'isLinked' => false],
                'border_border'     => 'solid',
                'border_width'      => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false],
                'border_color'      => '#1A2420',
            ], [
                $this->make_container([
                    'content_width'  => 'boxed',
                    'boxed_width'    => ['size' => 1200, 'unit' => 'px'],
                    'flex_direction' => 'row',
                    'flex_align'     => 'center',
                ], [
                    // Text column
                    $this->make_container([
                        'width'          => ['unit' => '%', 'size' => 55],
                        'flex_direction' => 'column',
                        'padding'        => ['unit' => 'px', 'top' => '0', 'right' => '30', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                    ], [
                        $this->make_widget('icon', [
                            'selected_icon' => ['value' => 'fas ' . $s['icon'], 'library' => 'fa-solid'],
                            'icon_color'    => '#0C8C7C',
                            'icon_bg_color' => 'rgba(12,140,124,0.15)',
                            'icon_bg_radius' => ['unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true],
                            'icon_size'     => ['unit' => 'px', 'size' => 28],
                            'icon_padding'  => ['unit' => 'px', 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'isLinked' => true],
                            '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false],
                        ]),
                        $this->make_widget('heading', [
                            'title'  => $s['title'],
                            'header_size' => 'h3',
                            'title_color' => '#FFFFFF',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Vazirmatn',
                            'typography_font_weight' => '700',
                            'typography_font_size' => ['unit' => 'px', 'size' => 24],
                            '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '16', 'left' => '0', 'isLinked' => false],
                        ]),
                        $this->make_widget('text-editor', [
                            'editor' => '<p style="color:#9CA3AF;font-size:15px;line-height:2;margin-bottom:20px;">' . $s['desc'] . '</p>',
                        ]),
                        $this->make_widget('text-editor', [
                            'editor' => '<ul style="list-style:none;padding:0;margin:0;">' . $bullets_html . '</ul>',
                        ]),
                    ]),
                    // Image placeholder column
                    $this->make_container([
                        'width'          => ['unit' => '%', 'size' => 45],
                        'min_height'     => ['unit' => 'px', 'size' => 300],
                        'background_color' => '#111916',
                        'border_border'  => 'solid',
                        'border_width'   => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
                        'border_color'   => '#1A2420',
                        'border_radius'  => ['unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true],
                        'flex_align'     => 'center',
                        'text_align'     => 'center',
                    ], [
                        $this->make_widget('text-editor', [
                            'editor' => '<p style="color:#9CA3AF;font-size:14px;">تصویر سرویس</p>',
                        ]),
                    ]),
                ]),
            ]);
        }

        // CTA
        $content[] = $this->make_container([
            'background_color'  => '#0C8C7C',
            'padding'           => ['unit' => 'px', 'top' => '80', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
            'text_align'        => 'center',
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'column',
                'flex_align'     => 'center',
                'text_align'     => 'center',
            ], [
                $this->make_widget('heading', [
                    'title'  => 'کسب‌وکارت رو ارگانیک رشد بده',
                    'header_size' => 'h2',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom',
                    'typography_font_family' => 'Vazirmatn',
                    'typography_font_weight' => '700',
                    'typography_font_size' => ['unit' => 'px', 'size' => 32],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#FFFFFF;opacity:0.9;font-size:16px;margin-bottom:30px;">همین الان مشاوره رایگان دریافت کنید.</p>',
                ]),
                $this->make_widget('button', [
                    'text' => 'شروع کنید',
                    'link' => ['url' => '/contact'],
                    'button_type' => '',
                    'background_color' => '#FFFFFF',
                    'button_text_color' => '#1D1D1B',
                    'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                    'text_padding' => ['unit' => 'px', 'top' => '18', 'right' => '40', 'bottom' => '18', 'left' => '40', 'isLinked' => false],
                    'button_typography_typography' => 'custom',
                    'button_typography_font_family' => 'Vazirmatn',
                    'button_typography_font_weight' => '600',
                    'button_typography_font_size' => ['unit' => 'px', 'size' => 16],
                ]),
            ]),
        ]);

        return $this->create_elementor_post('خدمات ما', 'draft', $content);
    }

    /* ============================================================
       ABOUT PAGE
       ============================================================ */
    private function create_about_page() {
        $content = [];

        // Hero
        $content[] = $this->make_container([
            'background_background' => 'classic',
            'background_color'      => '#0B0F0D',
            'padding'               => ['unit' => 'px', 'top' => '160', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'column',
            ], [
                $this->make_widget('divider', [
                    'width'  => ['unit' => 'px', 'size' => 60], 'height' => ['unit' => 'px', 'size' => 4],
                    'color' => '#0C8C7C', 'align' => 'right',
                ]),
                $this->make_widget('heading', [
                    'title' => 'درباره ما', 'header_size' => 'h1',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom',
                    'typography_font_family' => 'Vazirmatn',
                    'typography_font_weight' => '800',
                    'typography_font_size' => ['unit' => 'px', 'size' => 48],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#9CA3AF;font-size:17px;margin-top:16px;">ما تیمی هستیم که به رشد ارگانیک کسب‌وکارها باور داریم</p>',
                ]),
            ]),
        ]);

        // Story section
        $content[] = $this->make_container([
            'background_color' => '#0B0F0D',
            'padding'          => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'row',
                'flex_align'     => 'center',
            ], [
                $this->make_container([
                    'width'          => ['unit' => '%', 'size' => 55],
                    'flex_direction' => 'column',
                    'padding'        => ['unit' => 'px', 'top' => '0', 'right' => '30', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                ], [
                    $this->make_widget('divider', [
                        'width' => ['unit' => 'px', 'size' => 60], 'height' => ['unit' => 'px', 'size' => 4],
                        'color' => '#0C8C7C', 'align' => 'right',
                        '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false],
                    ]),
                    $this->make_widget('heading', [
                        'title' => 'داستان ما', 'header_size' => 'h2',
                        'title_color' => '#FFFFFF',
                        'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                        'typography_font_size' => ['unit' => 'px', 'size' => 30],
                        '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false],
                    ]),
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;line-height:2;margin-bottom:16px;">ارگانیکلی با یک باور ساده شکل گرفت: کسب‌وکارها لایق رشد واقعی و پایدار هستند.</p><p style="color:#9CA3AF;line-height:2;margin-bottom:16px;">ما تیمی از متخصصان بازاریابی دیجیتال هستیم که سال‌ها تجربه در حوزه‌های سئو، تبلیغات آنلاین، طراحی وب و اتوماسیون داریم.</p><p style="color:#9CA3AF;line-height:2;">نام «ارگانیکلی» از فلسفه ما نشأت گرفت: رشدی که واقعی، پایدار و بدون وابستگی مصنوعی باشد.</p>',
                    ]),
                ]),
                $this->make_container([
                    'width'             => ['unit' => '%', 'size' => 45],
                    'min_height'        => ['unit' => 'px', 'size' => 350],
                    'background_color'  => '#111916',
                    'border_border'     => 'solid',
                    'border_width'      => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
                    'border_color'      => '#1A2420',
                    'border_radius'     => ['unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true],
                    'flex_align'        => 'center',
                    'text_align'        => 'center',
                ], [
                    $this->make_widget('text-editor', [
                        'editor' => '<p style="color:#9CA3AF;font-size:14px;">تصویر تیم ارگانیکلی</p>',
                    ]),
                ]),
            ]),
        ]);

        // Stats
        $content[] = $this->make_container([
            'background_color' => '#0D1210',
            'padding'          => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'row',
                'flex_wrap'      => 'wrap',
                'flex_justify'   => 'center',
                'text_align'     => 'center',
            ], [
                $this->make_stat_card('۱۰۰+', 'پروژه موفق'),
                $this->make_stat_card('۵۰+',  'مشتری راضی'),
                $this->make_stat_card('۵+',   'سال تجربه'),
            ]),
        ]);

        // Values
        $content[] = $this->make_container([
            'background_color' => '#0B0F0D',
            'padding'          => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'column',
                'flex_align'     => 'center',
                'text_align'     => 'center',
            ], [
                $this->make_widget('heading', [
                    'title' => 'ارزش‌های ما', 'header_size' => 'h2',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                    'typography_font_size' => ['unit' => 'px', 'size' => 36],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#9CA3AF;font-size:16px;margin-bottom:48px;">اصولی که در تمام کارهایمان رعایت می‌کنیم</p>',
                ]),
            ]),
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'row',
                'flex_wrap'      => 'wrap',
            ], [
                $this->make_value_card('fa-shield-alt', 'شفافیت',      'گزارش‌دهی شفاف و صادقانه. شما همیشه می‌دانید بودجه‌تان کجا صرف شده.'),
                $this->make_value_card('fa-chart-line', 'نتیجه‌محور',    'ما به اعداد و نتایج واقعی متعهدیم. هر استراتژی با هدف مشخص طراحی می‌شود.'),
                $this->make_value_card('fa-lightbulb',  'خلاقیت',       'راه‌حل‌های خلاقانه و متفاوت برای هر کسب‌وکار.'),
                $this->make_value_card('fa-users',      'تعهد',         'ما شریک تجاری شما هستیم. موفقیت شما، موفقیت ماست.'),
            ]),
        ]);

        // Team
        $content[] = $this->make_container([
            'background_color' => '#0D1210',
            'padding'          => ['unit' => 'px', 'top' => '100', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'column',
                'flex_align'     => 'center',
                'text_align'     => 'center',
            ], [
                $this->make_widget('heading', [
                    'title' => 'تیم ما', 'header_size' => 'h2',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                    'typography_font_size' => ['unit' => 'px', 'size' => 36],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#9CA3AF;font-size:16px;margin-bottom:48px;">متخصصانی که با انرژی و تجربه در کنار شما هستند</p>',
                ]),
            ]),
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'row',
                'flex_wrap'      => 'wrap',
                'text_align'     => 'center',
            ], [
                $this->make_team_card('م', 'محمد', 'مدیر پروژه'),
                $this->make_team_card('س', 'سارا', 'کارشناس سئو'),
                $this->make_team_card('ع', 'علی',  'طراح وب'),
            ]),
        ]);

        // CTA
        $content[] = $this->make_container([
            'background_color' => '#0C8C7C',
            'padding'          => ['unit' => 'px', 'top' => '80', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
            'text_align'       => 'center',
        ], [
            $this->make_container([
                'content_width' => 'boxed', 'flex_direction' => 'column', 'flex_align' => 'center', 'text_align' => 'center',
            ], [
                $this->make_widget('heading', [
                    'title' => 'با ما همکاری کنید', 'header_size' => 'h2', 'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                    'typography_font_size' => ['unit' => 'px', 'size' => 32],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#FFF;opacity:0.9;font-size:16px;margin-bottom:30px;">آماده‌اید کسب‌وکارتان را به سطح بعدی برسانید؟</p>',
                ]),
                $this->make_widget('button', [
                    'text' => 'تماس با ما', 'link' => ['url' => '/contact'],
                    'button_type' => '', 'background_color' => '#FFFFFF', 'button_text_color' => '#1D1D1B',
                    'border_radius' => ['unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true],
                    'text_padding' => ['unit' => 'px', 'top' => '18', 'right' => '40', 'bottom' => '18', 'left' => '40', 'isLinked' => false],
                    'button_typography_typography' => 'custom', 'button_typography_font_family' => 'Vazirmatn',
                    'button_typography_font_weight' => '600', 'button_typography_font_size' => ['unit' => 'px', 'size' => 16],
                ]),
            ]),
        ]);

        return $this->create_elementor_post('درباره ما', 'draft', $content);
    }

    /* ============================================================
       STAT & VALUE & TEAM CARD HELPERS
       ============================================================ */
    private function make_stat_card($number, $label) {
        return $this->make_container([
            'width' => ['unit' => '%', 'size' => 33],
            'background_color' => '#111916',
            'border_border' => 'solid', 'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
            'border_color' => '#1A2420', 'border_radius' => ['unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true],
            'padding' => ['unit' => 'px', 'top' => '36', 'right' => '24', 'bottom' => '36', 'left' => '24', 'isLinked' => false],
            'text_align' => 'center', 'flex_direction' => 'column', 'flex_align' => 'center',
        ], [
            $this->make_widget('heading', [
                'title' => $number, 'header_size' => 'h2', 'title_color' => '#0C8C7C',
                'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '800',
                'typography_font_size' => ['unit' => 'px', 'size' => 44],
            ]),
            $this->make_widget('text-editor', [
                'editor' => '<p style="color:#9CA3AF;margin-top:8px;">' . $label . '</p>',
            ]),
        ]);
    }

    private function make_value_card($icon, $title, $desc) {
        return $this->make_container([
            'width' => ['unit' => '%', 'size' => 25],
            'background_color' => '#111916',
            'border_border' => 'solid', 'border_width' => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
            'border_color' => '#1A2420', 'border_radius' => ['unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true],
            'padding' => ['unit' => 'px', 'top' => '36', 'right' => '24', 'bottom' => '36', 'left' => '24', 'isLinked' => false],
            'text_align' => 'center', 'flex_direction' => 'column', 'flex_align' => 'center',
        ], [
            $this->make_widget('icon', [
                'selected_icon' => ['value' => 'fas ' . $icon, 'library' => 'fa-solid'],
                'icon_color' => '#0C8C7C',
                'icon_bg_color' => 'rgba(12,140,124,0.15)', 'icon_bg_radius' => ['unit' => 'px', 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'isLinked' => true],
                'icon_size' => ['unit' => 'px', 'size' => 28],
                'icon_padding' => ['unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true],
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false],
            ]),
            $this->make_widget('heading', [
                'title' => $title, 'header_size' => 'h4', 'title_color' => '#FFFFFF',
                'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                'typography_font_size' => ['unit' => 'px', 'size' => 18],
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '10', 'left' => '0', 'isLinked' => false],
            ]),
            $this->make_widget('text-editor', [
                'editor' => '<p style="color:#9CA3AF;font-size:14px;line-height:1.9;">' . $desc . '</p>',
            ]),
        ]);
    }

    private function make_team_card($initial, $name, $role) {
        return $this->make_container([
            'width' => ['unit' => '%', 'size' => 33],
            'text_align' => 'center', 'flex_direction' => 'column', 'flex_align' => 'center',
            'padding' => ['unit' => 'px', 'top' => '0', 'right' => '16', 'bottom' => '0', 'left' => '16', 'isLinked' => false],
        ], [
            $this->make_widget('text-editor', [
                'editor' => '<div style="width:120px;height:120px;border-radius:50%;background:rgba(12,140,124,0.15);border:3px solid #1A2420;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#0C8C7C;margin:0 auto 20px;">' . $initial . '</div>',
            ]),
            $this->make_widget('heading', [
                'title' => $name, 'header_size' => 'h4', 'title_color' => '#FFFFFF',
                'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                'typography_font_size' => ['unit' => 'px', 'size' => 18],
                '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '4', 'left' => '0', 'isLinked' => false],
            ]),
            $this->make_widget('text-editor', [
                'editor' => '<p style="color:#0C8C7C;font-size:14px;font-weight:500;">' . $role . '</p>',
            ]),
        ]);
    }

    /* ============================================================
       CONTACT PAGE
       ============================================================ */
    private function create_contact_page() {
        $content = [];

        // Hero
        $content[] = $this->make_container([
            'background_background' => 'classic',
            'background_color'      => '#0B0F0D',
            'padding'               => ['unit' => 'px', 'top' => '160', 'right' => '0', 'bottom' => '80', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width' => 'boxed', 'flex_direction' => 'column',
            ], [
                $this->make_widget('divider', [
                    'width' => ['unit' => 'px', 'size' => 60], 'height' => ['unit' => 'px', 'size' => 4],
                    'color' => '#0C8C7C', 'align' => 'right',
                ]),
                $this->make_widget('heading', [
                    'title' => 'تماس با ما', 'header_size' => 'h1',
                    'title_color' => '#FFFFFF',
                    'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '800',
                    'typography_font_size' => ['unit' => 'px', 'size' => 48],
                ]),
                $this->make_widget('text-editor', [
                    'editor' => '<p style="color:#9CA3AF;font-size:17px;margin-top:16px;">منتظر شنیدن صدای شما هستیم. همین الان پیام بدهید.</p>',
                ]),
            ]),
        ]);

        // Contact grid
        $content[] = $this->make_container([
            'background_color' => '#0B0F0D',
            'padding'          => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '100', 'left' => '0', 'isLinked' => false],
        ], [
            $this->make_container([
                'content_width'  => 'boxed',
                'flex_direction' => 'row',
                'flex_wrap'      => 'wrap',
            ], [
                // Form column
                $this->make_container([
                    'width'          => ['unit' => '%', 'size' => 60],
                    'flex_direction' => 'column',
                    'padding'        => ['unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '0', 'isLinked' => false],
                ], [
                    $this->make_widget('heading', [
                        'title' => 'پیام بگذارید', 'header_size' => 'h3',
                        'title_color' => '#FFFFFF',
                        'typography_typography' => 'custom', 'typography_font_family' => 'Vazirmatn', 'typography_font_weight' => '700',
                        'typography_font_size' => ['unit' => 'px', 'size' => 24],
                        '_margin' => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false],
                    ]),
                    // WPForms shortcode placeholder
                    $this->make_widget('text-editor', [
                        'editor' => '<div style="background:#111916;border:1px solid #1A2420;border-radius:12px;padding:24px;text-align:center;color:#9CA3AF;"><p style="margin:0;">🔍 WPForms shortcode placeholder</p><p style="margin:8px 0 0;font-size:13px;">Create your form in WPForms, then paste the shortcode here:<br><code>[wpforms id="YOUR_FORM_ID"]</code></p></div>',
                    ]),
                ]),

                // Info column
                $this->make_container([
                    'width'          => ['unit' => '%', 'size' => 40],
                    'flex_direction' => 'column',
                    'padding'        => ['unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '24', 'isLinked' => false],
                ], [
                    $this->make_container([
                        'background_color' => '#111916',
                        'border_border'    => 'solid',
                        'border_width'     => ['unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true],
                        'border_color'     => '#1A2420',
                        'border_radius'    => ['unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true],
                        'padding'          => ['unit' => 'px', 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'isLinked' => false],
                        'flex_direction'   => 'column',
                    ], [
                        // Phone
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                ['text' => '<strong>تلفن</strong><br>۰۹۳۷۳۳۲۵۷۴۹', 'link' => ['url' => 'tel:09373325749'], 'selected_icon' => ['value' => 'fas fa-phone-alt', 'library' => 'fa-solid']],
                            ],
                            'icon_color' => '#0C8C7C', 'text_color' => '#D1D5DB',
                            'typography_font_family' => 'Vazirmatn', 'typography_font_size' => ['unit' => 'px', 'size' => 15],
                            'space_between' => ['unit' => 'px', 'size' => 20],
                        ]),
                        // Email
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                ['text' => '<strong>ایمیل</strong><br>info@organicly.ir', 'link' => ['url' => 'mailto:info@organicly.ir'], 'selected_icon' => ['value' => 'fas fa-envelope', 'library' => 'fa-solid']],
                            ],
                            'icon_color' => '#0C8C7C', 'text_color' => '#D1D5DB',
                            'typography_font_family' => 'Vazirmatn', 'typography_font_size' => ['unit' => 'px', 'size' => 15],
                            'space_between' => ['unit' => 'px', 'size' => 20],
                        ]),
                        // Address
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                ['text' => '<strong>آدرس</strong><br>تهران', 'link' => ['url' => '#'], 'selected_icon' => ['value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid']],
                            ],
                            'icon_color' => '#0C8C7C', 'text_color' => '#D1D5DB',
                            'typography_font_family' => 'Vazirmatn', 'typography_font_size' => ['unit' => 'px', 'size' => 15],
                            'space_between' => ['unit' => 'px', 'size' => 20],
                        ]),
                        // Hours
                        $this->make_widget('icon-list', [
                            'icon_list' => [
                                ['text' => '<strong>ساعات کاری</strong><br>شنبه تا پنج‌شنبه — ۹ صبح تا ۶ عصر', 'link' => ['url' => '#'], 'selected_icon' => ['value' => 'fas fa-clock', 'library' => 'fa-solid']],
                            ],
                            'icon_color' => '#0C8C7C', 'text_color' => '#D1D5DB',
                            'typography_font_family' => 'Vazirmatn', 'typography_font_size' => ['unit' => 'px', 'size' => 15],
                            'space_between' => ['unit' => 'px', 'size' => 20],
                        ]),
                    ]),
                ]),
            ]),
        ]);

        return $this->create_elementor_post('تماس با ما', 'draft', $content);
    }

    /* ============================================================
       NAVIGATION MENU
       ============================================================ */
    private function create_menu($home_id, $services_id, $about_id, $contact_id) {
        $menu_name = 'منوی اصلی';

        // Check if menu exists
        $menu_exists = wp_get_nav_menu_object($menu_name);

        if (!$menu_exists) {
            $menu_id = wp_create_nav_menu($menu_name, ['slug' => 'main-menu']);
        } else {
            $menu_id = $menu_exists->term_id;
        }

        $items = [
            ['title' => 'خانه',       'url' => get_permalink($home_id),     'object_id' => $home_id],
            ['title' => 'خدمات ما',   'url' => get_permalink($services_id), 'object_id' => $services_id],
            ['title' => 'درباره ما',  'url' => get_permalink($about_id),    'object_id' => $about_id],
            ['title' => 'تماس با ما', 'url' => get_permalink($contact_id),  'object_id' => $contact_id],
        ];

        foreach ($items as $item) {
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'     => $item['title'],
                'menu-item-url'       => $item['url'],
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $item['object_id'],
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ]);
        }

        // Set as primary menu
        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    /* ============================================================
       STATIC HOMEPAGE
       ============================================================ */
    private function set_static_homepage($home_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
    }

    /* ============================================================
       ASTRA FULL WIDTH
       ============================================================ */
    private function set_astra_fullwidth() {
        // Set all pages to full width content layout
        $pages = get_posts(['post_type' => 'page', 'numberposts' => -1, 'post_status' => 'publish']);
        foreach ($pages as $page) {
            update_post_meta($page->ID, 'siteorigin-page-settings', ['layout' => 'full-width']);
            // Also try Astra-specific meta
            update_post_meta($page->ID, 'astra-settings', serialize(['site-post-title' => 'full-width-container-contained']));
        }
    }

    /* ============================================================
       GET LOGO URL
       ============================================================ */
    private function get_logo_url() {
        // Try to find logo-new11.png in uploads
        $upload_dir = wp_upload_dir();
        $possible_paths = [
            $upload_dir['basedir'] . '/logo-new11.png',
            $upload_dir['basedir'] . '/logo-new22.png',
        ];

        foreach ($possible_paths as $path) {
            if (file_exists($path)) {
                return $upload_dir['baseurl'] . '/' . basename($path);
            }
        }

        // Try plugin directory
        $plugin_dir = plugin_dir_path(__FILE__);
        // Check if logo exists in plugin's parent directory
        $parent_dir = dirname($plugin_dir);
        foreach (['logo-new11.png', 'logo-new22.png'] as $logo) {
            if (file_exists($parent_dir . $logo)) {
                // Copy to uploads
                $dest = $upload_dir['basedir'] . '/' . $logo;
                if (!file_exists($dest)) {
                    @copy($parent_dir . $logo, $dest);
                }
                return $upload_dir['baseurl'] . '/' . $logo;
            }
        }

        // Fallback: use site logo or placeholder
        return '';
    }
}

// Initialize
new Organicly_Builder();
