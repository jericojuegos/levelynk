<?php
/**
 * Class Levelynk_Layout_Generator_Ability
 *
 * Registers the 'levelynk/generate-layout' ability.
 * Transform natural language descriptions into WordPress Block Patterns.
 *
 * @package Levelynk\Features\LayoutGenerator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Layout_Generator_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/generate-layout';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Generate Layout', 'levelynk' ),
                'description'         => __( 'Generates a page layout based on a text description.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'prompt' => array(
                            'type'        => 'string',
                            'description' => __( 'Description of the page or section to generate.', 'levelynk' ),
                        ),
                        'context' => array(
                            'type'        => 'string',
                            'description' => __( 'Context (e.g., "landing-page", "about-section").', 'levelynk' ),
                            'enum'        => array( 'landing', 'about', 'contact', 'features', 'blog' ),
                        ),
                    ),
                    'required'   => array( 'prompt' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'blocks' => array(
                            'type'        => 'array',
                            'description' => __( 'List of blocks to render.', 'levelynk' ),
                        ),
                        'html'   => array(
                            'type'        => 'string',
                            'description' => __( 'Rendered HTML content.', 'levelynk' ),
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
        // 1. Validate Input (Handled by Abilities API schema, but good to be safe)
        if ( empty( $data['prompt'] ) ) {
            return new WP_Error( 'missing_prompt', __( 'Prompt is required.', 'levelynk' ) );
        }

        $prompt  = sanitize_text_field( $data['prompt'] );
        $context = isset( $data['context'] ) ? sanitize_text_field( $data['context'] ) : 'landing';

        // 2. Call AI Engine
        $ai_engine = Levelynk_AI_Engine::get_instance();
        
        if ( ! $ai_engine->is_ready() ) {
            return new WP_Error( 'ai_not_ready', __( 'AI Engine is not configured.', 'levelynk' ) );
        }

        $service = $ai_engine->get_service();
        
        // Construct a structured prompt for the AI
        $system_prompt = "You are a WordPress Block Pattern generator. 
        Create a JSON structure for a '{$context}' section based on the user's description.
        Return ONLY valid JSON. 
        Structure: { \"sections\": [ { \"type\": \"core/cover\", ... } ] }
        Allowed blocks: core/paragraph, core/heading, core/image, core/cover, core/columns, core/group, core/buttons.";

        $response = $service->generate_text( $system_prompt . "\nUser: " . $prompt, array(
            'model'       => 'gpt-4o-mini',
            'temperature' => 0.7,
        ) );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        // 3. Parse and Map to Blocks
        require_once dirname( __FILE__ ) . '/class-block-mapper.php';
        $blocks = Levelynk_Block_Mapper::map( $response['choices'][0]['message']['content'] );
        
        if ( is_wp_error( $blocks ) ) {
            return $blocks;
        }

        return array(
            'blocks' => $blocks,
            'html'   => '<!-- Generated Content Mapped -->', // In a real scenario, we might verify-render this
            'raw_ai' => isset($response['choices'][0]['message']['content']) ? $response['choices'][0]['message']['content'] : '',
        );
    }
}
