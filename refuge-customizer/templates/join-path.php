<?php
/**
 * Join Path markup — winding how-you-can-help steps (no step numbers).
 *
 * @package Refuge_Customizer
 *
 * @var string               $refuge_join_path_id   Unique section id.
 * @var array<string, mixed> $refuge_join_path      Sanitized step content.
 * @var array<int, string>   $refuge_join_path_dots Dot fill colors.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<section id="<?php echo esc_attr($refuge_join_path_id); ?>" class="refuge-join-path" aria-label="<?php echo esc_attr__('How you can help', 'refuge-customizer'); ?>">
	<div class="refuge-join-path__inner">
		<svg class="refuge-join-path__trail refuge-join-path__trail--desktop" viewBox="0 0 120 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<path class="refuge-join-path__dash" d="M60 20 C 60 90, 38 140, 38 200 S 82 280, 82 360 S 38 440, 38 520 S 82 600, 82 680 S 60 760, 60 860" fill="none"/>
			<g class="refuge-join-path__leaf" transform="translate(44 110) rotate(-18)">
				<path d="M0 10 C 6 2, 14 0, 18 8 C 12 10, 6 12, 0 10 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__leaf" transform="translate(68 290) rotate(22)">
				<path d="M0 10 C 6 2, 14 0, 18 8 C 12 10, 6 12, 0 10 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__leaf" transform="translate(40 470) rotate(-12)">
				<path d="M0 10 C 6 2, 14 0, 18 8 C 12 10, 6 12, 0 10 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__leaf" transform="translate(70 650) rotate(16)">
				<path d="M0 10 C 6 2, 14 0, 18 8 C 12 10, 6 12, 0 10 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__pin" transform="translate(60 920)">
				<path d="M0 -18 C 10 -18, 14 -8, 0 10 C -14 -8, -10 -18, 0 -18 Z" fill="#d87a3a"/>
				<circle cx="0" cy="-10" r="4.5" fill="#f7f1e6"/>
			</g>
		</svg>

		<ol class="refuge-join-path__steps">
			<?php foreach ($refuge_join_path['steps'] as $index => $step) : ?>
				<?php
                $heading = isset($step['heading']) ? $step['heading'] : '';
                $tag = isset($step['tag']) ? $step['tag'] : '';
                $show_tag = !empty($step['show_tag']) && trim($tag) !== '';
                $description = isset($step['description']) ? $step['description'] : '';
                $link_label = isset($step['link_label']) ? $step['link_label'] : '';
                $link_url = isset($step['link_url']) ? trim($step['link_url']) : '';
                if ($link_url === '') {
                    $link_url = '#';
                }
                $art = isset($step['art']) ? $step['art'] : 'time';
                $tag_theme = isset($step['tag_theme']) ? $step['tag_theme'] : 'slate';
                $dot = isset($refuge_join_path_dots[$index]) ? $refuge_join_path_dots[$index] : '#d4a84b';
                $side = ($index % 2 === 0) ? 'text-left' : 'text-right';
                $n = $index + 1;
                ?>
				<li class="refuge-join-path__step refuge-join-path__step--<?php echo esc_attr($side); ?> refuge-join-path__step--<?php echo esc_attr((string) $n); ?>">
					<span class="refuge-join-path__dot" style="--refuge-join-dot: <?php echo esc_attr($dot); ?>" aria-hidden="true"></span>

					<div class="refuge-join-path__copy">
						<?php if (trim($heading) !== '') : ?>
							<h3 class="refuge-join-path__heading"><?php echo esc_html($heading); ?></h3>
						<?php endif; ?>

						<?php if ($show_tag) : ?>
							<span class="refuge-join-path__tag refuge-join-path__tag--<?php echo esc_attr($tag_theme); ?>"><?php echo esc_html($tag); ?></span>
						<?php endif; ?>

						<?php if (trim($description) !== '') : ?>
							<p class="refuge-join-path__desc"><?php echo esc_html($description); ?></p>
						<?php endif; ?>

						<?php if (trim($link_label) !== '') : ?>
							<a class="refuge-join-path__link" href="<?php echo esc_url($link_url); ?>"><?php echo esc_html($link_label); ?></a>
						<?php endif; ?>
					</div>

					<div class="refuge-join-path__visual">
						<?php echo refuge_customizer_join_path_illustration($art, $heading); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>

		<svg class="refuge-join-path__trail refuge-join-path__trail--mobile" viewBox="0 0 40 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<path class="refuge-join-path__dash" d="M20 12 C 20 80, 20 160, 20 240 S 20 400, 20 480 S 20 640, 20 720 S 20 880, 20 940" fill="none"/>
			<g class="refuge-join-path__leaf" transform="translate(8 110) rotate(-20)">
				<path d="M0 8 C 5 1, 11 0, 14 6 C 9 8, 4 9, 0 8 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__leaf" transform="translate(22 360) rotate(18)">
				<path d="M0 8 C 5 1, 11 0, 14 6 C 9 8, 4 9, 0 8 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__leaf" transform="translate(6 620) rotate(-14)">
				<path d="M0 8 C 5 1, 11 0, 14 6 C 9 8, 4 9, 0 8 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__pin" transform="translate(20 968)">
				<path d="M0 -14 C 8 -14, 11 -6, 0 8 C -11 -6, -8 -14, 0 -14 Z" fill="#d87a3a"/>
				<circle cx="0" cy="-8" r="3.5" fill="#f7f1e6"/>
			</g>
		</svg>
	</div>
</section>
