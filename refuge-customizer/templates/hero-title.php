<?php
/**
 * Hero title. Expects $hero with above, underlined, yellow, and below.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

$hero_above = trim($hero['above']);
$hero_underlined = trim($hero['underlined']);
$hero_yellow = trim($hero['yellow']);
$hero_below = trim($hero['below']);
?>
<h1 class="ros-hero-header ros-hero-title<?php echo !empty($refuge_hero_builder) ? ' is-builder-preview' : ''; ?>">
<?php if ($hero_above !== '') : ?>
    <span class="ros-hero-above"><?php echo nl2br(esc_html($hero_above), false); ?></span>
<?php endif; ?>
<?php if ($hero_underlined !== '' || $hero_yellow !== '') : ?>
    <span class="ros-hero-highlight">
<?php if ($hero_underlined !== '') : ?>
      <span class="ros-hero-accent"><?php echo esc_html($hero_underlined); ?><svg class="ros-hero-underline" viewBox="0 0 120 18" preserveAspectRatio="none" aria-hidden="true"><path d="M2 5C36 18 84 18 118 4" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path></svg></span>
<?php endif; ?>
<?php if ($hero_yellow !== '') : ?>
      <span class="ros-hero-yellow"><?php echo esc_html($hero_yellow); ?></span>
<?php endif; ?>
    </span>
<?php endif; ?>
<?php if ($hero_below !== '') : ?>
    <span class="ros-hero-below"><?php echo nl2br(esc_html($hero_below), false); ?></span>
<?php endif; ?>
</h1>
