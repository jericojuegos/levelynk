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
        // In the future, get this from settings/options
        $provider = 'openai';
        $api_key  = defined( 'LEVELYNK_OPENAI_KEY' ) ? LEVELYNK_OPENAI_KEY : '';

        if ( 'openai' === $provider && ! empty( $api_key ) ) {
            require_once LEVELYNK_DIR . '/includes/core/services/class-openai-service.php';
            $this->service = new Levelynk_Open_AI_Service( $api_key );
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
