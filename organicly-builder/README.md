# Organicly Builder Plugin

WordPress plugin that builds the entire Organicly website in Elementor Pro.

## Installation

1. Upload the `organicly-builder/` folder to `wp-content/plugins/`
2. Make sure **Elementor Pro** is installed and activated
3. Go to **WordPress Admin → Plugins** and activate "Organicly Site Builder"
4. Go to **Appearance → Organicly Builder** in the admin menu
5. Click **"Build Site"**
6. After it completes, **deactivate and delete** the plugin

## What it creates

- **Global Colors** — 10 brand colors added to Elementor Site Settings
- **Global Fonts** — 4 Vazirmatn font weights added to Elementor Site Settings
- **Header template** — logo image + nav menu + CTA button (published, site-wide)
- **Footer template** — 3-column layout with social icons (published, site-wide)
- **Homepage** — Hero + Services + Testimonials + CTA (draft)
- **Services page** — 5 detailed service blocks (draft)
- **About page** — Brand story + Stats + Values + Team (draft)
- **Contact page** — Form placeholder + Contact info (draft)
- **Navigation menu** — Linked to all 4 pages, set as primary menu
- **Static homepage** — Set in Settings → Reading

## After building

1. Open each page in Elementor to verify and fine-tune
2. Replace placeholder images with real photos
3. Create a WPForms form and replace the placeholder on the contact page
4. Set the header/footer to Published when ready
5. Publish all pages from Draft

## Requirements

- WordPress 6.0+
- Elementor Pro 3.0+
- PHP 7.4+
