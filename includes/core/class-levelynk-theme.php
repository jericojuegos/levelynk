<?php
/**
 * Main Theme Class
 *
 * Handles the main initialization of the theme.
 *
 * @package Levelynk
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Levelynk_Theme
 */
class Levelynk_Theme {

    /**
     * Instance of this class.
     *
     * @var object
     */
    protected static $instance = null;

    /**
     * Get instance of the class.
     *
     * @return object Class Object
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
    public function __construct() {
        $this->setup_hooks();
        $this->load_dependencies();
    }

    /**
     * Setup WordPress hooks.
     */
    private function setup_hooks() {
        add_action( 'after_setup_theme', array( $this, 'theme_setup' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
    }

    /**
     * Load core dependencies.
     */
    private function load_dependencies() {
        // Load AI Engine
        require_once LEVELYNK_DIR . '/includes/core/class-ai-engine.php';
        
        // Load Abilities API integration
        require_once LEVELYNK_DIR . '/includes/core/class-ability-registry.php';
        require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';
        
        // Initialize Registry
        Levelynk_Ability_Registry::get_instance();
        
        // Load Integrations
        require_once LEVELYNK_DIR . '/includes/integrations/class-buddypress-integration.php';
        Levelynk_BuddyPress_Integration::get_instance();

        // Load Features (Phase 1)
        require_once LEVELYNK_DIR . '/includes/features/layout-generator/class-layout-generator-ability.php';
        new Levelynk_Layout_Generator_Ability();
        
        require_once LEVELYNK_DIR . '/includes/features/demo-content/class-demo-content-ability.php';
        new Levelynk_Demo_Content_Ability();
        
        require_once LEVELYNK_DIR . '/includes/features/copy-rewriter/class-copy-rewriter-ability.php';
        new Levelynk_Copy_Rewriter_Ability();
        
        // Semantic Search
        require_once LEVELYNK_DIR . '/includes/features/semantic-search/class-index-content-ability.php';
        new Levelynk_Index_Content_Ability();
        
        require_once LEVELYNK_DIR . '/includes/features/semantic-search/class-semantic-search-ability.php';
        new Levelynk_Semantic_Search_Ability();

        // Content Moderation (Phase 1 MVP)
        require_once LEVELYNK_DIR . '/includes/features/content-moderation/class-content-moderation-ability.php';
        new Levelynk_Content_Moderation_Ability();
        
        require_once LEVELYNK_DIR . '/includes/features/content-moderation/class-content-moderation-integration.php';
        Levelynk_Content_Moderation_Integration::get_instance();

        if ( is_admin() ) {
            require_once LEVELYNK_DIR . '/includes/features/content-moderation/class-moderation-queue-page.php';
            Levelynk_Moderation_Queue_Page::get_instance();
        }

        // Layout Generator UI (Sprint 2) - Load outside is_admin to register REST routes
        require_once LEVELYNK_DIR . '/includes/features/ai-layout/class-layout-generator-ui.php';
        // Levelynk_Layout_Generator_UI::get_instance() is called in the file
    }

    /**
     * Theme Setup
     */
    public function theme_setup() {
        // Text Domain
        load_theme_textdomain( 'levelynk', LEVELYNK_DIR . '/languages' );

        // Theme Support
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo' );
        add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'editor-styles' );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'responsive-embeds' );

        // Navigation Menus
        register_nav_menus( array(
            'primary' => esc_html__( 'Primary Menu', 'levelynk' ),
            'footer'  => esc_html__( 'Footer Menu', 'levelynk' ),
        ) );
    }

    /**
     * Enqueue Scripts and Styles
     */
    public function enqueue_scripts() {
        // Main Stylesheet
        wp_enqueue_style( 'levelynk-style', get_stylesheet_uri(), array(), LEVELYNK_VERSION );
        
        // Compiled CSS (Planned)
        // wp_enqueue_style( 'levelynk-app', LEVELYNK_URI . '/assets/css/app.css', array(), LEVELYNK_VERSION );

        // JS Bundle (Planned)
        // wp_enqueue_script( 'levelynk-app', LEVELYNK_URI . '/assets/js/app.bundle.js', array( 'jquery' ), LEVELYNK_VERSION, true );
        
        // React Dependencies (for later)
        // wp_enqueue_script( 'wp-element' );
        // wp_enqueue_script( 'wp-api-fetch' );

        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }
    }

    /**
     * Register Sidebars
     */
    public function register_sidebars() {
        register_sidebar( array(
            'name'          => esc_html__( 'Sidebar', 'levelynk' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'levelynk' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ) );
    }
}
