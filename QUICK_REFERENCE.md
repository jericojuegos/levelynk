# Levelynk Ecosystem - Quick Reference

> **Updated:** 2026-02-03  
> **Strategy:** Hybrid Theme + Plugin Approach

---

## 🎯 **The Big Picture**

We're building **TWO products** that work together:

1. **Levelynk Theme** - Visual AI features + BuddyPress UI
2. **Levelynk AI Core Plugin** - Business logic + Data persistence

---

## 📦 **What Goes Where?**

### **THEME** (Presentation)
- ✅ AI Layout Generator
- ✅ Smart Demo Content
- ✅ AI Copy Rewriter
- ✅ Accessibility Assistant
- ✅ AI Style Advisor
- ✅ Page Critique Mode
- ✅ Persona Adaptation
- ✅ BuddyPress UI/UX

### **PLUGIN** (Business Logic)
- ✅ AI Engine Core
- ✅ Content Moderation
- ✅ Recommendation Engine
- ✅ User Profiling
- ✅ Smart Notifications
- ✅ Advanced AI Features
- ✅ Analytics & Reporting

---

## 📅 **Timeline at a Glance**

| Phase | Duration | Goal | Deliverable |
|-------|----------|------|-------------|
| **Phase 1** | Months 1-4 | Theme MVP | All features in theme |
| **Phase 2** | Months 5-8 | Plugin Extraction | Theme + Plugin working together |
| **Phase 3** | Months 9-11 | Ecosystem | Marketplace presence |

---

## 🚀 **Development Strategy**

### **Phase 1: Theme-First (Months 1-4)**
**Why:** Speed to market, simpler architecture, prove concept

**Build:**
- Everything in the theme
- Embedded AI engine
- All features functional
- Beta launch

**Result:** Working theme with AI features

---

### **Phase 2: Extract to Plugin (Months 5-8)**
**Why:** Separate concerns, data persistence, WordPress compliance

**Extract:**
- AI Engine → Plugin
- Content Moderation → Plugin
- Recommendations → Plugin
- User Profiling → Plugin
- Notifications → Plugin

**Keep in Theme:**
- Layout Generator
- Copy Rewriter
- Accessibility Assistant
- Style Advisor
- All UI components

**Result:** Theme + Plugin ecosystem

---

### **Phase 3: Expand Ecosystem (Months 9-11)**
**Why:** Market reach, premium features, multi-theme support

**Add:**
- Advanced AI features
- Premium tier
- Multi-theme compatibility
- Marketplace optimization

**Result:** Mature product ecosystem

---

## 💰 **Monetization Strategy**

| Tier | Theme | Plugin | Price |
|------|-------|--------|-------|
| **Free** | Basic + 3 AI features | Basic moderation | $0 |
| **Pro** | Full + All visual AI | Standard AI | $79/year |
| **Agency** | Pro + White-label | Advanced AI | $199/year |
| **Enterprise** | Agency + Support | Custom models | $499/year |

---

## ✅ **Current Status**

### **Completed:**
- [x] `.agent` structure (rules, knowledge, workflows)
- [x] ROADMAP.md (11-month plan)
- [x] ACTION_ITEMS.md (detailed tasks)
- [x] Hybrid strategy defined

### **Next Steps (This Week):**
- [ ] Theme core setup (4-6 hours)
- [ ] Build system (6-8 hours)
- [ ] AI engine abstraction (8-10 hours)

---

## 🎓 **Key Principles**

1. **Theme = Presentation** - Visual, editorial, design
2. **Plugin = Business Logic** - Data, analytics, processing
3. **Data Persists** - User data survives theme changes
4. **Graceful Fallbacks** - Theme works without plugin (reduced features)
5. **WordPress Compliant** - Follow theme review guidelines
6. **User First** - Don't lose data, don't break sites
7. **Abilities API First** - Register all AI features as WordPress Abilities 🆕

---

## 📊 **Success Metrics**

### **Phase 1 (Month 4)**
- ✅ Theme activates without errors
- ✅ 10+ beta testers
- ✅ Page load < 2 seconds
- ✅ Lighthouse score > 90

### **Phase 2 (Month 8)**
- ✅ Plugin + Theme integration working
- ✅ 50+ active installations
- ✅ Zero data loss during migration

### **Phase 3 (Month 11)**
- ✅ WordPress.org approval (both)
- ✅ 100+ active installations
- ✅ Premium tier launched

---

## 🔗 **Key Documents**

### Project Root
- **ROADMAP.md** - Strategic 11-month plan
- **ACTION_ITEMS.md** - Tactical task breakdown
- **theme_project_prompt.md** - Original comprehensive spec

### Agent Structure
- **.agent/rules/** - Development standards (tech-stack, security, architecture)
- **.agent/workflows/** - Process documentation (scaffold-new-feature)
- **.agent/knowledge/** - Reference documentation
  - `wordpress-abilities-api.md` - Abilities API integration 🆕
  - `buddypress-integration.md` - BuddyPress hooks & functions
  - `buddyboss-integration.md` - BuddyBoss-specific features 🆕
  - `woocommerce-integration.md` - E-commerce AI features 🆕
  - `learndash-integration.md` - LMS AI features 🆕
  - `ai-block-mapping.md` - AI to Gutenberg block mapping

---

## 🤝 **Integration Pattern**

```php
// Theme checks if plugin is active
if ( function_exists( 'levelynk_ai_moderate_content' ) ) {
    // Use plugin's AI moderation
    $result = levelynk_ai_moderate_content( $content );
} else {
    // Graceful fallback - basic filtering
    $result = basic_content_filter( $content );
}
```

---

## 🎯 **Focus Areas by Phase**

### **Phase 1: Build Fast**
- Embed everything in theme
- Prove AI features work
- Get user feedback
- Launch beta

### **Phase 2: Separate Concerns**
- Extract business logic
- Maintain backward compatibility
- Improve architecture
- Public release

### **Phase 3: Scale Up**
- Advanced features
- Premium offerings
- Multi-theme support
- Market expansion

---

**Ready to build! 🚀**

*Start with Phase 1, iterate based on feedback, extract to plugin when ready.*
