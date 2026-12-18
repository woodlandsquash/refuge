<?php
/**
 * Join Path / how-you-can-help — content, markup, and illustration assets.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_join_path_defaults() {
    return array(
        'steps' => array(
            array(
                'heading' => 'Give Your Time',
                'tag' => 'Ongoing commitment',
                'show_tag' => true,
                'description' => 'We begin by listening to neighbors about the needs and possibilities they see in their community.',
                'link_label' => 'Volunteer with us →',
                'link_url' => '#',
                'art' => 'time',
                'tag_theme' => 'slate',
            ),
            array(
                'heading' => 'Give Your Finances',
                'tag' => 'As needs arise',
                'show_tag' => true,
                'description' => 'Connecting people with relevant support can help address everyday challenges and build stability.',
                'link_label' => 'Donate today →',
                'link_url' => '#',
                'art' => 'finances',
                'tag_theme' => 'coral',
            ),
            array(
                'heading' => 'Give Food',
                'tag' => 'As needs arise',
                'show_tag' => true,
                'description' => 'Provide fresh, essential groceries and staples that directly feed local families in need.',
                'link_label' => 'Donate food & staples →',
                'link_url' => '#',
                'art' => 'food',
                'tag_theme' => 'olive',
            ),
            array(
                'heading' => 'Join Our Team',
                'tag' => 'Through collaboration',
                'show_tag' => true,
                'description' => 'Working alongside local partners brings more people and resources into the effort to support neighbors.',
                'link_label' => 'Explore open roles →',
                'link_url' => '#',
                'art' => 'team',
                'tag_theme' => 'periwinkle',
            ),
        ),
    );
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_join_path_empty() {
    $arts = array('time', 'finances', 'food', 'team');
    $themes = array('slate', 'coral', 'olive', 'periwinkle');
    $steps = array();
    for ($i = 0; $i < 4; $i++) {
        $steps[] = array(
            'heading' => '',
            'tag' => '',
            'show_tag' => false,
            'description' => '',
            'link_label' => '',
            'link_url' => '',
            'art' => $arts[$i],
            'tag_theme' => $themes[$i],
        );
    }

    return array('steps' => $steps);
}

/**
 * Allow full URLs, relative paths, and on-page hashes.
 *
 * @param mixed $value Raw URL.
 */
function refuge_customizer_join_path_clean_url($value) {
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
function refuge_customizer_sanitize_join_path($raw) {
    $defaults = refuge_customizer_join_path_defaults();
    $clean = refuge_customizer_join_path_empty();
    if (!is_array($raw) || empty($raw['steps']) || !is_array($raw['steps'])) {
        return $defaults;
    }

    $arts = array('time', 'finances', 'food', 'team');
    $themes = array('slate', 'coral', 'olive', 'periwinkle');

    for ($i = 0; $i < 4; $i++) {
        $step = isset($raw['steps'][$i]) && is_array($raw['steps'][$i]) ? $raw['steps'][$i] : array();
        $default = $defaults['steps'][$i];

        $art = isset($step['art']) ? sanitize_key($step['art']) : $default['art'];
        if (!in_array($art, $arts, true)) {
            $art = $default['art'];
        }

        $tag_theme = isset($step['tag_theme']) ? sanitize_key($step['tag_theme']) : $default['tag_theme'];
        if (!in_array($tag_theme, $themes, true)) {
            $tag_theme = $default['tag_theme'];
        }

        $show_tag = false;
        if (array_key_exists('show_tag', $step)) {
            $show_tag = ($step['show_tag'] === true || $step['show_tag'] === 1 || $step['show_tag'] === '1');
        }

        $clean['steps'][$i] = array(
            'heading' => refuge_customizer_clean_line(isset($step['heading']) ? $step['heading'] : ''),
            'tag' => refuge_customizer_clean_line(isset($step['tag']) ? $step['tag'] : ''),
            'show_tag' => $show_tag,
            'description' => refuge_customizer_clean_text(isset($step['description']) ? $step['description'] : ''),
            'link_label' => refuge_customizer_clean_line(isset($step['link_label']) ? $step['link_label'] : ''),
            'link_url' => refuge_customizer_join_path_clean_url(isset($step['link_url']) ? $step['link_url'] : ''),
            'art' => $art,
            'tag_theme' => $tag_theme,
        );
    }

    return $clean;
}

/**
 * @return array<string, mixed>
 */
function refuge_customizer_join_path_content() {
    $saved = get_option('refuge_customizer_join_path', null);
    if (!is_array($saved)) {
        return refuge_customizer_join_path_defaults();
    }
    return refuge_customizer_sanitize_join_path($saved);
}

/**
 * Illustration filenames by step art key.
 *
 * @return array<string, string>
 */
function refuge_customizer_join_path_art_files() {
    return array(
        'time' => 'join-path-time.jpg',
        'finances' => 'join-path-finances.jpg',
        'food' => 'join-path-food.jpg',
        'team' => 'join-path-team.jpg',
    );
}

/**
 * Flower colors along the path (visual only — no step numbers).
 *
 * @return array<int, string>
 */
function refuge_customizer_join_path_dot_colors() {
    // Gold / terracotta only — never green (leaves stay green separately).
    return array('#d4a84b', '#c45c4a', '#e0a85a', '#d4874a');
}

/**
 * @param string $art Art key.
 * @param string $heading Step heading for alt text.
 */
function refuge_customizer_join_path_illustration($art, $heading = '') {
    $files = refuge_customizer_join_path_art_files();
    $file = isset($files[$art]) ? $files[$art] : $files['time'];
    $src = REFUGE_CUSTOMIZER_URL . 'assets/img/' . $file;
    $alt = $heading !== '' ? $heading : '';

    return '<img class="refuge-join-path__art" src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '" width="1024" height="1024" loading="lazy" decoding="async">';
}

/**
 * Render the Join Path shortcode markup.
 */
function refuge_customizer_render_join_path() {
    static $instance = 0;
    $instance++;

    $refuge_join_path_id = 'refuge-join-path-' . $instance;
    $refuge_join_path = refuge_customizer_join_path_content();
    $refuge_join_path_dots = refuge_customizer_join_path_dot_colors();

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/join-path.php';
    return (string) ob_get_clean();
}

/**
 * Visible stand-in when the Join Path preview switch is off.
 */
function refuge_customizer_join_path_placeholder() {
    $content = refuge_customizer_join_path_content();
    $titles = array();
    foreach ($content['steps'] as $step) {
        if (trim($step['heading']) !== '') {
            $titles[] = $step['heading'];
        }
    }

    return '<div class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#3a4654;font:600 16px/1.35 Helvetica,Arial,sans-serif;text-align:left;">'
        . '<strong>Join Path</strong> is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.'
        . (count($titles) ? '<span style="display:block;margin-top:8px;font-weight:700;">' . esc_html(implode(' · ', $titles)) . '</span>' : '')
        . '</div>';
}
