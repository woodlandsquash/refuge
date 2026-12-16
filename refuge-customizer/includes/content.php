<?php
/**
 * Close the Gap text.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_close_the_gap_defaults() {
    return array(
        'stage_title' => 'Why Does Harvest of Hope Exist',
        'beats' => array(
            array(
                'number' => '15+',
                'label' => 'Years Serving',
            ),
            array(
                'number' => '200+',
                'label' => 'Weekly Families',
            ),
            array(
                'number' => '2,000+',
                'label' => 'Weekly Meals',
            ),
            array(
                'number' => '4.3%',
                'label' => 'of our community supported',
            ),
            array(
                'number' => 'But...',
                'label' => '',
            ),
            array(
                'number' => '66%',
                'label' => 'live below the poverty line.',
            ),
        ),
        'stats' => array(
            array(
                'number' => '15+',
                'label' => 'Years Serving',
            ),
            array(
                'number' => '200+',
                'label' => 'Weekly Families',
            ),
            array(
                'number' => '2,000+',
                'label' => 'Weekly Meals',
            ),
        ),
        'narrative_heading' => 'Let’s Close the Gap Together',
        'narrative_body' => 'We currently support 4.3% of the people within 1 mile, and we need to reach 66% because that is how many people in that area live below the California poverty line.',
        'cta_label' => 'See How You Can Help',
        'cta_url' => '#get-involved',
    );
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_empty_content() {
    $beats = array();
    $stats = array();
    for ($i = 0; $i < 6; $i++) {
        $beats[] = array(
            'number' => '',
            'label' => '',
        );
    }
    for ($i = 0; $i < 3; $i++) {
        $stats[] = array(
            'number' => '',
            'label' => '',
        );
    }

    return array(
        'stage_title' => '',
        'beats' => $beats,
        'stats' => $stats,
        'narrative_heading' => '',
        'narrative_body' => '',
        'cta_label' => '',
        'cta_url' => '',
    );
}

/**
 * @param mixed $raw Saved option or form input.
 * @return array<string, mixed>
 */
function refuge_customizer_sanitize_content($raw) {
    $clean = refuge_customizer_empty_content();
    if (!is_array($raw)) {
        return $clean;
    }

    $clean['stage_title'] = refuge_customizer_clean_line(isset($raw['stage_title']) ? $raw['stage_title'] : '');
    $clean['narrative_heading'] = refuge_customizer_clean_line(isset($raw['narrative_heading']) ? $raw['narrative_heading'] : '');
    $clean['narrative_body'] = refuge_customizer_clean_text(isset($raw['narrative_body']) ? $raw['narrative_body'] : '');
    $clean['cta_label'] = refuge_customizer_clean_line(isset($raw['cta_label']) ? $raw['cta_label'] : '');
    $clean['cta_url'] = refuge_customizer_clean_url(isset($raw['cta_url']) ? $raw['cta_url'] : '');
    $clean['beats'] = refuge_customizer_clean_pairs(isset($raw['beats']) ? $raw['beats'] : array(), 6);
    $clean['stats'] = refuge_customizer_clean_pairs(isset($raw['stats']) ? $raw['stats'] : array(), 3);

    return $clean;
}

/**
 * @param mixed $value Raw field.
 */
function refuge_customizer_clean_line($value) {
    $value = is_scalar($value) ? (string) $value : '';
    return sanitize_text_field($value);
}

/**
 * @param mixed $value Raw field.
 */
function refuge_customizer_clean_text($value) {
    $value = is_scalar($value) ? (string) $value : '';
    return sanitize_textarea_field($value);
}

/**
 * @param mixed $value Raw field.
 */
function refuge_customizer_clean_url($value) {
    $value = is_scalar($value) ? trim((string) $value) : '';
    if ($value === '') {
        return '';
    }
    return esc_url_raw($value);
}

/**
 * @param mixed $raw   List of number/label pairs.
 * @param int   $count How many pairs the animation always renders.
 * @return array<int, array{number: string, label: string}>
 */
function refuge_customizer_clean_pairs($raw, $count) {
    $pairs = array();
    for ($i = 0; $i < $count; $i++) {
        $item = (is_array($raw) && isset($raw[$i]) && is_array($raw[$i])) ? $raw[$i] : array();
        $pairs[] = array(
            'number' => refuge_customizer_clean_line(isset($item['number']) ? $item['number'] : ''),
            'label' => refuge_customizer_clean_line(isset($item['label']) ? $item['label'] : ''),
        );
    }
    return $pairs;
}

/**
 * Saved Close the Gap text, or the built-in copy before the first save.
 *
 * @return array<string, mixed>
 */
function refuge_customizer_close_the_gap_content() {
    $saved = get_option('refuge_customizer_close_the_gap', null);
    if (!is_array($saved)) {
        return refuge_customizer_close_the_gap_defaults();
    }
    return refuge_customizer_sanitize_content($saved);
}

/**
 * @param string $name calendar, people, or meal.
 */
function refuge_customizer_icon_svg($name) {
    $icons = array(
        'calendar' => '<svg viewBox="0 0 32 32"><rect x="6" y="8" width="20" height="18" rx="2"></rect><path d="M6 14h20M11 5v6M21 5v6"></path></svg>',
        'people' => '<svg viewBox="0 0 32 32"><circle cx="12" cy="11" r="3.2"></circle><circle cx="21.2" cy="12.2" r="2.5"></circle><path d="M5.5 24.5c.7-3.6 3.2-5.5 6.5-5.5s5.8 1.9 6.5 5.5M18.2 24.5c.4-2.5 2.1-4 4.4-4 2.2 0 3.8 1.4 4.3 4"></path></svg>',
        'meal' => '<svg viewBox="0 0 32 32"><path d="M7 14.5h18c-.6 6.2-3.6 9.5-9 9.5s-8.4-3.3-9-9.5z"></path><path d="M16 24v2.5M11.5 26.5h9"></path></svg>',
    );

    if (!isset($icons[$name])) {
        return '';
    }

    return $icons[$name];
}
