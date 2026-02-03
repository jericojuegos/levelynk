<?php
/**
 * Class Levelynk_AI_Engine
 *
 * Managing the active AI service provider and handling requests.
 *
 * @package Levelynk\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_AI_Engine {

    /**
     * Instance.
     *
     * @var Levelynk_AI_Engine
     */
    protected static $instance = null;

    /**
     * Active Service Provider.
     *
     * @var Levelynk_AI_Service_Interface
     */
    private $service;

    /**
     * Get Instance.
     *
     * @return Levelynk_AI_Engine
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
        $this->init_service();
    }

    /**
     * Initialize the configured service.
     */
    private function init_service() {
        // Check for provider preference (can be set via filter or constant)
        $preferred_provider = apply_filters( 'levelynk_ai_provider', 'auto' );
        
        $openai_key = defined( 'LEVELYNK_OPENAI_KEY' ) ? LEVELYNK_OPENAI_KEY : '';
        $google_key = defined( 'LEVELYNK_GOOGLE_KEY' ) ? LEVELYNK_GOOGLE_KEY : '';

        // Auto-select based on available keys
        if ( 'auto' === $preferred_provider ) {
            if ( ! empty( $google_key ) ) {
                $preferred_provider = 'google';
            } elseif ( ! empty( $openai_key ) ) {
                $preferred_provider = 'openai';
            }
        }

        // Initialize the selected provider
        if ( 'google' === $preferred_provider && ! empty( $google_key ) ) {
            require_once LEVELYNK_DIR . '/includes/core/services/class-google-service.php';
            $this->service = new Levelynk_Google_Service( $google_key );
            error_log( 'Levelynk AI: Using Google Gemini provider' );
        } elseif ( 'openai' === $preferred_provider && ! empty( $openai_key ) ) {
            require_once LEVELYNK_DIR . '/includes/core/services/class-openai-service.php';
            $this->service = new Levelynk_Open_AI_Service( $openai_key );
            error_log( 'Levelynk AI: Using OpenAI provider' );
        } else {
            error_log( 'Levelynk AI: No provider configured. Google key: ' . ( ! empty( $google_key ) ? 'SET' : 'NOT SET' ) . ', OpenAI key: ' . ( ! empty( $openai_key ) ? 'SET' : 'NOT SET' ) );
        }
    }

    /**
     * Check if AI service is ready.
     *
     * @return bool
     */
    public function is_ready() {
        return ! empty( $this->service );
    }

    /**
     * Get the active service.
     * 
     * @return Levelynk_AI_Service_Interface|WP_Error
     */
    public function get_service() {
        if ( ! $this->is_ready() ) {
            return new WP_Error( 'ai_not_configured', __( 'AI Service is not configured.', 'levelynk' ) );
        }
        return $this->service;
    }

    /**
     * Set Service (for testing).
     *
     * @param Levelynk_AI_Service_Interface $service Service instance.
     */
    public function set_service( $service ) {
        $this->service = $service;
    }
}
