<?php
/**
 * Class Levelynk_Content_Moderation_Integration
 *
 * Integrates Content Moderation with BuddyPress Activity.
 *
 * @package Levelynk\Features\ContentModeration
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Levelynk_Content_Moderation_Integration {

    /**
     * Instance.
     *
     * @var Levelynk_Content_Moderation_Integration
     */
    protected static $instance = null;

    /**
     * Get Instance.
     *
     * @return Levelynk_Content_Moderation_Integration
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
        // Hook into BuddyPress Activity save
        add_action( 'bp_activity_before_save', array( $this, 'moderate_activity' ), 10, 1 );
    }

    /**
     * Moderate Activity before save.
     *
     * @param BP_Activity_Activity $activity Activity object.
     */
    public function moderate_activity( $activity ) {
        // Ensure we have content
        if ( empty( $activity->content ) ) {
            return;
        }

        // Check if ability exists
        if ( ! function_exists( 'wp_get_ability' ) ) {
            return;
        }

        $ability = wp_get_ability( 'levelynk/moderate-content' );
        if ( ! $ability ) {
            return;
        }

        // Execute Moderation
        $result = $ability->execute( array( 'content' => $activity->content ) );

        if ( is_wp_error( $result ) ) {
            // Log error or fail silently? 
            // For MVP, let's just proceed.
            return;
        }

        if ( ! empty( $result['flagged'] ) ) {
            // Option 1: Mark as spam (BuddyPress native)
            // $activity->is_spam = 1; 

            // Option 2: Add Meta (Flexible)
            // Note: BP Activity Meta is usually saved AFTER the activity is created.
            // But 'bp_activity_before_save' runs before insertion.
            // We can't add meta yet because we don't have an ID (if it's new).
            // So checking BP docs: 
            // If it's a new activity, $activity->id is null.
            
            // Workaround: We can modify the activity status or content itself.
            // Or use 'bp_activity_after_save' to add meta.
            
            // Let's use `bp_activity_after_save` to add meta, 
            // BUT we need to pass the result there.
            
            // Actually, simply marking as spam might be finest for MVP if we want to hide it.
            // But we want a "Moderation Queue". Spam is one way.
            // Let's just stash the result in a temporary property usually, or verify if we can modify the object to be saved.
            
            // For now, let's hook `bp_activity_after_save` to save the meta.
            // But we don't want to re-run the API call.
            // Let's cache the result in a runtime property of this class?
            
            $this->last_moderation_result = $result;
            add_action( 'bp_activity_after_save', array( $this, 'save_moderation_meta' ), 10, 1 );
        }
    }

    /**
     * Last moderation result for the current activity cycle.
     * @var array
     */
    private $last_moderation_result = null;

    /**
     * Save moderation meta after activity is saved.
     *
     * @param BP_Activity_Activity $activity Activity object.
     */
    public function save_moderation_meta( $activity ) {
        if ( ! $this->last_moderation_result ) {
            return;
        }

        // Reset for next
        $result = $this->last_moderation_result;
        $this->last_moderation_result = null;

        if ( ! empty( $activity->id ) ) {
            bp_activity_update_meta( $activity->id, '_levelynk_moderation_flagged', 1 );
            bp_activity_update_meta( $activity->id, '_levelynk_moderation_score', $result['score'] );
            bp_activity_update_meta( $activity->id, '_levelynk_moderation_categories', $result['categories'] );
            
            // Also mark as spam?
            // bp_activity_mark_as_spam( $activity );
        }
    }
}
