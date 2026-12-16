<?php
/**
 * Editable story text on the Harvest Story screen.
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

function harvest_story_add_meta_box() {
    add_meta_box(
        'harvest-story-text',
        'Story text',
        'harvest_story_render_meta_box',
        'harvest_story',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_harvest_story', 'harvest_story_add_meta_box');

/**
 * @param WP_Post $post Story being edited.
 */
function harvest_story_render_meta_box($post) {
    $content = harvest_story_get_content($post->ID);
    wp_nonce_field('harvest_story_save', 'harvest_story_nonce');

    echo '<div class="harvest-story-fields">';
    echo '<style>.harvest-story-fields h3{margin:1.4em 0 .4em;padding:0;font-size:14px}.harvest-story-pair{display:grid;grid-template-columns:minmax(8rem,14rem) minmax(0,1fr);gap:12px 16px;margin:0 0 10px}.harvest-story-pair p{margin:0}.harvest-story-shortcode{margin:0 0 12px}@media (max-width:782px){.harvest-story-pair{grid-template-columns:1fr}}</style>';
    echo '<p>The name at the top is only for this list. Visitors see the text below. The slug is the shortcode id.</p>';

    if ($post->post_name !== '' && $post->post_status !== 'auto-draft') {
        $shortcode = '[harvest_story id="' . $post->post_name . '"]';
        echo '<p class="harvest-story-shortcode"><label for="harvest-story-shortcode">Divi Code module</label><br>';
        echo '<input type="text" class="large-text" id="harvest-story-shortcode" readonly value="' . esc_attr($shortcode) . '" onclick="this.select();">';
        echo '</p>';
    } else {
        echo '<p class="description">Save the story to get a shortcode. It looks like [harvest_story id="your-slug"].</p>';
    }

    harvest_story_field('Stage title', 'harvest-story-stage-title', 'harvest_story[stage_title]', $content['stage_title']);

    echo '<h3>Circle beats</h3>';
    echo '<p class="description">Six lines inside the circle, in scroll order. Circles 1–3 keep the calendar, people, and meal icons. Leave circle 5’s label empty to show its number as one large word. Circle 6’s label is the line above the number.</p>';
    for ($i = 0; $i < 6; $i++) {
        $n = $i + 1;
        echo '<div class="harvest-story-pair">';
        harvest_story_field(
            'Circle ' . $n . ' number',
            'harvest-story-beat-' . $i . '-number',
            'harvest_story[beats][' . $i . '][number]',
            $content['beats'][$i]['number']
        );
        harvest_story_field(
            'Circle ' . $n . ' label',
            'harvest-story-beat-' . $i . '-label',
            'harvest_story[beats][' . $i . '][label]',
            $content['beats'][$i]['label']
        );
        echo '</div>';
    }

    echo '<h3>Bottom bar</h3>';
    echo '<p class="description">Three stats in the brown bar. They can match the first three circles or say something else. The icons stay the calendar, people, and meal icons.</p>';
    for ($i = 0; $i < 3; $i++) {
        $n = $i + 1;
        echo '<div class="harvest-story-pair">';
        harvest_story_field(
            'Stat ' . $n . ' number',
            'harvest-story-stat-' . $i . '-number',
            'harvest_story[stats][' . $i . '][number]',
            $content['stats'][$i]['number']
        );
        harvest_story_field(
            'Stat ' . $n . ' label',
            'harvest-story-stat-' . $i . '-label',
            'harvest_story[stats][' . $i . '][label]',
            $content['stats'][$i]['label']
        );
        echo '</div>';
    }

    echo '<h3>Closing</h3>';
    harvest_story_field('Narrative heading', 'harvest-story-narrative-heading', 'harvest_story[narrative_heading]', $content['narrative_heading']);
    echo '<p><label for="harvest-story-narrative-body"><strong>Narrative body</strong></label><br>';
    echo '<textarea class="large-text" rows="4" id="harvest-story-narrative-body" name="harvest_story[narrative_body]">' . esc_textarea($content['narrative_body']) . '</textarea></p>';
    harvest_story_field('CTA label', 'harvest-story-cta-label', 'harvest_story[cta_label]', $content['cta_label']);
    harvest_story_field('CTA URL', 'harvest-story-cta-url', 'harvest_story[cta_url]', $content['cta_url']);
    echo '<p class="description">The gold button. The URL can be a full link or an on-page link such as #get-involved.</p>';
    echo '</div>';
}

/**
 * @param string $label Field label.
 * @param string $id    Input id.
 * @param string $name  Input name.
 * @param string $value Stored value.
 */
function harvest_story_field($label, $id, $name, $value) {
    echo '<p><label for="' . esc_attr($id) . '"><strong>' . esc_html($label) . '</strong></label><br>';
    echo '<input type="text" class="widefat" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"></p>';
}

/**
 * @param int $post_id Post ID.
 */
function harvest_story_save_post($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id)) {
        return;
    }
    if (get_post_type($post_id) !== 'harvest_story') {
        return;
    }
    if (!isset($_POST['harvest_story_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['harvest_story_nonce'])), 'harvest_story_save')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $raw = array();
    if (isset($_POST['harvest_story']) && is_array($_POST['harvest_story'])) {
        $raw = wp_unslash($_POST['harvest_story']);
    }

    update_post_meta($post_id, '_harvest_story', harvest_story_sanitize_content($raw));
}
add_action('save_post', 'harvest_story_save_post');
