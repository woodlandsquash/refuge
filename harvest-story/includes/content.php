<?php
/**
 * Story text: defaults, storage, and lookup.
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Text from the current Harvest of Hope scroll story.
 *
 * Circle 6 stores its upper line in label. Circle 5's label is empty so the
 * number renders as the single word.
 *
 * @return array<string, mixed>
 */
function harvest_story_default_content() {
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
                'label' => 'We need to reach',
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
 * Blank story with the six circle beats and three bottom stats the scroll script expects.
 *
 * @return array<string, mixed>
 */
function harvest_story_empty_content() {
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
 * @param mixed $raw Saved meta or form input.
 * @return array<string, mixed>
 */
function harvest_story_sanitize_content($raw) {
    $clean = harvest_story_empty_content();
    if (!is_array($raw)) {
        return $clean;
    }

    $clean['stage_title'] = harvest_story_clean_line(isset($raw['stage_title']) ? $raw['stage_title'] : '');
    $clean['narrative_heading'] = harvest_story_clean_line(isset($raw['narrative_heading']) ? $raw['narrative_heading'] : '');
    $clean['narrative_body'] = harvest_story_clean_text(isset($raw['narrative_body']) ? $raw['narrative_body'] : '');
    $clean['cta_label'] = harvest_story_clean_line(isset($raw['cta_label']) ? $raw['cta_label'] : '');
    $clean['cta_url'] = harvest_story_clean_url(isset($raw['cta_url']) ? $raw['cta_url'] : '');
    $clean['beats'] = harvest_story_clean_pairs(isset($raw['beats']) ? $raw['beats'] : array(), 6);
    $clean['stats'] = harvest_story_clean_pairs(isset($raw['stats']) ? $raw['stats'] : array(), 3);

    return $clean;
}

/**
 * @param mixed $value Raw field.
 */
function harvest_story_clean_line($value) {
    $value = is_scalar($value) ? (string) $value : '';
    return sanitize_text_field($value);
}

/**
 * @param mixed $value Raw field.
 */
function harvest_story_clean_text($value) {
    $value = is_scalar($value) ? (string) $value : '';
    return sanitize_textarea_field($value);
}

/**
 * @param mixed $value Raw field.
 */
function harvest_story_clean_url($value) {
    $value = is_scalar($value) ? trim((string) $value) : '';
    if ($value === '') {
        return '';
    }
    return esc_url_raw($value);
}

/**
 * @param mixed $raw   List of number/label pairs.
 * @param int   $count How many pairs the story always renders.
 * @return array<int, array{number: string, label: string}>
 */
function harvest_story_clean_pairs($raw, $count) {
    $pairs = array();
    for ($i = 0; $i < $count; $i++) {
        $item = (is_array($raw) && isset($raw[$i]) && is_array($raw[$i])) ? $raw[$i] : array();
        $pairs[] = array(
            'number' => harvest_story_clean_line(isset($item['number']) ? $item['number'] : ''),
            'label' => harvest_story_clean_line(isset($item['label']) ? $item['label'] : ''),
        );
    }
    return $pairs;
}

/**
 * @param int $post_id Story post ID.
 * @return array<string, mixed>
 */
function harvest_story_get_content($post_id) {
    $saved = get_post_meta($post_id, '_harvest_story', true);
    if (!is_array($saved)) {
        return harvest_story_empty_content();
    }
    return harvest_story_sanitize_content($saved);
}

/**
 * Inline icons for the first three circles and the bottom bar. Not editable.
 *
 * @param string $name calendar, people, or meal.
 */
function harvest_story_icon_svg($name) {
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

/**
 * Find the published story a shortcode should render.
 *
 * @param mixed $id Shortcode id attribute. Empty uses the only published story.
 * @return WP_Post|string Post, or a message when the shortcode cannot resolve.
 */
function harvest_story_resolve($id) {
    $slug = sanitize_title(is_scalar($id) ? (string) $id : '');
    if ($slug !== '') {
        $found = harvest_story_published(array(
            'name' => $slug,
            'posts_per_page' => 1,
        ));
        if (!$found) {
            return 'No published Harvest Story uses the slug "' . $slug . '".';
        }
        return $found[0];
    }

    $found = harvest_story_published(array(
        'posts_per_page' => 2,
    ));
    if (count($found) === 1) {
        return $found[0];
    }
    if (count($found) === 0) {
        return 'Publish a story under Harvest Stories, then add its shortcode.';
    }
    return 'More than one Harvest Story is published. Use [harvest_story id="the-slug"].';
}

/**
 * @param array<string, mixed> $args Query args.
 * @return WP_Post[]
 */
function harvest_story_published($args) {
    $query = array_merge(
        array(
            'post_type' => 'harvest_story',
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'ASC',
            'no_found_rows' => true,
        ),
        $args
    );

    $posts = get_posts($query);
    return is_array($posts) ? $posts : array();
}

/**
 * Create the Harvest of Hope story once, so [harvest_story] works after activate.
 */
function harvest_story_maybe_seed() {
    if (get_option('harvest_story_seeded')) {
        return;
    }

    if (!post_type_exists('harvest_story')) {
        harvest_story_register_post_type();
    }

    $existing = get_posts(array(
        'post_type' => 'harvest_story',
        'post_status' => 'any',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'no_found_rows' => true,
    ));
    if (!empty($existing)) {
        update_option('harvest_story_seeded', '1');
        return;
    }

    $post_id = wp_insert_post(
        array(
            'post_type' => 'harvest_story',
            'post_status' => 'publish',
            'post_title' => 'Harvest of Hope',
            'post_name' => 'harvest-of-hope',
            'post_content' => '',
            'meta_input' => array(
                '_harvest_story' => harvest_story_default_content(),
            ),
        ),
        true
    );

    if (is_wp_error($post_id) || !$post_id) {
        return;
    }

    update_post_meta($post_id, '_harvest_story', harvest_story_default_content());
    update_option('harvest_story_seeded', '1');
}
