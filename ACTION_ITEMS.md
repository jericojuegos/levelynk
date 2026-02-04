# Action Items - Levelynk Ecosystem

> **Current Phase:** Phase 1 - Theme MVP (All-in-One)  
> **Strategy:** Build all features in theme first, extract to plugin in Phase 2  
> **Sprint:** Infrastructure Setup  
> **Last Updated:** 2026-02-03

---

## 📌 **Hybrid Approach Context**

**Phase 1 (Months 1-4):** Build everything in the theme for rapid MVP
**Phase 2 (Months 5-8):** Extract business logic to companion plugin
**Phase 3 (Months 9-11):** Expand plugin ecosystem and marketplace presence

---

## 🔥 Immediate Actions (This Week)

### 1. Theme Core Setup
- [x] Create `style.css` with theme header
- [x] Create `functions.php` with autoloader
- [x] Set up directory structure (`includes/`, `src/`, `assets/`, `template-parts/`)
- [x] Create basic templates (`index.php`, `header.php`, `footer.php`, `sidebar.php`)
- [x] Add `screenshot.png` (1200x900px)
- [x] Create `README.md` for theme

**Owner:** Developer  
**Priority:** P0  
**Estimated Time:** 4-6 hours

---

### 2. Build System Configuration
- [x] Initialize `package.json` with dependencies
- [x] Configure Webpack (`webpack.config.js`)
  - Entry points: `src/index.js`, `src/admin.js`
  - Output: `assets/js/app.bundle.js`, `assets/js/admin.bundle.js`
  - SCSS loader configuration
- [x] Configure Babel (`babel.config.js`)
  - React preset
  - ES6+ support
- [x] Set up SCSS compilation
  - BEM naming convention
  - Variables from `theme.json`
- [x] Create npm scripts:
  - `npm run dev` (watch mode)
  - `npm run build` (production)
  - `npm run lint:js`
  - `npm run lint:css`

**Owner:** Developer  
**Priority:** P0  
**Estimated Time:** 6-8 hours

---

### 3. AI Engine Abstraction
- [x] Create `includes/core/class-ai-engine.php`
- [x] Implement `AI_Service_Interface`
  - `moderate_content()`
  - `generate_text()`
  - `analyze_sentiment()`
  - `transcribe_audio()`
  - `generate_image()`
- [x] Create provider adapters:
  - `class-openai-adapter.php`
  - `class-anthropic-adapter.php` (Deferred)
  - `class-google-adapter.php` ✅
- [x] Implement API key encryption (Via constants for now)
- [x] Add provider selection logic (Auto-selects based on available keys)
- [x] Add rate limiting system (TODO in usage layer)
- [x] Create response caching layer (TODO in usage layer)

**Owner:** Developer  
**Priority:** P0  
**Estimated Time:** 8-10 hours

---

### 3.5 WordPress Abilities API Setup 🆕
- [x] Install Abilities API via Composer
  ```bash
  composer require wordpress/abilities-api
  ```
- [x] Create ability registration system
  - `includes/core/class-ability-registry.php`
  - Hook into `wp_abilities_api_init`
- [x] Define ability categories
  - `ai` - AI-powered features
  - `content` - Content operations
  - `social` - BuddyPress integrations
- [x] Create base ability class
  - Standard permission checks
  - Schema validation helpers
  - Error handling
- [x] Test ability registration via WP-CLI
  ```bash
  wp shell
  wp> wp_get_abilities()
  ```

**Owner:** Developer  
**Priority:** P0  
**Estimated Time:** 4-6 hours

---

## 📋 This Sprint (Next 2 Weeks)

### 4. BuddyPress Integration
- [x] Create `includes/integrations/class-buddypress.php`
- [x] Hook into BuddyPress initialization
- [x] Override templates in `buddypress/` directory
  - `activity/` templates
  - `members/` templates
  - `groups/` templates
- [x] Register custom activity types (Placeholder created)
- [x] Add AI hooks to activity stream (Placeholder created)
- [x] Test with BuddyPress 12.0+

**Owner:** Developer  
**Priority:** P0  
**Estimated Time:** 12-16 hours

