<?php
/**
 * Hero title text and markup.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array{above: string, underlined: string, yellow: string, below: string}
 */
function refuge_customizer_hero_title_defaults() {
    return array(
        'above' => "Help build a\ncommunity where",
        'underlined' => 'EVERYONE',
        'yellow' => 'thrives.',
        'below' => '',
    );
}

/**
 * @param mixed $raw Saved option or form input.
 * @return array{above: string, underlined: string, yellow: string, below: string}
 */
function refuge_customizer_sanitize_hero_title($raw) {
    $clean = array(
        'above' => '',
        'underlined' => '',
        'yellow' => '',
        'below' => '',
    );
    if (!is_array($raw)) {
        return $clean;
    }

    $clean['above'] = refuge_customizer_clean_text(isset($raw['above']) ? $raw['above'] : '');
    $clean['underlined'] = refuge_customizer_clean_line(isset($raw['underlined']) ? $raw['underlined'] : '');
    $clean['yellow'] = refuge_customizer_clean_line(isset($raw['yellow']) ? $raw['yellow'] : '');
    $clean['below'] = refuge_customizer_clean_text(isset($raw['below']) ? $raw['below'] : '');

    return $clean;
}

/**
 * @return array{above: string, underlined: string, yellow: string, below: string}
 */
function refuge_customizer_hero_title_content() {
    $saved = get_option('refuge_customizer_hero_title', null);
    if (!is_array($saved)) {
        return refuge_customizer_hero_title_defaults();
    }
    return refuge_customizer_sanitize_hero_title($saved);
}

/**
 * @param bool $builder True inside WordPress or Divi admin preview.
 */
function refuge_customizer_render_hero_title($builder = false) {
    $hero = refuge_customizer_hero_title_content();
    $refuge_hero_builder = (bool) $builder;

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/hero-title.php';
    return (string) ob_get_clean();
}

/**
 * Visible stand-in when the hero preview switch is off.
 */
function refuge_customizer_hero_title_placeholder() {
    $hero = refuge_customizer_hero_title_content();
    $parts = array();
    if (trim($hero['above']) !== '') {
        $parts[] = trim($hero['above']);
    }
    $highlight = trim(trim($hero['underlined']) . ' ' . trim($hero['yellow']));
    if ($highlight !== '') {
        $parts[] = $highlight;
    }
    if (trim($hero['below']) !== '') {
        $parts[] = trim($hero['below']);
    }

    return '<div class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#3a4654;font:600 16px/1.35 Helvetica,Arial,sans-serif;text-align:left;">'
        . '<strong>Hero Title</strong> is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.'
        . '<span style="display:block;margin-top:8px;font-weight:700;white-space:pre-line;">' . esc_html(implode("\n", $parts)) . '</span>'
        . '</div>';
}
