<?php
/**
 * Class Levelynk_Index_Content_Ability
 *
 * Registers the 'levelynk/index-content' ability.
 * Generates embeddings for posts and saves them to the vector store.
 *
 * @package Levelynk\Features\SemanticSearch
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once LEVELYNK_DIR . '/includes/core/abstract-ability.php';

class Levelynk_Index_Content_Ability extends Levelynk_Base_Ability {

    /**
     * Ability ID.
     *
     * @var string
     */
    protected $id = 'levelynk/index-content';

    /**
     * Register the ability.
     */
    public function register() {
        wp_register_ability(
            $this->id,
            array(
                'label'               => __( 'Index Content', 'levelynk' ),
                'description'         => __( 'Generates vector embeddings for content.', 'levelynk' ),
                'category'            => 'ai',
                'input_schema'        => array(
                    'type'       => 'object',
                    'properties' => array(
                        'post_id' => array(
                            'type'        => 'integer',
                            'description' => __( 'Post ID to index.', 'levelynk' ),
                        ),
                    ),
                    'required'   => array( 'post_id' ),
                ),
                'output_schema'       => array(
                    'type'       => 'object',
                    'properties' => array(
                        'success' => array(
                            'type' => 'boolean',
                        ),
                        'message' => array(
                            'type' => 'string',
                        ),
                    ),
                ),
                'execute_callback'    => array( $this, 'execute' ),
                'permission_callback' => array( $this, 'check_permission' ),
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
        if ( empty( $data['post_id'] ) ) {
            return new WP_Error( 'missing_id', __( 'Post ID is required.', 'levelynk' ) );
        }

        $post_id = absint( $data['post_id'] );
        $post    = get_post( $post_id );

        if ( ! $post ) {
            return new WP_Error( 'invalid_post', __( 'Post not found.', 'levelynk' ) );
        }

        // 1. Prepare Text
        $text = $post->post_title . "\n" . wp_strip_all_tags( $post->post_content );

        // 2. Generate Embedding
        require_once dirname( __FILE__ ) . '/class-embeddings-service.php';
        $service = new Levelynk_Embeddings_Service();
        $vector  = $service->get_embedding( $text );

        if ( is_wp_error( $vector ) ) {
            return $vector;
        }

        // 3. Store in Vector DB
        require_once dirname( __FILE__ ) . '/class-file-vector-store.php';
        $store = new Levelynk_File_Vector_Store();
        
        $success = $store->upsert( $post_id, $vector, array(
            'title' => $post->post_title,
            'url'   => get_permalink( $post_id ),
        ) );

        if ( $success ) {
            return array(
                'success' => true,
                'message' => __( 'Content indexed successfully.', 'levelynk' ),
            );
        } else {
            return new WP_Error( 'storage_error', __( 'Failed to save embedding.', 'levelynk' ) );
        }
    }
}
