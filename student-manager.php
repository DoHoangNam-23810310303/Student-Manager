<?php
/**
 * Plugin Name: Student Manager
 * Description: Quan ly sinh vien bang Custom Post Type, Meta Box va Shortcode.
 * Version: 1.0.0
 * Author: Student
 * Text Domain: student-manager
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SM_PLUGIN_FILE', __FILE__);
define('SM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SM_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once SM_PLUGIN_DIR . 'includes/class-sm-cpt.php';
require_once SM_PLUGIN_DIR . 'includes/class-sm-shortcode.php';

add_action('plugins_loaded', static function (): void {
    SM_CPT::init();
    SM_Shortcode::init();
});

