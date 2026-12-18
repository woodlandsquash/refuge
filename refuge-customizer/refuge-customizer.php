<?php
/**
 * Plugin Name:       Refuge Customizer
 * Description:       Interactive extensions for Refuge Outreach Services. Place the hero title with [refuge_hero_title], Close the Gap with [close_the_gap_animation], Our Programs with [refuge_our_programs], section titles with [refuge_section_title_{slug}], and the join path with [refuge_join_path]. Forminator forms pick up the site styles automatically.
 * Version:           2.9.26
 * Author:            Refuge Outreach Services
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Text Domain:       refuge-customizer
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('REFUGE_CUSTOMIZER_VERSION', '2.9.26');
define('REFUGE_CUSTOMIZER_FILE', __FILE__);
define('REFUGE_CUSTOMIZER_URL', plugin_dir_url(__FILE__));
define('REFUGE_CUSTOMIZER_PATH', plugin_dir_path(__FILE__));

require_once REFUGE_CUSTOMIZER_PATH . 'includes/extensions.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/content.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/hero.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/programs.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/section-title.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/join-path.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/render.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/settings.php';

function refuge_customizer_register_assets() {
    if (!wp_style_is('refuge-customizer-tokens', 'registered')) {
        wp_register_style(
            'refuge-customizer-tokens',
            REFUGE_CUSTOMIZER_URL . 'assets/css/tokens.css',
            array(),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_style_is('refuge-customizer-close-the-gap', 'registered')) {
        wp_register_style(
            'refuge-customizer-close-the-gap',
            REFUGE_CUSTOMIZER_URL . 'assets/css/close-the-gap.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_script_is('refuge-customizer-close-the-gap', 'registered')) {
        wp_register_script(
            'refuge-customizer-close-the-gap',
            REFUGE_CUSTOMIZER_URL . 'assets/js/close-the-gap.js',
            array(),
            REFUGE_CUSTOMIZER_VERSION,
            true
        );
    }

    if (!wp_style_is('refuge-customizer-hero', 'registered')) {
        wp_register_style(
            'refuge-customizer-hero',
            REFUGE_CUSTOMIZER_URL . 'assets/css/hero-title.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_style_is('refuge-customizer-our-programs', 'registered')) {
        wp_register_style(
            'refuge-customizer-our-programs',
            REFUGE_CUSTOMIZER_URL . 'assets/css/our-programs.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_style_is('refuge-customizer-section-title', 'registered')) {
        wp_register_style(
            'refuge-customizer-section-title',
            REFUGE_CUSTOMIZER_URL . 'assets/css/section-title.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_style_is('refuge-customizer-join-path', 'registered')) {
        wp_register_style(
            'refuge-customizer-join-path',
            REFUGE_CUSTOMIZER_URL . 'assets/css/join-path.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_style_is('refuge-customizer-forminator', 'registered')) {
        wp_register_style(
            'refuge-customizer-forminator',
            REFUGE_CUSTOMIZER_URL . 'assets/css/forminator.css',
            array('refuge-customizer-tokens'),
            REFUGE_CUSTOMIZER_VERSION
        );
    }

    if (!wp_script_is('refuge-customizer-join-path', 'registered')) {
        wp_register_script(
            'refuge-customizer-join-path',
            REFUGE_CUSTOMIZER_URL . 'assets/js/join-path.js',
            array(),
            REFUGE_CUSTOMIZER_VERSION,
            true
        );
    }
}

function refuge_customizer_enqueue_close_the_gap_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-close-the-gap');
    wp_enqueue_script('refuge-customizer-close-the-gap');
}

function refuge_customizer_enqueue_hero_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-hero');
}

function refuge_customizer_enqueue_our_programs_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-our-programs');
}

function refuge_customizer_enqueue_section_title_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-section-title');
}

function refuge_customizer_enqueue_join_path_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-join-path');
    wp_enqueue_script('refuge-customizer-join-path');
}

/**
 * Forminator is active on this site (plugin loaded or listed as active).
 */
function refuge_customizer_forminator_present() {
    if (defined('FORMINATOR_VERSION') || class_exists('Forminator', false)) {
        return true;
    }

    $plugins = (array) get_option('active_plugins', array());
    if (is_multisite()) {
        $network = get_site_option('active_sitewide_plugins', array());
        if (is_array($network)) {
            $plugins = array_merge($plugins, array_keys($network));
        }
    }

    foreach ($plugins as $plugin) {
        if (is_string($plugin) && false !== strpos($plugin, 'forminator')) {
            return true;
        }
    }

    return false;
}

function refuge_customizer_enqueue_forminator_assets() {
    if (is_admin() || !refuge_customizer_forminator_present()) {
        return;
    }

    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-tokens');
    wp_enqueue_style('refuge-customizer-forminator');
}
add_action('wp_enqueue_scripts', 'refuge_customizer_enqueue_forminator_assets', 99);

/**
 * @param mixed  $content Post or layout content.
 * @param string $tag     Shortcode tag.
 */
