<?php
/**
 * Class Levelynk_Ability_Registry
 *
 * Central registry for WordPress Abilities API integration.
 * Defines categories and common schemas.
 *
 * @package Levelynk\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Ability_Registry {

    /**
     * Instance.
     *
     * @var Levelynk_Ability_Registry
     */
    protected static $instance = null;

    /**
     * Get Instance.
     *
     * @return Levelynk_Ability_Registry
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
        add_action( 'wp_abilities_api_categories_init', array( $this, 'init_api' ) );
    }

    /**
     * Initialize API settings and categories.
     */
    public function init_api() {
        $this->register_categories();
    }

    /**
     * Register Ability Categories.
     */
    private function register_categories() {
        if ( ! function_exists( 'wp_register_ability_category' ) ) {
            return;
        }

        // AI Features
        wp_register_ability_category( 'ai', array(
            'label'       => __( 'AI Intelligence', 'levelynk' ),
            'description' => __( 'Features powered by Artificial Intelligence.', 'levelynk' ),
            'icon'        => 'superhero',
        ) );

        // Content Operations
        wp_register_ability_category( 'content', array(
            'label'       => __( 'Content & Editorial', 'levelynk' ),
            'description' => __( 'Tools for content creation and management.', 'levelynk' ),
            'icon'        => 'edit',
        ) );

        // Social / BuddyPress
        wp_register_ability_category( 'social', array(
            'label'       => __( 'Social & Community', 'levelynk' ),
            'description' => __( 'Community interaction and moderation tools.', 'levelynk' ),
            'icon'        => 'groups',
        ) );
    }
}
