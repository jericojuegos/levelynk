<?php
/**
 * Class Levelynk_Embeddings_Service
 *
 * Handles logic for generating embeddings.
 *
 * @package Levelynk\Features\SemanticSearch
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Embeddings_Service {

    /**
     * Generate Embedding.
     *
     * @param string $text Input Text.
     * @return array|WP_Error Vector.
     */
    public function get_embedding( $text ) {
        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        if ( ! $ai_engine->is_ready() ) {
            return new WP_Error( 'ai_not_ready', __( 'AI Engine is not configured.', 'levelynk' ) );
        }

        return $ai_engine->get_service()->generate_embedding( $text );
    }
}