function refuge_customizer_content_has_tag($content, $tag) {
    if (!is_string($content) || $content === '') {
        return false;
    }

    if (shortcode_exists($tag) && has_shortcode($content, $tag)) {
        return true;
    }

    return false !== strpos($content, '[' . $tag)
        || false !== strpos($content, '&#91;' . $tag);
}

function refuge_customizer_enqueue_for_main_query() {
    if (refuge_customizer_is_admin_preview()) {
        return;
    }
    if (!is_singular()) {
        return;
    }

    $post = get_queried_object();
    if (!$post instanceof WP_Post) {
        return;
    }

    if (refuge_customizer_content_has_tag($post->post_content, 'close_the_gap_animation')) {
        refuge_customizer_enqueue_close_the_gap_assets();
    }
    if (refuge_customizer_content_has_tag($post->post_content, 'refuge_hero_title')) {
        refuge_customizer_enqueue_hero_assets();
    }
    if (refuge_customizer_content_has_tag($post->post_content, 'refuge_our_programs')) {
        refuge_customizer_enqueue_our_programs_assets();
    }
    if (
        refuge_customizer_content_has_tag($post->post_content, 'refuge_section_title')
        || false !== strpos($post->post_content, '[refuge_section_title_')
        || false !== strpos($post->post_content, '&#91;refuge_section_title_')
    ) {
        refuge_customizer_enqueue_section_title_assets();
    }
    if (refuge_customizer_content_has_tag($post->post_content, 'refuge_join_path')) {
        refuge_customizer_enqueue_join_path_assets();
    }
}
add_action('wp_enqueue_scripts', 'refuge_customizer_enqueue_for_main_query');

function refuge_customizer_print_late_style() {
    $handles = array(
        'refuge-customizer-tokens',
        'refuge-customizer-close-the-gap',
        'refuge-customizer-hero',
        'refuge-customizer-our-programs',
        'refuge-customizer-section-title',
        'refuge-customizer-join-path',
        'refuge-customizer-forminator',
    );
    foreach ($handles as $handle) {
        if (wp_style_is($handle, 'enqueued') && !wp_style_is($handle, 'done')) {
            wp_print_styles($handle);
        }
    }
}
add_action('wp_footer', 'refuge_customizer_print_late_style', 1);

/**
 * [close_the_gap_animation]
 *
 * The published page always renders the scroll scene. WordPress and Divi
 * previews render a placeholder unless this extension's preview switch is on.
 */
function refuge_customizer_close_the_gap_shortcode() {
    if (refuge_customizer_use_placeholder('close-the-gap-animation')) {
        return refuge_customizer_placeholder('close-the-gap-animation');
    }

    refuge_customizer_enqueue_close_the_gap_assets();
    return refuge_customizer_render_close_the_gap();
}
add_shortcode('close_the_gap_animation', 'refuge_customizer_close_the_gap_shortcode');

/**
 * [refuge_hero_title]
 *
 * The published page always renders the title. WordPress and Divi previews
 * render a placeholder only when this extension's preview switch is off.
 */
function refuge_customizer_hero_title_shortcode() {
    if (refuge_customizer_use_placeholder('hero-title')) {
        return refuge_customizer_hero_title_placeholder();
    }

    refuge_customizer_enqueue_hero_assets();
    return refuge_customizer_render_hero_title(refuge_customizer_is_admin_preview());
}
add_shortcode('refuge_hero_title', 'refuge_customizer_hero_title_shortcode');

/**
 * [refuge_our_programs]
 *
 * The published page always renders the graphical cards. WordPress and Divi
 * previews render a placeholder only when this extension's preview switch is off.
 */
function refuge_customizer_our_programs_shortcode() {
    if (refuge_customizer_use_placeholder('our-programs')) {
        return refuge_customizer_our_programs_placeholder();
    }

    refuge_customizer_enqueue_our_programs_assets();
    return refuge_customizer_render_our_programs();
}
add_shortcode('refuge_our_programs', 'refuge_customizer_our_programs_shortcode');

/**
 * [refuge_section_title] / [refuge_section_title id="slug"]
 *
 * Prefer per-title shortcodes registered from admin slugs, e.g.
 * [refuge_section_title_join_our_work]. The bare tag still works and
 * renders the first title (or the id/slug attribute when set).
 */
add_shortcode('refuge_section_title', 'refuge_customizer_section_title_shortcode');

/**
 * [refuge_join_path]
 *
 * How-you-can-help winding path. No step numbers. Tags are optional per step.
 */
function refuge_customizer_join_path_shortcode() {
    if (refuge_customizer_use_placeholder('join-path')) {
        return refuge_customizer_join_path_placeholder();
    }

    refuge_customizer_enqueue_join_path_assets();
    return refuge_customizer_render_join_path();
}
add_shortcode('refuge_join_path', 'refuge_customizer_join_path_shortcode');

/**
 * Divi Code modules store shortcodes as text and sometimes as &#91; &#93;.
 * Run ours when that markup is still sitting in the module output.
 *
 * @param mixed $output      Module HTML.
 * @param mixed $render_slug Module slug, when Divi passes it.
 */
