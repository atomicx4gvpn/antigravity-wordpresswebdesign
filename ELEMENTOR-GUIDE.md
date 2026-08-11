# Elementor Build Guide — Organicly ارگانیکلی

Step-by-step instructions to recreate this site in Elementor Pro on WordPress, utilizing the unique modern **Organic Tech** design system.

---

## Phase 0 — Prerequisites

### Install & Activate
- WordPress with **Astra** theme (free or Pro)
- **Elementor Pro** (required for Header/Footer builder, Containers, custom fonts)
- **WPForms** (for the contact form)

### Astra Theme Settings
1. Go to **Appearance → Customize → Global → Container**
   - Layout: **Full Width / Stretched** (to allow edge-to-edge organic backgrounds)
   - Set Container Width: **1200px**
2. Go to **Appearance → Customize → Global → Sidebar**
   - Default Layout: **No Sidebar** (for all pages)
3. Go to **Appearance → Customize → Global → Colors**
   - Base Colors: 
     - Theme Color: `#2E5A3B`
     - Link Color: `#2E5A3B`
     - Link Hover Color: `#9CAF88`
     - Text Color: `#1E2923`
     - Background: `#F8FAF9`
4. Save & Publish

### Elementor Settings
1. Go to **Elementor → Settings → General**
   - Disable **Default Colors** and **Default Fonts** (so Global settings take over)
   - Enable **Flexbox Container** in Experiments/Features if not default.

---

## Phase 1 — Global Colors & Fonts

### Global Fonts
Go to **Elementor → Site Settings → Global Fonts** and add:

| Label | Font Family | Weight | Usage |
|---|---|---|---|
| Primary | Vazirmatn | 700 | Headings, buttons, nav |
| Secondary | Vazirmatn | 600 | Subheadings, card titles |
| Text | Vazirmatn | 400 | Body text, paragraphs |
| Accent | Vazirmatn | 800 | Hero title, special text |

### Global Colors
Go to **Elementor → Site Settings → Global Colors** and add:

| Label | Color | Usage |
|---|---|---|
| Primary Green | `#2E5A3B` | Buttons, links, primary accents, icons |
| Secondary Green | `#9CAF88` | Hover states, secondary buttons, organic vectors |
| Light Mint | `#E8F2EA` | Badges, card backgrounds, hover glow |
| Dark Text | `#1E2923` | Main headings and text |
| Gray Text | `#6B6B6B` | Subtitles, muted text |
| Main Background | `#F8FAF9` | Site-wide background |
| White Card | `#FFFFFF` | Service cards, forms |
| Border Light | `rgba(46, 90, 59, 0.1)` | Card borders, dividers |

> **Use these Global Colors everywhere** — never type hex codes into widget style fields.

---

## Phase 2 — Header Template (Elementor Pro)

1. Go to **Templates → Theme Builder → Header → Add New**
2. Set **Display Conditions**: Entire Site → Include
3. Set **Status**: Published

### Structure
Container (Full Width, Direction: Row RTL, Align: Space Between, Padding: 24px)
- **Background**: Transparent, but set Sticky Header background to `rgba(255, 255, 255, 0.95)` with `backdrop-filter: blur(20px)`.

**Column 1 (Right — logo):**
- **Image Widget** — Upload `logo-new11.png`
  - Width: 140px

**Column 2 (Center — nav):**
- **Nav Menu Widget** (Elementor Pro)
  - Menu: (create menu first)
  - Layout: Horizontal
  - Pointer: Underline
  - Color: `#6B6B6B` (inactive), `#2E5A3B` (active/hover)
  - Underline Color: `#2E5A3B`
  - Font: Global → Secondary
  - Font Size: 16px

**Column 3 (Left — CTA):**
- **Button Widget**
  - Text: مشاوره رایگان
  - Link: #contact (or /contact.html)
  - Background: `#2E5A3B`
  - Text Color: `#FFFFFF`
  - Border Radius: 50px (Pill shape)
  - Padding: 14px 32px
  - Icon: SVG Arrow (Upload custom SVG or use FontAwesome Arrow-Left)
  - Hover Animation: Float / TranslateY

---

## Phase 3 — Footer Template (Elementor Pro)

