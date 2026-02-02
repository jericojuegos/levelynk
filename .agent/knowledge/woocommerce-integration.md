---
description: WooCommerce integration guide for e-commerce features
globs: "**/*.php"
---

# WooCommerce Integration

## Overview

WooCommerce integration enables e-commerce functionality for the Levelynk theme. This is **optional** but recommended for monetization features.

## Theme Support Declaration

```php
// functions.php
add_action( 'after_setup_theme', 'levelynk_woocommerce_support' );

function levelynk_woocommerce_support() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
```

## Detection

```php
function levelynk_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

function levelynk_is_shop_page() {
    if ( ! levelynk_is_woocommerce_active() ) {
        return false;
    }
    return is_shop() || is_product_category() || is_product_tag() || is_product();
}
```

## Template Structure

```
your-theme/
├── woocommerce/
│   ├── archive-product.php
│   ├── single-product.php
│   ├── cart/
│   │   └── cart.php
│   ├── checkout/
│   │   └── form-checkout.php
│   └── myaccount/
│       └── my-account.php
```

## AI Features for WooCommerce

### 1. Product Description Generator

```php
// Register ability for product description generation
wp_register_ability(
    'levelynk/generate-product-description',
    array(
        'label' => __( 'Generate Product Description', 'levelynk' ),
        'description' => __( 'AI-generated product descriptions optimized for SEO and conversions', 'levelynk' ),
        'category' => 'content',
        'input_schema' => array(
            'type' => 'object',
            'properties' => array(
                'product_name' => array( 'type' => 'string' ),
                'features' => array( 'type' => 'array' ),
                'tone' => array( 'type' => 'string', 'enum' => array( 'professional', 'casual', 'luxury' ) ),
            ),
        ),
        'output_schema' => array(
            'type' => 'object',
            'properties' => array(
                'short_description' => array( 'type' => 'string' ),
                'long_description' => array( 'type' => 'string' ),
                'seo_title' => array( 'type' => 'string' ),
            ),
        ),
        'execute_callback' => 'levelynk_generate_product_description',
        'permission_callback' => function() {
            return current_user_can( 'edit_products' );
        },
        'meta' => array( 'show_in_rest' => true ),
    )
);
```

### 2. Smart Product Recommendations

```php
// AI-powered product recommendations
add_action( 'woocommerce_after_single_product_summary', 'levelynk_ai_product_recommendations', 15 );

function levelynk_ai_product_recommendations() {
    global $product;
    
    // Use AI to recommend products based on:
    // - User browsing history
    // - Product attributes
    // - Purchase patterns
    
    $recommendations = levelynk_ai_recommend_products( array(
        'current_product' => $product->get_id(),
        'user_id' => get_current_user_id(),
        'limit' => 4,
    ) );
    
    if ( $recommendations ) {
        echo '<section class="levelynk-ai-recommendations">';
        echo '<h2>' . __( 'You Might Also Like', 'levelynk' ) . '</h2>';
        
        woocommerce_product_loop_start();
        foreach ( $recommendations as $product_id ) {
            $post_object = get_post( $product_id );
            setup_postdata( $GLOBALS['post'] =& $post_object );
            wc_get_template_part( 'content', 'product' );
        }
        woocommerce_product_loop_end();
        wp_reset_postdata();
        
        echo '</section>';
    }
}
```

### 3. Review Sentiment Analysis

```php
// Analyze product reviews with AI
add_action( 'woocommerce_review_before_comment_meta', 'levelynk_review_sentiment' );

function levelynk_review_sentiment( $comment ) {
    $sentiment = get_comment_meta( $comment->comment_ID, 'ai_sentiment', true );
    
    if ( ! $sentiment ) {
        // Analyze sentiment
        $sentiment = levelynk_ai_analyze_sentiment( $comment->comment_content );
        update_comment_meta( $comment->comment_ID, 'ai_sentiment', $sentiment );
    }
    
    // Display sentiment badge
    $emoji = array(
        'positive' => '😊',
        'neutral' => '😐',
        'negative' => '😞',
    );
    
    echo '<span class="review-sentiment sentiment-' . esc_attr( $sentiment ) . '">';
    echo $emoji[ $sentiment ];
    echo '</span>';
}
```

### 4. Smart Pricing Suggestions

```php
// AI-powered pricing recommendations (admin only)
add_action( 'woocommerce_product_options_pricing', 'levelynk_ai_pricing_suggestion' );

function levelynk_ai_pricing_suggestion() {
    global $post;
    
    $product = wc_get_product( $post->ID );
    
    // AI analyzes:
    // - Competitor pricing
    // - Product category averages
    // - Historical sales data
    // - Market trends
    
    $suggested_price = levelynk_ai_suggest_price( array(
        'product_id' => $product->get_id(),
        'category' => $product->get_category_ids(),
        'current_price' => $product->get_regular_price(),
    ) );
    
    if ( $suggested_price ) {
        echo '<div class="levelynk-ai-pricing-suggestion">';
        echo '<p><strong>' . __( 'AI Suggested Price:', 'levelynk' ) . '</strong> ';
        echo wc_price( $suggested_price['recommended'] );
        echo ' <span class="description">(' . $suggested_price['reasoning'] . ')</span>';
        echo '</p></div>';
    }
}
```

