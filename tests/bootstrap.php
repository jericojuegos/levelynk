<?php
/**
 * PHPUnit Bootstrap.
 */

// Load the vendor autoloader.
require_once dirname( __FILE__, 2 ) . '/vendor/autoload.php';

// Define path to WordPress Test Suite.
// You assume WP_TESTS_DIR is set or you are running in an environment where it's known.
// For Laragon/Local, we might need a manual loader if the WP Test Suite isn't installed.
// For now, let's setup a basic loader that works if WP_TESTS_DIR is set (standard WP practice).
$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
    $_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
    echo "Could not find $_tests_dir/includes/functions.php, have you run bin/install-wp-tests.sh ?" . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    exit( 1 );
}

// Give access to tests_add_filter() function.
require_once $_tests_dir . '/includes/functions.php';

/**
 * Manually load the theme being tested.
 */
function _manually_load_theme() {
    $theme_dir = dirname( __FILE__, 2 );
    $theme_root = dirname( $theme_dir );
    $current_theme = basename( $theme_dir );

    register_theme_directory( $theme_root );
    switch_theme( $current_theme );
    
    // Also ensuring abilities-api is loaded? 
    // Usually WP tests don't load plugins unless specified.
}
tests_add_filter( 'muplugins_loaded', '_manually_load_theme' );

// Start up the WP testing environment.
require $_tests_dir . '/includes/bootstrap.php';
