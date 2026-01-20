<?php

/**
 * Plugin Name: WP Admin Utility Enhancer
 * Plugin URI: https://github.com/yourusername/wp-admin-utility-enhancer
 * Description: Developer-friendly admin utilities like post duplication, page template visibility, and editor controls.
 * Version: 1.0.0
 * Author: Harsh Pramod Zavare
 * Author URI: https://pbtrendz.com
 * Text Domain: wp-admin-utility-enhancer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin constants
define( 'WAUE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'WAUE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );


// Load features
require_once WAUE_PLUGIN_PATH . 'includes/class-duplicate-post.php';

require_once WAUE_PLUGIN_PATH . 'includes/class-duplicate-post.php';
require_once WAUE_PLUGIN_PATH . 'includes/class-post-id-column.php';

require_once WAUE_PLUGIN_PATH . 'includes/class-duplicate-post.php';
require_once WAUE_PLUGIN_PATH . 'includes/class-post-id-column.php';
require_once WAUE_PLUGIN_PATH . 'includes/class-disable-gutenberg.php';

require_once WAUE_PLUGIN_PATH . 'includes/class-page-template-column.php';



