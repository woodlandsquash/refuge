<?php
/**
 * Reusable section titles — multiple admin-managed headlines, each with its own shortcode.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default single title (used as the first item for new installs / migration).
 *
 * @return array<string, mixed>
 */
function refuge_customizer_section_title_item_defaults() {
    return array(
        'slug' => 'join_our_work',
        'label' => 'Join our work',
        'text' => 'How can {{YOU}} join our work?',
        'subtitle' => '',
        'font_family' => 'heading',
        'font_color' => '#214463',
        'font_size' => '48',
        'show_stars' => true,
        'show_shine' => true,
        'underline_color' => '#deae64',
    );
}

/**
 * @return array{titles: array<int, array<string, mixed>>}
 */
function refuge_customizer_section_title_defaults() {
    return array(
        'titles' => array(
            refuge_customizer_section_title_item_defaults(),
        ),
    );
}

/**
 * Allowed display fonts for the section title.
 *
 * @return array<string, string>
 */
function refuge_customizer_section_title_fonts() {
    return array(
        'zilla' => '"Zilla Slab", Georgia, serif',
        'heading' => 'var(--refuge-heading-font)',
        'georgia' => 'Georgia, "Times New Roman", serif',
        'serif' => 'ui-serif, Georgia, serif',
    );
}

/**
 * Sanitize a shortcode slug (letters, numbers, underscores).
 *
 * @param mixed $value Raw slug.
 */
function refuge_customizer_section_title_clean_slug($value) {
    $value = is_scalar($value) ? (string) $value : '';
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9_]+/', '_', $value);
    $value = trim((string) $value, '_');
    if ($value === '') {
        return '';
    }
    // Keep shortcode tag length reasonable.
    if (strlen($value) > 40) {
        $value = substr($value, 0, 40);
        $value = rtrim($value, '_');
    }
    return $value;
}

/**
 * Shortcode tag for one title slug.
 *
 * @param string $slug Sanitized slug.
 */
function refuge_customizer_section_title_shortcode_tag($slug) {
    $slug = refuge_customizer_section_title_clean_slug($slug);
    if ($slug === '') {
        return '';
    }
    return 'refuge_section_title_' . $slug;
}

/**
 * Sanitize one title item.
 *
 * @param mixed                $raw      Raw item.
 * @param array<string, mixed> $fallback Defaults when fields missing.
 * @return array<string, mixed>|null Null when the item should be dropped.
 */
function refuge_customizer_sanitize_section_title_item($raw, $fallback = null) {
    if ($fallback === null) {
        $fallback = refuge_customizer_section_title_item_defaults();
        $fallback['slug'] = '';
        $fallback['label'] = '';
        $fallback['text'] = '';
        $fallback['show_stars'] = true;
        $fallback['show_shine'] = true;
    }

    if (!is_array($raw)) {
        return null;
    }

    // Explicit remove.
    if (!empty($raw['remove'])) {
        return null;
    }

    $slug = refuge_customizer_section_title_clean_slug(isset($raw['slug']) ? $raw['slug'] : '');
    $text = refuge_customizer_clean_line(isset($raw['text']) ? $raw['text'] : '');
    $label = refuge_customizer_clean_line(isset($raw['label']) ? $raw['label'] : '');

    // Skip blank new rows (no slug and no text).
    if ($slug === '' && $text === '' && $label === '') {
        return null;
    }

    if ($slug === '') {
        $base = $label !== '' ? $label : ($text !== '' ? $text : 'section_title');
        $slug = refuge_customizer_section_title_clean_slug($base);
        if ($slug === '') {
            $slug = 'section_title';
        }
    }

    if ($label === '') {
        $label = $slug;
    }

    $fonts = refuge_customizer_section_title_fonts();
    $font = isset($raw['font_family']) ? sanitize_key($raw['font_family']) : $fallback['font_family'];
    if (!isset($fonts[$font])) {
        $font = $fallback['font_family'];
    }

    $color = isset($raw['font_color']) ? sanitize_hex_color($raw['font_color']) : '';
    if (!$color) {
        $color = $fallback['font_color'];
    }

    $underline = isset($raw['underline_color']) ? sanitize_hex_color($raw['underline_color']) : '';
    if (!$underline) {
        $underline = $fallback['underline_color'];
    }

    $size = isset($raw['font_size']) ? absint($raw['font_size']) : 0;
    if ($size < 18) {
        $size = (int) $fallback['font_size'];
    }
    if ($size > 96) {
        $size = 96;
    }

    $show_stars = false;
    if (array_key_exists('show_stars', $raw)) {
        $show_stars = ($raw['show_stars'] === true || $raw['show_stars'] === 1 || $raw['show_stars'] === '1');
    }

    $show_shine = false;
    if (array_key_exists('show_shine', $raw)) {
        $show_shine = ($raw['show_shine'] === true || $raw['show_shine'] === 1 || $raw['show_shine'] === '1');
    }

    return array(
        'slug' => $slug,
        'label' => $label,
        'text' => $text,
        'subtitle' => refuge_customizer_clean_text(isset($raw['subtitle']) ? $raw['subtitle'] : ''),
        'font_family' => $font,
        'font_color' => $color,
        'font_size' => (string) $size,
        'show_stars' => $show_stars,
        'show_shine' => $show_shine,
        'underline_color' => $underline,
    );
}