### 5. Automated Product Tagging

```php
// Auto-tag products with AI
add_action( 'save_post_product', 'levelynk_ai_auto_tag_product', 20 );

function levelynk_ai_auto_tag_product( $post_id ) {
    $product = wc_get_product( $post_id );
    
    if ( ! $product ) {
        return;
    }
    
    // Use AI to generate tags
    $tags = levelynk_ai_generate_product_tags( array(
        'title' => $product->get_name(),
        'description' => $product->get_description(),
        'category' => $product->get_category_ids(),
    ) );
    
    if ( $tags ) {
        wp_set_object_terms( $post_id, $tags, 'product_tag' );
    }
}
```

## Integration with BuddyPress

### Member Shop Pages

```php
// Add shop tab to BuddyPress profiles
add_action( 'bp_setup_nav', 'levelynk_add_shop_tab' );

function levelynk_add_shop_tab() {
    if ( ! levelynk_is_woocommerce_active() ) {
        return;
    }
    
    bp_core_new_nav_item( array(
        'name' => __( 'Shop', 'levelynk' ),
        'slug' => 'shop',
        'screen_function' => 'levelynk_member_shop_screen',
        'position' => 50,
        'default_subnav_slug' => 'products',
    ) );
}

function levelynk_member_shop_screen() {
    add_action( 'bp_template_content', 'levelynk_member_shop_content' );
    bp_core_load_template( 'members/single/plugins' );
}

function levelynk_member_shop_content() {
    // Display user's products (if vendor plugin active)
    // Or display user's purchase history
    // Or display recommended products based on user profile
}
```

## Hooks & Filters

### Product Display

```php
// Customize product display
add_filter( 'woocommerce_product_tabs', 'levelynk_custom_product_tabs' );
add_action( 'woocommerce_before_add_to_cart_button', 'levelynk_ai_stock_prediction' );
add_filter( 'woocommerce_product_description_heading', 'levelynk_custom_description_heading' );
```

### Cart & Checkout

```php
// AI-powered cart optimization
add_action( 'woocommerce_before_cart', 'levelynk_ai_cart_suggestions' );
add_filter( 'woocommerce_checkout_fields', 'levelynk_smart_checkout_fields' );
```

## Monetization Features

### 1. Membership Products

```php
// Integrate WooCommerce Subscriptions with BuddyPress
// Premium memberships unlock AI features
add_action( 'woocommerce_subscription_status_active', 'levelynk_activate_premium_ai' );

function levelynk_activate_premium_ai( $subscription ) {
    $user_id = $subscription->get_user_id();
    
    // Enable premium AI features
    update_user_meta( $user_id, 'levelynk_ai_tier', 'premium' );
    
    // Increase AI quotas
    update_user_meta( $user_id, 'levelynk_ai_monthly_quota', 1000 );
}
```

### 2. Pay-per-Use AI Features

```php
// Sell AI credits as WooCommerce products
add_action( 'woocommerce_order_status_completed', 'levelynk_add_ai_credits' );

function levelynk_add_ai_credits( $order_id ) {
    $order = wc_get_order( $order_id );
    
    foreach ( $order->get_items() as $item ) {
        $product = $item->get_product();
        
        // Check if product is AI credits
        if ( $product->get_meta( '_is_ai_credits' ) ) {
            $credits = $product->get_meta( '_ai_credits_amount' );
            $user_id = $order->get_user_id();
            
            // Add credits to user account
            $current = get_user_meta( $user_id, 'levelynk_ai_credits', true );
            update_user_meta( $user_id, 'levelynk_ai_credits', $current + $credits );
        }
    }
}
```

## Compatibility Checklist

- [ ] Test with WooCommerce (latest version)
- [ ] Verify product pages display correctly
- [ ] Test cart and checkout flow
- [ ] Check AI features work with products
- [ ] Test BuddyPress + WooCommerce integration
- [ ] Verify mobile responsiveness
- [ ] Test payment gateways

## Resources

- [WooCommerce Theme Developer Handbook](https://woocommerce.com/document/woocommerce-theme-developer-handbook/)
- [WooCommerce Hooks Reference](https://woocommerce.github.io/code-reference/hooks/hooks.html)
- [WooCommerce REST API](https://woocommerce.github.io/woocommerce-rest-api-docs/)
