<?php
/**
 * Close the Gap markup.
 *
 * @package Refuge_Customizer
 */

if (!defined('ABSPATH')) {
    exit;
}

function refuge_customizer_render_close_the_gap() {
    static $instance = 0;
    $instance++;

    $refuge_section_id = 'close-the-gap-animation-' . $instance;
    $refuge_content = refuge_customizer_close_the_gap_content();

    ob_start();
    include REFUGE_CUSTOMIZER_PATH . 'templates/section.php';
    return (string) ob_get_clean();
}
