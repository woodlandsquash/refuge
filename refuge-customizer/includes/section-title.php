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
        'font_family' => 'zilla',
        'font_color' => '#1f2a44',
        'font_size' => '48',
        'show_stars' => true,
        'show_shine' => true,
        'underline_color' => '#d4a84b',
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
 * Turn {{WORD}} markers into hand-drawn underline spans.
 *
 * @param string $text            Title with optional {{underline}} markers.
 * @param string $underline_color Hex color for the underline stroke.
 */
function refuge_customizer_section_title_html($text, $underline_color = '#d4a84b') {
    $text = (string) $text;
    if ($text === '') {
        return '';
    }

    $parts = preg_split('/\{\{([^{}]+)\}\}/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (!is_array($parts) || count($parts) === 0) {
        return esc_html($text);
    }

    $html = '';
    /*
     * YOU double-wave brush — solid filled ribbons along the exact 2.9.10
     * centerlines (title-underline-ref-you / brushstroke ref). Not a cigar blob.
     */
    $underline = '<svg class="refuge-section-title__underline" viewBox="0 0 100 16" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        . '<path class="refuge-section-title__brush refuge-section-title__brush--long" fill="' . esc_attr($underline_color) . '" d="M3.02 5.1 L5.75 4.74 L8.44 4.6 L11.1 4.64 L13.76 4.81 L16.41 5.06 L19.09 5.35 L21.79 5.63 L24.53 5.86 L27.33 5.97 L30.18 5.93 L33.12 5.69 L36.13 5.19 L39.03 4.74 L41.87 4.55 L44.66 4.58 L47.42 4.77 L50.17 5.08 L52.91 5.44 L55.67 5.8 L58.46 6.1 L61.28 6.29 L64.16 6.31 L67.11 6.09 L70.12 5.6 L72.99 5.1 L75.71 4.81 L78.3 4.7 L80.76 4.71 L83.1 4.81 L85.34 4.95 L87.48 5.11 L89.53 5.23 L91.51 5.27 L93.41 5.19 L95.25 4.95 L97.03 4.5 L96.97 4.3 L95.2 4.63 L93.39 4.76 L91.52 4.73 L89.58 4.6 L87.54 4.39 L85.41 4.15 L83.17 3.91 L80.8 3.74 L78.29 3.65 L75.65 3.71 L72.84 3.94 L69.88 4.4 L66.97 4.84 L64.13 5.01 L61.34 4.97 L58.58 4.76 L55.84 4.45 L53.09 4.09 L50.33 3.73 L47.54 3.43 L44.71 3.26 L41.83 3.25 L38.89 3.48 L35.87 4.01 L32.96 4.53 L30.12 4.83 L27.33 4.93 L24.58 4.88 L21.86 4.74 L19.16 4.55 L16.48 4.34 L13.8 4.18 L11.12 4.11 L8.42 4.17 L5.71 4.42 L2.98 4.9 Z"/>'
        . '<path class="refuge-section-title__brush refuge-section-title__brush--short" fill="' . esc_attr($underline_color) . '" d="M30.02 11.3 L33.62 10.8 L37.21 10.64 L40.79 10.73 L44.37 10.98 L47.97 11.3 L51.57 11.61 L55.19 11.82 L58.82 11.84 L62.47 11.57 L66.12 10.94 L69.61 10.3 L72.98 10.01 L76.25 9.97 L79.4 10.11 L82.46 10.35 L85.4 10.62 L88.24 10.82 L90.96 10.9 L93.55 10.75 L96.02 10.3 L95.98 10.1 L93.53 10.39 L90.96 10.39 L88.28 10.19 L85.48 9.87 L82.54 9.5 L79.48 9.17 L76.27 8.96 L72.94 8.95 L69.47 9.22 L65.88 9.86 L62.33 10.49 L58.78 10.78 L55.21 10.81 L51.63 10.67 L48.03 10.45 L44.43 10.23 L40.81 10.09 L37.19 10.13 L33.58 10.44 L29.98 11.1 Z"/>'
        . '</svg>';

    foreach ($parts as $index => $part) {
        if ($part === '') {
            continue;
        }
        if ($index % 2 === 1) {
            $html .= '<span class="refuge-section-title__marked">'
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
    return isset($fonts[$key]) ? $fonts[$key] : $fonts['zilla'];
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
