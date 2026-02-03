<?php
/**
 * Class Levelynk_Moderation_Queue_Page
 *
 * Renders the Admin Page for Moderation Queue.
 *
 * @package Levelynk\Features\ContentModeration
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Moderation_Queue_Page {

    /**
     * Instance.
     *
     * @var Levelynk_Moderation_Queue_Page
     */
    protected static $instance = null;

    /**
     * Get Instance.
     *
     * @return Levelynk_Moderation_Queue_Page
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
        add_action( 'admin_menu', array( $this, 'register_page' ) );
    }

    /**
     * Register Admin Page.
     */
    public function register_page() {
        add_menu_page(
            __( 'Moderation Queue', 'levelynk' ),
            __( 'Moderation', 'levelynk' ),
            'manage_options',
            'levelynk-moderation',
            array( $this, 'render_page' ),
            'dashicons-shield',
            25
        );
    }

    /**
     * Render Page.
     */
    public function render_page() {
        // Handle Actions (Approve/Delete)
        $this->handle_actions();

        // Fetch Data
        $items = $this->get_flagged_items();

        echo '<div class="wrap">';
        echo '<h1>' . esc_html__( 'Moderation Queue', 'levelynk' ) . '</h1>';
        
        if ( empty( $items ) ) {
            echo '<p>' . esc_html__( 'No flagged content found. Good job!', 'levelynk' ) . '</p>';
        } else {
            echo '<table class="wp-list-table widefat fixed striped">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>' . esc_html__( 'Author', 'levelynk' ) . '</th>';
            echo '<th>' . esc_html__( 'Content', 'levelynk' ) . '</th>';
            echo '<th>' . esc_html__( 'Scores', 'levelynk' ) . '</th>';
            echo '<th>' . esc_html__( 'Date', 'levelynk' ) . '</th>';
            echo '<th>' . esc_html__( 'Actions', 'levelynk' ) . '</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            foreach ( $items as $item ) {
                $user_link = bp_core_get_user_domain( $item->user_id );
                $user_name = bp_core_get_user_displayname( $item->user_id );
                $score     = bp_activity_get_meta( $item->id, '_levelynk_moderation_score' );
                $cats      = bp_activity_get_meta( $item->id, '_levelynk_moderation_categories' );
                
                // Format Categories
                $cat_display = '';
                if ( is_array( $cats ) ) {
                    foreach ( $cats as $cat => $is_flagged ) {
                        if ( $is_flagged ) {
                            $cat_display .= '<span class="badge badge-error">' . esc_html( $cat ) . '</span> ';
                        }
                    }
                }

                echo '<tr>';
                echo '<td><a href="' . esc_url( $user_link ) . '">' . esc_html( $user_name ) . '</a></td>';
                echo '<td>' . wp_kses_post( $item->content ) . '</td>';
                echo '<td><strong>' . esc_html( $score ) . '</strong><br>' . $cat_display . '</td>';
                echo '<td>' . esc_html( $item->date_recorded ) . '</td>';
                echo '<td>';
                echo '<a href="' . wp_nonce_url( admin_url( 'admin.php?page=levelynk-moderation&action=approve&id=' . $item->id ), 'approve_activity_' . $item->id ) . '" class="button button-secondary">' . __( 'Approve', 'levelynk' ) . '</a> ';
                echo '<a href="' . wp_nonce_url( admin_url( 'admin.php?page=levelynk-moderation&action=delete&id=' . $item->id ), 'delete_activity_' . $item->id ) . '" class="button button-primary delete">' . __( 'Delete', 'levelynk' ) . '</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }

        echo '</div>';
    }

    /**
     * Fetch Flagged Items.
     *
     * @return array
     */
    private function get_flagged_items() {
        if ( ! function_exists( 'bp_activity_get' ) ) {
            return array();
        }

        $args = array(
            'meta_query' => array(
                array(
                    'key'     => '_levelynk_moderation_flagged',
                    'value'   => 1,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ),
            ),
            'show_hidden' => true, // Flagged items might be hidden eventually
            'per_page'    => 20,
        );

        $result = bp_activity_get( $args );

        return isset( $result['activities'] ) ? $result['activities'] : array();
    }

    /**
     * Handle actions.
     */
    private function handle_actions() {
        if ( ! isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) ) {
            return;
        }

        $action = sanitize_text_field( $_GET['action'] );
        $id     = (int) $_GET['id'];

        if ( 'approve' === $action ) {
            check_admin_referer( 'approve_activity_' . $id );
            // Remove flag
            bp_activity_delete_meta( $id, '_levelynk_moderation_flagged' );
            // Maybe make visible if hidden?
            // bp_activity_mark_as_spam( $activity, 'ham' );
            
            echo '<div class="notice notice-success is-dismissible"><p>' . __( 'Activity approved.', 'levelynk' ) . '</p></div>';
        }

        if ( 'delete' === $action ) {
            check_admin_referer( 'delete_activity_' . $id );
            bp_activity_delete( array( 'id' => $id ) );
            echo '<div class="notice notice-success is-dismissible"><p>' . __( 'Activity deleted.', 'levelynk' ) . '</p></div>';
        }
    }
}
