---
description: BuddyBoss Platform integration guide
globs: "**/*.php"
---

# BuddyBoss Platform Integration

## Overview

BuddyBoss is a premium fork of BuddyPress with enhanced features. Since it's built on BuddyPress core, most BuddyPress integrations work, but BuddyBoss adds additional functionality.

## Key Differences from BuddyPress

### 1. Additional Components
- **BuddyBoss App** - Mobile app integration
- **Moderation** - Built-in content moderation
- **Profiles** - Enhanced profile types
- **Media** - Native photo/video uploads
- **Zoom Integration** - Video conferencing
- **LearnDash Integration** - Built-in LMS support

### 2. Template Hierarchy

BuddyBoss uses the same template hierarchy as BuddyPress, but with additional templates:

```
your-theme/
├── buddypress/          # Standard BP templates
└── buddyboss/           # BuddyBoss-specific templates (optional)
```

## Detection & Compatibility

### Check if BuddyBoss is Active

```php
function levelynk_is_buddyboss() {
    return function_exists( 'buddyboss' ) || class_exists( 'BuddyBoss_Theme' );
}

function levelynk_get_bp_platform() {
    if ( levelynk_is_buddyboss() ) {
        return 'buddyboss';
    } elseif ( function_exists( 'buddypress' ) ) {
        return 'buddypress';
    }
    return false;
}
```

## BuddyBoss-Specific Features

### 1. Profile Types

```php
// Get profile types
$profile_types = bp_get_member_types( array(), 'objects' );

// Check user's profile type
$user_type = bp_get_member_type( $user_id );

// AI Feature: Auto-assign profile type based on interests
add_action( 'bp_core_activated_user', 'levelynk_ai_assign_profile_type' );

function levelynk_ai_assign_profile_type( $user_id ) {
    // Use AI to analyze user data and suggest profile type
    $user_data = get_userdata( $user_id );
    
    $suggested_type = levelynk_ai_suggest_profile_type( array(
        'bio' => bp_get_profile_field_data( 'field=1&user_id=' . $user_id ),
        'interests' => get_user_meta( $user_id, 'interests', true ),
    ) );
    
    bp_set_member_type( $user_id, $suggested_type );
}
```

### 2. Media Component

```php
// BuddyBoss has native media support
if ( bp_is_active( 'media' ) ) {
    // AI Feature: Auto-tag media with AI
    add_filter( 'bp_media_add_handler', 'levelynk_ai_tag_media', 10, 2 );
    
    function levelynk_ai_tag_media( $media_id, $args ) {
        // Use AI to generate tags
        $media_url = bp_media_get_attachment_url( $media_id );
        
        $tags = levelynk_ai_analyze_image( $media_url );
        
        bp_media_update_meta( $media_id, 'ai_tags', $tags );
        
        return $media_id;
    }
}
```

### 3. Moderation Integration

```php
// BuddyBoss has built-in moderation
// Integrate with Levelynk AI moderation
add_filter( 'bp_moderation_content_check', 'levelynk_ai_moderation_check', 10, 2 );

function levelynk_ai_moderation_check( $is_flagged, $content ) {
    // Use Levelynk AI to check content
    $ai_result = levelynk_ai_moderate_content( $content );
    
    if ( ! $ai_result['is_safe'] ) {
        // Auto-flag in BuddyBoss moderation
        return true;
    }
    
    return $is_flagged;
}
```

## AI Features for BuddyBoss

### 1. Smart Profile Matching

```php
// Register ability for BuddyBoss profile matching
wp_register_ability(
    'levelynk/match-buddyboss-profiles',
    array(
        'label' => __( 'Match BuddyBoss Profiles', 'levelynk' ),
        'description' => __( 'AI-powered profile matching based on profile types and interests', 'levelynk' ),
        'category' => 'social',
        'input_schema' => array(
            'type' => 'object',
            'properties' => array(
                'user_id' => array( 'type' => 'integer' ),
                'profile_type' => array( 'type' => 'string' ),
            ),
        ),
        'execute_callback' => 'levelynk_match_buddyboss_profiles',
        'permission_callback' => function() {
            return is_user_logged_in();
        },
        'meta' => array( 'show_in_rest' => true ),
    )
);
```

### 2. Media Auto-Moderation

```php
// AI moderation for BuddyBoss media uploads
add_action( 'bp_media_after_save', 'levelynk_moderate_buddyboss_media' );

function levelynk_moderate_buddyboss_media( $media ) {
    $media_url = bp_media_get_attachment_url( $media->id );
    
    // Check for NSFW content
    $moderation_result = levelynk_ai_check_image_nsfw( $media_url );
    
    if ( ! $moderation_result['is_safe'] ) {
        // Hide media and flag for review
        bp_media_update_meta( $media->id, 'moderation_status', 'flagged' );
        bp_media_hide( $media->id );
        
        // Notify moderators
        levelynk_notify_moderators( 'media_flagged', $media->id );
    }
}
```

## Template Overrides

### Activity Stream with AI Features

```php
// buddypress/activity/entry.php
<div class="activity-item" data-activity-id="<?php bp_activity_id(); ?>">
    <div class="activity-content">
        <?php bp_activity_content_body(); ?>
        
        <?php if ( levelynk_is_buddyboss() ) : ?>
            <!-- BuddyBoss-specific AI features -->
            <div class="levelynk-ai-actions">
                <button class="ai-translate" data-activity="<?php bp_activity_id(); ?>">
                    <?php _e( 'Translate', 'levelynk' ); ?>
                </button>
                <button class="ai-summarize" data-activity="<?php bp_activity_id(); ?>">
                    <?php _e( 'Summarize', 'levelynk' ); ?>
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>
```

## Hooks & Filters

### BuddyBoss-Specific Hooks

```php
// Profile type change
add_action( 'bp_member_type_updated', 'levelynk_on_profile_type_change', 10, 3 );

// Media upload
add_action( 'bp_media_after_save', 'levelynk_on_media_upload' );

// Moderation action
add_action( 'bp_moderation_after_save', 'levelynk_on_moderation_action' );

// Zoom meeting created
add_action( 'bp_zoom_meeting_after_save', 'levelynk_on_zoom_meeting' );
```

## Compatibility Checklist

- [ ] Test with BuddyBoss Platform (latest version)
- [ ] Test with BuddyBoss Theme (if used)
- [ ] Verify profile types work with AI features
- [ ] Test media moderation integration
- [ ] Verify moderation queue integration
- [ ] Test with BuddyBoss App (mobile)
- [ ] Check LearnDash integration (if applicable)

## Resources

- [BuddyBoss Documentation](https://www.buddyboss.com/resources/)
- [BuddyBoss Developer Docs](https://www.buddyboss.com/resources/dev-docs/)
- [BuddyBoss vs BuddyPress](https://www.buddyboss.com/buddypress-vs-buddyboss/)
