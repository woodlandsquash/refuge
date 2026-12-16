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

function refuge_customizer_render_hero_title() {
    $hero = refuge_customizer_hero_title_content();

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/hero-title.php';
    return (string) ob_get_clean();
}
