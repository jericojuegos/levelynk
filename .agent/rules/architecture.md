---
description: Architectural principles and folder structure for Levelynk.
globs: "**/*"
---

# Architecture Guidelines

## 1. High-Level Structure
- **Hybrid Theme:** Utilizes PHP for initial render/SEO and React for interactive "Islands".
- **AI-First:** AI logic resides in `includes/features/` and exposes REST endpoints.

## 2. Directory Structure
```
src/
  components/       # React Components (Islands)
  admin/            # Admin Dashboard UI
  utils/            # JS Helpers
includes/
  core/             # Theme setup, loader
  features/         # AI Logic (Self-contained modules)
  api/              # REST & AJAX Handlers
  integrations/     # BuddyPress, WooCommerce bridges
```

## 3. Feature Module Pattern
Each feature in `includes/features/` should be self-contained:
```
feature-name/
├── class-feature-name.php       # Main logic
├── class-feature-api.php        # API endpoints
└── class-feature-integration.php # Hooks into WP/BP
```

## 4. Data Flow
1. **Frontend:** React Component triggers action.
2. **API:** Request sent to WP REST API (nonce secured).
3. **Controller:** PHP Controller sanitizes input.
4. **Service:** AI Service processes request (calls OpenAI/etc).
5. **Response:** standardized JSON response sent back.
6. **Update:** React updates UI state.

## 5. BuddyPress Integration
- Use `bp_` functions over direct DB queries.
- Hook into `bp_activity`, `bp_groups`, `bp_members` actions.
- Extend BP templates via `buddypress/` directory overrides only when necessary.