/**
 * Ensure unique slugs within the list.
 *
 * @param array<int, array<string, mixed>> $titles Titles.
 * @return array<int, array<string, mixed>>
 */
function refuge_customizer_section_title_unique_slugs($titles) {
    $seen = array();
    foreach ($titles as $i => $title) {
        $slug = isset($title['slug']) ? $title['slug'] : 'section_title';
        $base = $slug;
        $n = 2;
        while (isset($seen[$slug])) {
            $slug = $base . '_' . $n;
            $n++;
        }
        $seen[$slug] = true;
        $titles[$i]['slug'] = $slug;
    }
    return $titles;
}

/**
 * @param mixed $raw Saved option or form input.
 * @return array{titles: array<int, array<string, mixed>>}
 */
function refuge_customizer_sanitize_section_title($raw) {
    // Migrate legacy single-title option (flat fields, no titles[]).
    if (is_array($raw) && !isset($raw['titles']) && (isset($raw['text']) || isset($raw['font_family']))) {
        $legacy = $raw;
        if (!isset($legacy['slug'])) {
            $legacy['slug'] = 'join_our_work';
        }
        if (!isset($legacy['label'])) {
            $legacy['label'] = 'Join our work';
        }
        $raw = array('titles' => array($legacy));
    }

    if (!is_array($raw)) {
        return refuge_customizer_section_title_defaults();
    }

    // Explicit empty list (all titles deleted) is allowed.
    if (array_key_exists('titles', $raw) && is_array($raw['titles']) && count($raw['titles']) === 0) {
        return array('titles' => array());
    }

    if (empty($raw['titles']) || !is_array($raw['titles'])) {
        return refuge_customizer_section_title_defaults();
    }

    $clean = array('titles' => array());
    foreach ($raw['titles'] as $item) {
        $sanitized = refuge_customizer_sanitize_section_title_item($item);
        if ($sanitized !== null) {
            $clean['titles'][] = $sanitized;
        }
    }

    if (count($clean['titles']) === 0) {
        // Posted form with only blank/removed rows — keep empty rather than resurrecting defaults.
        return array('titles' => array());
    }

    $clean['titles'] = refuge_customizer_section_title_unique_slugs($clean['titles']);
    return $clean;
}

/**
 * @return array{titles: array<int, array<string, mixed>>}
 */
function refuge_customizer_section_title_content() {
    $saved = get_option('refuge_customizer_section_title', null);
    if (!is_array($saved)) {
        return refuge_customizer_section_title_defaults();
    }
    return refuge_customizer_sanitize_section_title($saved);
}

/**
 * Find one title by slug.
 *
 * @param string $slug Title slug.
 * @return array<string, mixed>|null
 */
function refuge_customizer_section_title_by_slug($slug) {
    $slug = refuge_customizer_section_title_clean_slug($slug);
    if ($slug === '') {
        return null;
    }
    $content = refuge_customizer_section_title_content();
    foreach ($content['titles'] as $title) {
        if (isset($title['slug']) && $title['slug'] === $slug) {
            return $title;
        }
    }
    return null;
}

/**
 * Persist the full titles list.
 *
 * @param array<int, array<string, mixed>> $titles Titles.
 */
function refuge_customizer_section_title_save_all($titles) {
    $clean = refuge_customizer_sanitize_section_title(array('titles' => $titles));
    update_option('refuge_customizer_section_title', $clean);
    return $clean;
}

/**
 * Insert or update one title. When $original_slug is set, that row is replaced
 * (supports slug renames). Returns the saved slug or empty string on failure.
 *
 * @param array<string, mixed> $item          Raw/sanitized item fields.
 * @param string               $original_slug Existing slug when editing.
 */
