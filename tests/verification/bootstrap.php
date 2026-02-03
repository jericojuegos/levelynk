<?php
/**
 * Verification Script Bootstrap for Levelynk Theme
 * 
 * Provides a standardized way to bootstrap WordPress for CLI verification scripts.
 * Include this at the top of any verification script in tests/verification/.
 *
 * Usage:
 * require_once dirname( __FILE__ ) . '/bootstrap.php';
 */

if ( php_sapi_name() !== 'cli' ) {
    die( 'Meant to be run from CLI.' );
}

/**
 * Bootstrap WordPress
 */
if ( ! defined( 'ABSPATH' ) ) {
    // Traverse up from tests/verification/bootstrap.php -> theme -> content -> wp-content -> root
    $wp_load_path = dirname( dirname( dirname( dirname( dirname( __FILE__ ) ) ) ) ) . '/wp-load.php';
    
    if ( ! file_exists( $wp_load_path ) ) {
        die( "FAIL: Could not find wp-load.php at: $wp_load_path\n" );
    }

    require_once $wp_load_path;
}

/**
 * Initialize Environment
 */
// 1. Fire initialization hooks
do_action( 'init' );

// 2. Ensure Abilities API is ready
if ( function_exists( 'wp_register_ability' ) ) {
    do_action( 'wp_abilities_api_categories_init' );
    do_action( 'wp_abilities_api_init' );
}

// 3. Set up Admin User Context
$admin_user = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
if ( ! empty( $admin_user ) ) {
    wp_set_current_user( $admin_user[0]->ID );
} else {
    echo "WARNING: No admin user found. Permission checks may fail.\n";
}

echo "✅ WordPress Bootstrapped.\n";
