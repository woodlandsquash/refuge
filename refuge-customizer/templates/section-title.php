<?php
/**
 * Section title markup — headline + optional decorations and subtitle.
 *
 * @package Refuge_Customizer
 *
 * @var string               $refuge_section_title_id Unique section id.
 * @var array<string, mixed> $refuge_section_title    Sanitized title content.
 */

if (!defined('ABSPATH')) {
    exit;
}

$text = isset($refuge_section_title['text']) ? $refuge_section_title['text'] : '';
$subtitle = isset($refuge_section_title['subtitle']) ? $refuge_section_title['subtitle'] : '';
$font_family = refuge_customizer_section_title_font_css(isset($refuge_section_title['font_family']) ? $refuge_section_title['font_family'] : 'zilla');
$font_color = isset($refuge_section_title['font_color']) ? $refuge_section_title['font_color'] : '#1f2a44';
$font_size = isset($refuge_section_title['font_size']) ? (int) $refuge_section_title['font_size'] : 48;
$underline_color = isset($refuge_section_title['underline_color']) ? $refuge_section_title['underline_color'] : '#d4a84b';
$show_stars = !empty($refuge_section_title['show_stars']);
$show_shine = !empty($refuge_section_title['show_shine']);
$title_html = refuge_customizer_section_title_html($text, $underline_color);

$style = '--refuge-st-color:' . esc_attr($font_color) . ';'
    . '--refuge-st-size:' . esc_attr((string) $font_size) . 'px;'
    . '--refuge-st-font:' . $font_family . ';'
    . '--refuge-st-underline:' . esc_attr($underline_color) . ';';
?>
<section
	id="<?php echo esc_attr($refuge_section_title_id); ?>"
	class="refuge-section-title<?php echo $show_stars ? ' has-stars' : ''; ?><?php echo $show_shine ? ' has-shine' : ''; ?>"
	style="<?php echo esc_attr($style); ?>"
	aria-label="<?php echo esc_attr__('Section title', 'refuge-customizer'); ?>"
>
	<div class="refuge-section-title__row">
		<?php if ($show_stars) : ?>
			<span class="refuge-section-title__stars" aria-hidden="true">
				<svg viewBox="0 0 64 48" width="64" height="48" focusable="false">
					<path d="M18 22 L20.2 27.2 L26 28 L20.2 28.8 L18 34 L15.8 28.8 L10 28 L15.8 27.2 Z" fill="var(--refuge-st-underline, #d4a84b)"/>
					<path d="M40 8 L41.6 12.2 L46 13 L41.6 13.8 L40 18 L38.4 13.8 L34 13 L38.4 12.2 Z" fill="var(--refuge-st-underline, #d4a84b)"/>
					<path d="M48 28 L49.1 30.8 L52 31.4 L49.1 32 L48 34.8 L46.9 32 L44 31.4 L46.9 30.8 Z" fill="var(--refuge-st-underline, #d4a84b)"/>
				</svg>
			</span>
		<?php endif; ?>

		<?php if (trim($text) !== '') : ?>
			<h2 class="refuge-section-title__heading"><?php echo $title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper ?></h2>
		<?php endif; ?>

		<?php if ($show_shine) : ?>
			<span class="refuge-section-title__shine" aria-hidden="true">
				<svg viewBox="0 0 48 40" width="48" height="40" focusable="false">
					<path d="M8 10 L22 6" stroke="#e08a3a" stroke-width="2.4" stroke-linecap="round"/>
					<path d="M10 18 L26 16" stroke="#e08a3a" stroke-width="2.4" stroke-linecap="round"/>
					<path d="M12 26 L24 28" stroke="#e08a3a" stroke-width="2.4" stroke-linecap="round"/>
				</svg>
			</span>
		<?php endif; ?>
	</div>

	<?php if (trim($subtitle) !== '') : ?>
		<p class="refuge-section-title__subtitle"><?php echo esc_html($subtitle); ?></p>
	<?php endif; ?>
</section>
