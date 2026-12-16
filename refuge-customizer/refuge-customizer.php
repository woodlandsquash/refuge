<?php
/**
 * Plugin Name:       Refuge Customizer
 * Description:       Interactive extensions for Refuge Outreach Services. Place Close the Gap with [close_the_gap_animation].
 * Version:           2.0.0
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

define('REFUGE_CUSTOMIZER_VERSION', '2.0.0');
define('REFUGE_CUSTOMIZER_FILE', __FILE__);
define('REFUGE_CUSTOMIZER_URL', plugin_dir_url(__FILE__));
define('REFUGE_CUSTOMIZER_PATH', plugin_dir_path(__FILE__));

require_once REFUGE_CUSTOMIZER_PATH . 'includes/extensions.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/content.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/render.php';
require_once REFUGE_CUSTOMIZER_PATH . 'includes/settings.php';

function refuge_customizer_register_assets() {
    if (!wp_style_is('refuge-customizer-close-the-gap', 'registered')) {
        wp_register_style(
            'refuge-customizer-close-the-gap',
            REFUGE_CUSTOMIZER_URL . 'assets/css/close-the-gap.css',
            array(),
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
}

function refuge_customizer_enqueue_assets() {
    refuge_customizer_register_assets();
    wp_enqueue_style('refuge-customizer-close-the-gap');
    wp_enqueue_script('refuge-customizer-close-the-gap');
}

/**
 * @param mixed $content Post or layout content.
 */
function refuge_customizer_content_has_shortcode($content) {
    if (!is_string($content) || $content === '') {
        return false;
    }

    if (shortcode_exists('close_the_gap_animation') && has_shortcode($content, 'close_the_gap_animation')) {
        return true;
    }

    return false !== strpos($content, '[close_the_gap_animation')
        || false !== strpos($content, '&#91;close_the_gap_animation');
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

    if (refuge_customizer_content_has_shortcode($post->post_content)) {
        refuge_customizer_enqueue_assets();
    }
}
add_action('wp_enqueue_scripts', 'refuge_customizer_enqueue_for_main_query');

function refuge_customizer_print_late_style() {
    if (!wp_style_is('refuge-customizer-close-the-gap', 'enqueued') || wp_style_is('refuge-customizer-close-the-gap', 'done')) {
        return;
    }

    wp_print_styles('refuge-customizer-close-the-gap');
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

    refuge_customizer_enqueue_assets();
    return refuge_customizer_render_close_the_gap();
}
add_shortcode('close_the_gap_animation', 'refuge_customizer_close_the_gap_shortcode');

/**
 * Save the built-in copy and the default preview switches once.
 */
function refuge_customizer_activate() {
    if (get_option('refuge_customizer_close_the_gap', null) === null) {
        add_option('refuge_customizer_close_the_gap', refuge_customizer_close_the_gap_defaults());
    }

    if (get_option('refuge_customizer_admin_preview', null) === null) {
        $preview = array();
        foreach (refuge_customizer_extensions() as $slug => $extension) {
            $preview[$slug] = !empty($extension['show_in_admin_preview']) ? '1' : '0';
        }
        add_option('refuge_customizer_admin_preview', $preview);
    }
}
register_activation_hook(REFUGE_CUSTOMIZER_FILE, 'refuge_customizer_activate');
