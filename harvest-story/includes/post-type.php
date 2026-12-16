<?php
/**
 * Harvest Stories admin menu.
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the private story post type. Stories are placed with the shortcode.
 */
function harvest_story_register_post_type() {
    if (post_type_exists('harvest_story')) {
        return;
    }

    register_post_type(
        'harvest_story',
        array(
            'labels' => array(
                'name' => 'Harvest Stories',
                'singular_name' => 'Harvest Story',
                'menu_name' => 'Harvest Stories',
                'add_new' => 'Add New',
                'add_new_item' => 'Add New Harvest Story',
                'edit_item' => 'Edit Harvest Story',
                'new_item' => 'New Harvest Story',
                'view_item' => 'View Harvest Story',
                'search_items' => 'Search Harvest Stories',
                'not_found' => 'No Harvest Stories found',
                'not_found_in_trash' => 'No Harvest Stories found in Trash',
                'all_items' => 'All Harvest Stories',
            ),
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_admin_bar' => true,
            'menu_position' => 21,
            'menu_icon' => 'dashicons-heart',
            'capability_type' => 'post',
            'map_meta_cap' => true,
            'hierarchical' => false,
            'supports' => array('title'),
            'has_archive' => false,
            'rewrite' => false,
            'query_var' => false,
            'exclude_from_search' => true,
            'publicly_queryable' => false,
            'show_in_rest' => false,
        )
    );
}
add_action('init', 'harvest_story_register_post_type');
add_action('init', 'harvest_story_maybe_seed', 20);

/**
 * @param string  $text Placeholder.
 * @param WP_Post $post Current post.
 */
function harvest_story_title_placeholder($text, $post) {
    if ($post instanceof WP_Post && $post->post_type === 'harvest_story') {
        return 'Story name';
    }
    return $text;
}
add_filter('enter_title_here', 'harvest_story_title_placeholder', 10, 2);

/**
 * @param array<string, string> $columns List columns.
 * @return array<string, string>
 */
function harvest_story_columns($columns) {
    $next = array();
    foreach ($columns as $key => $label) {
        $next[$key] = $label;
        if ($key === 'title') {
            $next['harvest_story_shortcode'] = 'Shortcode';
        }
    }
    return $next;
}
add_filter('manage_harvest_story_posts_columns', 'harvest_story_columns');

/**
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function harvest_story_column($column, $post_id) {
    if ($column !== 'harvest_story_shortcode') {
        return;
    }

    $post = get_post($post_id);
    if (!$post instanceof WP_Post || $post->post_name === '') {
        echo 'Save the story to get its shortcode.';
        return;
    }

    echo '<code>[harvest_story id="' . esc_attr($post->post_name) . '"]</code>';
    if ($post->post_status !== 'publish') {
        echo '<br><span class="description">Publish the story before using this.</span>';
    }
}
add_action('manage_harvest_story_posts_custom_column', 'harvest_story_column', 10, 2);
