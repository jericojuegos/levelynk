# Levelynk Theme

**AI-Powered Social Networking Theme for WordPress**  
*Built for BuddyPress & BuddyBoss*

## 🚀 Overview

Levelynk is a next-generation WordPress theme that seamlessly integrates AI assistance into the building and community management experience. It is designed to work perfectly with BuddyPress and BuddyBoss Platform.

## 🛠 Features

- **AI Layout Generator:** Build pages with natural language.
- **AI Content Assistant:** Rewrite copy, fix grammar, and adjust tone.
- **Smart Demo Content:** Generate context-aware demo data.
- **Accessibility Assistant:** Real-time WCAG validation.
- **Hybrid Architecture:** PHP for SEO + React for interactive features.

## 📦 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/levelynk.git wp-content/themes/levelynk
   ```

2. **Install PHP dependencies (including Abilities API):**
   ```bash
   cd levelynk
   composer install
   ```

3. **Install Node dependencies:**
   ```bash
   npm install
   ```

4. **Build assets:**
   ```bash
   npm run build
   ```

5. **Activate the theme** in WordPress Admin.

## 🔌 Requirements

- WordPress 6.0+
- PHP 8.0+
- BuddyPress 10.0+ (Required for social features)

## 🏗 Development

- `npm run dev` - Watch mode for SCSS/JS
- `npm run build` - Production build
- `composer install` - Install PHP libraries

## 🤖 AI Integration

Levelynk uses the **WordPress Abilities API** to register AI features.
To check registered abilities, run:

```bash
wp shell
wp> wp_get_abilities()
```

---

© 2026 Levelynk Team. All rights reserved.
