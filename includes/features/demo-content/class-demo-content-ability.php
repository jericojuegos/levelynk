<?php
/**
 * Class Levelynk_Demo_Content_Ability
 *
 * Registers the 'levelynk/generate-demo-content' ability.
 * Generates context-aware demo content (posts, pages, menus).
 *
 * @package Levelynk\Features\DemoContent
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Demo_Content_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/generate-demo-content';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Generate Demo Content', 'levelynk' ),
                'description'         => __( 'Generates initial site content based on site type.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'site_type' => array(
                            'type'        => 'string',
                            'description' => __( 'Type of site (e.g., community, portfolio, blog).', 'levelynk' ),
                            'enum'        => array( 'community', 'blog', 'portfolio', 'business', 'education' ),
                        ),
                        'topic' => array(
                            'type'        => 'string',
                            'description' => __( 'Main topic (e.g., "Gardening", "Tech Startups", "Fitness").', 'levelynk' ),
                        ),
                    ),
                    'required'   => array( 'site_type', 'topic' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'pages_created' => array(
                            'type'        => 'integer',
                            'description' => __( 'Number of pages created.', 'levelynk' ),
                        ),
                        'posts_created' => array(
                            'type'        => 'integer',
                            'description' => __( 'Number of posts created.', 'levelynk' ),
                        ),
                        'message'       => array(
                            'type'        => 'string',
                            'description' => __( 'Result message.', 'levelynk' ),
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
        if ( empty( $data['site_type'] ) || empty( $data['topic'] ) ) {
            return new WP_Error( 'missing_params', __( 'Site type and topic are required.', 'levelynk' ) );
        }

        $site_type = sanitize_text_field( $data['site_type'] );
        $topic     = sanitize_text_field( $data['topic'] );

        // Load Generator Logic
        require_once dirname( __FILE__ ) . '/class-demo-generator.php';
        
        $generator = new Levelynk_Demo_Generator();
        return $generator->generate( $site_type, $topic );
    }
}
