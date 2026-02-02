---
description: Technical stack and coding standards for the Levelynk theme.
globs: "**/*.{php,js,jsx,scss,css}"
---

# Technical Stack & Coding Standards

## 1. Core Technologies
- **PHP:** 8.0+ (Strict typing where possible)
- **WordPress:** 6.0+ (Use latest APIs)
- **Frontend:** React 18+ (Functional Components + Hooks)
- **Styling:** SCSS with BEM methodology
- **Build:** Webpack + Babel

## 2. PHP Standards (WordPress)
- Follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
- **Namespace:** `Levelynk\Theme`
- **Prefix:** `levelynk_` for global functions (avoid if possible).
- **Security:**
    - ALWAYS verify nonces in AJAX/Form handlers: `check_ajax_referer()` or `wp_verify_nonce()`.
    - ALWAYS sanitize inputs: `sanitize_text_field()`, `absint()`, etc.
    - ALWAYS escape outputs: `esc_html()`, `esc_attr()`, `wp_kses_post()`.
    - Capabilities: `current_user_can()` before actions.

## 3. React / JS Standards
- **Style:** Functional components with Hooks. Avoid Class components.
- **State Management:** `useState`, `useReducer`, or `@wordpress/data` (Redux-like).
- **API:** Use `@wordpress/api-fetch` for REST calls (handles nonces automatically).
- **Internationalization:** Use `__`, `_x`, `sprintf` from `@wordpress/i18n`.
- **Directory Structure:**
  ```
  Component/
  ├── Component.jsx
  ├── Component.scss
  └── index.js
  ```

## 4. CSS / SCSS Standards
- **Methodology:** BEM (Block Element Modifier).
- **Naming:** `.theme-block__element--modifier`.
- **Prefix:** `lvl-` or `theme-` to avoid conflicts.
- **Variables:** Use CSS Custom Properties (Variables) mapped to `theme.json` where possible.
- **Responsiveness:** Mobile-first approach.

## 5. AI Feature Standards
- **Opt-in:** All AI features must be toggleable.
- **Graceful Failure:** UI must work if AI service is down.
- **Privacy:** Do not send PII (Personally Identifiable Information) to AI APIs without explicit consent.

## 6. WordPress Abilities API (WordPress 6.9+)
- **Use for AI Features:** Register all AI features as Abilities for discoverability.
- **Schema Validation:** Always define `input_schema` and `output_schema`.
- **REST API:** Enable `meta.show_in_rest` for automatic REST endpoints.
- **Naming Convention:** Use `levelynk/feature-name` for theme abilities, `levelynk-ai/feature-name` for plugin abilities.
- **Permissions:** Always implement proper `permission_callback`, never use `__return_true` for sensitive operations.
- **Documentation:** Document all registered abilities with examples.

### Ability Registration Pattern
```php
add_action( 'wp_abilities_api_init', 'levelynk_register_abilities' );

function levelynk_register_abilities() {
    wp_register_ability(
        'levelynk/feature-name',
        array(
            'label' => __( 'Feature Label', 'levelynk' ),
            'description' => __( 'Description', 'levelynk' ),
            'category' => 'ai',
            'input_schema' => array(/* JSON Schema */),
            'output_schema' => array(/* JSON Schema */),
            'execute_callback' => 'callback_function',
            'permission_callback' => 'permission_check',
            'meta' => array( 'show_in_rest' => true ),
        )
    );
}
```
