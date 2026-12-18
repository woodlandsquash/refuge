<?php
/**
 * Registered Refuge Customizer extensions.
 *
 * Add a future piece here. It gets a submenu page and a preview switch.
 * Point render_settings at a function that prints that piece’s fields.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, array{label: string, shortcode: string, show_in_admin_preview: bool, render_settings?: string}>
 */
function refuge_customizer_extensions() {
    return array(
        'close-the-gap-animation' => array(
            'label' => 'Close the Gap Animation',
            'shortcode' => 'close_the_gap_animation',
            'show_in_admin_preview' => false,
            'render_settings' => 'refuge_customizer_render_close_the_gap_fields',
        ),
        'hero-title' => array(
            'label' => 'Hero Title',
            'shortcode' => 'refuge_hero_title',
            'show_in_admin_preview' => true,
            'render_settings' => 'refuge_customizer_render_hero_title_fields',
        ),
        'our-programs' => array(
            'label' => 'Our Programs',
            'shortcode' => 'refuge_our_programs',
            'show_in_admin_preview' => true,
            'render_settings' => 'refuge_customizer_render_our_programs_fields',
        ),
        'section-title' => array(
            'label' => 'Section Titles',
            'shortcode' => 'refuge_section_title_{slug}',
            'show_in_admin_preview' => false,
            'render_settings' => 'refuge_customizer_render_section_title_fields',
        ),
        'join-path' => array(
            'label' => 'Join Path',
            'shortcode' => 'refuge_join_path',
            'show_in_admin_preview' => false,
            'render_settings' => 'refuge_customizer_render_join_path_fields',
        ),
    );
}

/**
 * @param string $slug Extension slug.
 * @return array{label: string, shortcode: string, show_in_admin_preview: bool, render_settings?: string}|null
 */
function refuge_customizer_extension($slug) {
    $extensions = refuge_customizer_extensions();
    return isset($extensions[$slug]) ? $extensions[$slug] : null;
}

/**
 * Whether this extension should render inside WordPress or Divi admin preview.
 *
 * Missing saved values use the extension default. Close the Gap defaults to off.
 *
 * @param string $slug Extension slug.
 */
function refuge_customizer_show_in_admin_preview($slug) {
    $extension = refuge_customizer_extension($slug);
    $default = $extension && !empty($extension['show_in_admin_preview']);
    $saved = get_option('refuge_customizer_admin_preview', null);
    if (!is_array($saved) || !array_key_exists($slug, $saved)) {
        return $default;
    }
    return $saved[$slug] === '1' || $saved[$slug] === 1 || $saved[$slug] === true;
}

/**
 * WordPress admin, the preview screen, the Customizer, and the Divi builder.
 */
function refuge_customizer_is_admin_preview() {
    if (is_admin()) {
        return true;
    }
    if (function_exists('is_customize_preview') && is_customize_preview()) {
        return true;
    }
    if (function_exists('is_preview') && is_preview()) {
        return true;
    }
    if (function_exists('et_core_is_fb_enabled') && et_core_is_fb_enabled()) {
        return true;
    }

    $flags = array('et_fb', 'et_pb_preview', 'et_bfb');
    foreach ($flags as $flag) {
        if (isset($_GET[$flag]) && (string) wp_unslash($_GET[$flag]) !== '' && (string) wp_unslash($_GET[$flag]) !== '0') {
            return true;
        }
    }

    return false;
}

/**
 * Front end always renders. Admin preview renders only when that extension's switch is on.
 *
 * @param string $slug Extension slug.
 */
function refuge_customizer_use_placeholder($slug) {
    return refuge_customizer_is_admin_preview() && !refuge_customizer_show_in_admin_preview($slug);
}

/**
 * @param string $slug Extension slug.
 */
function refuge_customizer_placeholder($slug) {
    $extension = refuge_customizer_extension($slug);
    $label = $extension ? $extension['label'] : 'This extension';

    return '<p class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#1f4762;font:600 15px/1.45 system-ui,sans-serif;">'
        . esc_html($label)
        . ' is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.</p>';
}

/**
 * Admin page slug for one extension.
 *
 * @param string $slug Extension slug.
 */
function refuge_customizer_admin_page($slug) {
    return 'refuge-customizer-' . $slug;
}
