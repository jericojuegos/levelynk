---
description: Key BuddyPress hooks, functions, and integration points.
globs: "**/*.php"
---

# BuddyPress Integration Knowledge

## 1. Key Objects
- `buddypress()`: The main instance.
- `bp_displayed_user_id()`: ID of profile being viewed.
- `bp_loggedin_user_id()`: ID of current user.

## 2. Activity Stream (`bp_activity`)
- **Add Activity:** `bp_activity_add( $args )`
    - `$args`: `action`, `content`, `component`, `type`.
- **Get Activity:** `bp_activity_get( $args )`
- **Hooks:**
    - `bp_activity_after_save`: Trigger AI analysis after post.
    - `bp_before_activity_entry`: Inject UI before post.

## 3. Members (`bp_members`)
- **Meta:** `bp_get_member_profile_data()`, `bp_update_user_meta()`.
- **Type:** `bp_get_member_type()`.

## 4. Groups (`bp_groups`)
- **Creation:** `groups_create_group()`.
- **Meta:** `groups_update_groupmeta()`.
- **Hooks:** `groups_created_group`.

## 5. Notifications
- **Add:** `bp_notifications_add_notification( $args )`
    - `loader`: component id (e.g., 'levelynk_ai')
    - `action`: unique key.

## 6. Theme Compatibility
- Template files in `your-theme/buddypress/` override core templates.
- Use `bp_get_template_part()` to load sub-templates.