function refuge_customizer_section_title_upsert($item, $original_slug = '') {
    $sanitized = refuge_customizer_sanitize_section_title_item($item);
    if ($sanitized === null) {
        return '';
    }

    $content = refuge_customizer_section_title_content();
    $titles = $content['titles'];
    $original_slug = refuge_customizer_section_title_clean_slug($original_slug);
    $replaced = false;

    if ($original_slug !== '') {
        foreach ($titles as $i => $title) {
            if (isset($title['slug']) && $title['slug'] === $original_slug) {
                $titles[$i] = $sanitized;
                $replaced = true;
                break;
            }
        }
    }

    if (!$replaced) {
        $titles[] = $sanitized;
    }

    $clean = refuge_customizer_section_title_save_all($titles);
    // Re-resolve slug in case uniqueness renamed it.
    foreach ($clean['titles'] as $title) {
        if ($title['label'] === $sanitized['label'] && $title['text'] === $sanitized['text']) {
            // Prefer exact slug match first.
            if ($title['slug'] === $sanitized['slug']) {
                return $title['slug'];
            }
        }
    }
    return isset($clean['titles'][count($clean['titles']) - 1]['slug'])
        ? $clean['titles'][count($clean['titles']) - 1]['slug']
        : $sanitized['slug'];
}

/**
 * Delete titles by slug.
 *
 * @param array<int, string>|string $slugs One slug or list of slugs.
 * @return int Number removed.
 */
function refuge_customizer_section_title_delete($slugs) {
    if (!is_array($slugs)) {
        $slugs = array($slugs);
    }
    $remove = array();
    foreach ($slugs as $slug) {
        $clean = refuge_customizer_section_title_clean_slug($slug);
        if ($clean !== '') {
            $remove[$clean] = true;
        }
    }
    if (count($remove) === 0) {
        return 0;
    }

    $content = refuge_customizer_section_title_content();
    $kept = array();
    $removed = 0;
    foreach ($content['titles'] as $title) {
        $slug = isset($title['slug']) ? $title['slug'] : '';
        if (isset($remove[$slug])) {
            $removed++;
            continue;
        }
        $kept[] = $title;
    }

    if ($removed > 0) {
        // Allow empty list — sanitize falls back to defaults if empty; store empty intentionally via raw update when all deleted.
        if (count($kept) === 0) {
            update_option('refuge_customizer_section_title', array('titles' => array()));
        } else {
            refuge_customizer_section_title_save_all($kept);
        }
    }
    return $removed;
}

/**
 * The shared marker underline: one filled outline that doubles back.
 *
 * Width stretches with the word. Height stays fixed, so the stroke does not fatten.
 *
 * @param string $class SVG class.
 * @param string $fill  CSS color for the fill.
 */
function refuge_customizer_marker_underline_svg($class, $fill) {
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 760 95" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        . '<path fill="' . esc_attr($fill) . '" d="M0 43'
        . ' Q3 39 22 35 C261 -2 501 -10 740 13'
        . ' C754 15 760 17 760 24 Q760 32 744 33'
        . ' C598 44 451 46 300 69'
        . ' C398 68 491 71 584 91 Q594 95 583 95'
        . ' C457 80 335 81 212 88'
        . ' Q196 88 196 79 Q196 72 210 69'
        . ' C362 39 513 31 673 23'
        . ' C451 8 236 17 22 46 Q5 47 0 43Z"/>'
        . '</svg>';
}

/**
 * Turn {{WORD}} markers into hand-drawn underline spans.
 *
 * @param string $text            Title with optional {{underline}} markers.
 * @param string $underline_color Hex color for the underline stroke.
 */
function refuge_customizer_section_title_html($text, $underline_color = '#deae64') {
    $text = (string) $text;
    if ($text === '') {
        return '';
    }

    $parts = preg_split('/\{\{([^{}]+)\}\}/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (!is_array($parts) || count($parts) === 0) {
        return esc_html($text);
    }

    $html = '';
    $underline = refuge_customizer_marker_underline_svg('refuge-section-title__underline', $underline_color);

    foreach ($parts as $index => $part) {
        if ($part === '') {
            continue;
        }
        if ($index % 2 === 1) {
            // Give descenders, punctuation and unfamiliar glyphs room below the baseline.
            $clearance = preg_match('/[gjpqy]|[^A-Za-z ]/', $part) ? ' refuge-section-title__marked--deep' : '';
            $html .= '<span class="refuge-section-title__marked' . $clearance . '">'
                . esc_html($part)
                . $underline
                . '</span>';
        } else {
            $html .= esc_html($part);
        }
    }

    return $html;
}

