<?php
/**
 * Refuge Customizer settings screen.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

function refuge_customizer_register_menu() {
    add_menu_page(
        'Refuge Customizer',
        'Refuge Customizer',
        'manage_options',
        'refuge-customizer',
        'refuge_customizer_render_settings_page',
        'dashicons-admin-customizer',
        58
    );
}
add_action('admin_menu', 'refuge_customizer_register_menu');

function refuge_customizer_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $content = refuge_customizer_close_the_gap_content();
    $hero = refuge_customizer_hero_title_content();
    $preview = get_option('refuge_customizer_admin_preview', array());
    if (!is_array($preview)) {
        $preview = array();
    }

    echo '<div class="wrap">';
    echo '<h1>Refuge Customizer</h1>';
    echo '<p>Each interactive piece has its own text. The live page always shows the piece. The preview switch only controls the WordPress and Divi editors.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    echo '<input type="hidden" name="action" value="refuge_customizer_save">';
    wp_nonce_field('refuge_customizer_save', 'refuge_customizer_nonce');

    echo '<h2>Close the Gap Animation</h2>';
    echo '<p>Shortcode: <code>[close_the_gap_animation]</code></p>';
    refuge_customizer_preview_field('close-the-gap-animation', $preview);

    echo '<h3>Stage</h3>';
    refuge_customizer_text_field('Stage title', 'refuge-stage-title', 'refuge_customizer_close_the_gap[stage_title]', $content['stage_title']);
    echo '<p class="description">Centered above the circle.</p>';

    echo '<h3>Circle beats</h3>';
    echo '<p class="description">Six lines inside the circle, in scroll order. Circles 1–3 keep the calendar, people, and meal icons. Leave circle 5’s label empty to show its number as one large word. Circle 6 is the number, then the line under it.</p>';
    for ($i = 0; $i < 6; $i++) {
        $n = $i + 1;
        echo '<div style="display:grid;grid-template-columns:minmax(8rem,14rem) minmax(0,1fr);gap:12px 16px;margin:0 0 10px;max-width:860px">';
        refuge_customizer_text_field(
            'Circle ' . $n . ' number',
            'refuge-beat-' . $i . '-number',
            'refuge_customizer_close_the_gap[beats][' . $i . '][number]',
            $content['beats'][$i]['number']
        );
        refuge_customizer_text_field(
            'Circle ' . $n . ' label',
            'refuge-beat-' . $i . '-label',
            'refuge_customizer_close_the_gap[beats][' . $i . '][label]',
            $content['beats'][$i]['label']
        );
        echo '</div>';
    }

    echo '<h3>Bottom bar</h3>';
    for ($i = 0; $i < 3; $i++) {
        $n = $i + 1;
        echo '<div style="display:grid;grid-template-columns:minmax(8rem,14rem) minmax(0,1fr);gap:12px 16px;margin:0 0 10px;max-width:860px">';
        refuge_customizer_text_field(
            'Stat ' . $n . ' number',
            'refuge-stat-' . $i . '-number',
            'refuge_customizer_close_the_gap[stats][' . $i . '][number]',
            $content['stats'][$i]['number']
        );
        refuge_customizer_text_field(
            'Stat ' . $n . ' label',
            'refuge-stat-' . $i . '-label',
            'refuge_customizer_close_the_gap[stats][' . $i . '][label]',
            $content['stats'][$i]['label']
        );
        echo '</div>';
    }

    echo '<h3>Closing</h3>';
    refuge_customizer_text_field('Narrative heading', 'refuge-narrative-heading', 'refuge_customizer_close_the_gap[narrative_heading]', $content['narrative_heading']);
    echo '<p><label for="refuge-narrative-body"><strong>Narrative body</strong></label><br>';
    echo '<textarea class="large-text" rows="4" id="refuge-narrative-body" name="refuge_customizer_close_the_gap[narrative_body]">' . esc_textarea($content['narrative_body']) . '</textarea></p>';
    refuge_customizer_text_field('CTA label', 'refuge-cta-label', 'refuge_customizer_close_the_gap[cta_label]', $content['cta_label']);
    refuge_customizer_text_field('CTA URL', 'refuge-cta-url', 'refuge_customizer_close_the_gap[cta_url]', $content['cta_url']);
    echo '<p class="description">The gold button. The URL can be a full link or an on-page link such as #get-involved.</p>';

    echo '<h2>Hero Title</h2>';
    echo '<p>Shortcode: <code>[refuge_hero_title]</code></p>';
    echo '<p class="description">White lines, then the gold underlined word and the gold words after it. Leave white text below empty to hide that line.</p>';
    refuge_customizer_preview_field('hero-title', $preview);
    refuge_customizer_textarea_field('White text above', 'refuge-hero-above', 'refuge_customizer_hero_title[above]', $hero['above']);
    echo '<p class="description">Line breaks stay in the title.</p>';
    refuge_customizer_text_field('Yellow underlined text', 'refuge-hero-underlined', 'refuge_customizer_hero_title[underlined]', $hero['underlined']);
    refuge_customizer_text_field('Yellow text', 'refuge-hero-yellow', 'refuge_customizer_hero_title[yellow]', $hero['yellow']);
    refuge_customizer_textarea_field('White text below', 'refuge-hero-below', 'refuge_customizer_hero_title[below]', $hero['below']);
    echo '<p class="description">Optional. An empty field is not shown.</p>';

    submit_button('Save changes');
    echo '</form></div>';
}

/**
 * One preview switch per registered extension.
 *
 * @param string               $slug    Extension slug.
 * @param array<string, mixed> $preview Saved switches.
 */
