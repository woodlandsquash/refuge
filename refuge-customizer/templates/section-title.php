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
$font_family = refuge_customizer_section_title_font_css(isset($refuge_section_title['font_family']) ? $refuge_section_title['font_family'] : 'heading');
$font_color = isset($refuge_section_title['font_color']) ? $refuge_section_title['font_color'] : '#214463';
$font_size = isset($refuge_section_title['font_size']) ? (int) $refuge_section_title['font_size'] : 48;
$underline_color = isset($refuge_section_title['underline_color']) ? $refuge_section_title['underline_color'] : '#deae64';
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
				<svg viewBox="0 0 72 56" width="58" height="45" focusable="false">
					<!-- Hand-drawn 4-point sparkles matching the mock cluster -->
					<path d="M22 30 C 24 24, 26 22, 28 20 C 30 22, 32 24, 34 30 C 32 32, 30 34, 28 40 C 26 34, 24 32, 22 30 Z" fill="<?php echo esc_attr($underline_color); ?>"/>
					<path d="M44 10 C 46 5, 48 3, 50 2 C 52 3, 54 5, 56 10 C 54 12, 52 14, 50 18 C 48 14, 46 12, 44 10 Z" fill="<?php echo esc_attr($underline_color); ?>"/>
					<path d="M52 34 C 53 31, 54 30, 55 29 C 56 30, 57 31, 58 34 C 57 35, 56 36, 55 38 C 54 36, 53 35, 52 34 Z" fill="<?php echo esc_attr($underline_color); ?>"/>
				</svg>
			</span>
		<?php endif; ?>

		<?php if (trim($text) !== '') : ?>
			<h2 class="refuge-section-title__heading"><?php echo $title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper ?></h2>
		<?php endif; ?>

		<?php if ($show_shine) : ?>
			<span class="refuge-section-title__shine" aria-hidden="true">
				<svg viewBox="0 0 52 44" width="48" height="40" focusable="false">
					<!-- Hand-drawn shine marks radiating upper-right -->
					<path d="M6 16 C 14 12, 22 8, 30 4" fill="none" stroke="<?php echo esc_attr($underline_color); ?>" stroke-width="2.8" stroke-linecap="round"/>
					<path d="M8 24 C 18 22, 28 18, 36 14" fill="none" stroke="<?php echo esc_attr($underline_color); ?>" stroke-width="2.8" stroke-linecap="round"/>
					<path d="M10 32 C 18 32, 26 30, 32 28" fill="none" stroke="<?php echo esc_attr($underline_color); ?>" stroke-width="2.8" stroke-linecap="round"/>
				</svg>
			</span>
		<?php endif; ?>
	</div>

	<?php if (trim($subtitle) !== '') : ?>
		<p class="refuge-section-title__subtitle"><?php echo esc_html($subtitle); ?></p>
	<?php endif; ?>
</section>
