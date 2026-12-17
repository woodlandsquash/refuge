<?php
/**
 * Our Programs cards — content, markup, and SVG illustrations.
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
                'badge_text' => 'NOW',
                'show_badge' => false,
                'cta_label' => 'Share What You Need',
                'cta_url' => '',
                'theme' => 'cream',
            ),
            array(
                'title' => 'Family Support Partnerships',
                'badge_text' => 'NOW',
                'show_badge' => false,
                'cta_label' => 'Explore Support ›',
                'cta_url' => '',
                'theme' => 'terracotta',
            ),
            array(
                'title' => 'Harvest Of Hope Market',
                'badge_text' => 'COMING SOON',
                'show_badge' => true,
                'cta_label' => 'Get Connected',
                'cta_url' => '',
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

        $show = !empty($card['show_badge']);
        // Checkboxes omitted from POST are off; when loading a saved option, respect bool/string.
        if (array_key_exists('show_badge', $card)) {
            $show = ($card['show_badge'] === true || $card['show_badge'] === 1 || $card['show_badge'] === '1');
        }

        $clean['cards'][$i] = array(
            'title' => refuge_customizer_clean_line(isset($card['title']) ? $card['title'] : ''),
            'badge_text' => refuge_customizer_clean_line(isset($card['badge_text']) ? $card['badge_text'] : ''),
            'show_badge' => $show,
            'cta_label' => refuge_customizer_clean_line(isset($card['cta_label']) ? $card['cta_label'] : ''),
            'cta_url' => refuge_customizer_clean_url(isset($card['cta_url']) ? $card['cta_url'] : ''),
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
 * @param string $theme Card theme slug.
 */
function refuge_customizer_our_programs_illustration($theme) {
    switch ($theme) {
        case 'terracotta':
            return refuge_customizer_svg_handshake_heart();
        case 'forest':
            return refuge_customizer_svg_market_sun();
        case 'cream':
        default:
            return refuge_customizer_svg_food_basket();
    }
}

/**
 * Basket and produce for Weekly Food Distribution (filled, bleeds off card).
 */
function refuge_customizer_svg_food_basket() {
    return '<svg class="refuge-programs__art" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
        // Loose leaves / dots
        . '<ellipse cx="28" cy="150" rx="16" ry="10" fill="#7a9e4e" transform="rotate(-25 28 150)"/>'
        . '<ellipse cx="48" cy="168" rx="12" ry="8" fill="#8fbc6a" transform="rotate(15 48 168)"/>'
        . '<circle cx="18" cy="118" r="4" fill="#c4a06a"/>'
        . '<circle cx="72" cy="188" r="5" fill="#b08968"/>'
        . '<ellipse cx="170" cy="160" rx="14" ry="9" fill="#6f9e52" transform="rotate(30 170 160)"/>'
        . '<ellipse cx="188" cy="130" rx="11" ry="7" fill="#8fbc6a" transform="rotate(-20 188 130)"/>'
        // Carrot
        . '<path d="M52 40l28 52" stroke="#e07a2f" stroke-width="14" stroke-linecap="round"/>'
        . '<path d="M52 40l28 52" stroke="#c45f1a" stroke-width="2.5" fill="none"/>'
        . '<path d="M44 28c6 4 12 4 16 10M38 36c8 2 14 6 16 12" stroke="#5f8a3a" stroke-width="3" fill="none" stroke-linecap="round"/>'
        // Radish
        . '<circle cx="78" cy="28" r="14" fill="#e59aaa"/>'
        . '<path d="M78 14c-3-8 2-14 6-11M84 16c3-8 8-8 8-2" stroke="#5f8a3a" stroke-width="2.5" fill="none" stroke-linecap="round"/>'
        . '<path d="M78 42v10" stroke="#d48a9a" stroke-width="2" stroke-linecap="round"/>'
        // Tomato
        . '<circle cx="156" cy="36" r="22" fill="#d4533c"/>'
        . '<path d="M156 14c-4 6-10 9-10 9M156 14c4 6 10 9 10 9M156 14v10" stroke="#3d5c2e" stroke-width="2.5" fill="none" stroke-linecap="round"/>'
        . '<circle cx="148" cy="32" r="4" fill="#e0705c" opacity=".45"/>'
        // Cucumber / squash
        . '<ellipse cx="178" cy="78" rx="10" ry="18" fill="#6f9e52" transform="rotate(35 178 78)"/>'
        . '<path d="M172 68c4 4 8 10 6 16" stroke="#3d5c2e" stroke-width="1.5" fill="none" opacity=".4"/>'
        // Basket body
        . '<path d="M58 108h96l-8 52H66z" fill="#c4a574"/>'
        . '<path d="M66 108c6-26 28-40 42-40s36 14 42 40" fill="#d8bc92"/>'
        . '<path d="M58 108h96" stroke="#5c4030" stroke-width="2.5" fill="none"/>'
        . '<path d="M66 160h80" stroke="#5c4030" stroke-width="2" fill="none"/>'
        . '<path d="M70 122h72M72 136h68M74 148h64" stroke="#8b6914" stroke-width="2" opacity=".7"/>'
        . '<path d="M66 108v52M146 108v52" stroke="#5c4030" stroke-width="2" fill="none"/>'
        // Greens in basket
        . '<path d="M88 78c-12-20 4-32 16-22 6-14 22-12 22 4 14-6 22 12 10 22z" fill="#6f9e52"/>'
        . '<path d="M110 70c4-12 18-14 20-2" stroke="#3d5c2e" stroke-width="2" fill="none"/>'
        . '<path d="M96 86c8-10 20-8 24 2" stroke="#3d5c2e" stroke-width="1.5" fill="none" opacity=".5"/>'
        // Bread loaf
        . '<ellipse cx="132" cy="98" rx="20" ry="11" fill="#e8c07a"/>'
        . '<path d="M118 96c6-5 18-5 26 0" stroke="#8b6914" stroke-width="1.8" fill="none"/>'
        . '<path d="M122 100c4-2 12-2 18 0" stroke="#8b6914" stroke-width="1.2" fill="none" opacity=".6"/>'
        . '</svg>';
}