/**
 * CSS font-family value for the saved font key.
 *
 * @param string $key Font key.
 */
function refuge_customizer_section_title_font_css($key) {
    $fonts = refuge_customizer_section_title_fonts();
    return isset($fonts[$key]) ? $fonts[$key] : $fonts['heading'];
}

/**
 * Render one section title by slug.
 *
 * @param string $slug Title slug.
 */
function refuge_customizer_render_section_title($slug = '') {
    static $instance = 0;
    $instance++;

    $title = null;
    if ($slug !== '') {
        $title = refuge_customizer_section_title_by_slug($slug);
    }
    if (!$title) {
        $content = refuge_customizer_section_title_content();
        $title = isset($content['titles'][0]) ? $content['titles'][0] : refuge_customizer_section_title_item_defaults();
    }

    $refuge_section_title_id = 'refuge-section-title-' . $instance;
    $refuge_section_title = $title;

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/section-title.php';
    return (string) ob_get_clean();
}

/**
 * Visible stand-in when the section title preview switch is off.
 *
 * @param string $slug Optional slug for the placeholder label.
 */
function refuge_customizer_section_title_placeholder($slug = '') {
    $title = $slug !== '' ? refuge_customizer_section_title_by_slug($slug) : null;
    if (!$title) {
        $content = refuge_customizer_section_title_content();
        $title = isset($content['titles'][0]) ? $content['titles'][0] : refuge_customizer_section_title_item_defaults();
    }

    $plain = preg_replace('/\{\{([^{}]+)\}\}/', '$1', isset($title['text']) ? (string) $title['text'] : '');
    $label = isset($title['label']) && $title['label'] !== '' ? $title['label'] : 'Section Title';

    return '<div class="refuge-customizer-placeholder" style="margin:0;padding:14px 16px;border:1px dashed #1f4762;background:#f7f3ec;color:#3a4654;font:600 16px/1.35 Helvetica,Arial,sans-serif;text-align:left;">'
        . '<strong>' . esc_html($label) . '</strong> is hidden in the editor. Visitors still see it on the live page. Turn on “Show in WordPress and Divi admin preview” under Refuge Customizer.'
        . (trim((string) $plain) !== '' ? '<span style="display:block;margin-top:8px;font-weight:700;">' . esc_html($plain) . '</span>' : '')
        . '</div>';
}

/**
 * Register a shortcode for every saved title slug.
 */
function refuge_customizer_register_section_title_shortcodes() {
    $content = refuge_customizer_section_title_content();
    foreach ($content['titles'] as $title) {
        $tag = refuge_customizer_section_title_shortcode_tag(isset($title['slug']) ? $title['slug'] : '');
        if ($tag === '' || shortcode_exists($tag)) {
            continue;
        }
        add_shortcode($tag, 'refuge_customizer_section_title_dynamic_shortcode');
    }
}
add_action('init', 'refuge_customizer_register_section_title_shortcodes', 20);

/**
 * Handler for [refuge_section_title_{slug}] shortcodes.
 *
 * @param mixed  $atts Shortcode attributes (unused).
 * @param string $content Enclosed content (unused).
 * @param string $tag     Full shortcode tag.
 */
function refuge_customizer_section_title_dynamic_shortcode($atts = array(), $content = '', $tag = '') {
    unset($atts, $content);
    $prefix = 'refuge_section_title_';
    $slug = '';
    if (is_string($tag) && strpos($tag, $prefix) === 0) {
        $slug = substr($tag, strlen($prefix));
    }

    if (refuge_customizer_use_placeholder('section-title')) {
        return refuge_customizer_section_title_placeholder($slug);
    }

    refuge_customizer_enqueue_section_title_assets();
    return refuge_customizer_render_section_title($slug);
}

/**
 * Legacy / attribute form: [refuge_section_title] or [refuge_section_title id="slug"].
 *
 * @param mixed $atts Shortcode attributes.
 */
function refuge_customizer_section_title_shortcode($atts = array()) {
    $atts = shortcode_atts(
        array(
            'id' => '',
            'slug' => '',
        ),
        is_array($atts) ? $atts : array(),
        'refuge_section_title'
    );

    $slug = $atts['slug'] !== '' ? $atts['slug'] : $atts['id'];
    $slug = refuge_customizer_section_title_clean_slug($slug);

    if (refuge_customizer_use_placeholder('section-title')) {
        return refuge_customizer_section_title_placeholder($slug);
    }

    refuge_customizer_enqueue_section_title_assets();
    return refuge_customizer_render_section_title($slug);
}
