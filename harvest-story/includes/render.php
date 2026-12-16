<?php
/**
 * Front-end story markup.
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @param WP_Post $post Published story.
 */
function harvest_story_render_post($post) {
    if (!$post instanceof WP_Post) {
        return '';
    }

    static $instance = 0;
    $instance++;

    $slug = $post->post_name !== '' ? $post->post_name : 'story';
    $harvest_section_id = 'rosImpactStory-' . $slug . '-' . $instance;
    $harvest_content = harvest_story_get_content($post->ID);

    ob_start();
    include HARVEST_STORY_PATH . 'templates/section.php';
    return (string) ob_get_clean();
}

/**
 * Logged-in editors see why a shortcode did not render. Visitors see nothing.
 *
 * @param string $message Plain text.
 */
function harvest_story_editor_note($message) {
    if ($message === '' || !current_user_can('edit_posts')) {
        return '';
    }

    return '<p class="harvest-story-editor-note">' . esc_html($message) . '</p>';
}
