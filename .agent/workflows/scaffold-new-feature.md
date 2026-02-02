---
description: Workflow for adding a new AI feature using WordPress Abilities API
---

# 🚀 Workflow: Add New AI Feature with Abilities API

**Goal:** Create a new AI feature module with WordPress Abilities API integration, REST endpoints, and React UI.

## Step 1: Register the Ability

1. Create directory `includes/features/[feature-name]/`
2. Create `class-[feature-name].php` with ability registration:

```php
add_action( 'wp_abilities_api_init', 'levelynk_register_[feature]_ability' );

function levelynk_register_[feature]_ability() {
    wp_register_ability(
        'levelynk/[feature-name]',
        array(
            'label' => __( 'Feature Label', 'levelynk' ),
            'description' => __( 'What this feature does', 'levelynk' ),
            'category' => 'ai',
            'input_schema' => array(
                'type' => 'object',
                'properties' => array(
                    // Define input parameters
                ),
            ),
            'output_schema' => array(
                'type' => 'object',
                'properties' => array(
                    // Define output structure
                ),
            ),
            'execute_callback' => 'levelynk_[feature]_execute',
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'meta' => array(
                'show_in_rest' => true,
            ),
        )
    );
}
```

3. Implement the execute callback:

```php
function levelynk_[feature]_execute( $input ) {
    // Validate input (automatic via schema)
    // Call AI service
    // Return structured output
    return array(
        'success' => true,
        'data' => $result,
    );
}
```

## Step 2: Create React Component

1. Create `src/components/[FeatureName]/[FeatureName].jsx`
2. Use Abilities API via REST:

```javascript
import apiFetch from '@wordpress/api-fetch';

const FeatureName = () => {
    const executeAbility = async (inputData) => {
        const result = await apiFetch({
            path: '/wp-abilities/v1/levelynk/[feature-name]/run',
            method: 'POST',
            data: inputData,
        });
        return result;
    };
    
    // Build UI
};
```

3. Create `[FeatureName].scss` with BEM naming

## Step 3: Register and Enqueue

1. In `includes/core/class-loader.php`, load the feature class
2. Enqueue React component:

```php
wp_enqueue_script(
    'levelynk-[feature]',
    get_template_directory_uri() . '/assets/js/[feature].bundle.js',
    array( 'wp-api-fetch', 'wp-element' ),
    LEVELYNK_VERSION,
    true
);
```

## Step 4: Testing

1. **Test Ability Registration:**
   ```bash
   wp shell
   wp> wp_has_ability('levelynk/[feature-name]')
   ```

2. **Test via REST API:**
   ```bash
   curl -X GET https://yoursite.local/wp-json/wp-abilities/v1/abilities
   curl -X POST https://yoursite.local/wp-json/wp-abilities/v1/levelynk/[feature-name]/run \
     -H "Content-Type: application/json" \
     -d '{"param": "value"}'
   ```

3. **Test UI Component:**
   - Verify component renders
   - Test ability execution
   - Check error handling
   - Verify fallback when ability unavailable

## Step 5: Documentation

1. Add ability to abilities registry documentation
2. Document input/output schemas
3. Add usage examples
4. Update changelog

## ✅ Checklist

- [ ] Ability registered with proper schemas
- [ ] Execute callback implemented
- [ ] Permission callback configured
- [ ] REST API enabled (`show_in_rest`)
- [ ] React component created
- [ ] Component uses Abilities API
- [ ] Error handling implemented
- [ ] Fallback for when ability unavailable
- [ ] Unit tests written
- [ ] Documentation updated
- [ ] Tested via WP-CLI
- [ ] Tested via REST API
- [ ] Tested via UI

## 🎯 Best Practices

1. **Always use schemas** - Enables automatic validation
2. **Descriptive IDs** - Use `namespace/feature-name` format
3. **Proper permissions** - Never use `__return_true` for sensitive operations
4. **Graceful fallbacks** - Check if ability exists before using
5. **Document everything** - Input/output schemas, examples, use cases

## 🔧 Debugging

```php
// Check if ability is registered
if ( wp_has_ability( 'levelynk/[feature-name]' ) ) {
    $ability = wp_get_ability( 'levelynk/[feature-name]' );
    var_dump( $ability );
}

// List all abilities
$abilities = wp_get_abilities();
foreach ( $abilities as $ability ) {
    echo $ability->get_id() . "\n";
}
```

## 📚 Resources

- [WordPress Abilities API Docs](https://github.com/WordPress/abilities-api)
- [.agent/knowledge/wordpress-abilities-api.md](./../knowledge/wordpress-abilities-api.md)
