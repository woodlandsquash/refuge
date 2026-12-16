<?php
/**
 * Plugin Name:       Harvest Story
 * Description:       Editable Harvest of Hope scroll stories. Add each one under Harvest Stories and place it with [harvest_story id="slug"].
 * Version:           1.1.0
 * Author:            Refuge Outreach Services
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Text Domain:       harvest-story
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

define('HARVEST_STORY_VERSION', '1.1.0');
define('HARVEST_STORY_FILE', __FILE__);
define('HARVEST_STORY_URL', plugin_dir_url(__FILE__));
define('HARVEST_STORY_PATH', plugin_dir_path(__FILE__));

require_once HARVEST_STORY_PATH . 'includes/content.php';
require_once HARVEST_STORY_PATH . 'includes/render.php';
require_once HARVEST_STORY_PATH . 'includes/post-type.php';
require_once HARVEST_STORY_PATH . 'includes/meta-box.php';

/**
 * Register the stylesheet and the footer script once.
 */
function harvest_story_register_assets() {
    if (!wp_style_is('harvest-story', 'registered')) {
        wp_register_style(
            'harvest-story',
            HARVEST_STORY_URL . 'assets/css/harvest-story.css',
            array(),
            HARVEST_STORY_VERSION
        );
    }

    if (!wp_script_is('harvest-story', 'registered')) {
        wp_register_script(
            'harvest-story',
            HARVEST_STORY_URL . 'assets/js/harvest-story.js',
            array(),
            HARVEST_STORY_VERSION,
            true
        );
    }
}

/**
 * Queue the story assets. Calling this more than once still prints them once.
 */
function harvest_story_enqueue_assets() {
    harvest_story_register_assets();
    wp_enqueue_style('harvest-story');
    wp_enqueue_script('harvest-story');
}

/**
 * Look for the shortcode in builder content, including a Divi Code module.
 *
 * @param mixed $content Post or layout content.
 */
function harvest_story_content_has_shortcode($content) {
    if (!is_string($content) || $content === '') {
        return false;
    }

    if (shortcode_exists('harvest_story') && has_shortcode($content, 'harvest_story')) {
        return true;
    }

    return false !== strpos($content, '[harvest_story')
        || false !== strpos($content, '&#91;harvest_story');
}

/**
 * Enqueue from the document head when the current page already contains the shortcode.
 * Divi keeps Code module contents in the page content, nested inside builder shortcodes.
 */
function harvest_story_enqueue_for_main_query() {
    if (!is_singular()) {
        return;
    }

    $post = get_queried_object();
    if (!$post instanceof WP_Post) {
        return;
    }

    if (harvest_story_content_has_shortcode($post->post_content)) {
        harvest_story_enqueue_assets();
    }
}
add_action('wp_enqueue_scripts', 'harvest_story_enqueue_for_main_query');

/**
 * Print the stylesheet if the shortcode rendered after wp_head.
 * Divi Theme Builder layouts are not always visible in post content at enqueue time.
 */
function harvest_story_print_late_style() {
    if (!wp_style_is('harvest-story', 'enqueued') || wp_style_is('harvest-story', 'done')) {
        return;
    }

    wp_print_styles('harvest-story');
}
add_action('wp_footer', 'harvest_story_print_late_style', 1);

/**
 * Print one story section.
 *
 * [harvest_story id="the-post-slug"] renders that published story.
 * With no id, the shortcode renders the story only when one story is published.
 * Each section initializes once. The scroll math is unchanged.
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 */
function harvest_story_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'id' => '',
        ),
        $atts,
        'harvest_story'
    );

    $post = harvest_story_resolve($atts['id']);
    if (!$post instanceof WP_Post) {
        return harvest_story_editor_note(is_string($post) ? $post : '');
    }

    harvest_story_enqueue_assets();
    return harvest_story_render_post($post);
}

/**
 * Register [harvest_story].
 */
function harvest_story_register_shortcode() {
    add_shortcode('harvest_story', 'harvest_story_shortcode');
}
add_action('init', 'harvest_story_register_shortcode');

/**
 * Register the story type and seed Harvest of Hope before the first admin screen.
 */
function harvest_story_activate() {
    harvest_story_register_post_type();
    harvest_story_maybe_seed();
    flush_rewrite_rules();
}
register_activation_hook(HARVEST_STORY_FILE, 'harvest_story_activate');

/**
 * Drop rewrite rules added for the story type.
 */
function harvest_story_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(HARVEST_STORY_FILE, 'harvest_story_deactivate');