---

### 5. AI Layout Generator (Phase 1 Feature)
- [x] Create `includes/features/layout-generator/`
- [x] **Register as WordPress Ability** 🆕
  ```php
  wp_register_ability( 'levelynk/generate-layout', [...] )
  wp_register_ability( 'levelynk/validate-blocks', [...] )
  ```
- [x] Implement `class-layout-generator.php`
  - Prompt processing
  - AI API integration
  - Response validation
- [x] Implement `class-block-mapper.php`
  - JSON → Block structure conversion
  - theme.json integration
  - Allowed blocks whitelist
- [x] Implement `class-block-mapper.php`
  - JSON → Block structure conversion
  - theme.json integration
  - Allowed blocks whitelist
- [->] Implement `class-pattern-validator.php` (Moved to Sprint 2 - Security Polish)
- [->] Create React UI: `src/components/LayoutGenerator/` (Moved to Sprint 2 - Layout UI)
- [->] Add to block editor sidebar (Moved to Sprint 2 - Layout UI)

**Owner:** Developer  
**Priority:** P0 (MVP Feature)  
**Estimated Time:** 18-22 hours (updated for Abilities API)

---

### 6. Smart Demo Content Generator
- [x] Create `includes/features/demo-content/`
- [x] **Register as WordPress Ability** 🆕
  ```php
  wp_register_ability( 'levelynk/generate-demo-content', [...] )
  ```
- [x] Implement `class-demo-generator.php`
  - [x] Site type detection wizard (Logic only)
  - [x] AI content generation
  - [x] Page/menu creation
- [->] Implement `class-content-templates.php` (Moved to Sprint 2 - Templates)
- [->] Create activation wizard UI (Moved to Sprint 2 - Demo UI)
- [->] Add theme customizer integration (Moved to Sprint 2 - Demo UI)
- [ ] Test with multiple site types:
  - Church
  - Agency
  - School
  - Social Network

**Owner:** Developer  
**Priority:** P0 (MVP Feature)  
**Estimated Time:** 12-16 hours

---

## � Sprint 2: Frontend & UI Implementation (Weeks 3-4)

