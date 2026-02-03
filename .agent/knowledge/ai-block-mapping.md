---
description: How to map AI text production to Gutenburg/FSE Block Patterns.
globs: "**/*.php"
---

# AI -> Block Mapping Strategy

## 1. The Core Concept
AI models (LLMs) are bad at writing raw HTML/CSS that matches a specific theme. They are good at structure.
We use AI to generate **Semantic JSON**, then map that to **Block Patterns** server-side.

## 2. Layout Generator Flow
1. **User Prompt:** "A two-column pricing table with a dark background"
2. **AI JSON Output (Gemini 2.5-flash):**
   ```json
   {
     "sections": [
       {
         "type": "core/cover",
         "attrs": {
           "overlayColor": "black",
           "align": "full",
           "minHeight": 600
         },
         "innerBlocks": [...]
       }
     ]
   }
   ```
3. **PHP Block Mapper (`class-block-mapper.php`):**
   - **CRITICAL**: Pass through AI's structure directly, don't replace with hardcoded templates
   - Support both `type`/`blockName` and `attrs`/`attributes` formats
   - Recursively process `innerBlocks`

## 3. Gemini JSON Format Variations

**IMPORTANT**: Gemini 2.5-flash returns different JSON formats depending on the prompt:

### Format A: Using `type` + `attrs`
```json
{
  "type": "core/cover",
  "attrs": { "align": "full" },
  "innerBlocks": [...]
}
```

### Format B: Using `blockName` + `attrs`
```json
{
  "blockName": "core/cover",
  "attrs": { "align": "full" },
  "innerBlocks": [...]
}
```

### Format C: Using `type` + `attributes`
```json
{
  "type": "core/heading",
  "attributes": { "level": 1 },
  "innerBlocks": []
}
```

**Solution**: The Block Mapper must support ALL three formats by checking for both property names.

## 4. Block Mapper Implementation

### ❌ WRONG: Hardcoded Templates
```php
// DON'T DO THIS - Ignores AI's detailed structure
switch ($type) {
    case 'core/cover':
        return array(
            'blockName' => 'core/cover',
            'attrs' => array('overlayColor' => 'black'), // Hardcoded!
            'innerBlocks' => array(/* Simple template */)
        );
}
```

### ✅ CORRECT: Pass-Through Mapping
```php
// DO THIS - Preserves AI's full structure
private static function map_section($section) {
    $block_name = $section['type'] ?? $section['blockName'] ?? 'core/group';
    $attrs = $section['attrs'] ?? $section['attributes'] ?? array();
    
    $inner_blocks = array();
    if (isset($section['innerBlocks'])) {
        foreach ($section['innerBlocks'] as $inner) {
            $inner_blocks[] = self::map_section($inner); // Recursive
        }
    }
    
    return array(
        'blockName' => $block_name,
        'attrs' => $attrs,
        'innerBlocks' => $inner_blocks
    );
}
```

## 5. Frontend Integration

### API Response Structure
The REST API returns:
```json
{
  "blocks": [...],      // Mapped WordPress blocks
  "html": "...",        // Optional rendered HTML
  "raw_ai": "..."       // Original AI response
}
```

### React Component
```javascript
// Use result.blocks, NOT result.sections
const blocks = result.blocks.map(blockData => {
    const blockType = blockData.type || blockData.blockName;
    const attrs = blockData.attrs || blockData.attributes || {};
    return createBlock(blockType, attrs, innerBlocks);
});

insertBlocks(blocks);
```

## 6. Allowed Blocks List
Only use these stable core blocks for generation:
- `core/paragraph`
- `core/heading`
- `core/list`
- `core/image`
- `core/cover` (Hero)
- `core/group` (Containers)
- `core/columns` / `core/column` (Layout)
- `core/buttons` / `core/button` (CTA)

## 7. Validation
- **Pattern Validator:** Check if the generated JSON structure matches the schema
- **Attribute Sanitization:** Ensure no malicious URLs or scripts in attributes
- **Block Type Validation:** Verify all block types are in the allowed list

## 8. Key Learnings

1. **Gemini is inconsistent**: It uses different property names (`type` vs `blockName`, `attrs` vs `attributes`)
2. **Don't override AI output**: Pass through the structure instead of replacing with templates
3. **Recursive processing**: Always handle `innerBlocks` recursively
4. **Frontend-Backend alignment**: Ensure JS expects `result.blocks` not `result.sections`
