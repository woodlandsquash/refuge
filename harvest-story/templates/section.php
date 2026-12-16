<?php
/**
 * Scroll-story section. Markup matches the current story; only the text changes.
 *
 * Expects $harvest_section_id (string) and $harvest_content (normalized array).
 *
 * @package Harvest_Story
 */

if (!defined('ABSPATH')) {
    exit;
}

$harvest_label = $harvest_content['stage_title'] !== '' ? $harvest_content['stage_title'] : 'Harvest Story';
?>
<section id="<?php echo esc_attr($harvest_section_id); ?>" class="ros-scroll-story" aria-label="<?php echo esc_attr($harvest_label); ?>">
  <div class="ros-scroll-track">
    <div class="ros-sticky-viewport">
      <div class="ros-story-stage">
        <h2 class="ros-stage-title"><?php echo esc_html($harvest_content['stage_title']); ?></h2>

        <div class="ros-scroll-rail">
          <div class="ros-ring-wrap">
            <svg class="ros-ring" viewBox="0 0 100 100" aria-hidden="true">
              <circle class="ros-ring-track" cx="50" cy="50" r="44"></circle>
              <circle class="ros-ring-fill" cx="50" cy="50" r="44" pathLength="100" stroke-dasharray="100" stroke-dashoffset="100" transform="rotate(-90 50 50)"></circle>
            </svg>
            <div class="ros-ring-circle">
              <div class="ros-circle-slide is-active">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('calendar') . "\n"; ?>
                </span>
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][0]['number']); ?></p>
                <p class="ros-slide-label"><?php echo esc_html($harvest_content['beats'][0]['label']); ?></p>
              </div>
              <div class="ros-circle-slide" aria-hidden="true">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('people') . "\n"; ?>
                </span>
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][1]['number']); ?></p>
                <p class="ros-slide-label"><?php echo esc_html($harvest_content['beats'][1]['label']); ?></p>
              </div>
              <div class="ros-circle-slide" aria-hidden="true">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('meal') . "\n"; ?>
                </span>
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][2]['number']); ?></p>
                <p class="ros-slide-label"><?php echo esc_html($harvest_content['beats'][2]['label']); ?></p>
              </div>
              <div class="ros-circle-slide" aria-hidden="true">
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][3]['number']); ?></p>
                <p class="ros-slide-label"><?php echo esc_html($harvest_content['beats'][3]['label']); ?></p>
              </div>
              <div class="ros-circle-slide" aria-hidden="true">
<?php if ($harvest_content['beats'][4]['label'] === '') : ?>
                <p class="ros-slide-num ros-slide-num--word"><?php echo esc_html($harvest_content['beats'][4]['number']); ?></p>
<?php else : ?>
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][4]['number']); ?></p>
                <p class="ros-slide-label"><?php echo esc_html($harvest_content['beats'][4]['label']); ?></p>
<?php endif; ?>
              </div>
              <div class="ros-circle-slide" aria-hidden="true">
<?php if ($harvest_content['beats'][5]['label'] !== '') : ?>
                <p class="ros-slide-kicker"><?php echo esc_html($harvest_content['beats'][5]['label']); ?></p>
<?php endif; ?>
                <p class="ros-slide-num"><?php echo esc_html($harvest_content['beats'][5]['number']); ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="ros-narrative" aria-hidden="true">
          <h3 class="ros-narrative-heading"><?php echo esc_html($harvest_content['narrative_heading']); ?></h3>
          <p class="ros-narrative-body"><?php echo nl2br(esc_html($harvest_content['narrative_body']), false); ?></p>
          <a class="ros-narrative-cta" href="<?php echo esc_url($harvest_content['cta_url']); ?>"><?php echo esc_html($harvest_content['cta_label']); ?></a>
        </div>

        <div class="ros-bottom-stats-bar">
          <ol class="ros-bottom-stats-list">
            <li class="ros-stat" aria-hidden="true">
              <span class="ros-stat-body">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('calendar') . "\n"; ?>
                </span>
                <span class="ros-stat-num"><?php echo esc_html($harvest_content['stats'][0]['number']); ?></span>
                <span class="ros-stat-label"><?php echo esc_html($harvest_content['stats'][0]['label']); ?></span>
              </span>
            </li>
            <li class="ros-stat" aria-hidden="true">
              <span class="ros-stat-body">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('people') . "\n"; ?>
                </span>
                <span class="ros-stat-num"><?php echo esc_html($harvest_content['stats'][1]['number']); ?></span>
                <span class="ros-stat-label"><?php echo esc_html($harvest_content['stats'][1]['label']); ?></span>
              </span>
            </li>
            <li class="ros-stat" aria-hidden="true">
              <span class="ros-stat-body">
                <span class="ros-slide-icon" aria-hidden="true">
                  <?php echo harvest_story_icon_svg('meal') . "\n"; ?>
                </span>
                <span class="ros-stat-num"><?php echo esc_html($harvest_content['stats'][2]['number']); ?></span>
                <span class="ros-stat-label"><?php echo esc_html($harvest_content['stats'][2]['label']); ?></span>
              </span>
            </li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</section>
