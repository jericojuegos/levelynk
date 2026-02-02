---
description: How to use the WordPress Abilities API in Levelynk
globs: "**/*.php"
---

# WordPress Abilities API Integration

## Overview

The WordPress Abilities API (WordPress 6.9+) provides a standardized way to register and expose functionality in a machine-readable format. This is **perfect** for AI-first development.

## Installation

```bash
composer require wordpress/abilities-api
```

## Core Concepts

### 1. Register an Ability

```php
add_action( 'wp_abilities_api_init', 'levelynk_register_abilities' );

function levelynk_register_abilities() {
    wp_register_ability(
        'levelynk/ability-name',  // Unique ID
        array(
            'label' => 'Human Readable Name',
            'description' => 'What this ability does',
            'category' => 'ai',  // or 'site', 'content', custom
            'input_schema' => array(/* JSON Schema */),
            'output_schema' => array(/* JSON Schema */),
            'execute_callback' => 'callback_function',
            'permission_callback' => 'permission_check',
            'meta' => array(
                'show_in_rest' => true,  // Enable REST API
            ),
        )
    );
}
```

### 2. Use in PHP

```php
// Get ability
$ability = wp_get_ability( 'levelynk/ability-name' );

// Execute
$result = $ability->execute( $input_data );

// Check if exists
if ( wp_has_ability( 'levelynk/ability-name' ) ) {
    // Do something
}

// Get all abilities
$all_abilities = wp_get_abilities();
```

### 3. Use via REST API

```
GET  /wp-json/wp-abilities/v1/abilities
GET  /wp-json/wp-abilities/v1/{namespace/ability}
POST /wp-json/wp-abilities/v1/{namespace/ability}/run
```

## Levelynk Implementation

### Theme Abilities (Visual/Editorial)

```php
// AI Layout Generator
wp_register_ability( 'levelynk/generate-layout', [...] );
wp_register_ability( 'levelynk/validate-blocks', [...] );

// AI Copy Rewriter
wp_register_ability( 'levelynk/rewrite-copy', [...] );
wp_register_ability( 'levelynk/analyze-tone', [...] );

// Accessibility Assistant
wp_register_ability( 'levelynk/check-contrast', [...] );
wp_register_ability( 'levelynk/validate-wcag', [...] );
wp_register_ability( 'levelynk/generate-alt-text', [...] );

// AI Style Advisor
wp_register_ability( 'levelynk/analyze-typography', [...] );
wp_register_ability( 'levelynk/suggest-colors', [...] );
```

### Plugin Abilities (Business Logic)

```php
// Content Moderation
wp_register_ability( 'levelynk-ai/moderate-content', [...] );
wp_register_ability( 'levelynk-ai/check-spam', [...] );
wp_register_ability( 'levelynk-ai/detect-nsfw', [...] );

// Recommendations
wp_register_ability( 'levelynk-ai/recommend-friends', [...] );
wp_register_ability( 'levelynk-ai/recommend-groups', [...] );

// User Profiling
wp_register_ability( 'levelynk-ai/analyze-interests', [...] );
```

## Benefits for Levelynk

1. **AI Agent Ready:** External AI tools can discover and use features
2. **Auto REST API:** No manual endpoint creation needed
3. **Built-in Validation:** Schemas validate input/output automatically
4. **Better DX:** Standardized interface for developers
5. **Future-Proof:** WordPress core feature (6.9+)

## Chatbot Integration

Your chatbot can dynamically discover and execute abilities:

```javascript
// Discover abilities
const abilities = await apiFetch({ 
    path: '/wp-abilities/v1/abilities' 
});

// Execute ability
const result = await apiFetch({
    path: '/wp-abilities/v1/levelynk/moderate-content/run',
    method: 'POST',
    data: { content: userInput }
});
```

## Resources

- [PHP API Docs](https://github.com/WordPress/abilities-api/blob/trunk/docs/php-api.md)
- [REST API Docs](https://github.com/WordPress/abilities-api/blob/trunk/docs/rest-api.md)
- [GitHub Repository](https://github.com/WordPress/abilities-api)
