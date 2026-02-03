<?php
/**
 * Class Levelynk_Layout_Generator_UI
 *
 * Handles the UI and API endpoints for the Layout Generator.
 *
 * @package Levelynk\Features\AILayout
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Layout_Generator_UI {

    /**
     * Instance.
     *
     * @var Levelynk_Layout_Generator_UI
     */
    protected static $instance = null;

    /**
     * Get Instance.
     *
     * @return Levelynk_Layout_Generator_UI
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
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Register REST API routes.
     */
    public function register_routes() {
        register_rest_route( 'levelynk/v1', '/generate-layout', array(
            'methods'  => 'POST',
            'callback' => array( $this, 'handle_generation' ),
            'permission_callback' => function () {
                return current_user_can( 'edit_posts' );
            },
            'args' => array(
                'prompt' => array(
                    'required' => true,
                    'type'     => 'string',
                ),
            ),
        ) );
    }

    /**
     * Handle Generation Request.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response|WP_Error Response object.
     */
    public function handle_generation( $request ) {
        $prompt = $request->get_param( 'prompt' );

        if ( ! function_exists( 'wp_get_ability' ) ) {
            return new WP_Error( 'api_not_found', 'Abilities API not found', array( 'status' => 500 ) );
        }

        $ability = wp_get_ability( 'levelynk/generate-layout' );
        if ( ! $ability ) {
            return new WP_Error( 'ability_not_found', 'Layout Generator Ability not registered', array( 'status' => 500 ) );
        }

        $result = $ability->execute( array( 'prompt' => $prompt ) );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return rest_ensure_response( $result );
    }

    /**
     * Enqueue Editor Assets.
     */
    public function enqueue_assets() {
        $asset_file = get_theme_file_path( 'assets/js/admin.bundle.asset.php' );

        if ( file_exists( $asset_file ) ) {
            $assets = require $asset_file;

            wp_enqueue_script(
                'levelynk-layout-generator',
                get_theme_file_uri( 'assets/js/admin.bundle.js' ),
                $assets['dependencies'],
                $assets['version'],
                true
            );

            wp_set_script_translations( 'levelynk-layout-generator', 'levelynk' );
        }
    }
}

// Initialize
Levelynk_Layout_Generator_UI::get_instance();