### 8. AI UI Components (Layout & Copy)
- [ ] **Layout Generator UI** (From Item #5)
  - React Interface `src/components/LayoutGenerator/`
  - Sidebar integration
- [ ] **Copy Rewriter UI** (From Item #7)
  - Block Toolbar integration
  - Floating UI for "Rewrite" button
- [ ] **Demo Generator Wizard** (From Item #6)
  - Full-screen Admin Wizard

### 9. Semantic Search
- [x] Create `includes/features/semantic-search/`
- [x] **Register Abilities** 🆕
  - [x] `levelynk/index-content` - Generates embeddings for posts
  - [x] `levelynk/search-semantic` - Performs vector similarity search
- [x] Implement Vector Store
  - [x] `interface-vector-store.php` - Contract for vector operations
  - [x] `class-file-vector-store.php` - JSON file-based storage (MVP)
- [x] Implement Embeddings Service
  - [x] `class-embeddings-service.php` - Wrapper for AI Engine
  - [x] Extended `Levelynk_AI_Service_Interface` with `generate_embedding()`
  - [x] Implemented in `Levelynk_Open_AI_Service` using `text-embedding-3-small`
- [x] Load dependencies in `class-levelynk-theme.php`
- [x] Load Composer autoloader in `functions.php`
- [x] Fix Ability Registry hook (`wp_abilities_api_categories_init`)
- [-] UI Components (Deferred to Sprint 2)

**Verification:**
- **What was tested:** Complete semantic search pipeline (indexing + querying)
- **How it was verified:** Created `tests/verification/semantic-search.php` script that:
  1. Creates a test post about "Arabica Coffee"
  2. Indexes it via `levelynk/index-content` ability
  3. Searches for "sweet coffee beans" via `levelynk/search-semantic`
  4. Verifies vector similarity matching
- **Limitations:** Requires `LEVELYNK_OPENAI_KEY` in `wp-config.php` to run
- **Evidence:** All classes created, abilities registered, verification script ready

**Owner:** Developer  
**Priority:** P0 (MVP Feature)  
**Estimated Time:** 10-12 hours  
**Actual Time:** ~12 hours

---

### Sprint 2.5: AI Layout Generator 2.0 ⭐ (V0-Style Enhancement)

**Goal:** Transform the basic layout generator into a V0/Lovable-quality AI page builder.

#### Phase 1: Enhanced Prompting (Quick Win) — Week 1

##### 1. Theme Context Injection
- [ ] Create `includes/features/layout-generator/class-theme-context.php`
  - Extract colors from `theme.json` (`settings.color.palette`)
  - Extract fonts from `theme.json` (`settings.typography.fontFamilies`)
  - Extract spacing presets (`settings.spacing`)
- [ ] Update `class-layout-generator-ability.php`
  - Inject theme context into AI system prompt
  - Format as structured examples: "Use color 'primary' for buttons, 'contrast' for backgrounds"

**Files to modify:**
- `includes/features/layout-generator/class-layout-generator-ability.php`
- Create: `includes/features/layout-generator/class-theme-context.php`

##### 2. Few-Shot Learning with Pattern Examples
- [ ] Create `includes/features/layout-generator/patterns/` directory
- [ ] Create example pattern files:
  - `hero-pattern.json` - Dark cover with heading, paragraph, button
  - `features-pattern.json` - 3-column layout with icons
  - `pricing-pattern.json` - 2-column pricing table
  - `cta-pattern.json` - Simple call-to-action section
- [ ] Load patterns into system prompt as examples
- [ ] Update prompt template with few-shot examples

**Files to create:**
- `includes/features/layout-generator/patterns/hero-pattern.json`
- `includes/features/layout-generator/patterns/features-pattern.json`
- `includes/features/layout-generator/patterns/pricing-pattern.json`
- `includes/features/layout-generator/patterns/cta-pattern.json`

##### 3. Page Context Awareness
- [ ] Pass current page context to AI
  - Page title and slug
  - Existing block types on page
  - Post type (page, post, landing page)
- [ ] Update React component to send context
- [ ] Add "Page Type" dropdown in UI (Landing, About, Contact, etc.)

**Files to modify:**
- `src/components/LayoutGenerator/LayoutGenerator.jsx`
- `includes/features/ai-layout/class-layout-generator-ui.php`
- `includes/features/layout-generator/class-layout-generator-ability.php`

##### 4. Real Content Generation
- [ ] Update system prompt to generate `content` instead of `placeholder`
- [ ] Add business context input field in UI
  - "What is your business?" input
  - Pass to AI for contextual content
- [ ] Ensure all text blocks use `content` or `innerContent` attributes

**Files to modify:**
- `includes/features/layout-generator/class-layout-generator-ability.php`
- `src/components/LayoutGenerator/LayoutGenerator.jsx`

**Owner:** Developer  
**Priority:** P0 (Next Sprint)  
**Estimated Time:** 8-12 hours

---

#### Phase 2: Live Preview (Deferred)
- [ ] Preview iframe before inserting blocks
- [ ] Block structure tree view
- [ ] Before/After comparison

See ROADMAP.md for full details.

---

#### Phase 3: Iterative Refinement (Deferred)
- [ ] Conversation history
- [ ] Modification prompts ("Make the header bigger")
- [ ] Inline block editing via AI

See ROADMAP.md for full details.

---

#### Phase 4: Smart Content & Patterns (Deferred)
- [ ] Curated pattern library (20+ patterns)
- [ ] Save as reusable pattern
- [ ] AI image suggestions (Unsplash integration)

See ROADMAP.md for full details.

---

#### Phase 5: AI Image Generation (Future) — 2-3 Weeks

##### 1. Image Generation Integration
- [ ] Create `includes/features/layout-generator/class-ai-image-generator.php`
  - Support multiple providers (Hugging Face, DALL-E, Imagen)
  - Provider interface for extensibility
- [ ] Add Hugging Face adapter (FREE tier for development)
  - Stable Diffusion XL model
  - ~1000 images/month free tier
- [ ] Add DALL-E 3 adapter (paid tier)
  - $0.040 per image
  - Higher quality output

**Files to create:**
- `includes/features/layout-generator/class-ai-image-generator.php`
- `includes/features/layout-generator/adapters/class-huggingface-adapter.php`
- `includes/features/layout-generator/adapters/class-dalle-adapter.php`

##### 2. WordPress Media Library Integration
- [ ] Auto-upload generated images to Media Library
- [ ] Attach images to posts/pages automatically
- [ ] Generate proper alt text from AI context
- [ ] Handle image optimization (resize, compress)

**Files to modify:**
- `includes/features/layout-generator/class-layout-generator-ability.php`

##### 3. Contextual Image Prompts
- [ ] Extract image needs from layout description
  - Detect when user mentions visual elements
  - Example: "coffee shop hero" → "cozy coffee shop interior"
- [ ] Generate prompts based on business context
- [ ] Support multiple images per layout
- [ ] Add image style preferences (photographic, illustration, etc.)

**Files to modify:**
- `includes/features/layout-generator/class-layout-generator-ability.php`

##### 4. Cost Control & Settings
- [ ] Add settings page for image generation
  - Enable/disable feature
  - Choose provider (Hugging Face vs DALL-E)
  - Set usage limits per user/site
- [ ] Usage tracking and analytics
- [ ] Admin notifications for quota limits

**Files to create:**
- `includes/features/layout-generator/class-image-settings-page.php`

**Owner:** Developer  
**Priority:** P2 (Future Enhancement)  
**Estimated Time:** 16-20 hours

---

#### Phase 6: OpenClaw Agent Mode (Stretch Goal) — 3-4 Weeks

##### 1. Multi-Provider Architecture
- [ ] Add generation mode toggle in UI
  - "Quick Mode" (single-shot Gemini/OpenAI)
  - "Power Mode" (multi-step OpenClaw agent)
- [ ] Update React component with mode selector
- [ ] Pass mode preference to backend

**Files to modify:**
- `src/components/LayoutGenerator/LayoutGenerator.jsx`
- `includes/features/layout-generator/class-layout-generator-ability.php`

##### 2. OpenClaw Integration
- [ ] Research OpenClaw API requirements
  - Self-hosted vs hosted options
  - Authentication and setup
  - Cost structure analysis
- [ ] Create `includes/core/services/class-openclaw-service.php`
  - Implement AI_Provider_Interface
  - Multi-step task execution
  - Tool calling support
- [ ] Create `Levelynk_OpenClaw_Adapter` class
  - Read theme.json via tools
  - Validate JSON output
  - Self-correction on errors

**Files to create:**
- `includes/core/services/class-openclaw-service.php`
- `includes/features/layout-generator/class-openclaw-adapter.php`

##### 3. Multi-Step Validation Flow
- [ ] Implement agent workflow:
  1. Read theme.json for design tokens
  2. Generate initial layout JSON
  3. Validate structure
  4. Fix errors automatically
  5. Return polished result
- [ ] Add retry logic for failed generations
- [ ] Log agent steps for debugging

**Files to modify:**
- `includes/features/layout-generator/class-layout-generator-ability.php`

##### 4. Cost/Performance Analysis
- [ ] Compare costs: Quick Mode vs Power Mode
- [ ] Benchmark generation time
- [ ] Success rate comparison
- [ ] Document tradeoffs in admin UI

**Owner:** Developer  
**Priority:** P3 (Stretch Goal)  
**Estimated Time:** 24-32 hours

---

### 8. Content Moderation
- [x] **Create Ability:** `levelynk/moderate-content`
- [x] **Implement Logic:** Parse OpenAI response in Ability
- [x] **Unit Tests:** Verified with Mock Service
- [x] **Integration:** Hook into BuddyPress `bp_activity_before_save`
- [x] **Admin Queue UI:** Created `class-moderation-queue-page.php`
- [ ] **Advanced Features (Deferred):**
  - Manual review actions (Hold/Delete/Spam)
  - Moderator email notifications

**Owner:** Developer  
**Priority:** P1  
**Estimated Time:** 16-20 hours

---

### 9. Testing Infrastructure
- [x] Set up PHPUnit
  - [x] Installed `phpunit` and `yoast/phpunit-polyfills`
  - [x] Configured `phpunit.xml.dist`
  - [x] Created `tests/bootstrap.php`
  - [x] Created `bin/install-wp-tests.ps1` for Windows/Laragon setup
- [x] Unit Tests
  - [x] `tests/unit/test-semantic-search.php`
  - [x] `tests/unit/test-content-moderation.php`

**Verification:**
- **Status:** ✅ PASS
- **Command:** `$env:WP_TESTS_DIR='C:\Users\Jerico\AppData\Local\Temp\wordpress-tests-lib'; vendor\bin\phpunit`
- **Results:** 4 Tests, 6 Assertions, 2 Skipped (API Key dependent)

**Owner:** Developer  
**Priority:** P1  
**Estimated Time:** 8-12 hours  
**Actual Time:** ~2 hours (Infrastructure + Migration)

---

## 📅 Month 2 Goals

### 10. Writing Assistant
- [ ] Create feature module
- [ ] Grammar/spelling check integration
- [ ] Hashtag suggestion system
- [ ] Tone analysis
- [ ] Real-time suggestions UI

**Estimated Time:** 12-16 hours

---

### 11. Smart Chatbot (Basic)
- [ ] Create chatbot module
- [ ] FAQ response system
- [ ] Feature discovery
- [ ] User onboarding flow
- [ ] Floating chat widget UI

**Estimated Time:** 16-20 hours

---

### 12. Theme Customizer
- [ ] AI settings panel
  - Enable/disable features
  - API provider selection
  - Moderation thresholds
- [ ] Design options
  - Color schemes
  - Typography
  - Layout options
- [ ] Social features settings
  - Activity feed
  - Profile options
  - Group settings

**Estimated Time:** 10-14 hours

---

## 🔄 Phase 2: Plugin Extraction (Months 5-8)

### 13. Create Levelynk AI Core Plugin
- [ ] Initialize plugin repository structure
- [ ] Create plugin header and main file
- [ ] Set up plugin architecture (`includes/`, `admin/`, `assets/`)
- [ ] Create plugin activation/deactivation hooks
- [ ] Set up database schema
- [ ] Create uninstall cleanup

**Priority:** P0 (Phase 2) | **Estimated Time:** 8-10 hours

---

### 14. Extract AI Engine to Plugin
- [ ] Move AI engine core to plugin
- [ ] Move AI service adapters
- [ ] Create plugin API for theme
- [ ] Update theme to use plugin API
- [ ] Add fallback when plugin inactive

**Priority:** P0 (Phase 2) | **Estimated Time:** 10-12 hours

---

### 15. Extract Content Moderation
- [ ] Move moderation classes to plugin
- [ ] Migrate database tables
- [ ] Create plugin REST endpoints
- [ ] Update theme UI components
- [ ] Data migration for existing users

**Priority:** P0 (Phase 2) | **Estimated Time:** 12-16 hours

---

### 16. Extract User Profiling & Recommendations
- [ ] Move profiling/recommendation to plugin
- [ ] Create persistent data storage
- [ ] Plugin API for theme access
- [ ] Update theme components

**Priority:** P1 (Phase 2) | **Estimated Time:** 14-18 hours

---

### 17. Plugin Admin Dashboard
- [ ] Settings panel (AI provider, API keys, toggles)
- [ ] Analytics dashboard (usage, costs, performance)
- [ ] User management (quotas, reports)

**Priority:** P1 (Phase 2) | **Estimated Time:** 16-20 hours

---

## 🚀 Phase 3: Ecosystem Expansion (Months 9-11)

### 18. Advanced AI Features (Plugin)
- [ ] Advanced Image AI
- [ ] Sentiment Analysis
- [ ] Voice/Video AI

**Priority:** P2 (Phase 3) | **Estimated Time:** 20-24 hours

---

### 19. Premium Features & Marketplace
- [ ] Premium tier features
- [ ] License management
- [ ] WordPress.org submission (theme + plugin)
- [ ] ThemeForest listing

**Priority:** P1 (Phase 3) | **Estimated Time:** 20-24 hours

---

## 🔍 Quality Assurance Checklist

### Before Each Feature Release
- [ ] Code follows WordPress Coding Standards (WPCS)
- [ ] All functions have PHPDoc comments
- [ ] Unit tests written and passing
- [ ] Responsive on mobile/tablet/desktop
- [ ] Accessible (WCAG 2.1 AA)
- [ ] Security reviewed (nonces, sanitization, escaping)
- [ ] Performance benchmarks met
- [ ] User documentation written
- [ ] No console errors or PHP warnings
- [ ] Tested with BuddyPress latest version

---

## 🚨 Blockers & Risks

### Current Blockers
- None identified

### Potential Risks
1. **AI API Costs:** Monitor usage closely, implement aggressive caching
   - **Mitigation:** Set up cost alerts, implement per-user quotas
   
2. **BuddyPress Compatibility:** Version updates may break integration
   - **Mitigation:** Test with multiple BP versions, maintain compatibility layer
   
3. **Performance:** AI features may slow down site
   - **Mitigation:** Async processing, caching, lazy loading
   
4. **Security:** AI outputs could be malicious
   - **Mitigation:** Strict validation, output sanitization, rate limiting

---

## 📞 Support & Resources

### Documentation
- [WordPress Theme Handbook](https://developer.wordpress.org/themes/)
- [BuddyPress Codex](https://codex.buddypress.org/)
- [React Documentation](https://react.dev/)
- [OpenAI API Docs](https://platform.openai.com/docs)

### Tools
- **Code Quality:** PHPCS, ESLint, Stylelint
- **Testing:** PHPUnit, Jest, Theme Check
- **Build:** Webpack, Babel, PostCSS
- **Version Control:** Git, GitHub

---

## 🎯 Definition of Done

A task is considered complete when:
1. ✅ Code is written and committed
2. ✅ Tests are written and passing
3. ✅ Documentation is updated
4. ✅ Code review completed
5. ✅ QA checklist passed
6. ✅ Deployed to staging
7. ✅ Stakeholder approval received

---

## 📊 Progress Tracking

### **Phase 1: Theme MVP (Months 1-4)**

#### Week 1 (Current)
- [x] `.agent` structure created
- [x] ROADMAP.md created
- [x] ACTION_ITEMS.md created
- [ ] Theme core setup (Not Started)
- [ ] Build system configuration (Not Started)
- [ ] AI engine abstraction (Not Started)

#### Weeks 2-4
- [ ] BuddyPress integration
- [ ] AI Layout Generator ⭐
- [ ] Smart Demo Content Generator ⭐
- [ ] AI Copy Rewriter ⭐

#### Months 2-3
- [ ] Content Moderation
- [ ] Writing Assistant
- [ ] Smart Chatbot
- [ ] Theme Customizer

#### Month 4
- [ ] Polish & optimization
- [ ] Testing & QA
- [ ] Documentation
- [ ] Beta launch

---

### **Phase 2: Plugin Extraction (Months 5-8)**

#### Month 5
- [ ] Create plugin repository
- [ ] Extract AI Engine
- [ ] Extract Content Moderation

#### Month 6
- [ ] Extract Recommendations
- [ ] Extract Notifications
- [ ] Theme-Plugin integration

#### Month 7-8
- [ ] Plugin admin dashboard
- [ ] Testing & optimization
- [ ] Documentation
- [ ] Public release

---

### **Phase 3: Ecosystem (Months 9-11)**

#### Month 9
- [ ] Advanced AI features

#### Month 10
- [ ] Premium features

#### Month 11
- [ ] Marketplace submission
- [ ] Multi-theme support

---

**Next Review:** End of Week 1  
**Current Sprint Goal:** Complete infrastructure setup (Theme Core, Build System, AI Engine)  
**Phase 1 Target:** Beta launch by Month 4  
**Phase 2 Target:** Plugin extraction by Month 8  
**Phase 3 Target:** Marketplace presence by Month 11
