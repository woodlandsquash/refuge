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

function refuge_customizer_render_section_title_fields() {
    $content = refuge_customizer_section_title_content();
    $fonts = array(
        'zilla' => 'Zilla Slab (display)',
        'heading' => 'Site heading font',
        'georgia' => 'Georgia',
        'serif' => 'System serif',
    );

    echo '<p class="description">Create as many section titles as you need. Each title gets its own shortcode from the <strong>slug</strong>: <code>[refuge_section_title_your_slug]</code>. Wrap underlined words in double braces, for example: How can {{YOU}} join our work?</p>';

    echo '<table class="widefat striped" style="max-width:860px;margin:12px 0 20px"><thead><tr><th>Label</th><th>Shortcode</th></tr></thead><tbody>';
    foreach ($content['titles'] as $title) {
        $tag = refuge_customizer_section_title_shortcode_tag($title['slug']);
        echo '<tr><td>' . esc_html($title['label']) . '</td><td><code>[' . esc_html($tag) . ']</code></td></tr>';
    }
    echo '</tbody></table>';

    $titles = $content['titles'];
    // Empty slot for adding another title on save.
    $titles[] = array(
        'slug' => '',
        'label' => '',
        'text' => '',
        'subtitle' => '',
        'font_family' => 'zilla',
        'font_color' => '#1f2a44',
        'font_size' => '48',
        'show_stars' => true,
        'show_shine' => true,
        'underline_color' => '#d4a84b',
    );

    foreach ($titles as $i => $title) {
        $is_new = ($i === count($titles) - 1);
        $n = $i + 1;
        $heading = $is_new ? 'Add another title' : ('Title ' . $n . ' — ' . $title['label']);
        echo '<h2>' . esc_html($heading) . '</h2>';
        if ($is_new) {
            echo '<p class="description">Fill these fields and save to create a new title. Leave blank to skip.</p>';
        } else {
            $tag = refuge_customizer_section_title_shortcode_tag($title['slug']);
            echo '<p class="description">Shortcode: <code>[' . esc_html($tag) . ']</code></p>';
        }

        $base = 'refuge_customizer_section_title[titles][' . $i . ']';

        refuge_customizer_text_field(
            'Admin label',
            'refuge-section-title-' . $i . '-label',
            $base . '[label]',
            $title['label']
        );
        refuge_customizer_text_field(
            'Slug (shortcode suffix)',
            'refuge-section-title-' . $i . '-slug',
            $base . '[slug]',
            $title['slug']
        );
        echo '<p class="description">Letters, numbers, and underscores only. Shortcode becomes <code>[refuge_section_title_slug]</code>.</p>';

        refuge_customizer_text_field(
            'Title text',
            'refuge-section-title-' . $i . '-text',
            $base . '[text]',
            $title['text']
        );
        echo '<p class="description">Use {{WORD}} around any word or phrase that should get the gold underline.</p>';

        refuge_customizer_textarea_field(
            'Supporting sentence (optional)',
            'refuge-section-title-' . $i . '-subtitle',
            $base . '[subtitle]',
            $title['subtitle']
        );

        echo '<p style="margin:12px 0 0"><label for="refuge-section-title-' . esc_attr((string) $i) . '-font"><strong>Font</strong></label><br>';
        echo '<select id="refuge-section-title-' . esc_attr((string) $i) . '-font" name="' . esc_attr($base . '[font_family]') . '">';
        foreach ($fonts as $key => $label) {
            echo '<option value="' . esc_attr($key) . '"' . selected($title['font_family'], $key, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select></p>';

        echo '<p style="margin:12px 0 0"><label for="refuge-section-title-' . esc_attr((string) $i) . '-color"><strong>Font color</strong></label><br>';
        echo '<input type="text" class="regular-text" id="refuge-section-title-' . esc_attr((string) $i) . '-color" name="' . esc_attr($base . '[font_color]') . '" value="' . esc_attr($title['font_color']) . '" placeholder="#1f2a44"></p>';

        echo '<p style="margin:12px 0 0"><label for="refuge-section-title-' . esc_attr((string) $i) . '-size"><strong>Font size (px)</strong></label><br>';
        echo '<input type="number" min="18" max="96" step="1" id="refuge-section-title-' . esc_attr((string) $i) . '-size" name="' . esc_attr($base . '[font_size]') . '" value="' . esc_attr($title['font_size']) . '"></p>';

        echo '<p style="margin:12px 0 0"><label for="refuge-section-title-' . esc_attr((string) $i) . '-underline"><strong>Underline color</strong></label><br>';
        echo '<input type="text" class="regular-text" id="refuge-section-title-' . esc_attr((string) $i) . '-underline" name="' . esc_attr($base . '[underline_color]') . '" value="' . esc_attr($title['underline_color']) . '" placeholder="#d4a84b"></p>';

        $stars_id = 'refuge-section-title-' . $i . '-stars';
        echo '<p><label for="' . esc_attr($stars_id) . '">';
        echo '<input type="checkbox" id="' . esc_attr($stars_id) . '" name="' . esc_attr($base . '[show_stars]') . '" value="1"' . checked(!empty($title['show_stars']), true, false) . '> ';
        echo '<strong>Show gold stars (left)</strong></label></p>';

        $shine_id = 'refuge-section-title-' . $i . '-shine';
        echo '<p><label for="' . esc_attr($shine_id) . '">';
        echo '<input type="checkbox" id="' . esc_attr($shine_id) . '" name="' . esc_attr($base . '[show_shine]') . '" value="1"' . checked(!empty($title['show_shine']), true, false) . '> ';
        echo '<strong>Show shine marks (right)</strong></label></p>';

        if (!$is_new) {
            $remove_id = 'refuge-section-title-' . $i . '-remove';
            echo '<p><label for="' . esc_attr($remove_id) . '">';
            echo '<input type="checkbox" id="' . esc_attr($remove_id) . '" name="' . esc_attr($base . '[remove]') . '" value="1"> ';
            echo '<strong>Remove this title</strong></label></p>';
        }
    }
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
        $title_raw = array();
        if (isset($_POST['refuge_customizer_section_title']) && is_array($_POST['refuge_customizer_section_title'])) {
            $title_raw = wp_unslash($_POST['refuge_customizer_section_title']);
        }
        update_option('refuge_customizer_section_title', refuge_customizer_sanitize_section_title($title_raw));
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

function refuge_customizer_admin_notice() {
    if (empty($_GET['updated'])) {
        return;
    }
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if (strpos($page, 'refuge-customizer') !== 0) {
        return;
    }
    $slug = refuge_customizer_requested_extension();
    $extension = $slug !== '' ? refuge_customizer_extension($slug) : null;
    $label = $extension ? $extension['label'] : 'Refuge Customizer';
    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($label) . ' saved.</p></div>';
}
add_action('admin_notices', 'refuge_customizer_admin_notice');
