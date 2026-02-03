# AI Provider Configuration Guide

## Overview
The Levelynk theme now supports **two AI providers**:
1. **Google Gemini** (Recommended for free tier)
2. **OpenAI** (GPT-4, GPT-3.5)

The system automatically selects the provider based on which API key is configured.

---

## Quick Setup

### Option 1: Google Gemini (Free Tier Available)

1. **Get your API key**:
   - Visit [Google AI Studio](https://aistudio.google.com/app/apikey)
   - Click "Create API Key"
   - Copy the key (starts with `AIza...`)

2. **Add to your theme**:
   
   Add this line to `wp-config.php` (recommended):
   ```php
   define( 'LEVELYNK_GOOGLE_KEY', 'AIzaSy...' );
   ```
   
   Or add to `functions.php` (for development):
   ```php
   define( 'LEVELYNK_GOOGLE_KEY', 'AIzaSy...' );
   ```

3. **Verify**:
   - Refresh your WordPress admin
   - Open the block editor
   - Try the Layout Generator sidebar

---

### Option 2: OpenAI

1. **Get your API key**:
   - Visit [OpenAI Platform](https://platform.openai.com/api-keys)
   - Create a new API key
   - Copy the key (starts with `sk-...`)

2. **Add to your theme**:
   
   Add this line to `wp-config.php`:
   ```php
   define( 'LEVELYNK_OPENAI_KEY', 'sk-...' );
   ```

---

## Provider Selection Logic

The system uses this priority:
1. **Google** (if `LEVELYNK_GOOGLE_KEY` is defined)
2. **OpenAI** (if `LEVELYNK_OPENAI_KEY` is defined)

### Force a Specific Provider

You can override the automatic selection using a filter:

```php
// Force OpenAI even if Google key exists
add_filter( 'levelynk_ai_provider', function() {
    return 'openai';
} );

// Force Google
add_filter( 'levelynk_ai_provider', function() {
    return 'google';
} );
```

---

## Feature Support by Provider

| Feature | Google Gemini | OpenAI |
|---------|--------------|--------|
| Text Generation | ✅ | ✅ |
| Layout Generation | ✅ | ✅ |
| Content Moderation | ✅ (AI-based) | ✅ (Native API) |
| Embeddings (Search) | ✅ | ✅ |
| Image Generation | ❌ | ✅ (DALL-E) |

---

## Troubleshooting

### "AI Engine is not configured"
- Make sure you've defined either `LEVELYNK_GOOGLE_KEY` or `LEVELYNK_OPENAI_KEY`
- Check that the constant is defined **before** WordPress loads the theme
- Verify the API key is valid

### "API Error: Invalid API key"
- Double-check you copied the entire key
- For Google: Key should start with `AIza`
- For OpenAI: Key should start with `sk-`

### Check Active Provider
Add this to a test page to see which provider is active:
```php
$engine = Levelynk_AI_Engine::get_instance();
$service = $engine->get_service();
if ( ! is_wp_error( $service ) ) {
    echo 'Active provider: ' . $service->get_name();
}
```

---

## Cost Comparison

### Google Gemini (Free Tier)
- **Model**: `gemini-1.5-flash`
- **Free quota**: 15 requests/minute, 1 million tokens/day
- **Perfect for**: Development and testing

### OpenAI
- **Model**: `gpt-4o-mini` (default)
- **Pricing**: Pay-per-use (check [OpenAI Pricing](https://openai.com/pricing))
- **Perfect for**: Production with budget

---

## Next Steps

1. Add your API key to `wp-config.php`
2. Refresh the WordPress admin
3. Test the Layout Generator in the block editor
4. Enjoy AI-powered features! 🎉
