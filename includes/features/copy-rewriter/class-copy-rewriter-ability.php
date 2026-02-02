<?php
/**
 * Class Levelynk_Copy_Rewriter_Ability
 *
 * Registers the 'levelynk/rewrite-text' ability.
 * Rewrites text based on selected tone or style.
 *
 * @package Levelynk\Features\CopyRewriter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Copy_Rewriter_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/rewrite-text';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Rewrite Text', 'levelynk' ),
                'description'         => __( 'Rewrites text with a specific tone or purpose.', 'levelynk' ),
                'category'            => 'content',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'text' => array(
                            'type'        => 'string',
                            'description' => __( 'The original text to rewrite.', 'levelynk' ),
                        ),
                        'tone' => array(
                            'type'        => 'string',
                            'description' => __( 'Desired tone.', 'levelynk' ),
                            'enum'        => array( 'professional', 'casual', 'funny', 'enthusiastic', 'concise' ),
                        ),
                        'mode' => array(
                            'type'        => 'string',
                            'description' => __( 'Operation mode.', 'levelynk' ),
                            'enum'        => array( 'rewrite', 'grammar', 'summary', 'expand' ),
                        ),
                    ),
                    'required'   => array( 'text' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'rewritten_text' => array(
                            'type'        => 'string',
                            'description' => __( 'The rewritten text.', 'levelynk' ),
                        ),
                        'original_text' => array(
                            'type'        => 'string',
                            'description' => __( 'The input text.', 'levelynk' ),
                        ),
                    ),
                ),
                'execute_callback'    => array( $this, 'execute' ),
                'permission_callback' => array( $this, 'check_permission' ),
                'meta'                => array(
                    'show_in_rest' => true,
                ),
            )
        );
    }

    /**
     * Execute the ability.
     *
     * @param array $data Input data.
     * @return array|WP_Error
     */
    public function execute( $data ) {
        if ( empty( $data['text'] ) ) {
            return new WP_Error( 'missing_text', __( 'Text is required.', 'levelynk' ) );
        }

        $text = sanitize_textarea_field( $data['text'] );
        $tone = isset( $data['tone'] ) ? sanitize_text_field( $data['tone'] ) : 'professional';
        $mode = isset( $data['mode'] ) ? sanitize_text_field( $data['mode'] ) : 'rewrite';

        // Load Logic
        require_once dirname( __FILE__ ) . '/class-copy-rewriter.php';
        
        $rewriter = new Levelynk_Copy_Rewriter();
        return $rewriter->process( $text, $tone, $mode );
    }
}
