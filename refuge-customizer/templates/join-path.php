<?php
/**
 * Join Path markup — winding how-you-can-help steps (no step numbers).
 *
 * Mobile: in-flow left rail with continuous dash, flowers, and leaves on the line.
 * Desktop: S-curve SVG dash + SVG leaves on the path; HTML flowers at curve extrema.
 * Leaves have no separate stems — the dashed path is the stem.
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
 * Inline leaf SVG — base at (0, 8) sits ON the path; blade grows +x. No stem.
 *
 * @param string $extra_class Modifier classes.
 */
$refuge_join_leaf = static function ($extra_class = '') {
    $class = 'refuge-join-path__rail-leaf' . ($extra_class !== '' ? ' ' . $extra_class : '');
    return '<span class="' . esc_attr($class) . '" aria-hidden="true">'
        . '<svg class="refuge-join-path__leaf-svg" viewBox="0 0 20 16" width="20" height="16" focusable="false" aria-hidden="true">'
        . '<path class="refuge-join-path__leaf-blade" d="M0 8 C 5 2, 12 1, 19 5 C 14 8, 8 11, 0 8 Z" fill="#7a9a5c"/>'
        . '<path class="refuge-join-path__leaf-vein" d="M1.5 8 Q 8 5.5, 15 5.2" fill="none" stroke="#5f7a45" stroke-width="0.55" opacity="0.35"/>'
        . '</svg></span>';
};

/** Shared leaf blade path — origin on the dash, grows +x. */
$leaf_blade = 'M0 0 C 5 -5.5, 12 -6.5, 18 -2.5 C 13 0.5, 6 3.5, 0 0 Z';
?>
<section id="<?php echo esc_attr($refuge_join_path_id); ?>" class="refuge-join-path" aria-label="<?php echo esc_attr__('How you can help', 'refuge-customizer'); ?>">
	<div class="refuge-join-path__inner">
		<svg class="refuge-join-path__trail refuge-join-path__trail--desktop" viewBox="0 0 120 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<!-- S-curve (extrema x=44 / x=76). -->
			<path class="refuge-join-path__dash" d="M60 16 C 60 70, 44 120, 44 180 S 76 280, 76 340 S 44 440, 44 500 S 76 600, 76 660 S 60 760, 60 920" fill="none"/>

			<!-- Flowers centered ON the dash at curve hold points (desktop). -->
			<g class="refuge-join-path__svg-flower" transform="translate(44 180)">
				<circle cx="0" cy="-5.2" r="3.1" fill="#d4a84b"/>
				<circle cx="4.95" cy="-1.61" r="3.1" fill="#d4a84b"/>
				<circle cx="3.06" cy="4.21" r="3.1" fill="#d4a84b"/>
				<circle cx="-3.06" cy="4.21" r="3.1" fill="#d4a84b"/>
				<circle cx="-4.95" cy="-1.61" r="3.1" fill="#d4a84b"/>
				<circle cx="0" cy="0" r="2.3" fill="#f7f3e8"/>
			</g>
			<g class="refuge-join-path__svg-flower" transform="translate(76 340)">
				<circle cx="0" cy="-5.2" r="3.1" fill="#c45c4a"/>
				<circle cx="4.95" cy="-1.61" r="3.1" fill="#c45c4a"/>
				<circle cx="3.06" cy="4.21" r="3.1" fill="#c45c4a"/>
				<circle cx="-3.06" cy="4.21" r="3.1" fill="#c45c4a"/>
				<circle cx="-4.95" cy="-1.61" r="3.1" fill="#c45c4a"/>
				<circle cx="0" cy="0" r="2.3" fill="#f7f3e8"/>
			</g>
			<g class="refuge-join-path__svg-flower" transform="translate(44 500)">
				<circle cx="0" cy="-5.2" r="3.1" fill="#e0a85a"/>
				<circle cx="4.95" cy="-1.61" r="3.1" fill="#e0a85a"/>
				<circle cx="3.06" cy="4.21" r="3.1" fill="#e0a85a"/>
				<circle cx="-3.06" cy="4.21" r="3.1" fill="#e0a85a"/>
				<circle cx="-4.95" cy="-1.61" r="3.1" fill="#e0a85a"/>
				<circle cx="0" cy="0" r="2.3" fill="#f7f3e8"/>
			</g>
			<g class="refuge-join-path__svg-flower" transform="translate(76 660)">
				<circle cx="0" cy="-5.2" r="3.1" fill="#d4874a"/>
				<circle cx="4.95" cy="-1.61" r="3.1" fill="#d4874a"/>
				<circle cx="3.06" cy="4.21" r="3.1" fill="#d4874a"/>
				<circle cx="-3.06" cy="4.21" r="3.1" fill="#d4874a"/>
				<circle cx="-4.95" cy="-1.61" r="3.1" fill="#d4874a"/>
				<circle cx="0" cy="0" r="2.3" fill="#f7f3e8"/>
			</g>

			<!--
				Leaves ON the path (bezier-sampled). No stem lines —
				the dashed path is the stem; blade base sits on the dash.
				Do not change leaf placement — Erik signed off.
			-->
			<g class="refuge-join-path__svg-leaf" transform="translate(55.5 72) rotate(-172)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(47.5 128) rotate(7)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(53 237) rotate(164)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(69.1 290) rotate(-15)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(67 397) rotate(-164)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(50.9 450) rotate(15)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(53 557) rotate(164)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(69.1 610) rotate(-15)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#6f9154"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(71.5 722) rotate(-173)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#7a9a5c"/>
			</g>
			<g class="refuge-join-path__svg-leaf" transform="translate(63.5 805) rotate(4)">
				<path d="<?php echo esc_attr($leaf_blade); ?>" fill="#6f9154"/>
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
