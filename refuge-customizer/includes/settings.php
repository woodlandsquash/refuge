<?php
/**
 * Refuge Customizer settings screens.
 *
 * One top-level menu. Each registered extension gets its own submenu page.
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
        'refuge_customizer_render_overview',
        'dashicons-admin-customizer',
        58
    );

    add_submenu_page(
        'refuge-customizer',
        'Refuge Customizer',
        'Overview',
        'manage_options',
        'refuge-customizer',
        'refuge_customizer_render_overview'
    );

    foreach (refuge_customizer_extensions() as $slug => $extension) {
        add_submenu_page(
            'refuge-customizer',
            $extension['label'],
            $extension['label'],
            'manage_options',
            refuge_customizer_admin_page($slug),
            'refuge_customizer_render_extension_page'
        );
    }
}
add_action('admin_menu', 'refuge_customizer_register_menu');

function refuge_customizer_render_overview() {
    if (!current_user_can('manage_options')) {
        return;
    }

    echo '<div class="wrap">';
    echo '<h1>Refuge Customizer</h1>';
    echo '<p>Each interactive piece has its own page under this menu. The live page always shows the piece. The preview switch only controls the WordPress and Divi editors.</p>';
    echo '<table class="widefat striped" style="max-width:720px"><thead><tr><th>Extension</th><th>Shortcode</th></tr></thead><tbody>';
    foreach (refuge_customizer_extensions() as $slug => $extension) {
        $url = admin_url('admin.php?page=' . refuge_customizer_admin_page($slug));
        echo '<tr><td><a href="' . esc_url($url) . '">' . esc_html($extension['label']) . '</a></td>';
        echo '<td><code>[' . esc_html($extension['shortcode']) . ']</code></td></tr>';
    }
    echo '</tbody></table></div>';
}

function refuge_customizer_render_extension_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $slug = refuge_customizer_requested_extension();
    $extension = refuge_customizer_extension($slug);
    if (!$extension) {
        echo '<div class="wrap"><h1>Refuge Customizer</h1><p>That extension is not registered.</p></div>';
        return;
    }

    // Section Titles uses a Pages-like list + edit/add screens (own chrome).
    if ($slug === 'section-title') {
        refuge_customizer_render_section_title_admin();
        return;
    }

    $preview = get_option('refuge_customizer_admin_preview', array());
    if (!is_array($preview)) {
        $preview = array();
    }

    echo '<div class="wrap">';
    echo '<h1>' . esc_html($extension['label']) . '</h1>';
    echo '<p>Shortcode: <code>[' . esc_html($extension['shortcode']) . ']</code></p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    echo '<input type="hidden" name="action" value="refuge_customizer_save">';
    echo '<input type="hidden" name="refuge_customizer_slug" value="' . esc_attr($slug) . '">';
    wp_nonce_field('refuge_customizer_save', 'refuge_customizer_nonce');
    refuge_customizer_preview_field($slug, $preview);

    if (!empty($extension['render_settings']) && is_callable($extension['render_settings'])) {
        call_user_func($extension['render_settings']);
    } else {
        echo '<p>This extension does not have settings yet.</p>';
    }

    submit_button('Save ' . $extension['label']);
    echo '</form></div>';
}

function refuge_customizer_render_close_the_gap_fields() {
    $content = refuge_customizer_close_the_gap_content();

    echo '<h2>Stage</h2>';
    refuge_customizer_text_field('Stage title', 'refuge-stage-title', 'refuge_customizer_close_the_gap[stage_title]', $content['stage_title']);
    echo '<p class="description">Centered above the circle.</p>';

    echo '<h2>Circle beats</h2>';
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

    echo '<h2>Bottom bar</h2>';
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

    echo '<h2>Closing</h2>';
    refuge_customizer_text_field('Narrative heading', 'refuge-narrative-heading', 'refuge_customizer_close_the_gap[narrative_heading]', $content['narrative_heading']);
    echo '<p><label for="refuge-narrative-body"><strong>Narrative body</strong></label><br>';
    echo '<textarea class="large-text" rows="4" id="refuge-narrative-body" name="refuge_customizer_close_the_gap[narrative_body]">' . esc_textarea($content['narrative_body']) . '</textarea></p>';
    refuge_customizer_text_field('CTA label', 'refuge-cta-label', 'refuge_customizer_close_the_gap[cta_label]', $content['cta_label']);
    refuge_customizer_text_field('CTA URL', 'refuge-cta-url', 'refuge_customizer_close_the_gap[cta_url]', $content['cta_url']);
    echo '<p class="description">The gold button. The URL can be a full link or an on-page link such as #get-involved.</p>';
}

function refuge_customizer_render_hero_title_fields() {
    $hero = refuge_customizer_hero_title_content();

    echo '<p class="description">White lines, then the gold underlined word and the gold words after it. Leave white text below empty to hide that line.</p>';
    refuge_customizer_textarea_field('White text above', 'refuge-hero-above', 'refuge_customizer_hero_title[above]', $hero['above']);
    echo '<p class="description">Line breaks stay in the title.</p>';
    refuge_customizer_text_field('Yellow underlined text', 'refuge-hero-underlined', 'refuge_customizer_hero_title[underlined]', $hero['underlined']);
    refuge_customizer_text_field('Yellow text', 'refuge-hero-yellow', 'refuge_customizer_hero_title[yellow]', $hero['yellow']);
    refuge_customizer_textarea_field('White text below', 'refuge-hero-below', 'refuge_customizer_hero_title[below]', $hero['below']);
    echo '<p class="description">Optional. An empty field is not shown.</p>';
}

function refuge_customizer_render_our_programs_fields() {
    $content = refuge_customizer_our_programs_content();
    $labels = array(
        'Weekly Food Distribution (cream)',
        'Family Support Partnerships (terracotta)',
        'Harvest Of Hope Market (forest)',
    );

    echo '<p class="description">Three graphical program cards. Button links and badge visibility are set per card. The two “NOW” badges default off; the “COMING SOON” badge defaults on.</p>';

    foreach ($content['cards'] as $i => $card) {
        $n = $i + 1;
        echo '<h2>Card ' . esc_html((string) $n) . ' — ' . esc_html($labels[$i]) . '</h2>';
        echo '<input type="hidden" name="refuge_customizer_our_programs[cards][' . esc_attr((string) $i) . '][theme]" value="' . esc_attr($card['theme']) . '">';
        refuge_customizer_text_field(
            'Title',
            'refuge-programs-' . $i . '-title',
            'refuge_customizer_our_programs[cards][' . $i . '][title]',
            $card['title']
        );
        refuge_customizer_textarea_field(
            'Description',
            'refuge-programs-' . $i . '-description',
            'refuge_customizer_our_programs[cards][' . $i . '][description]',
            isset($card['description']) ? $card['description'] : ''
        );
        echo '<p class="description">One or two sentences under the title. Leave empty to hide the description.</p>';
        refuge_customizer_text_field(
            'Badge text',
            'refuge-programs-' . $i . '-badge',
            'refuge_customizer_our_programs[cards][' . $i . '][badge_text]',
            $card['badge_text']
        );
        $badge_id = 'refuge-programs-' . $i . '-show-badge';
        echo '<p><label for="' . esc_attr($badge_id) . '">';
        echo '<input type="checkbox" id="' . esc_attr($badge_id) . '" name="refuge_customizer_our_programs[cards][' . esc_attr((string) $i) . '][show_badge]" value="1"' . checked(!empty($card['show_badge']), true, false) . '> ';
        echo '<strong>Show status badge</strong></label></p>';
        refuge_customizer_text_field(
            'CTA label',
            'refuge-programs-' . $i . '-cta-label',
            'refuge_customizer_our_programs[cards][' . $i . '][cta_label]',
            $card['cta_label']
        );
        refuge_customizer_text_field(
            'CTA URL',
            'refuge-programs-' . $i . '-cta-url',
            'refuge_customizer_our_programs[cards][' . $i . '][cta_url]',
            $card['cta_url']
        );
        echo '<p class="description">Full link or on-page link such as #get-involved. Leave empty to show a non-linked button.</p>';
    }
}

/**
 * Section Titles admin — Pages-like list, plus Add New / Edit screens.
 */
