<?php
/**
 * Class Levelynk_Semantic_Search_Ability
 *
 * Registers the 'levelynk/search-semantic' ability.
 * Performs semantic search using vector similarity.
 *
 * @package Levelynk\Features\SemanticSearch
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Semantic_Search_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/search-semantic';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Semantic Search', 'levelynk' ),
                'description'         => __( 'Search content by meaning.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'query' => array(
                            'type'        => 'string',
                            'description' => __( 'Search query.', 'levelynk' ),
                        ),
                        'limit' => array(
                            'type'        => 'integer',
                            'description' => __( 'Max results.', 'levelynk' ),
                            'default'     => 5,
                        ),
                    ),
                    'required'   => array( 'query' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'results' => array(
                            'type' => 'array',
                            'items' => array(
                                'type' => 'object',
                                'properties' => array(
                                    'id' => array( 'type' => 'integer' ),
                                    'score' => array( 'type' => 'number' ),
                                    'title' => array( 'type' => 'string' ),
                                ),
                            ),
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
     * Permission Callback override.
     * Allow verify public search if needed, but for now keep robust permission.
     * Actually, search should be public?
     * Let's check 'read' capability instead of 'edit_posts'.
     */
    public function check_permission() {
        return true; // Search is public
    }

    /**
     * Execute the ability.
     *
     * @param array $data Input data.
     * @return array|WP_Error
     */
    public function execute( $data ) {
        if ( empty( $data['query'] ) ) {
            return new WP_Error( 'missing_query', __( 'Query is required.', 'levelynk' ) );
        }

        $query = sanitize_text_field( $data['query'] );
        $limit = isset( $data['limit'] ) ? absint( $data['limit'] ) : 5;

        // 1. Generate Query Vector
        require_once dirname( __FILE__ ) . '/class-embeddings-service.php';
        $service = new Levelynk_Embeddings_Service();
        $vector  = $service->get_embedding( $query );

        if ( is_wp_error( $vector ) ) {
            return $vector;
        }

        // 2. Query Vector DB
        require_once dirname( __FILE__ ) . '/class-file-vector-store.php';
        $store = new Levelynk_File_Vector_Store();
        
        $results = $store->query( $vector, $limit );

        return array(
            'results' => $results,
        );
    }
}
