<?php
/**
 * Class Levelynk_BuddyPress_Integration
 *
 * Handles integration with BuddyPress/BuddyBoss Platform.
 *
 * @package Levelynk\Integrations
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_BuddyPress_Integration {

    /**
     * Instance.
     *
     * @var Levelynk_BuddyPress_Integration
     */
    protected static $instance = null;

    /**
     * Get Instance.
     *
     * @return Levelynk_BuddyPress_Integration
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        // Only run if BuddyPress/BuddyBoss is active
        if ( ! function_exists( 'buddypress' ) ) {
            return;
        }

        $this->setup_hooks();
    }

    /**
     * Setup Hooks.
     */
    private function setup_hooks() {
        // Theme Compatibility
        add_action( 'bp_after_setup_theme', array( $this, 'theme_compat' ) );
        
        // Enqueue BP-specific scripts
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

        // Register Activity Types (Placeholder)
        // add_action( 'bp_register_activity_actions', array( $this, 'register_activity_types' ) );
    }

    /**
     * Load Theme Compatibility.
     * Ensures our /buddypress/ templates are used.
     */
    public function theme_compat() {
        // BuddyPress mostly handles this automatically if 'buddypress' dir exists,
        // but we can add specific support here if needed.
        add_theme_support( 'buddypress-use-legacy' );
    }

    /**
     * Enqueue BP Scripts.
     */
    public function enqueue_scripts() {
        // Specific styles for BP pages
        if ( is_buddypress() ) {
            // wp_enqueue_style( 'levelynk-bp', ... );
        }
    }
}
