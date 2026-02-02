---
description: Security guidelines and enforcement for the Levelynk theme.
globs: "**/*.{php,js,jsx}"
---

# Security Guidelines

## 1. The "Clean Data" Principle
- **Trust Nothing:** All input (GET, POST, API, AI response) is untrusted.
- **Sanitize Early:** Sanitize data as soon as you receive it.
- **Escape Late:** Escape data right before you output it.

## 2. Nonce Verification
- **Frontend (JS):** Pass nonce via `wp_localize_script`.
    ```javascript
    // api.js
    headers: { 'X-WP-Nonce': levelynkSettings.nonce }
    ```
- **Backend (PHP):**
    ```php
    if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( $_POST['_wpnonce'], 'action_name' ) ) {
        wp_send_json_error( 'Invalid nonce' );
    }
    ```

## 3. AI-Specific Security
- **Output Validation:** NEVER output raw AI text directly.
    - If HTML is expected, use `wp_kses()` with a strict allowed list.
    - If JSON block structure is expected, validate schema server-side before rendering.
- **Rate Limiting:** prevent abuse of expensive AI APIs.
    - Implement per-user and global rate limits using Transients.
- **Secret Management:**
    - API Keys must be encrypted in the database.
    - Never expose API keys to the frontend/JS. Proxy all requests through PHP.

## 4. Capability Checks
- Ensure every action has a permission check.
    ```php
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_die( 'Unauthorized' );
    }
    ```

## 5. WordPress Abilities API Security
- **Permission Callbacks:** Always implement proper permission checks in `permission_callback`.
- **Never use `__return_true`** for abilities that modify data or access sensitive information.
- **Schema Validation:** Leverage `input_schema` for automatic validation - prevents malformed data.
- **Output Sanitization:** Even with schemas, sanitize output before rendering.
- **REST API Auth:** Abilities REST endpoints require authentication by default - maintain this.
- **Audit Logging:** Log ability executions for sensitive operations.

### Secure Ability Example
```php
wp_register_ability(
    'levelynk/moderate-content',
    array(
        'permission_callback' => function() {
            // Proper capability check
            return current_user_can( 'moderate_comments' );
        },
        'input_schema' => array(
            // Strict schema prevents injection
            'type' => 'object',
            'properties' => array(
                'content' => array( 'type' => 'string' ),
            ),
        ),
    )
);
```
