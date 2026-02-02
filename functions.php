<?php
/**
 * Levelynk functions and definitions
 *
 * @package Levelynk
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Global Constants
define( 'LEVELYNK_VERSION', '1.0.0' );
define( 'LEVELYNK_DIR', get_template_directory() );
define( 'LEVELYNK_URI', get_template_directory_uri() );

if ( file_exists( LEVELYNK_DIR . '/vendor/autoload.php' ) ) {
    require_once LEVELYNK_DIR . '/vendor/autoload.php';
}

/**
 * Main Theme Class
 * 
 * Auto-loads all necessary theme components.
 */
require_once LEVELYNK_DIR . '/includes/core/class-levelynk-theme.php';

/**
 * Initialize the Theme
 */
function levelynk_init() {
    return Levelynk_Theme::get_instance();
}

// Kick it off!
levelynk_init();