function refuge_customizer_preview_field($slug, $preview) {
    $extension = refuge_customizer_extension($slug);
    if (!$extension) {
        return;
    }
    $on = array_key_exists($slug, $preview)
        ? ($preview[$slug] === '1' || $preview[$slug] === 1 || $preview[$slug] === true)
        : !empty($extension['show_in_admin_preview']);
    $id = 'refuge-customizer-preview-' . sanitize_html_class($slug);

    echo '<p><label for="' . esc_attr($id) . '">';
    echo '<input type="checkbox" id="' . esc_attr($id) . '" name="refuge_customizer_preview[' . esc_attr($slug) . ']" value="1"' . checked($on, true, false) . '> ';
    echo '<strong>Show in WordPress and Divi admin preview</strong></label><br>';
    echo '<span class="description">Leave this off to show a short placeholder in the editor. The published page still shows the full piece.</span></p>';
}

/**
 * @param string $label Field label.
 * @param string $id    Textarea id.
 * @param string $name  Textarea name.
 * @param string $value Stored value.
 */
function refuge_customizer_textarea_field($label, $id, $name, $value) {
    echo '<p style="margin:12px 0 0"><label for="' . esc_attr($id) . '"><strong>' . esc_html($label) . '</strong></label><br>';
    echo '<textarea class="large-text" rows="3" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">' . esc_textarea($value) . '</textarea></p>';
}

function refuge_customizer_text_field($label, $id, $name, $value) {
    echo '<p style="margin:0"><label for="' . esc_attr($id) . '"><strong>' . esc_html($label) . '</strong></label><br>';
    echo '<input type="text" class="widefat" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"></p>';
}

function refuge_customizer_handle_save() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html('You cannot edit Refuge Customizer.'));
    }
    check_admin_referer('refuge_customizer_save', 'refuge_customizer_nonce');

    $raw = array();
    if (isset($_POST['refuge_customizer_close_the_gap']) && is_array($_POST['refuge_customizer_close_the_gap'])) {
        $raw = wp_unslash($_POST['refuge_customizer_close_the_gap']);
    }
    update_option('refuge_customizer_close_the_gap', refuge_customizer_sanitize_content($raw));

    $hero_raw = array();
    if (isset($_POST['refuge_customizer_hero_title']) && is_array($_POST['refuge_customizer_hero_title'])) {
        $hero_raw = wp_unslash($_POST['refuge_customizer_hero_title']);
    }
    update_option('refuge_customizer_hero_title', refuge_customizer_sanitize_hero_title($hero_raw));

    $preview_raw = array();
    if (isset($_POST['refuge_customizer_preview']) && is_array($_POST['refuge_customizer_preview'])) {
        $preview_raw = wp_unslash($_POST['refuge_customizer_preview']);
    }
    update_option('refuge_customizer_admin_preview', refuge_customizer_sanitize_preview($preview_raw));

    wp_safe_redirect(admin_url('admin.php?page=refuge-customizer&updated=1'));
    exit;
}
add_action('admin_post_refuge_customizer_save', 'refuge_customizer_handle_save');

function refuge_customizer_admin_notice() {
    if (!isset($_GET['page']) || $_GET['page'] !== 'refuge-customizer' || empty($_GET['updated'])) {
        return;
    }
    echo '<div class="notice notice-success is-dismissible"><p>Refuge Customizer saved.</p></div>';
}
add_action('admin_notices', 'refuge_customizer_admin_notice');
