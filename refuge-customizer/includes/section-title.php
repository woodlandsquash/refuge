<?php
/**
 * Reusable section title — headline, underline markup, and side decorations.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_section_title_defaults() {
    return array(
        'text' => 'How can {{YOU}} join our work?',
        'subtitle' => '',
        'font_family' => 'zilla',
        'font_color' => '#1f2a44',
        'font_size' => '48',
        'show_stars' => true,
        'show_shine' => true,
        'underline_color' => '#d4a84b',
    );
}

/**
 * Allowed display fonts for the section title.
 *
 * @return array<string, string>
 */
function refuge_customizer_section_title_fonts() {
    return array(
        'zilla' => '"Zilla Slab", Georgia, serif',
        'heading' => 'var(--refuge-heading-font)',
        'georgia' => 'Georgia, "Times New Roman", serif',
        'serif' => 'ui-serif, Georgia, serif',
    );
}

/**
 * @param mixed $raw Saved option or form input.
 * @return array<string, mixed>
 */
function refuge_customizer_sanitize_section_title($raw) {
    $defaults = refuge_customizer_section_title_defaults();
    $clean = $defaults;
    if (!is_array($raw)) {
        return $defaults;
    }

    $clean['text'] = refuge_customizer_clean_line(isset($raw['text']) ? $raw['text'] : '');
    $clean['subtitle'] = refuge_customizer_clean_text(isset($raw['subtitle']) ? $raw['subtitle'] : '');

    $fonts = refuge_customizer_section_title_fonts();
    $font = isset($raw['font_family']) ? sanitize_key($raw['font_family']) : $defaults['font_family'];
    $clean['font_family'] = isset($fonts[$font]) ? $font : $defaults['font_family'];

    $color = isset($raw['font_color']) ? sanitize_hex_color($raw['font_color']) : '';
    $clean['font_color'] = $color ? $color : $defaults['font_color'];

    $underline = isset($raw['underline_color']) ? sanitize_hex_color($raw['underline_color']) : '';
    $clean['underline_color'] = $underline ? $underline : $defaults['underline_color'];

    $size = isset($raw['font_size']) ? absint($raw['font_size']) : 0;
    if ($size < 18) {
        $size = (int) $defaults['font_size'];
    }
    if ($size > 96) {
        $size = 96;
    }
    $clean['font_size'] = (string) $size;

    $clean['show_stars'] = false;
    if (array_key_exists('show_stars', $raw)) {
        $clean['show_stars'] = ($raw['show_stars'] === true || $raw['show_stars'] === 1 || $raw['show_stars'] === '1');
    }

    $clean['show_shine'] = false;
    if (array_key_exists('show_shine', $raw)) {
        $clean['show_shine'] = ($raw['show_shine'] === true || $raw['show_shine'] === 1 || $raw['show_shine'] === '1');
    }

    return $clean;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_section_title_content() {
    $saved = get_option('refuge_customizer_section_title', null);
    if (!is_array($saved)) {
        return refuge_customizer_section_title_defaults();
    }
    return refuge_customizer_sanitize_section_title($saved);
}

/**
 * Turn {{WORD}} markers into hand-drawn underline spans.
 *
 * @param string $text           Title with optional {{underline}} markers.
 * @param string $underline_color Hex color for the underline stroke.
 */
function refuge_customizer_section_title_html($text, $underline_color = '#d4a84b') {
    $text = (string) $text;
    if ($text === '') {
        return '';
    }

    $parts = preg_split('/\{\{([^{}]+)\}\}/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (!is_array($parts) || count($parts) === 0) {
        return esc_html($text);
    }

    $html = '';
    $underline = '<svg class="refuge-section-title__underline" viewBox="0 0 100 12" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        . '<path d="M2 8 C 18 2, 38 11, 52 6 S 82 2, 98 8" fill="none" stroke="' . esc_attr($underline_color) . '" stroke-width="3.5" stroke-linecap="round"/>'
        . '</svg>';

    foreach ($parts as $index => $part) {
        if ($part === '') {
            continue;
        }
        if ($index % 2 === 1) {
            $html .= '<span class="refuge-section-title__marked">'
                . esc_html($part)
                . $underline
                . '</span>';
        } else {
            $html .= esc_html($part);
        }
    }

    return $html;
}

/**
 * CSS font-family value for the saved font key.
 *
 * @param string $key Font key.
 */
function refuge_customizer_section_title_font_css($key) {
    $fonts = refuge_customizer_section_title_fonts();
    return isset($fonts[$key]) ? $fonts[$key] : $fonts['zilla'];
}

/**
 * Render the section title shortcode markup.
 */
function refuge_customizer_render_section_title() {
    static $instance = 0;
    $instance++;

    $refuge_section_title_id = 'refuge-section-title-' . $instance;
    $refuge_section_title = refuge_customizer_section_title_content();

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/section-title.php';
    return (string) ob_get_clean();
}

/**
 * Visible stand-in when the section title preview switch is off.
 */
function refuge_customizer_section_title_placeholder() {
    $content = refuge_customizer_section_title_content();
    $plain = preg_replace('/\{\{([^{}]+)\}\}/', '$1', (string) $content['text']);

    return '<div class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#3a4654;font:600 16px/1.35 Helvetica,Arial,sans-serif;text-align:left;">'
        . '<strong>Section Title</strong> is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.'
        . (trim((string) $plain) !== '' ? '<span style="display:block;margin-top:8px;font-weight:700;">' . esc_html($plain) . '</span>' : '')
        . '</div>';
}
