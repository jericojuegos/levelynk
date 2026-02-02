---
description: How to map AI text production to Gutenburg/FSE Block Patterns.
globs: "**/*.php"
---

# AI -> Block Mapping Strategy

## 1. The Core Concept
AI models (LLMs) are bad at writing raw HTML/CSS that matches a specific theme. They are good at structure.
We use AI to generate **Semantic JSON**, then map that to **Block Patterns** server-side.

## 2. Layout Generator Flow
1. **User Prompt:** "Landing page for a Coffee Shop"
2. **AI JSON Output:**
   ```json
   {
     "sections": [
       { "type": "hero", "title": "Best Coffee", "bg": "dark" },
       { "type": "features", "items": ["Roasting", "Brewing"] }
     ]
   }
   ```
3. **PHP Block Mapper (`class-block-mapper.php`):**
   - Reads `theme.json` for colors (`var(--wp--preset--color--primary)`).
   - Maps `hero` -> `core/cover` block with specific attributes.
   - Maps `features` -> `core/columns` block.

## 3. Allowed Blocks List
Only use these stable core blocks for generation:
- `core/paragraph`
- `core/heading`
- `core/list`
- `core/image`
- `core/cover` (Hero)
- `core/group` (Containers)
- `core/columns` (Layout)
- `core/buttons` (CTA)

## 4. Validation
- **Pattern Validator:** Check if the generated JSON structure matches the schema.
- **Attribute Sanitization:** Ensure no malicious URLs or scripts in attributes.
