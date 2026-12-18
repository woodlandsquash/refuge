<?php
/**
 * Our Programs cards — content, markup, and illustration assets.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_our_programs_defaults() {
    return array(
        'cards' => array(
            array(
                'title' => 'Weekly Food Distribution',
                'description' => 'More than 2,000 meals a week: donated fresh produce plus USDA staples, shared with families in Concord’s Monument Corridor.',
                'badge_text' => 'NOW',
                'show_badge' => false,
                'cta_label' => 'Volunteer',
                'cta_url' => '#',
                'theme' => 'cream',
            ),
            array(
                'title' => 'Family Support Partnerships',
                'description' => 'We listen to neighbors and connect families with practical support and local partners, so everyday challenges can become stability.',
                'badge_text' => 'NOW',
                'show_badge' => false,
                'cta_label' => 'Learn More',
                'cta_url' => '#',
                'theme' => 'terracotta',
            ),
            array(
                'title' => 'Harvest Of Hope Market',
                'description' => 'A dedicated market for the next chapter of this work, after 15 years of weekly food distributions. We are getting a location ready to keep serving our neighbors.',
                'badge_text' => 'COMING SOON',
                'show_badge' => true,
                'cta_label' => 'Learn More',
                'cta_url' => '#',
                'theme' => 'forest',
            ),
        ),
    );
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_our_programs_empty() {
    $cards = array();
    $themes = array('cream', 'terracotta', 'forest');
    for ($i = 0; $i < 3; $i++) {
        $cards[] = array(
            'title' => '',
            'description' => '',
            'badge_text' => '',
            'show_badge' => false,
            'cta_label' => '',
            'cta_url' => '',
            'theme' => $themes[$i],
        );
    }

    return array('cards' => $cards);
}

/**
 * Allow full URLs, relative paths, and on-page hashes.
 *
 * @param mixed $value Raw URL.
 */
function refuge_customizer_our_programs_clean_url($value) {
    $value = is_scalar($value) ? trim((string) $value) : '';
    if ($value === '') {
        return '';
    }
    if (isset($value[0]) && $value[0] === '#') {
        return sanitize_text_field($value);
    }
    return esc_url_raw($value);
}

/**
 * @param mixed $raw Saved option or form input.
 * @return array<string, mixed>
 */
function refuge_customizer_sanitize_our_programs($raw) {
    $defaults = refuge_customizer_our_programs_defaults();
    $clean = refuge_customizer_our_programs_empty();
    if (!is_array($raw) || empty($raw['cards']) || !is_array($raw['cards'])) {
        return $defaults;
    }

    $themes = array('cream', 'terracotta', 'forest');
    for ($i = 0; $i < 3; $i++) {
        $card = isset($raw['cards'][$i]) && is_array($raw['cards'][$i]) ? $raw['cards'][$i] : array();
        $default = $defaults['cards'][$i];
        $theme = isset($card['theme']) ? sanitize_key($card['theme']) : $default['theme'];
        if (!in_array($theme, $themes, true)) {
            $theme = $default['theme'];
        }

        $show = false;
        if (array_key_exists('show_badge', $card)) {
            $show = ($card['show_badge'] === true || $card['show_badge'] === 1 || $card['show_badge'] === '1');
        }

        $description = array_key_exists('description', $card)
            ? refuge_customizer_clean_text($card['description'])
            : $default['description'];

        $clean['cards'][$i] = array(
            'title' => refuge_customizer_clean_line(isset($card['title']) ? $card['title'] : ''),
            'description' => $description,
            'badge_text' => refuge_customizer_clean_line(isset($card['badge_text']) ? $card['badge_text'] : ''),
            'show_badge' => $show,
            'cta_label' => refuge_customizer_clean_line(isset($card['cta_label']) ? $card['cta_label'] : ''),
            'cta_url' => refuge_customizer_our_programs_clean_url(isset($card['cta_url']) ? $card['cta_url'] : ''),
            'theme' => $theme,
        );
    }

    return $clean;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_our_programs_content() {
    $saved = get_option('refuge_customizer_our_programs', null);
    if (!is_array($saved)) {
        return refuge_customizer_our_programs_defaults();
    }
    return refuge_customizer_sanitize_our_programs($saved);
}

/**
 * Illustration filenames by card theme.
 *
 * @return array<string, string>
 */
function refuge_customizer_our_programs_art_files() {
    return array(
        'cream' => 'programs-cream-basket.jpg',
        'terracotta' => 'programs-terracotta-handshake.jpg',
        'forest' => 'programs-forest-market.jpg',
    );
}

/**
 * @param string $theme Card theme slug.
 */
function refuge_customizer_our_programs_illustration($theme) {
    $files = refuge_customizer_our_programs_art_files();
    $file = isset($files[$theme]) ? $files[$theme] : $files['cream'];
    $src = REFUGE_CUSTOMIZER_URL . 'assets/img/' . $file;
    $alt = '';

    // Eager: Close the Gap collapses page height on scroll, so lazy images often never fetch.
    return '<img class="refuge-programs__art" src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '" width="1024" height="1024" loading="eager" decoding="async">';
}

/**
 * Render the Our Programs shortcode markup.
 */
function refuge_customizer_render_our_programs() {
    static $instance = 0;
    $instance++;

    $refuge_programs_id = 'refuge-our-programs-' . $instance;
    $refuge_programs = refuge_customizer_our_programs_content();

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/our-programs.php';
    return (string) ob_get_clean();
}

/**
 * Visible stand-in when the Our Programs preview switch is off.
 */
function refuge_customizer_our_programs_placeholder() {
    $content = refuge_customizer_our_programs_content();
    $titles = array();
    foreach ($content['cards'] as $card) {
        if (trim($card['title']) !== '') {
            $titles[] = $card['title'];
        }
    }

    return '<div class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#3a4654;font:600 16px/1.35 Helvetica,Arial,sans-serif;text-align:left;">'
        . '<strong>Our Programs</strong> is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.'
        . (count($titles) ? '<span style="display:block;margin-top:8px;font-weight:700;">' . esc_html(implode(' · ', $titles)) . '</span>' : '')
        . '</div>';
}