function refuge_customizer_render_section_title_admin() {
    $action = isset($_GET['st_action']) ? sanitize_key(wp_unslash($_GET['st_action'])) : 'list';
    if ($action === 'add' || $action === 'edit') {
        refuge_customizer_render_section_title_edit_screen($action);
        return;
    }
    refuge_customizer_render_section_title_list_screen();
}

/**
 * Base admin URL for the Section Titles submenu.
 *
 * @param array<string, string> $args Extra query args.
 */
function refuge_customizer_section_title_admin_url($args = array()) {
    $args = array_merge(
        array('page' => refuge_customizer_admin_page('section-title')),
        $args
    );
    return add_query_arg($args, admin_url('admin.php'));
}

/**
 * Pages-style list of section titles.
 */
function refuge_customizer_render_section_title_list_screen() {
    $content = refuge_customizer_section_title_content();
    $titles = isset($content['titles']) && is_array($content['titles']) ? $content['titles'] : array();
    $count = count($titles);
    $preview = get_option('refuge_customizer_admin_preview', array());
    if (!is_array($preview)) {
        $preview = array();
    }

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Section Titles</h1>';
    echo ' <a href="' . esc_url(refuge_customizer_section_title_admin_url(array('st_action' => 'add'))) . '" class="page-title-action">Add New</a>';
    echo '<hr class="wp-header-end">';

    echo '<p class="description" style="margin:12px 0 16px">Each title gets its own shortcode from the slug, for example <code>[refuge_section_title_join_our_work]</code>. Use <code>{{YOU}}</code> in the title text for the gold underline.</p>';

    // Preview switch (saved separately so the list stays form-free aside from bulk).
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin-bottom:16px">';
    echo '<input type="hidden" name="action" value="refuge_customizer_save">';
    echo '<input type="hidden" name="refuge_customizer_slug" value="section-title">';
    echo '<input type="hidden" name="refuge_customizer_section_title_preview_only" value="1">';
    wp_nonce_field('refuge_customizer_save', 'refuge_customizer_nonce');
    refuge_customizer_preview_field('section-title', $preview);
    submit_button('Save preview setting', 'secondary', 'submit', false);
    echo '</form>';

    echo '<ul class="subsubsub">';
    echo '<li class="all"><a href="' . esc_url(refuge_customizer_section_title_admin_url()) . '" class="current">All <span class="count">(' . esc_html((string) $count) . ')</span></a></li>';
    echo '</ul>';

    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    echo '<input type="hidden" name="action" value="refuge_customizer_section_title_bulk">';
    wp_nonce_field('refuge_customizer_section_title_bulk', 'refuge_customizer_nonce');

    echo '<div class="tablenav top"><div class="alignleft actions bulkactions">';
    echo '<label for="bulk-action-selector-top" class="screen-reader-text">Select bulk action</label>';
    echo '<select name="bulk_action" id="bulk-action-selector-top">';
    echo '<option value="-1">Bulk actions</option>';
    echo '<option value="delete">Delete</option>';
    echo '</select> ';
    echo '<input type="submit" class="button action" value="Apply">';
    echo '</div><br class="clear"></div>';

    echo '<table class="wp-list-table widefat fixed striped table-view-list">';
    echo '<thead><tr>';
    echo '<td id="cb" class="manage-column column-cb check-column"><input type="checkbox" id="cb-select-all-1"></td>';
    echo '<th scope="col" class="manage-column column-title column-primary">Title</th>';
    echo '<th scope="col" class="manage-column">Slug</th>';
    echo '<th scope="col" class="manage-column">Shortcode</th>';
    echo '</tr></thead><tbody>';

    if ($count === 0) {
        echo '<tr class="no-items"><td class="colspanchange" colspan="4">No section titles yet. <a href="' . esc_url(refuge_customizer_section_title_admin_url(array('st_action' => 'add'))) . '">Add one</a>.</td></tr>';
    } else {
        foreach ($titles as $title) {
            $slug = isset($title['slug']) ? $title['slug'] : '';
            $label = isset($title['label']) ? $title['label'] : $slug;
            $text = isset($title['text']) ? $title['text'] : '';
            $tag = refuge_customizer_section_title_shortcode_tag($slug);
            $edit_url = refuge_customizer_section_title_admin_url(array('st_action' => 'edit', 'slug' => $slug));
            $delete_url = wp_nonce_url(
                admin_url('admin-post.php?action=refuge_customizer_section_title_delete&slug=' . rawurlencode($slug)),
                'refuge_customizer_section_title_delete_' . $slug
            );

            echo '<tr>';
            echo '<th scope="row" class="check-column"><input type="checkbox" name="slugs[]" value="' . esc_attr($slug) . '"></th>';
            echo '<td class="title column-title column-primary has-row-actions" data-colname="Title">';
            echo '<strong><a class="row-title" href="' . esc_url($edit_url) . '">' . esc_html($label) . '</a></strong>';
            if ($text !== '' && $text !== $label) {
                echo '<p class="description" style="margin:4px 0 0">' . esc_html($text) . '</p>';
            }
            echo '<div class="row-actions">';
            echo '<span class="edit"><a href="' . esc_url($edit_url) . '">Edit</a> | </span>';
            echo '<span class="trash"><a href="' . esc_url($delete_url) . '" class="submitdelete" onclick="return confirm(\'Delete this section title?\');">Delete</a></span>';
            echo '</div>';
            echo '<button type="button" class="toggle-row"><span class="screen-reader-text">Show more details</span></button>';
            echo '</td>';
            echo '<td data-colname="Slug"><code>' . esc_html($slug) . '</code></td>';
            echo '<td data-colname="Shortcode"><code>[' . esc_html($tag) . ']</code></td>';
            echo '</tr>';
        }
    }

    echo '</tbody><tfoot><tr>';
    echo '<td class="manage-column column-cb check-column"><input type="checkbox" id="cb-select-all-2"></td>';
    echo '<th scope="col" class="manage-column column-title column-primary">Title</th>';
    echo '<th scope="col" class="manage-column">Slug</th>';
    echo '<th scope="col" class="manage-column">Shortcode</th>';
    echo '</tr></tfoot></table>';

    echo '<div class="tablenav bottom"><div class="alignleft actions bulkactions">';
    echo '<label for="bulk-action-selector-bottom" class="screen-reader-text">Select bulk action</label>';
    echo '<select name="bulk_action" id="bulk-action-selector-bottom">';
    echo '<option value="-1">Bulk actions</option>';
    echo '<option value="delete">Delete</option>';
    echo '</select> ';
    echo '<input type="submit" class="button action" value="Apply">';
    echo '</div><br class="clear"></div>';

    echo '</form></div>';
}

