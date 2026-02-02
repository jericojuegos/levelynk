<?php
/**
 * Abstract Class Levelynk_Base_Ability
 *
 * Helper class for defining abilities with standard patterns.
 *
 * @package Levelynk\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class Levelynk_Base_Ability {

    /**
     * Ability ID (e.g., 'levelynk/my-feature').
     *
     * @var string
     */
    protected $id;

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'wp_abilities_api_init', array( $this, 'register' ) );
    }

    /**
     * Register the ability.
     */
    abstract public function register();

    /**
     * Execute the ability logic.
     *
     * @param array $data Input data.
     * @return mixed
     */
    abstract public function execute( $data );

    /**
     * Standard permission callback.
     * Checks if user can edit posts by default.
     *
     * @return bool
     */
    public function check_permission() {
        return current_user_can( 'edit_posts' );
    }

    /**
     * Helper to get common schema types.
     *
     * @param string $type Schema type.
     * @return array
     */
    protected function get_schema_prop( $type ) {
        switch ( $type ) {
            case 'post_id':
                return array(
                    'type'        => 'integer',
                    'description' => __( 'The ID of the post.', 'levelynk' ),
                );
            case 'content':
                return array(
                    'type'        => 'string',
                    'description' => __( 'The text content.', 'levelynk' ),
                );
            default:
                return array( 'type' => 'string' );
        }
    }
}
