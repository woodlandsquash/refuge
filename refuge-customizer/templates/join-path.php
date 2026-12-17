<?php
/**
 * Join Path markup — winding how-you-can-help steps (no step numbers).
 *
 * Mobile: in-flow left rail with continuous dash, flowers, and leaves.
 * Desktop: center SVG dash + HTML flowers/leaves in the gutter (on the line).
 * No end map-pin.
 *
 * @package Refuge_Customizer
 *
 * @var string               $refuge_join_path_id   Unique section id.
 * @var array<string, mixed> $refuge_join_path      Sanitized step content.
 * @var array<int, string>   $refuge_join_path_dots Flower fill colors.
 */

if (!defined('ABSPATH')) {
    exit;
}

$step_count = is_array($refuge_join_path['steps']) ? count($refuge_join_path['steps']) : 0;
?>
<section id="<?php echo esc_attr($refuge_join_path_id); ?>" class="refuge-join-path" aria-label="<?php echo esc_attr__('How you can help', 'refuge-customizer'); ?>">
	<div class="refuge-join-path__inner">
		<svg class="refuge-join-path__trail refuge-join-path__trail--desktop" viewBox="0 0 120 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<!-- S-curve; HTML flowers offset to left/right extrema so they sit on the dash -->
			<path class="refuge-join-path__dash" d="M60 16 C 60 70, 44 120, 44 180 S 76 280, 76 340 S 44 440, 44 500 S 76 600, 76 660 S 60 760, 60 920" fill="none"/>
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
                $flower = isset($refuge_join_path_dots[$index]) ? $refuge_join_path_dots[$index] : '#d4a84b';
                $side = ($index % 2 === 0) ? 'text-left' : 'text-right';
                $n = $index + 1;
                $is_last = ($index === $step_count - 1);
                ?>
				<li class="refuge-join-path__step refuge-join-path__step--<?php echo esc_attr($side); ?> refuge-join-path__step--<?php echo esc_attr((string) $n); ?><?php echo $is_last ? ' is-last' : ''; ?>">
					<div class="refuge-join-path__rail" aria-hidden="true">
						<span class="refuge-join-path__flower" style="--refuge-join-flower: <?php echo esc_attr($flower); ?>">
							<span class="refuge-join-path__petal"></span>
							<span class="refuge-join-path__petal"></span>
							<span class="refuge-join-path__petal"></span>
							<span class="refuge-join-path__petal"></span>
							<span class="refuge-join-path__petal"></span>
							<span class="refuge-join-path__flower-center"></span>
						</span>
						<span class="refuge-join-path__rail-line"></span>
						<span class="refuge-join-path__rail-leaf refuge-join-path__rail-leaf--a"></span>
						<span class="refuge-join-path__rail-leaf refuge-join-path__rail-leaf--b"></span>
						<?php if (!$is_last) : ?>
							<span class="refuge-join-path__rail-leaf refuge-join-path__rail-leaf--c"></span>
							<span class="refuge-join-path__rail-leaf refuge-join-path__rail-leaf--d"></span>
						<?php endif; ?>
					</div>

					<div class="refuge-join-path__panel">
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
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