/**
 * Add / Edit screen for one section title.
 *
 * @param string $action add|edit
 */
function refuge_customizer_render_section_title_edit_screen($action) {
    $is_edit = ($action === 'edit');
    $slug = isset($_GET['slug']) ? refuge_customizer_section_title_clean_slug(wp_unslash($_GET['slug'])) : '';
    $title = $is_edit ? refuge_customizer_section_title_by_slug($slug) : null;

    if ($is_edit && !$title) {
        echo '<div class="wrap"><h1>Section Titles</h1>';
        echo '<div class="notice notice-error"><p>That section title was not found.</p></div>';
        echo '<p><a href="' . esc_url(refuge_customizer_section_title_admin_url()) . '">&larr; Back to Section Titles</a></p></div>';
        return;
    }

    if (!$title) {
        $title = refuge_customizer_section_title_item_defaults();
        $title['slug'] = '';
        $title['label'] = '';
        $title['text'] = '';
    }

    $fonts = array(
        'zilla' => 'Zilla Slab (display)',
        'heading' => 'Site heading font',
        'georgia' => 'Georgia',
        'serif' => 'System serif',
    );
    $heading = $is_edit ? ('Edit Section Title') : 'Add New Section Title';
    $tag = $is_edit ? refuge_customizer_section_title_shortcode_tag($title['slug']) : '';

    echo '<div class="wrap">';
    echo '<h1>' . esc_html($heading) . '</h1>';
    echo '<p><a href="' . esc_url(refuge_customizer_section_title_admin_url()) . '">&larr; All Section Titles</a></p>';

    if ($tag !== '') {
        echo '<p>Shortcode: <code>[' . esc_html($tag) . ']</code></p>';
    }

    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="max-width:720px">';
    echo '<input type="hidden" name="action" value="refuge_customizer_section_title_save_item">';
    echo '<input type="hidden" name="original_slug" value="' . esc_attr($is_edit ? $title['slug'] : '') . '">';
    wp_nonce_field('refuge_customizer_section_title_save_item', 'refuge_customizer_nonce');

    $base = 'refuge_customizer_section_title_item';

    refuge_customizer_text_field('Admin label', 'refuge-st-label', $base . '[label]', $title['label']);
    echo '<p class="description">Shown in the list table (like a page title).</p>';

    refuge_customizer_text_field('Slug (shortcode suffix)', 'refuge-st-slug', $base . '[slug]', $title['slug']);
    echo '<p class="description">Letters, numbers, and underscores only. Shortcode becomes <code>[refuge_section_title_your_slug]</code>.</p>';

    refuge_customizer_text_field('Title text', 'refuge-st-text', $base . '[text]', $title['text']);
    echo '<p class="description">Use {{WORD}} around any word or phrase that should get the gold underline.</p>';

    refuge_customizer_textarea_field('Supporting sentence (optional)', 'refuge-st-subtitle', $base . '[subtitle]', $title['subtitle']);

    echo '<p style="margin:12px 0 0"><label for="refuge-st-font"><strong>Font</strong></label><br>';
    echo '<select id="refuge-st-font" name="' . esc_attr($base . '[font_family]') . '">';
    foreach ($fonts as $key => $label) {
        echo '<option value="' . esc_attr($key) . '"' . selected($title['font_family'], $key, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select></p>';

    echo '<p style="margin:12px 0 0"><label for="refuge-st-color"><strong>Font color</strong></label><br>';
    echo '<input type="text" class="regular-text" id="refuge-st-color" name="' . esc_attr($base . '[font_color]') . '" value="' . esc_attr($title['font_color']) . '" placeholder="#1f2a44"></p>';

    echo '<p style="margin:12px 0 0"><label for="refuge-st-size"><strong>Font size (px)</strong></label><br>';
    echo '<input type="number" min="18" max="96" step="1" id="refuge-st-size" name="' . esc_attr($base . '[font_size]') . '" value="' . esc_attr($title['font_size']) . '"></p>';

    echo '<p style="margin:12px 0 0"><label for="refuge-st-underline"><strong>Underline color</strong></label><br>';
    echo '<input type="text" class="regular-text" id="refuge-st-underline" name="' . esc_attr($base . '[underline_color]') . '" value="' . esc_attr($title['underline_color']) . '" placeholder="#deae64"></p>';

    echo '<p><label for="refuge-st-stars">';
    echo '<input type="checkbox" id="refuge-st-stars" name="' . esc_attr($base . '[show_stars]') . '" value="1"' . checked(!empty($title['show_stars']), true, false) . '> ';
    echo '<strong>Show gold stars (left)</strong></label></p>';

    echo '<p><label for="refuge-st-shine">';
    echo '<input type="checkbox" id="refuge-st-shine" name="' . esc_attr($base . '[show_shine]') . '" value="1"' . checked(!empty($title['show_shine']), true, false) . '> ';
    echo '<strong>Show shine marks (right)</strong></label></p>';

    submit_button($is_edit ? 'Update Section Title' : 'Add Section Title');
    echo '</form></div>';
}

function refuge_customizer_render_join_path_fields() {
    $content = refuge_customizer_join_path_content();
    $labels = array(
        'Give Your Time',
        'Give Your Finances',
        'Give Food',
        'Join Our Team',
    );

    echo '<p class="description">Four path steps with no numbered circles. Each step’s tag text is editable, and the tag can be hidden per step.</p>';

    foreach ($content['steps'] as $i => $step) {
        $n = $i + 1;
        echo '<h2>Step ' . esc_html((string) $n) . ' — ' . esc_html($labels[$i]) . '</h2>';
        echo '<input type="hidden" name="refuge_customizer_join_path[steps][' . esc_attr((string) $i) . '][art]" value="' . esc_attr($step['art']) . '">';
        echo '<input type="hidden" name="refuge_customizer_join_path[steps][' . esc_attr((string) $i) . '][tag_theme]" value="' . esc_attr($step['tag_theme']) . '">';

        refuge_customizer_text_field(
            'Heading',
            'refuge-join-' . $i . '-heading',
            'refuge_customizer_join_path[steps][' . $i . '][heading]',
            $step['heading']
        );
        refuge_customizer_text_field(
            'Tag text',
            'refuge-join-' . $i . '-tag',
            'refuge_customizer_join_path[steps][' . $i . '][tag]',
            $step['tag']
        );
        $tag_id = 'refuge-join-' . $i . '-show-tag';
        echo '<p><label for="' . esc_attr($tag_id) . '">';
        echo '<input type="checkbox" id="' . esc_attr($tag_id) . '" name="refuge_customizer_join_path[steps][' . esc_attr((string) $i) . '][show_tag]" value="1"' . checked(!empty($step['show_tag']), true, false) . '> ';
        echo '<strong>Show tag</strong></label></p>';
        echo '<p class="description">Uncheck to hide this step’s tag on the front end. Tag text is still saved for later.</p>';

        refuge_customizer_textarea_field(
            'Description',
            'refuge-join-' . $i . '-description',
            'refuge_customizer_join_path[steps][' . $i . '][description]',
            $step['description']
        );
        refuge_customizer_text_field(
            'Link label',
            'refuge-join-' . $i . '-link-label',
            'refuge_customizer_join_path[steps][' . $i . '][link_label]',
            $step['link_label']
        );
        refuge_customizer_text_field(
            'Link URL',
            'refuge-join-' . $i . '-link-url',
            'refuge_customizer_join_path[steps][' . $i . '][link_url]',
            $step['link_url']
        );
        echo '<p class="description">Full link or on-page link such as #volunteer. Leave the label empty to hide the link.</p>';
    }
}

/**
 * Extension slug for the submenu page being viewed.
 */
function refuge_customizer_requested_extension() {
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    $prefix = 'refuge-customizer-';
    if (strpos($page, $prefix) !== 0) {
        return '';
    }
    return substr($page, strlen($prefix));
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

    $slug = isset($_POST['refuge_customizer_slug']) ? sanitize_key(wp_unslash($_POST['refuge_customizer_slug'])) : '';
    $extension = refuge_customizer_extension($slug);
    if (!$extension) {
        wp_die(esc_html('That extension is not registered.'));
    }

    if ($slug === 'close-the-gap-animation') {
        $raw = array();
        if (isset($_POST['refuge_customizer_close_the_gap']) && is_array($_POST['refuge_customizer_close_the_gap'])) {
            $raw = wp_unslash($_POST['refuge_customizer_close_the_gap']);
        }
        update_option('refuge_customizer_close_the_gap', refuge_customizer_sanitize_content($raw));
    } elseif ($slug === 'hero-title') {
        $hero_raw = array();
        if (isset($_POST['refuge_customizer_hero_title']) && is_array($_POST['refuge_customizer_hero_title'])) {
            $hero_raw = wp_unslash($_POST['refuge_customizer_hero_title']);
        }
        update_option('refuge_customizer_hero_title', refuge_customizer_sanitize_hero_title($hero_raw));
    } elseif ($slug === 'our-programs') {
        $programs_raw = array();
        if (isset($_POST['refuge_customizer_our_programs']) && is_array($_POST['refuge_customizer_our_programs'])) {
            $programs_raw = wp_unslash($_POST['refuge_customizer_our_programs']);
        }
        update_option('refuge_customizer_our_programs', refuge_customizer_sanitize_our_programs($programs_raw));
    } elseif ($slug === 'section-title') {
        // List screen only posts the preview switch (titles edited via item handlers).
        if (empty($_POST['refuge_customizer_section_title_preview_only'])) {
            $title_raw = array();
            if (isset($_POST['refuge_customizer_section_title']) && is_array($_POST['refuge_customizer_section_title'])) {
                $title_raw = wp_unslash($_POST['refuge_customizer_section_title']);
            }
            update_option('refuge_customizer_section_title', refuge_customizer_sanitize_section_title($title_raw));
        }
    } elseif ($slug === 'join-path') {
        $join_raw = array();
        if (isset($_POST['refuge_customizer_join_path']) && is_array($_POST['refuge_customizer_join_path'])) {
            $join_raw = wp_unslash($_POST['refuge_customizer_join_path']);
        }
        update_option('refuge_customizer_join_path', refuge_customizer_sanitize_join_path($join_raw));
    }

    $preview = get_option('refuge_customizer_admin_preview', array());
    if (!is_array($preview)) {
        $preview = array();
    }
    $posted = array();
    if (isset($_POST['refuge_customizer_preview']) && is_array($_POST['refuge_customizer_preview'])) {
        $posted = wp_unslash($_POST['refuge_customizer_preview']);
    }
    $preview[$slug] = !empty($posted[$slug]) ? '1' : '0';
    update_option('refuge_customizer_admin_preview', $preview);

    wp_safe_redirect(admin_url('admin.php?page=' . refuge_customizer_admin_page($slug) . '&updated=1'));
    exit;
}
add_action('admin_post_refuge_customizer_save', 'refuge_customizer_handle_save');

/**
 * Save one section title (add or edit).
 */
function refuge_customizer_handle_section_title_save_item() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html('You cannot edit Refuge Customizer.'));
    }
    check_admin_referer('refuge_customizer_section_title_save_item', 'refuge_customizer_nonce');

    $raw = array();
    if (isset($_POST['refuge_customizer_section_title_item']) && is_array($_POST['refuge_customizer_section_title_item'])) {
        $raw = wp_unslash($_POST['refuge_customizer_section_title_item']);
    }
    $original = isset($_POST['original_slug']) ? refuge_customizer_section_title_clean_slug(wp_unslash($_POST['original_slug'])) : '';
    $saved_slug = refuge_customizer_section_title_upsert($raw, $original);

    if ($saved_slug === '') {
        wp_safe_redirect(refuge_customizer_section_title_admin_url(array('st_action' => 'add', 'error' => '1')));
        exit;
    }

    wp_safe_redirect(
        refuge_customizer_section_title_admin_url(
            array(
                'st_action' => 'edit',
                'slug' => $saved_slug,
                'updated' => '1',
            )
        )
    );
    exit;
}
add_action('admin_post_refuge_customizer_section_title_save_item', 'refuge_customizer_handle_section_title_save_item');

