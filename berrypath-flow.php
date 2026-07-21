<?php
/**
 * Plugin Name: BerryPath Guided Selling Flows for WooCommerce
 * Plugin URI: https://www.berrypath.eu/integrations/woocommerce
 * Description: Add no-code product finders and guided selling to WooCommerce product, category, and content pages.
 * Version: 1.0.1
 * Author: BerryPath
 * Author URI: https://www.berrypath.eu
 * Developer: BerryPath
 * Developer URI: https://www.berrypath.eu
 * License: MIT
 * License URI: https://opensource.org/license/mit/
 * Text Domain: berrypath-flow
 * Domain Path: /languages
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * WC tested up to: 10.9
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('before_woocommerce_init', static function (): void {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
            'custom_order_tables',
            __FILE__,
            true
        );
    }
});

if (!function_exists('berrypath_flow_locate_template')) {
    function berrypath_flow_locate_template(string $template_name): string
    {
        $template_name = ltrim($template_name, '/');
        $theme_template = locate_template(['berrypath-flow/' . $template_name]);

        if ($theme_template !== '') {
            return $theme_template;
        }

        return plugin_dir_path(__FILE__) . 'templates/' . $template_name;
    }
}

if (!function_exists('berrypath_flow_render_template')) {
    function berrypath_flow_render_template(string $template_name, array $args = []): void
    {
        $template = apply_filters(
            'berrypath_flow_locate_template',
            berrypath_flow_locate_template($template_name),
            $template_name,
            $args
        );

        if (!is_string($template) || $template === '' || !is_readable($template)) {
            return;
        }

        extract($args, EXTR_SKIP);
        include $template;
    }
}

if (!function_exists('berrypath_flow_get_template_html')) {
    function berrypath_flow_get_template_html(string $template_name, array $args = []): string
    {
        ob_start();
        berrypath_flow_render_template($template_name, $args);

        return (string)ob_get_clean();
    }
}

final class BerryPath_Flow_Plugin
{
    private const VERSION = '1.0.1';
    private const OPTION_KEY = 'berrypath_flow_options';
    private const LOADER_HANDLE = 'berrypath-flow-loader';
    private const SUCCESS_HANDLE = 'berrypath-flow-success-pixel';
    private const STYLE_HANDLE = 'berrypath-flow-storefront';
    private const ADMIN_STYLE_HANDLE = 'berrypath-flow-admin';
    private const BLOCK_EDITOR_STYLE_HANDLE = 'berrypath-flow-block-editor';
    private const SCRIPT_URL = 'https://www.berrypath.eu/embed/berrypath.js';
    private const APP_URL = 'https://app.berrypath.eu';
    private const DOCS_URL = 'https://www.berrypath.eu/docs/woocommerce-plugin';

    private const PRODUCT_META = [
        'flow_uuid' => '_berrypath_flow_uuid',
        'display_type' => '_berrypath_flow_display_type',
        'title' => '_berrypath_flow_title',
        'description' => '_berrypath_flow_description',
        'cta_text' => '_berrypath_flow_cta_text',
        'market' => '_berrypath_flow_market',
    ];

    private const CATEGORY_META = [
        'flow_uuid' => 'berrypath_flow_uuid',
        'display_type' => 'berrypath_flow_display_type',
        'title' => 'berrypath_flow_title',
        'description' => 'berrypath_flow_description',
        'cta_text' => 'berrypath_flow_cta_text',
        'market' => 'berrypath_flow_market',
    ];

    private static ?self $instance = null;
    private bool $success_pixel_rendered = false;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        add_action('init', [$this, 'register_assets']);
        add_action('init', [$this, 'register_block']);
        add_shortcode('berrypath_flow', [$this, 'render_shortcode']);

        add_action('admin_menu', [$this, 'register_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'add_settings_link']);

        add_action('woocommerce_product_options_general_product_data', [$this, 'render_product_fields']);
        add_action('woocommerce_admin_process_product_object', [$this, 'save_product_fields']);

        add_action('product_cat_add_form_fields', [$this, 'render_category_add_fields']);
        add_action('product_cat_edit_form_fields', [$this, 'render_category_edit_fields']);
        add_action('created_product_cat', [$this, 'save_category_fields']);
        add_action('edited_product_cat', [$this, 'save_category_fields']);

        add_action('woocommerce_before_shop_loop', [$this, 'render_category_widget'], 6);
        add_action('woocommerce_single_product_summary', [$this, 'render_product_widget'], 35);
        add_action('woocommerce_thankyou', [$this, 'render_success_pixel'], 20);
        add_action('wp_footer', [$this, 'render_success_pixel_for_current_order'], 5);
        add_filter('script_loader_tag', [$this, 'add_loader_script_attributes'], 10, 3);
    }

    public function register_assets(): void
    {
        wp_register_style(
            self::STYLE_HANDLE,
            plugins_url('assets/css/berrypath-flow.css', __FILE__),
            [],
            self::VERSION
        );

        wp_register_script(
            self::LOADER_HANDLE,
            self::SCRIPT_URL,
            [],
            self::VERSION,
            true
        );

        wp_register_script(
            self::SUCCESS_HANDLE,
            false,
            [self::LOADER_HANDLE],
            self::VERSION,
            true
        );
    }

    public function register_block(): void
    {
        wp_register_style(
            self::BLOCK_EDITOR_STYLE_HANDLE,
            plugins_url('assets/css/block-editor.css', __FILE__),
            ['wp-edit-blocks'],
            self::VERSION
        );

        wp_register_script(
            'berrypath-flow-block-editor',
            plugins_url('assets/js/block.js', __FILE__),
            ['wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n'],
            self::VERSION,
            true
        );
        wp_set_script_translations(
            'berrypath-flow-block-editor',
            'berrypath-flow',
            plugin_dir_path(__FILE__) . 'languages'
        );

        register_block_type('berrypath/flow', [
            'api_version' => 3,
            'title' => __('BerryPath Guided Selling Flows', 'berrypath-flow'),
            'category' => 'widgets',
            'icon' => 'filter',
            'editor_script' => 'berrypath-flow-block-editor',
            'editor_style' => self::BLOCK_EDITOR_STYLE_HANDLE,
            'render_callback' => [$this, 'render_block'],
            'attributes' => [
                'flow' => ['type' => 'string', 'default' => ''],
                'type' => ['type' => 'string', 'default' => 'popup'],
                'title' => ['type' => 'string', 'default' => 'Need help choosing?'],
                'description' => ['type' => 'string', 'default' => 'Answer a few short questions and quickly find the product that fits you.'],
                'button' => ['type' => 'string', 'default' => 'Start the choice helper'],
                'market' => ['type' => 'string', 'default' => ''],
                'locale' => ['type' => 'string', 'default' => ''],
            ],
        ]);
    }

    public function register_settings_page(): void
    {
        $parent = class_exists('WooCommerce') ? 'woocommerce' : 'options-general.php';

        add_submenu_page(
            $parent,
            __('BerryPath Guided Selling Flows', 'berrypath-flow'),
            __('BerryPath Guided Selling', 'berrypath-flow'),
            'manage_options',
            'berrypath-flow',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings(): void
    {
        register_setting('berrypath_flow', self::OPTION_KEY, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize_options'],
            'default' => $this->default_options(),
        ]);

        add_settings_section(
            'berrypath_flow_main',
            __('Flow widget', 'berrypath-flow'),
            static function (): void {
                echo '<p>' . esc_html__('Set the defaults BerryPath uses when a product finder is placed in your store.', 'berrypath-flow') . '</p>';
            },
            'berrypath-flow'
        );

        $this->add_settings_field('enabled', __('Enable BerryPath', 'berrypath-flow'), 'render_checkbox_field');
        $this->add_settings_field('default_market', __('Default market code', 'berrypath-flow'), 'render_text_field');
        $this->add_settings_field('default_locale', __('Default locale', 'berrypath-flow'), 'render_text_field');
        $this->add_settings_field('product_id_source', __('Product ID source', 'berrypath-flow'), 'render_product_id_source_field');
        $this->add_settings_field('custom_field_key', __('Custom field key', 'berrypath-flow'), 'render_text_field');
        $this->add_settings_field('attribute_name', __('Product attribute name', 'berrypath-flow'), 'render_text_field');
        $this->add_settings_field('success_pixel_enabled', __('Enable success pixel', 'berrypath-flow'), 'render_checkbox_field');
    }

    private function add_settings_field(string $key, string $label, string $callback): void
    {
        add_settings_field(
            'berrypath_flow_' . $key,
            $label,
            [$this, $callback],
            'berrypath-flow',
            'berrypath_flow_main',
            ['key' => $key]
        );
    }

    public function add_settings_link(array $links): array
    {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            esc_url(admin_url('admin.php?page=berrypath-flow')),
            esc_html__('Settings', 'berrypath-flow')
        );

        array_unshift($links, $settings_link);

        $links[] = sprintf(
            '<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
            esc_url(self::DOCS_URL),
            esc_html__('Setup guide', 'berrypath-flow')
        );

        return $links;
    }

    public function enqueue_admin_assets(string $hook_suffix): void
    {
        if (substr_compare($hook_suffix, '_page_berrypath-flow', -strlen('_page_berrypath-flow')) !== 0) {
            return;
        }

        wp_enqueue_style(
            self::ADMIN_STYLE_HANDLE,
            plugins_url('assets/css/admin.css', __FILE__),
            [],
            self::VERSION
        );
    }

    public function sanitize_options($input): array
    {
        $input = is_array($input) ? $input : [];

        $product_id_source = sanitize_key((string)($input['product_id_source'] ?? 'product_id'));
        if (!array_key_exists($product_id_source, $this->product_id_source_options())) {
            $product_id_source = 'product_id';
        }

        return [
            'enabled' => !empty($input['enabled']) ? 'yes' : 'no',
            'default_market' => sanitize_text_field(wp_unslash((string)($input['default_market'] ?? ''))),
            'default_locale' => sanitize_text_field(wp_unslash((string)($input['default_locale'] ?? ''))),
            'product_id_source' => $product_id_source,
            'custom_field_key' => sanitize_key((string)($input['custom_field_key'] ?? '')),
            'attribute_name' => sanitize_title((string)($input['attribute_name'] ?? '')),
            'success_pixel_enabled' => !empty($input['success_pixel_enabled']) ? 'yes' : 'no',
        ];
    }

    public function render_settings_page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $options = $this->options();
        $enabled = ($options['enabled'] ?? 'yes') === 'yes';
        $tracking_enabled = ($options['success_pixel_enabled'] ?? 'yes') === 'yes';
        $identifier = (string)($options['product_id_source'] ?? 'product_id');
        $identifier_label = $this->product_id_source_options()[$identifier] ?? __('Product ID', 'berrypath-flow');
        $logo_url = plugins_url('assets/images/berrypath-mark.svg', __FILE__);

        echo '<div class="wrap berrypath-flow-admin">';
        echo '<section class="berrypath-flow-admin__hero">';
        echo '<div class="berrypath-flow-admin__hero-copy">';
        echo '<div class="berrypath-flow-admin__brand"><img src="' . esc_url($logo_url) . '" width="42" height="42" alt=""> <span>' . esc_html__('BerryPath Guided Selling Flows', 'berrypath-flow') . '</span></div>';
        echo '<h1>' . esc_html__('Guide shoppers to the right product.', 'berrypath-flow') . '</h1>';
        echo '<p class="berrypath-flow-admin__free-tier"><strong>' . esc_html__('New to BerryPath?', 'berrypath-flow') . '</strong>' . esc_html__('Start free with 1 flow and up to 2,500 products.', 'berrypath-flow') . '</p>';
        echo '<div class="berrypath-flow-admin__actions">';
        echo '<a class="button berrypath-flow-admin__button-primary" href="' . esc_url(self::APP_URL) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Open BerryPath', 'berrypath-flow') . '</a>';
        echo '<a class="button berrypath-flow-admin__button-secondary" href="' . esc_url(self::DOCS_URL) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Setup guide', 'berrypath-flow') . '</a>';
        echo '</div></div>';
        echo '<div class="berrypath-flow-admin__hero-path" aria-hidden="true"><span>1</span><i></i><span>2</span><i></i><span>3</span></div>';
        echo '</section>';

        echo '<section class="berrypath-flow-admin__steps" aria-label="' . esc_attr__('Quick setup', 'berrypath-flow') . '">';
        $steps = [
            [__('Build and publish', 'berrypath-flow'), __('Create your advice flow in BerryPath and publish it when it is ready.', 'berrypath-flow')],
            [__('Copy the BerryPath Flow UUID', 'berrypath-flow'), __('Find the UUID in BerryPath and paste it into a product, category, block, or shortcode.', 'berrypath-flow')],
            [__('Guide and improve', 'berrypath-flow'), __('Test the storefront experience and use assisted conversions to track impact.', 'berrypath-flow')],
        ];
        foreach ($steps as $index => [$title, $description]) {
            echo '<article><span class="berrypath-flow-admin__step-number">' . esc_html((string)($index + 1)) . '</span><div><h2>' . esc_html($title) . '</h2><p>' . esc_html($description) . '</p></div></article>';
        }
        echo '</section>';

        echo '<div class="berrypath-flow-admin__layout">';
        echo '<form class="berrypath-flow-admin__panel berrypath-flow-admin__settings" method="post" action="options.php">';
        echo '<div class="berrypath-flow-admin__panel-heading"><div><span class="berrypath-flow-admin__eyebrow">' . esc_html__('Store defaults', 'berrypath-flow') . '</span><h2>' . esc_html__('Integration settings', 'berrypath-flow') . '</h2></div></div>';
        settings_fields('berrypath_flow');
        do_settings_sections('berrypath-flow');
        submit_button(__('Save settings', 'berrypath-flow'));
        echo '</form>';

        echo '<aside class="berrypath-flow-admin__sidebar">';
        echo '<section class="berrypath-flow-admin__panel">';
        echo '<span class="berrypath-flow-admin__eyebrow">' . esc_html__('Status', 'berrypath-flow') . '</span><h2>' . esc_html__('Ready for your flow', 'berrypath-flow') . '</h2>';
        echo '<dl class="berrypath-flow-admin__status-list">';
        echo '<div><dt>' . esc_html__('Storefront widgets', 'berrypath-flow') . '</dt><dd class="' . ($enabled ? 'is-active' : 'is-inactive') . '">' . ($enabled ? esc_html__('Enabled', 'berrypath-flow') : esc_html__('Disabled', 'berrypath-flow')) . '</dd></div>';
        echo '<div><dt>' . esc_html__('Assisted conversions', 'berrypath-flow') . '</dt><dd class="' . ($tracking_enabled ? 'is-active' : 'is-inactive') . '">' . ($tracking_enabled ? esc_html__('Enabled', 'berrypath-flow') : esc_html__('Disabled', 'berrypath-flow')) . '</dd></div>';
        echo '<div><dt>' . esc_html__('Product matching', 'berrypath-flow') . '</dt><dd>' . esc_html($identifier_label) . '</dd></div>';
        echo '</dl></section>';

        echo '<section class="berrypath-flow-admin__panel">';
        echo '<span class="berrypath-flow-admin__eyebrow">' . esc_html__('Place a product finder', 'berrypath-flow') . '</span><h2>' . esc_html__('Choose the right page', 'berrypath-flow') . '</h2>';
        echo '<ul class="berrypath-flow-admin__placement-list">';
        echo '<li><strong>' . esc_html__('Product page', 'berrypath-flow') . '</strong><span>' . esc_html__('Edit a product and open Product data → General.', 'berrypath-flow') . '</span></li>';
        echo '<li><strong>' . esc_html__('Category page', 'berrypath-flow') . '</strong><span>' . esc_html__('Edit a product category and add its BerryPath Flow UUID.', 'berrypath-flow') . '</span></li>';
        echo '<li><strong>' . esc_html__('Content page', 'berrypath-flow') . '</strong><span>' . esc_html__('Insert the BerryPath Guided Selling Flows block or shortcode.', 'berrypath-flow') . '</span></li>';
        echo '</ul>';
        echo '<p class="berrypath-flow-admin__aside-action"><a href="' . esc_url(self::APP_URL) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Open BerryPath', 'berrypath-flow') . ' <span aria-hidden="true">↗</span></a></p>';
        echo '</section></aside></div>';
        echo '</div>';
    }

    public function render_checkbox_field(array $args): void
    {
        $key = (string)$args['key'];
        $options = $this->options();

        $descriptions = [
            'enabled' => __('Turn all BerryPath widgets on or off without removing their BerryPath Flow UUIDs.', 'berrypath-flow'),
            'success_pixel_enabled' => __('Record assisted order value and product identifiers on the WooCommerce thank-you page.', 'berrypath-flow'),
        ];

        printf(
            '<label class="berrypath-flow-admin__toggle"><input type="checkbox" name="%1$s[%2$s]" value="yes" %3$s> <span>%4$s</span></label>',
            esc_attr(self::OPTION_KEY),
            esc_attr($key),
            checked($options[$key] ?? 'no', 'yes', false),
            esc_html__('Enabled', 'berrypath-flow')
        );

        if (isset($descriptions[$key])) {
            echo '<p class="description">' . esc_html($descriptions[$key]) . '</p>';
        }
    }

    public function render_text_field(array $args): void
    {
        $key = (string)$args['key'];
        $options = $this->options();
        $description = '';

        if ($key === 'custom_field_key') {
            $description = __('Used when Product ID source is set to Custom field.', 'berrypath-flow');
        }

        if ($key === 'attribute_name') {
            $description = __('Used when Product ID source is set to Product attribute, for example color or pa_color.', 'berrypath-flow');
        }

        if ($key === 'default_market') {
            $description = __('Optional market code configured in BerryPath, for example nl or b2b.', 'berrypath-flow');
        }

        if ($key === 'default_locale') {
            $description = __('Optional widget locale, for example en-GB or nl-NL.', 'berrypath-flow');
        }

        printf(
            '<input type="text" class="regular-text" name="%1$s[%2$s]" value="%3$s">',
            esc_attr(self::OPTION_KEY),
            esc_attr($key),
            esc_attr((string)($options[$key] ?? ''))
        );

        if ($description !== '') {
            echo '<p class="description">' . esc_html($description) . '</p>';
        }
    }

    public function render_product_id_source_field(array $args): void
    {
        $key = (string)$args['key'];
        $options = $this->options();
        $current = (string)($options[$key] ?? 'product_id');

        printf('<select name="%s[%s]">', esc_attr(self::OPTION_KEY), esc_attr($key));
        foreach ($this->product_id_source_options() as $value => $label) {
            printf(
                '<option value="%s" %s>%s</option>',
                esc_attr($value),
                selected($current, $value, false),
                esc_html($label)
            );
        }
        echo '</select>';
        echo '<p class="description">' . esc_html__('Choose the WooCommerce value that matches the product identifier in your BerryPath dataset.', 'berrypath-flow') . '</p>';
    }

    public function render_product_fields(): void
    {
        echo '<div class="options_group">';
        wp_nonce_field('berrypath_flow_product', 'berrypath_flow_product_nonce');
        echo '<p class="form-field"><strong>' . esc_html__('BerryPath Guided Selling Flows', 'berrypath-flow') . '</strong></p>';

        woocommerce_wp_text_input([
            'id' => self::PRODUCT_META['flow_uuid'],
            'label' => __('BerryPath Flow UUID', 'berrypath-flow'),
            'description' => __('Paste the UUID of a published BerryPath flow to show product advice on this page.', 'berrypath-flow'),
            'desc_tip' => true,
        ]);

        woocommerce_wp_select([
            'id' => self::PRODUCT_META['display_type'],
            'label' => __('Display type', 'berrypath-flow'),
            'options' => $this->display_type_options(),
            'value' => get_post_meta(get_the_ID(), self::PRODUCT_META['display_type'], true) ?: 'popup',
        ]);

        woocommerce_wp_text_input([
            'id' => self::PRODUCT_META['title'],
            'label' => __('Title', 'berrypath-flow'),
            'placeholder' => __('Need help choosing?', 'berrypath-flow'),
        ]);

        woocommerce_wp_textarea_input([
            'id' => self::PRODUCT_META['description'],
            'label' => __('Description', 'berrypath-flow'),
            'placeholder' => __('Answer a few short questions and quickly find the product that fits you.', 'berrypath-flow'),
        ]);

        woocommerce_wp_text_input([
            'id' => self::PRODUCT_META['cta_text'],
            'label' => __('Button text', 'berrypath-flow'),
            'placeholder' => __('Start the choice helper', 'berrypath-flow'),
        ]);

        woocommerce_wp_text_input([
            'id' => self::PRODUCT_META['market'],
            'label' => __('Market override', 'berrypath-flow'),
            'description' => __('Optional. Falls back to the plugin default market code.', 'berrypath-flow'),
            'desc_tip' => true,
        ]);

        echo '</div>';
    }

    public function save_product_fields(WC_Product $product): void
    {
        if (
            !isset($_POST['berrypath_flow_product_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash((string)$_POST['berrypath_flow_product_nonce'])), 'berrypath_flow_product')
        ) {
            return;
        }

        if (!current_user_can('edit_product', $product->get_id())) {
            return;
        }

        foreach (self::PRODUCT_META as $key => $meta_key) {
            $value = isset($_POST[$meta_key]) ? sanitize_text_field(wp_unslash((string)$_POST[$meta_key])) : '';

            if ($key === 'description') {
                $value = isset($_POST[$meta_key]) ? sanitize_textarea_field(wp_unslash((string)$_POST[$meta_key])) : '';
            }

            if ($key === 'display_type' && !array_key_exists($value, $this->display_type_options())) {
                $value = 'popup';
            }

            $product->update_meta_data($meta_key, $value);
        }
    }

    public function render_category_add_fields(): void
    {
        wp_nonce_field('berrypath_flow_category', 'berrypath_flow_category_nonce');
        $this->render_category_fields();
    }

    public function render_category_edit_fields(WP_Term $term): void
    {
        wp_nonce_field('berrypath_flow_category', 'berrypath_flow_category_nonce');
        $this->render_category_fields($term);
    }

    private function render_category_fields(?WP_Term $term = null): void
    {
        $values = [];
        foreach (self::CATEGORY_META as $key => $meta_key) {
            $values[$key] = $term ? (string)get_term_meta($term->term_id, $meta_key, true) : '';
        }

        $values['display_type'] = $values['display_type'] ?: 'popup';

        $fields = [
            'flow_uuid' => [__('BerryPath Flow UUID', 'berrypath-flow'), 'text', ''],
            'display_type' => [__('Display type', 'berrypath-flow'), 'select', ''],
            'title' => [__('Title', 'berrypath-flow'), 'text', __('Need help choosing?', 'berrypath-flow')],
            'description' => [__('Description', 'berrypath-flow'), 'textarea', __('Answer a few short questions and quickly find the product that fits you.', 'berrypath-flow')],
            'cta_text' => [__('Button text', 'berrypath-flow'), 'text', __('Start the choice helper', 'berrypath-flow')],
            'market' => [__('Market override', 'berrypath-flow'), 'text', ''],
        ];

        foreach ($fields as $key => [$label, $type, $placeholder]) {
            $name = self::CATEGORY_META[$key];
            $value = $values[$key] ?? '';

            if ($term) {
                echo '<tr class="form-field term-berrypath-flow-wrap">';
                echo '<th scope="row"><label for="' . esc_attr($name) . '">' . esc_html($label) . '</label></th><td>';
            } else {
                echo '<div class="form-field term-berrypath-flow-wrap">';
                echo '<label for="' . esc_attr($name) . '">' . esc_html($label) . '</label>';
            }

            if ($type === 'select') {
                echo '<select id="' . esc_attr($name) . '" name="' . esc_attr($name) . '">';
                foreach ($this->display_type_options() as $option_value => $option_label) {
                    printf(
                        '<option value="%s" %s>%s</option>',
                        esc_attr($option_value),
                        selected($value, $option_value, false),
                        esc_html($option_label)
                    );
                }
                echo '</select>';
            } elseif ($type === 'textarea') {
                printf(
                    '<textarea id="%1$s" name="%1$s" rows="3" placeholder="%2$s">%3$s</textarea>',
                    esc_attr($name),
                    esc_attr($placeholder),
                    esc_textarea($value)
                );
            } else {
                printf(
                    '<input type="text" id="%1$s" name="%1$s" value="%2$s" placeholder="%3$s">',
                    esc_attr($name),
                    esc_attr($value),
                    esc_attr($placeholder)
                );
            }

            if ($key === 'flow_uuid') {
                echo '<p class="description">' . esc_html__('Paste the UUID of a published BerryPath flow to show product advice on this category page.', 'berrypath-flow') . '</p>';
            }

            echo $term ? '</td></tr>' : '</div>';
        }
    }

    public function save_category_fields(int $term_id): void
    {
        if (
            !isset($_POST['berrypath_flow_category_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash((string)$_POST['berrypath_flow_category_nonce'])), 'berrypath_flow_category')
        ) {
            return;
        }

        if (!current_user_can('manage_product_terms')) {
            return;
        }

        foreach (self::CATEGORY_META as $key => $meta_key) {
            $value = isset($_POST[$meta_key]) ? sanitize_text_field(wp_unslash((string)$_POST[$meta_key])) : '';

            if ($key === 'description') {
                $value = isset($_POST[$meta_key]) ? sanitize_textarea_field(wp_unslash((string)$_POST[$meta_key])) : '';
            }

            if ($key === 'display_type' && !array_key_exists($value, $this->display_type_options())) {
                $value = 'popup';
            }

            update_term_meta($term_id, $meta_key, $value);
        }
    }

    public function render_category_widget(): void
    {
        if (!$this->is_enabled() || !is_product_category()) {
            return;
        }

        $term = get_queried_object();
        if (!$term instanceof WP_Term) {
            return;
        }

        $flow = (string)get_term_meta($term->term_id, self::CATEGORY_META['flow_uuid'], true);
        if ($flow === '') {
            return;
        }

        $widget_args = [
            'flow' => $flow,
            'type' => get_term_meta($term->term_id, self::CATEGORY_META['display_type'], true) ?: 'popup',
            'title' => get_term_meta($term->term_id, self::CATEGORY_META['title'], true) ?: 'Need help choosing?',
            'description' => get_term_meta($term->term_id, self::CATEGORY_META['description'], true) ?: 'Answer a few short questions and quickly find the product that fits you.',
            'button' => get_term_meta($term->term_id, self::CATEGORY_META['cta_text'], true) ?: 'Start the choice helper',
            'market' => get_term_meta($term->term_id, self::CATEGORY_META['market'], true) ?: '',
            'class' => 'berrypath-flow-widget--category',
            'context' => 'category',
            'template' => 'category-widget.php',
            'term' => $term,
        ];

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Widget templates escape all dynamic values.
        echo $this->render_widget($widget_args);
    }

    public function render_product_widget(): void
    {
        if (!$this->is_enabled() || !function_exists('wc_get_product')) {
            return;
        }

        $berrypath_flow_product = $GLOBALS['product'] ?? null;
        if (!$berrypath_flow_product instanceof WC_Product) {
            $berrypath_flow_product = wc_get_product(get_the_ID());
        }

        if (!$berrypath_flow_product instanceof WC_Product) {
            return;
        }

        $flow = (string)$berrypath_flow_product->get_meta(self::PRODUCT_META['flow_uuid']);
        if ($flow === '') {
            return;
        }

        $widget_args = [
            'flow' => $flow,
            'type' => $berrypath_flow_product->get_meta(self::PRODUCT_META['display_type']) ?: 'popup',
            'title' => $berrypath_flow_product->get_meta(self::PRODUCT_META['title']) ?: 'Need help choosing?',
            'description' => $berrypath_flow_product->get_meta(self::PRODUCT_META['description']) ?: 'Answer a few short questions and quickly find the product that fits you.',
            'button' => $berrypath_flow_product->get_meta(self::PRODUCT_META['cta_text']) ?: 'Start the choice helper',
            'market' => $berrypath_flow_product->get_meta(self::PRODUCT_META['market']) ?: '',
            'product_id' => $this->get_product_identifier($berrypath_flow_product),
            'class' => 'berrypath-flow-widget--product',
            'context' => 'product',
            'template' => 'product-widget.php',
            'product' => $berrypath_flow_product,
        ];

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Widget templates escape all dynamic values.
        echo $this->render_widget($widget_args);
    }

    public function render_shortcode($atts): string
    {
        $atts = is_array($atts) ? $atts : [];

        $atts = shortcode_atts([
            'flow' => '',
            'type' => 'popup',
            'title' => 'Need help choosing?',
            'description' => 'Answer a few short questions and quickly find the product that fits you.',
            'button' => 'Start the choice helper',
            'market' => '',
            'locale' => '',
            'product_id' => '',
        ], $atts, 'berrypath_flow');

        return $this->render_widget($atts + [
            'class' => 'berrypath-flow-widget--content',
            'context' => 'content',
            'template' => 'content-widget.php',
        ]);
    }

    public function render_block(array $attributes): string
    {
        return $this->render_widget([
            'flow' => $attributes['flow'] ?? '',
            'type' => $attributes['type'] ?? 'popup',
            'title' => $attributes['title'] ?? 'Need help choosing?',
            'description' => $attributes['description'] ?? 'Answer a few short questions and quickly find the product that fits you.',
            'button' => $attributes['button'] ?? 'Start the choice helper',
            'market' => $attributes['market'] ?? '',
            'locale' => $attributes['locale'] ?? '',
            'class' => 'berrypath-flow-widget--content',
            'context' => 'content',
            'template' => 'content-widget.php',
        ]);
    }

    private function render_widget(array $args): string
    {
        if (!$this->is_enabled()) {
            return '';
        }

        $flow = $this->normalize_flow_token((string)($args['flow'] ?? ''));
        if ($flow === '') {
            return '';
        }

        $type = (string)($args['type'] ?? 'popup');
        if (!array_key_exists($type, $this->display_type_options())) {
            $type = 'popup';
        }

        $title = sanitize_text_field((string)($args['title'] ?? ''));
        $description = sanitize_textarea_field((string)($args['description'] ?? ''));
        $button = sanitize_text_field((string)($args['button'] ?? 'Start the choice helper'));
        $market = sanitize_text_field((string)($args['market'] ?? ''));
        $locale = sanitize_text_field((string)($args['locale'] ?? ''));
        $product_id = sanitize_text_field((string)($args['product_id'] ?? ''));
        $extra_class = sanitize_html_class((string)($args['class'] ?? ''));
        $context = sanitize_key((string)($args['context'] ?? 'widget'));
        $template = (string)($args['template'] ?? 'widget.php');
        $allowed_templates = ['widget.php', 'product-widget.php', 'category-widget.php', 'content-widget.php'];

        if (!in_array($template, $allowed_templates, true)) {
            $template = 'widget.php';
        }

        if ($market === '') {
            $market = (string)($this->options()['default_market'] ?? '');
        }

        if ($locale === '') {
            $locale = (string)($this->options()['default_locale'] ?? '');
        }

        wp_enqueue_style(self::STYLE_HANDLE);
        wp_enqueue_script(self::LOADER_HANDLE);

        $classes = ['berrypath-flow-widget', 'berrypath-flow-widget--' . $type];
        if ($extra_class !== '') {
            $classes[] = $extra_class;
        }

        $widget = [
            'flow' => $flow,
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'button' => $button,
            'market' => $market,
            'locale' => $locale,
            'product_id' => $product_id,
            'classes' => $classes,
            'context' => $context,
        ];

        $widget = apply_filters('berrypath_flow_widget_args', $widget, $args);
        $template = (string)apply_filters('berrypath_flow_widget_template', $template, $widget, $args);

        if (!in_array($template, $allowed_templates, true)) {
            $template = 'widget.php';
        }

        return berrypath_flow_get_template_html($template, [
            'widget' => $widget,
            'source_args' => $args,
        ]);
    }

    public function render_success_pixel(int $order_id): void
    {
        $this->enqueue_success_pixel_for_order($order_id);
    }

    public function render_success_pixel_for_current_order(): void
    {
        $request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash((string)$_SERVER['REQUEST_URI'])) : '';
        $endpoint_order_id = get_query_var('order-received');
        $is_order_received = $endpoint_order_id !== '' || strpos($request_uri, '/order-received/') !== false;

        if (!$is_order_received) {
            return;
        }

        $order_id = absint($endpoint_order_id);

        if ($order_id <= 0 && preg_match('#/order-received/([0-9]+)#', $request_uri, $matches) === 1) {
            $order_id = absint($matches[1]);
        }

        if ($order_id <= 0 && function_exists('wc_get_order_id_by_order_key')) {
            $order_key = '';

            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WooCommerce uses the order key in the read-only thank-you URL.
            if (isset($_GET['key'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Same read-only WooCommerce order key lookup as above.
                $order_key = sanitize_text_field(wp_unslash((string)$_GET['key']));
            }

            if ($order_key !== '') {
                $order_id = wc_get_order_id_by_order_key($order_key);
            }
        }

        if ($order_id <= 0) {
            return;
        }

        $this->enqueue_success_pixel_for_order($order_id);
    }

    private function enqueue_success_pixel_for_order(int $order_id): void
    {
        if ($this->success_pixel_rendered) {
            return;
        }

        if (!$this->is_enabled() || ($this->options()['success_pixel_enabled'] ?? 'yes') !== 'yes' || !function_exists('wc_get_order')) {
            return;
        }

        $order = wc_get_order($order_id);
        if (!$order instanceof WC_Order) {
            return;
        }

        $items = [];
        foreach ($order->get_items() as $item) {
            if (!$item instanceof WC_Order_Item_Product) {
                continue;
            }

            $product = $item->get_product();
            $product_id = $product instanceof WC_Product ? $this->get_product_identifier($product) : (string)$item->get_product_id();

            if ($product_id === '') {
                continue;
            }

            $items[] = ['product_id' => $product_id];
        }

        if ($items === []) {
            return;
        }

        $this->success_pixel_rendered = true;

        $payload = [
            'order_total' => (float)$order->get_total(),
            'items' => $items,
        ];

        $payload = apply_filters('berrypath_flow_success_pixel_payload', $payload, $order);

        if (!is_array($payload) || empty($payload['items'])) {
            return;
        }

        $payload_json = wp_json_encode($payload);
        if (!is_string($payload_json)) {
            return;
        }

        wp_enqueue_script(self::SUCCESS_HANDLE);
        wp_add_inline_script(
            self::SUCCESS_HANDLE,
            'window.BerryPath=window.BerryPath||{};window.BerryPath.q=window.BerryPath.q||[];window.BerryPath.conversion=window.BerryPath.conversion||function(order){window.BerryPath.q.push(["conversion",order]);};window.BerryPath.conversion(' . $payload_json . ');',
            'after'
        );
    }

    public function add_loader_script_attributes(string $tag, string $handle, string $src): string
    {
        if ($handle !== self::LOADER_HANDLE) {
            return $tag;
        }

        if (strpos($tag, 'data-berrypath-main=') !== false) {
            return $tag;
        }

        return str_replace('<script ', '<script async data-berrypath-main="1" ', $tag);
    }

    private function get_product_identifier(WC_Product $product): string
    {
        $options = $this->options();
        $source = (string)($options['product_id_source'] ?? 'product_id');
        $value = '';

        if ($source === 'sku') {
            $value = $product->get_sku();
        } elseif ($source === 'slug') {
            $value = $product->get_slug();
        } elseif ($source === 'name') {
            $value = $product->get_name();
        } elseif ($source === 'global_unique_id' && method_exists($product, 'get_global_unique_id')) {
            $value = (string)$product->get_global_unique_id();
        } elseif ($source === 'custom_field') {
            $key = (string)($options['custom_field_key'] ?? '');
            $value = $key !== '' ? (string)$product->get_meta($key) : '';
        } elseif ($source === 'attribute') {
            $attribute_name = (string)($options['attribute_name'] ?? '');
            $value = $attribute_name !== '' ? (string)$product->get_attribute($attribute_name) : '';
        } else {
            $value = (string)$product->get_id();
        }

        return $value !== '' ? $value : (string)$product->get_id();
    }

    private function normalize_flow_token(string $token): string
    {
        $token = trim($token);

        return preg_match('/^[a-z0-9-]{8,80}$/i', $token) === 1 ? $token : '';
    }

    private function is_enabled(): bool
    {
        return ($this->options()['enabled'] ?? 'yes') === 'yes';
    }

    private function options(): array
    {
        $options = get_option(self::OPTION_KEY, []);

        return array_merge($this->default_options(), is_array($options) ? $options : []);
    }

    private function default_options(): array
    {
        return [
            'enabled' => 'yes',
            'default_market' => '',
            'default_locale' => '',
            'product_id_source' => 'product_id',
            'custom_field_key' => '',
            'attribute_name' => '',
            'success_pixel_enabled' => 'yes',
        ];
    }

    private function display_type_options(): array
    {
        return [
            'popup' => __('Popup', 'berrypath-flow'),
            'sidebar' => __('Sidebar', 'berrypath-flow'),
            'inline' => __('Inline', 'berrypath-flow'),
        ];
    }

    private function product_id_source_options(): array
    {
        return [
            'product_id' => __('Product ID', 'berrypath-flow'),
            'sku' => __('SKU', 'berrypath-flow'),
            'slug' => __('Slug', 'berrypath-flow'),
            'name' => __('Product name', 'berrypath-flow'),
            'global_unique_id' => __('Global unique ID', 'berrypath-flow'),
            'custom_field' => __('Custom field', 'berrypath-flow'),
            'attribute' => __('Product attribute', 'berrypath-flow'),
        ];
    }
}

BerryPath_Flow_Plugin::instance();