/**
 * Handshake-in-heart for Family Support.
 */
function refuge_customizer_svg_handshake_heart() {
    return '<svg class="refuge-programs__art" viewBox="0 0 180 180" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
        // Decorative rings
        . '<circle cx="124" cy="44" r="36" fill="none" stroke="#f0b090" stroke-width="3.2"/>'
        . '<circle cx="152" cy="128" r="24" fill="none" stroke="#f5c4a0" stroke-width="2.8"/>'
        // Navy square
        . '<rect x="38" y="22" width="20" height="20" rx="2" fill="#214463"/>'
        // Heart outline
        . '<path d="M92 152c-36-28-58-50-58-78 0-21 16-36 36-36 13 0 23 7 29 17 6-10 16-17 29-17 20 0 36 15 36 36 0 28-22 50-58 78z" fill="none" stroke="#214463" stroke-width="4.2" stroke-linejoin="round"/>'
        // Filled handshake hands
        . '<path d="M56 88c14 2 26 14 34 28 2-12 10-22 22-28v18c-8 4-14 12-18 22-8-10-20-20-32-24z" fill="#c47a6a" stroke="#214463" stroke-width="2" stroke-linejoin="round"/>'
        . '<path d="M128 88c-14 2-26 14-34 28-2-12-10-22-22-28v18c8 4 14 12 18 22 8-10 20-20 32-24z" fill="#e8c4a0" stroke="#214463" stroke-width="2" stroke-linejoin="round"/>'
        . '<path d="M78 112c8 10 18 16 28 16s20-6 28-16" fill="none" stroke="#214463" stroke-width="2.6" stroke-linecap="round"/>'
        . '<path d="M70 96c6 2 10 8 12 14M110 96c-6 2-10 8-12 14" fill="none" stroke="#214463" stroke-width="2" stroke-linecap="round"/>'
        . '</svg>';
}

/**
 * Sun + market stall for Harvest of Hope Market.
 */
function refuge_customizer_svg_market_sun() {
    return '<svg class="refuge-programs__art" viewBox="0 0 160 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" preserveAspectRatio="xMaxYMax meet">'
        // Sparkles
        . '<g stroke="#e8c96a" stroke-width="2.5" stroke-linecap="round">'
        . '<path d="M36 40v12M30 46h12"/>'
        . '<path d="M142 72v9M138 76.5h8"/>'
        . '</g>'
        // Sun (top-right)
        . '<circle cx="118" cy="36" r="20" fill="#e8c96a"/>'
        . '<g stroke="#e8c96a" stroke-width="3" stroke-linecap="round">'
        . '<path d="M118 2v10M118 60v10M84 36h10M142 36h10"/>'
        . '<path d="M94 12l7 7M135 53l7 7M94 60l7-7M135 12l7 7"/>'
        . '</g>'
        // Market stall (bottom-right, kept clear of CTA)
        . '<g transform="translate(28 20)">'
        . '<path d="M48 128l12-26h56l12 26z" fill="#f0d78a"/>'
        . '<path d="M62 102l3 26h10l-3-26z" fill="#fff8dc"/>'
        . '<path d="M82 102l3 26h10l-3-26z" fill="#fff8dc"/>'
        . '<path d="M102 102l3 26h10l-3-26z" fill="#fff8dc"/>'
        . '<path d="M48 128h80" stroke="#e0c15a" stroke-width="3" fill="none"/>'
        . '<path d="M58 128v36M118 128v36" stroke="#e8c96a" stroke-width="4" stroke-linecap="round"/>'
        . '<path d="M52 148h72" stroke="#e8c96a" stroke-width="3.5" stroke-linecap="round"/>'
        . '<circle cx="74" cy="140" r="7" fill="#e8c96a"/>'
        . '<rect x="96" y="132" width="14" height="12" rx="2" fill="#e8c96a"/>'
        . '<path d="M103 132v-7M98 127h10" stroke="#e8c96a" stroke-width="2.4" stroke-linecap="round"/>'
        . '</g>'
        . '</svg>';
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