1. Go to **Templates → Theme Builder → Footer → Add New**
2. Set **Display Conditions**: Entire Site → Include
3. Set **Status**: Published

### Structure
**Top Row — 3 Columns (Container Direction: Row, Wrap: Wrap):**
- **Background**: `#1E2923` (Dark Charcoal)
- **Text Color**: `#FFFFFF`

**Right Column (40%)**:
- Image Widget: `logo-new22.png` (white version)
- Text Editor: Brand description.

**Center Column (30%)**:
- Heading: لینک‌های سریع
- Icon List: Links to Home, Services, About, Contact.

**Left Column (30%)**:
- Heading: تماس با ما
- Icon List: Phone, Email, Location with `#9CAF88` icons.

---

## Phase 4 — Homepage (index.html)

**Page Settings:**
- Template: Elementor Full Width
- Title: خانه

### Section 1 — Hero
**Container:**
- Background: Radial Gradient (`#F0F6F2` to `#F8FAF9`)
- Inner Container: Direction Row, space-between.

1. **Left (Content)**:
   - Badge (HTML/Icon Box): `#E8F2EA` bg, `#2E5A3B` text.
   - Heading: `<h1>کسب‌وکارت رو <span style="color: #2E5A3B;">ارگانیک</span> رشد بده</h1>`
   - Buttons: Primary (Solid `#2E5A3B`) & Secondary (White Outline `#2E5A3B`).

2. **Right (Visual)**:
   - **HTML Widget** for the SVG Organic Growth Graphic (copy from `index.html`).
   - Floating Stats Badge: Absolute position, z-index 10.

### Section 2 — ROI Calculator (Custom JS / HTML Widget)
**Container:** Background `#2E5A3B`. Text White.
- Use an HTML Widget to paste the Range Slider code and custom Javascript from the live preview to enable the interactive calculator.

### Section 3 — Services Grid
**Container:** Background `#F8FAF9`.
- **CSS Grid** (or Flex Wrap with 33% width).
- **Service Cards**: Background `#FFFFFF`, Border `1px solid rgba(46,90,59,0.1)`, Border Radius `20px`.
- **Hover State**: Transform translateY(-8px), Box Shadow `0 12px 40px rgba(46,90,59,0.12)`.

### Section 4 — Workflow Stepper
**Container**: 4 columns.
- Use absolute positioned Divider widget for the connecting line.
- Custom CSS to animate progress line on scroll.

### Section 5 — Testimonials
**Container**: 3 columns.
- Cards: Background `#F8FAF9`, Border Radius `20px`.
- Avatar: Circular container `#E8F2EA`.

---

## Phase 5 — WPForms Styling

Add this to **Appearance → Customize → Additional CSS** or Elementor Site Settings Custom CSS:

```css
/* WPForms Brand Styling */
.wpforms-field label {
  font-family: 'Vazirmatn', sans-serif !important;
  font-weight: 600 !important;
  color: #1E2923 !important;
}

.wpforms-field input,
.wpforms-field select,
.wpforms-field textarea {
  font-family: 'Vazirmatn', sans-serif !important;
  background: #FFFFFF !important;
  border: 1px solid rgba(46, 90, 59, 0.1) !important;
  border-radius: 12px !important;
  color: #1E2923 !important;
  padding: 16px 20px !important;
  transition: all 0.3s ease !important;
}

.wpforms-field input:focus,
.wpforms-field select:focus,
.wpforms-field textarea:focus {
  border-color: #2E5A3B !important;
  box-shadow: 0 0 0 4px #E8F2EA !important;
}

.wpforms-submit-container .wpforms-submit {
  background: #2E5A3B !important;
  color: #FFFFFF !important;
  border-radius: 50px !important;
  padding: 18px 40px !important;
  font-weight: 600 !important;
}
```

---

## Phase 6 — Elementor Global Custom CSS

```css
/* Smooth Scroll & Animations */
html { scroll-behavior: smooth; }

@keyframes float {
  0% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
  100% { transform: translateY(0px); }
}

@keyframes pulse-glow {
  0% { transform: scale(1); opacity: 0.6; }
  100% { transform: scale(1.1); opacity: 1; }
}

/* Apply to elements via Custom CSS panel */
.animate-float { animation: float 6s ease-in-out infinite; }
```