function refuge_customizer_render_builder_shortcodes($output, $render_slug = '') {
    static $running = false;
    unset($render_slug);
    if ($running || !is_string($output) || $output === '') {
        return $output;
    }

    $decoded = preg_replace(
        '/(?:&#0?91;|\[)\s*(refuge_hero_title|close_the_gap_animation|refuge_our_programs|refuge_section_title(?:_[a-z0-9_]+)?|refuge_join_path)\b([^\[\]]*?)(?:&#0?93;|\])/',
        '[$1$2]',
        $output
    );
    if (
        !is_string($decoded)
        || (
            strpos($decoded, '[refuge_hero_title') === false
            && strpos($decoded, '[close_the_gap_animation') === false
            && strpos($decoded, '[refuge_our_programs') === false
            && strpos($decoded, '[refuge_section_title') === false
            && strpos($decoded, '[refuge_join_path') === false
        )
    ) {
        return $output;
    }

    $running = true;
    $rendered = do_shortcode($decoded);
    $running = false;
    return $rendered;
}
add_filter('et_module_shortcode_output', 'refuge_customizer_render_builder_shortcodes', 20, 2);
add_filter('et_builder_render_layout', 'refuge_customizer_render_builder_shortcodes', 20);

/**
 * Save built-in copy the first time each option is missing.
 *
 * Already-active installs pick up a new extension here, because WordPress
 * does not run the activation hook again when files are replaced.
 */
function refuge_customizer_seed_options() {
    if (get_option('refuge_customizer_close_the_gap', null) === null) {
        add_option('refuge_customizer_close_the_gap', refuge_customizer_close_the_gap_defaults());
    }
    if (get_option('refuge_customizer_hero_title', null) === null) {
        add_option('refuge_customizer_hero_title', refuge_customizer_hero_title_defaults());
    }
    if (get_option('refuge_customizer_our_programs', null) === null) {
        add_option('refuge_customizer_our_programs', refuge_customizer_our_programs_defaults());
    }
    if (get_option('refuge_customizer_section_title', null) === null) {
        add_option('refuge_customizer_section_title', refuge_customizer_section_title_defaults());
    }
    if (get_option('refuge_customizer_join_path', null) === null) {
        add_option('refuge_customizer_join_path', refuge_customizer_join_path_defaults());
    }

    $preview = get_option('refuge_customizer_admin_preview', null);
    if (!is_array($preview)) {
        $preview = array();
        foreach (refuge_customizer_extensions() as $slug => $extension) {
            $preview[$slug] = !empty($extension['show_in_admin_preview']) ? '1' : '0';
        }
        add_option('refuge_customizer_admin_preview', $preview);
        return;
    }

    $changed = false;
    foreach (refuge_customizer_extensions() as $slug => $extension) {
        if (!array_key_exists($slug, $preview)) {
            $preview[$slug] = !empty($extension['show_in_admin_preview']) ? '1' : '0';
            $changed = true;
        }
    }

    // 2.9.4: Section Titles + Join Path do not render correctly in admin — force preview off once.
    if (get_option('refuge_customizer_preview_off_new_widgets', null) === null) {
        $preview['section-title'] = '0';
        $preview['join-path'] = '0';
        $changed = true;
        add_option('refuge_customizer_preview_off_new_widgets', '1');
    }

    if ($changed) {
        update_option('refuge_customizer_admin_preview', $preview);
    }

    // 2.9.16: the circle title names Refuge, not Harvest of Hope. Only replace the old default.
    if (get_option('refuge_customizer_stage_title_2916', null) === null) {
        $gap = get_option('refuge_customizer_close_the_gap', null);
        if (is_array($gap) && isset($gap['stage_title']) && $gap['stage_title'] === 'Why Does Harvest of Hope Exist') {
            $gap['stage_title'] = 'What Has Refuge Accomplished?';
            update_option('refuge_customizer_close_the_gap', $gap);
        }
        add_option('refuge_customizer_stage_title_2916', '1');
    }

    // 2.9.21: circle labels use the same title case as the opening slides, with no trailing period.
    // Only replace the old default wording.
    if (get_option('refuge_customizer_circle_case_2921', null) === null) {
        $gap = get_option('refuge_customizer_close_the_gap', null);
        if (is_array($gap) && isset($gap['beats']) && is_array($gap['beats'])) {
            $changed_gap = false;
            if (isset($gap['beats'][3]['label']) && $gap['beats'][3]['label'] === 'of our community supported') {
                $gap['beats'][3]['label'] = 'Of Our Community Supported';
                $changed_gap = true;
            }
            if (isset($gap['beats'][5]['label']) && $gap['beats'][5]['label'] === 'live below the poverty line.') {
                $gap['beats'][5]['label'] = 'Live Below The Poverty Line';
                $changed_gap = true;
            }
            if ($changed_gap) {
                update_option('refuge_customizer_close_the_gap', $gap);
            }
        }
        add_option('refuge_customizer_circle_case_2921', '1');
    }
}

function refuge_customizer_activate() {
    refuge_customizer_seed_options();
}
add_action('init', 'refuge_customizer_seed_options');
register_activation_hook(REFUGE_CUSTOMIZER_FILE, 'refuge_customizer_activate');
