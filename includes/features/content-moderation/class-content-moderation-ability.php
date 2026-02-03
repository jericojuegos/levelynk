<?php
/**
 * Class Levelynk_Content_Moderation_Ability
 *
 * Registers abilities for content moderation.
 *
 * @package Levelynk\Features\ContentModeration
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Content_Moderation_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/moderate-content';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Moderate Content', 'levelynk' ),
                'description'         => __( 'Analyzes text for toxicity and policy violations.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'content' => array(
                            'type'        => 'string',
                            'description' => __( 'Content to moderate.', 'levelynk' ),
                        ),
                    ),
                    'required'   => array( 'content' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'flagged' => array( 'type' => 'boolean' ),
                        'categories' => array( 'type' => 'object' ),
                        'score' => array( 'type' => 'number' ),
                    ),
                ),
                'execute_callback'    => array( $this, 'execute' ),
                'permission_callback' => array( $this, 'check_permission' ),
            )
        );
    }

    /**
     * Execute.
     */
    public function execute( $data ) {
        if ( empty( $data['content'] ) ) {
            return new WP_Error( 'missing_content', __( 'Content is required.', 'levelynk' ) );
        }

        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        // Use the AI Engine's moderation method
        // Note: We need to allow passing just the content string to the engine's service
        // or check if the engine has a dedicated moderation method.
        // Looking at AI_Service_Interface, it has 'moderate_content'.
        
        if ( ! $ai_engine->is_ready() ) {
             return new WP_Error( 'ai_not_ready', __( 'AI Engine not ready.', 'levelynk' ) );
        }

        $result = $ai_engine->get_service()->moderate_content( $data['content'] );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        // Parse OpenAI Response
        $raw_results = isset( $result['results'][0] ) ? $result['results'][0] : null;

        if ( ! $raw_results ) {
             return new WP_Error( 'invalid_response', __( 'Invalid response from AI service.', 'levelynk' ) );
        }

        // Calculate highest score
        $max_score = 0;
        if ( isset( $raw_results['category_scores'] ) && is_array( $raw_results['category_scores'] ) ) {
            $max_score = max( $raw_results['category_scores'] );
        }

        return array(
            'flagged'    => isset( $raw_results['flagged'] ) ? (bool) $raw_results['flagged'] : false,
            'categories' => isset( $raw_results['categories'] ) ? $raw_results['categories'] : array(),
            'score'      => $max_score,
            'raw'        => $raw_results, // Optional: keep raw for debugging
        );
    }
}
