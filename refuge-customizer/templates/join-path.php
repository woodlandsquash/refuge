<?php
/**
 * Join Path markup — winding how-you-can-help steps (no step numbers).
 *
 * Mobile: in-flow left rail with continuous dash, flowers, and stem-attached leaves.
 * Desktop: S-curve SVG dash + SVG leaves on the path; HTML flowers at curve extrema.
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

/**
 * Inline leaf SVG — (0, 8) is the stem attachment on the path; blade grows +x.
 *
 * @param string $extra_class Modifier classes.
 */
$refuge_join_leaf = static function ($extra_class = '') {
    $class = 'refuge-join-path__rail-leaf' . ($extra_class !== '' ? ' ' . $extra_class : '');
    return '<span class="' . esc_attr($class) . '" aria-hidden="true">'
        . '<svg class="refuge-join-path__leaf-svg" viewBox="0 0 30 16" width="30" height="16" focusable="false" aria-hidden="true">'
        . '<path class="refuge-join-path__leaf-stem" d="M0 8 L8 8" fill="none" stroke="#5f7a45" stroke-width="1.5" stroke-linecap="round"/>'
        . '<path class="refuge-join-path__leaf-blade" d="M8 8 C 12 1.5, 20 0.5, 28 4.5 C 24 7, 18 11, 8 8 Z" fill="#7a9a5c"/>'
        . '<path class="refuge-join-path__leaf-vein" d="M10 8 Q 17 5.5, 24 5" fill="none" stroke="#5f7a45" stroke-width="0.7" opacity="0.4"/>'
        . '</svg></span>';
};
?>
<section id="<?php echo esc_attr($refuge_join_path_id); ?>" class="refuge-join-path" aria-label="<?php echo esc_attr__('How you can help', 'refuge-customizer'); ?>">
	<div class="refuge-join-path__inner">
		<svg class="refuge-join-path__trail refuge-join-path__trail--desktop" viewBox="0 0 120 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<!-- Restored S-curve (extrema x=44 / x=76). HTML flowers offset to match. -->
			<path class="refuge-join-path__dash" d="M60 16 C 60 70, 44 120, 44 180 S 76 280, 76 340 S 44 440, 44 500 S 76 600, 76 660 S 60 760, 60 920" fill="none"/>

			<!-- Leaves growing from the dash — transform origin = stem attachment on path -->
			<g class="refuge-join-path__svg-leaf" transform="translate(48 95) rotate(-34)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(44 155) rotate(148)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(50 230) rotate(-22)">
				<path d="M0 0 L6.5 0" fill="none" stroke="#5f7a45" stroke-width="1.3" stroke-linecap="round"/>
				<path d="M6.5 0 C 10 -5.5, 17 -6, 23 -2.5 C 19 -0.5, 13 2.5, 6.5 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(68 285) rotate(28)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(76 330) rotate(155)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(70 395) rotate(20)">
				<path d="M0 0 L6.5 0" fill="none" stroke="#5f7a45" stroke-width="1.3" stroke-linecap="round"/>
				<path d="M6.5 0 C 10 -5.5, 17 -6, 23 -2.5 C 19 -0.5, 13 2.5, 6.5 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(50 455) rotate(-30)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(44 510) rotate(150)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(52 575) rotate(-18)">
				<path d="M0 0 L6.5 0" fill="none" stroke="#5f7a45" stroke-width="1.3" stroke-linecap="round"/>
				<path d="M6.5 0 C 10 -5.5, 17 -6, 23 -2.5 C 19 -0.5, 13 2.5, 6.5 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(70 625) rotate(32)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(76 680) rotate(158)">
				<path d="M0 0 L7 0" fill="none" stroke="#5f7a45" stroke-width="1.4" stroke-linecap="round"/>
				<path d="M7 0 C 11 -6, 18 -7, 25 -3 C 21 -1, 15 3, 7 0 Z" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(64 760) rotate(-26)">
				<path d="M0 0 L6.5 0" fill="none" stroke="#5f7a45" stroke-width="1.3" stroke-linecap="round"/>
				<path d="M6.5 0 C 10 -5.5, 17 -6, 23 -2.5 C 19 -0.5, 13 2.5, 6.5 0 Z" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(60 840) rotate(145)">
				<path d="M0 0 L6.5 0" fill="none" stroke="#5f7a45" stroke-width="1.3" stroke-linecap="round"/>
				<path d="M6.5 0 C 10 -5.5, 17 -6, 23 -2.5 C 19 -0.5, 13 2.5, 6.5 0 Z" fill="#6f9154"/>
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
						<?php
                        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper
                        echo $refuge_join_leaf('refuge-join-path__rail-leaf--a');
                        echo $refuge_join_leaf('refuge-join-path__rail-leaf--b');
                        if (!$is_last) {
                            echo $refuge_join_leaf('refuge-join-path__rail-leaf--c');
                            echo $refuge_join_leaf('refuge-join-path__rail-leaf--d');
                        }
                        ?>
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