/**
 * Delete one section title.
 */
function refuge_customizer_handle_section_title_delete() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html('You cannot edit Refuge Customizer.'));
    }
    $slug = isset($_GET['slug']) ? refuge_customizer_section_title_clean_slug(wp_unslash($_GET['slug'])) : '';
    check_admin_referer('refuge_customizer_section_title_delete_' . $slug);
    if ($slug !== '') {
        refuge_customizer_section_title_delete($slug);
    }
    wp_safe_redirect(refuge_customizer_section_title_admin_url(array('deleted' => '1')));
    exit;
}
add_action('admin_post_refuge_customizer_section_title_delete', 'refuge_customizer_handle_section_title_delete');

/**
 * Bulk actions for section titles list.
 */
function refuge_customizer_handle_section_title_bulk() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html('You cannot edit Refuge Customizer.'));
    }
    check_admin_referer('refuge_customizer_section_title_bulk', 'refuge_customizer_nonce');

    $bulk = isset($_POST['bulk_action']) ? sanitize_key(wp_unslash($_POST['bulk_action'])) : '';
    $slugs = array();
    if (isset($_POST['slugs']) && is_array($_POST['slugs'])) {
        foreach (wp_unslash($_POST['slugs']) as $slug) {
            $clean = refuge_customizer_section_title_clean_slug($slug);
            if ($clean !== '') {
                $slugs[] = $clean;
            }
        }
    }

    if ($bulk === 'delete' && count($slugs) > 0) {
        refuge_customizer_section_title_delete($slugs);
        wp_safe_redirect(refuge_customizer_section_title_admin_url(array('deleted' => '1')));
        exit;
    }

    wp_safe_redirect(refuge_customizer_section_title_admin_url());
    exit;
}
add_action('admin_post_refuge_customizer_section_title_bulk', 'refuge_customizer_handle_section_title_bulk');

function refuge_customizer_admin_notice() {
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if (strpos($page, 'refuge-customizer') !== 0) {
        return;
    }

    if (!empty($_GET['deleted'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Section title deleted.</p></div>';
        return;
    }
    if (!empty($_GET['error'])) {
        echo '<div class="notice notice-error is-dismissible"><p>Could not save that section title. Add a label or title text and try again.</p></div>';
        return;
    }
    if (empty($_GET['updated'])) {
        return;
    }

    $slug = refuge_customizer_requested_extension();
    $extension = $slug !== '' ? refuge_customizer_extension($slug) : null;
    $label = $extension ? $extension['label'] : 'Refuge Customizer';
    if ($slug === 'section-title' && isset($_GET['st_action']) && $_GET['st_action'] === 'edit') {
        echo '<div class="notice notice-success is-dismissible"><p>Section title saved.</p></div>';
        return;
    }
    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($label) . ' saved.</p></div>';
}
add_action('admin_notices', 'refuge_customizer_admin_notice');
