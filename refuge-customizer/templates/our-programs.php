<?php
/**
 * Our Programs cards markup.
 *
 * @package Refuge_Customizer
 *
 * @var string               $refuge_programs_id Unique section id.
 * @var array<string, mixed> $refuge_programs    Sanitized card content.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<section id="<?php echo esc_attr($refuge_programs_id); ?>" class="refuge-programs" aria-label="<?php echo esc_attr__('Our Programs', 'refuge-customizer'); ?>">
	<div class="refuge-programs__grid">
		<?php foreach ($refuge_programs['cards'] as $index => $card) : ?>
			<?php
            $theme = isset($card['theme']) ? $card['theme'] : 'cream';
            $title = isset($card['title']) ? $card['title'] : '';
            $badge = isset($card['badge_text']) ? $card['badge_text'] : '';
            $show_badge = !empty($card['show_badge']) && trim($badge) !== '';
            $cta_label = isset($card['cta_label']) ? $card['cta_label'] : '';
            $cta_url = isset($card['cta_url']) ? $card['cta_url'] : '';
            $title_tag = ($theme === 'cream') ? 'serif' : 'sans';
            ?>
			<article class="refuge-programs__card refuge-programs__card--<?php echo esc_attr($theme); ?>">
				<div class="refuge-programs__body">
					<?php if ($show_badge) : ?>
						<span class="refuge-programs__badge"><?php echo esc_html($badge); ?></span>
					<?php else : ?>
						<span class="refuge-programs__badge refuge-programs__badge--spacer" aria-hidden="true"></span>
					<?php endif; ?>

					<h3 class="refuge-programs__title refuge-programs__title--<?php echo esc_attr($title_tag); ?>"><?php echo esc_html($title); ?></h3>

					<?php if (trim($cta_label) !== '') : ?>
						<?php if (trim($cta_url) !== '') : ?>
							<a class="refuge-programs__cta" href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_label); ?></a>
						<?php else : ?>
							<span class="refuge-programs__cta"><?php echo esc_html($cta_label); ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<div class="refuge-programs__visual" aria-hidden="true">
					<?php echo refuge_customizer_our_programs_illustration($theme); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted inline SVG ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
