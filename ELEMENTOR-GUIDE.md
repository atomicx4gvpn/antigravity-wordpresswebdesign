# Elementor Build Guide — Organicly ارگانیکلی

Step-by-step instructions to recreate this site in Elementor Pro on WordPress.

---

## Phase 0 — Prerequisites

### Install & Activate
- WordPress with **Astra** theme (free or Pro)
- **Elementor Pro** (required for Header/Footer builder, Containers, custom fonts)
- **WPForms** (for the contact form)

### Astra Theme Settings
1. Go to **Appearance → Customize → Global → Container**
   - Layout: **Boxed** or **Full Width** (Full Width recommended for edge-to-edge hero)
   - Set Container Width: **1200px**
2. Go to **Appearance → Customize → Global → Sidebar**
   - Default Layout: **No Sidebar** (for all pages)
3. Go to **Appearance → Customize → Blog → Single**
   - Disable if not needed
4. Save & Publish

### Elementor Settings
1. Go to **Elementor → Settings → General**
   - Disable **Default Colors** and **Default Fonts** (so Global settings take over)
2. Go to **Elementor → Settings → Integrations** (optional)
   - Add Google Maps API key if needed for contact page map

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
| Primary (Green) | `#0C8C7C` | Buttons, links, accents, icons |
| Secondary (Green Dark) | `#0A7270` | Dark accents, gradients |
| Dark (Black) | `#1D1D1B` | Text on light backgrounds |
| Background Dark | `#0B0F0D` | Main page background |
| Background Card | `#111916` | Card backgrounds |
| White | `#FFFFFF` | Text on dark, white backgrounds |
| Gold | `#E0A526` | Star ratings, small accents |
| Gray Text | `#9CA3AF` | Subtitles, muted text |
| Gray Light | `#D1D5DB` | Light text on dark |
| Border | `#1A2420` | Card borders, dividers |

> **Use these Global Colors everywhere** — never type hex codes into widget style fields.

---

## Phase 2 — Header Template (Elementor Pro)

1. Go to **Templates → Theme Builder → Header → Add New**
2. Set **Display Conditions**: Entire Site → Include
3. Set **Status**: Published

### Structure
Container (Full Width, Direction: Row RTL, Align: Space Between)

**Column 1 (Right — logo):**
- **Image Widget** — Upload `logo-new11.png`
  - Width: 140px
  - Height: auto

**Column 2 (Center — nav):**
- **Nav Menu Widget** (Elementor Pro)
  - Menu: (create menu first — see Phase 7)
  - Layout: Horizontal
  - Pointer: Underline
  - Color: `#B0B0B0` (inactive), `#FFFFFF` (active/hover)
  - Underline Color: `#0C8C7C`
  - Font: Global → Secondary
  - Font Size: 15px
  - Active Color: `#FFFFFF`

**Column 3 (Left — CTA):**
- **Button Widget**
  - Text: مشاوره رایگان
  - Link: #contact (or /contact.html)
  - Background: `#0C8C7C`
  - Text Color: `#FFFFFF`
  - Border Radius: 50px
  - Padding: 10px 24px
  - Font: Global → Secondary
  - Font Size: 14px

### Sticky Header
- Select the outer Container → Advanced → Motion Effects → Scrolling Effects → **Sticky: Top**
- Or use Elementor Pro's **Sticky** setting on the container

### Mobile Header
- Switch to Mobile view in Elementor
- Hide the Nav Menu and CTA button on mobile
- Add an **Icon Widget** (hamburger: `fa-bars`) on the left
- Use Elementor Pro's **Toggle Widget** or **Off-Canvas Widget** for the mobile menu

---

## Phase 3 — Footer Template (Elementor Pro)

1. Go to **Templates → Theme Builder → Footer → Add New**
2. Set **Display Conditions**: Entire Site → Include
3. Set **Status**: Published

### Structure

**Top Row — 3 Columns (Container Direction: Row, Wrap: Wrap):**

| Column (Right) | Column (Center) | Column (Left) |
|---|---|---|
| **Heading**: ارگانیکلی (Color: `#0C8C7C`, Size: 24px) | **Heading**: لینک‌های سریع (Size: 18px) | **Heading**: تماس با ما (Size: 18px) |
| **Text Editor**: Description paragraph (Color: `#9CA3AF`, Size: 14px) | **Icon List Widget**: 4 items (خانه, خدمات ما, درباره ما, تماس با ما) — Icon: none, Text Color: `#9CA3AF`, Hover Color: `#0C8C7C` | **Icon List Widget**: 3 items: |
| | | Item 1: Icon `fa-phone-alt` + ۰۹۳۷۳۳۲۵۷۴۹ |
| | | Item 2: Icon `fa-envelope` + info@organicly.ir |
| | | Item 3: Icon `fa-map-marker-alt` + تهران |
| | | Icons Color: `#0C8C7C`, Text: `#9CA3AF` |

**Divider Widget** between top and bottom (Color: `#1A2420`, Width: 100%)

**Bottom Row — 2 Columns (Direction: Row, Space Between):**

| Right Column | Left Column |
|---|---|
| **Text Editor**: © ۱۴۰۵ ارگانیکلی. تمامی حقوق محفوظ است. (Color: `#9CA3AF`, Size: 13px) | **Social Icons Widget**: Telegram, Instagram, WhatsApp — Color: `#9CA3AF`, Hover Color: `#0C8C7C`, Background: transparent, Border: 1px solid `#1A2420`, Border Radius: 50% |

### Footer Styling
- Container Background: `#060907`
- Padding: 70px top, 0 bottom (on container)
- Bottom row padding: 24px top and bottom

---

## Phase 4 — Homepage (index.html)

**Page Settings:**
- Template: Elementor Full Width
- Title: خانه
- Status: Draft (until final check)

### Section 1 — Hero
**Container:** Direction: Column, Align: Stretch, Justify: Center
- Background: Gradient — From `#0B0F0D` to `#0F1A16`, Angle 135deg
- Min Height: 100vh (Advanced → Custom CSS or Height setting)
- Padding: 0 all sides

**Inner Container** (max-width: 750px, Align: Start):

1. **Divider Widget**: Width 60px, Height 4px, Color `#0C8C7C`, Weight: Solid, Gap: 20px

2. **Heading Widget**:
   - Title: `کسب‌وکارت رو <span class="text-green">ارگانیک</span> رشد بده`
   - Use HTML mode: `<h1>کسب‌وکارت رو <span style="color: #0C8C7C;">ارگانیک</span> رشد بده</h1>`
   - Size: XXL (48px+)
   - Weight: 800
   - Color: `#FFFFFF`
   - Typography Font: Global → Accent

3. **Text Editor Widget**:
   - Text: "ما به کسب‌وکارها کمک می‌کنیم تا از طریق استراتژی‌های هوشمندانه دیجیتال مارکتینگ، به رشد پایدار و واقعی برسند — بدون وابستگی به تبلیغات پرهزینه."
   - Color: `#9CA3AF`
   - Size: 18px
   - Max Width: 550px

4. **Button Group** (use two Button widgets in a Container with Direction: Row, Gap: 16px):
   - **Button 1** (Primary): شروع کنید — Bg: `#0C8C7C`, Color: `#FFFFFF`, Radius: 50px, Padding: 18px 40px, Font: Secondary, 16px
   - **Button 2** (Outline): خدمات ما — Bg: transparent, Border: 2px `rgba(255,255,255,0.25)`, Color: `#FFFFFF`, Radius: 50px, Padding: 18px 40px, Hover Border: `#0C8C7C`, Hover Color: `#0C8C7C`

**Decorative Background Text** (HTML Widget):
```html
<div style="position:absolute; font-size:clamp(8rem,20vw,20rem); font-weight:700; color:rgba(12,140,124,0.04); top:50%; left:50%; transform:translate(-50%,-50%); white-space:nowrap; pointer-events:none; user-select:none;">ارگانیک</div>
```
> This is the decorative background text. Wrapped in HTML widget because Elementor has no widget for oversized decorative background text.

**Decorative Gradient Shapes** (HTML Widget):
```html
<div style="position:absolute; width:500px; height:500px; border-radius:50%; background:#0C8C7C; filter:blur(80px); opacity:0.12; top:-100px; left:-150px; pointer-events:none;"></div>
<div style="position:absolute; width:350px; height:350px; border-radius:50%; background:#0A7270; filter:blur(80px); opacity:0.12; bottom:-50px; right:-100px; pointer-events:none;"></div>
```
> Gradient blur shapes — no native Elementor widget for decorative blur circles. HTML widget needed.

---

### Section 2 — Services Preview
**Container:** Direction: Column, Align: Center, Text Align: Center
- Background: `#0B0F0D`
- Padding: 100px top/bottom

1. **Heading Widget**: خدمات ما — Size: 36px, Weight: 700, Color: White
2. **Text Editor**: Subtitle — Color: `#9CA3AF`, Size: 16px, Max Width: 600px, Align: Center

**Inner Container** (Direction: Row, Wrap: Wrap, Gap: 0, Justify: Center):

**Row 1 — 3 Columns (each 33.3% width with 12px padding on each side):**

Each column contains a **Container** (Background: `#111916`, Border: 1px solid `#1A2420`, Border Radius: 16px, Padding: 36px 28px):

Column 1 — سئو و بهینه‌سازی:
- **Icon Widget**: `fa-search` — Size: 28px, Color: `#0C8C7C`, Background: `rgba(12,140,124,0.15)`, Border Radius: 14px, Padding: 14px
- **Heading**: سئو و بهینه‌سازی — Size: 20px, Weight: 700
- **Text Editor**: Description — Color: `#9CA3AF`, Size: 15px

Column 2 — تبلیغات گوگل:
- **Icon Widget**: `fa-layer-group` — same styling
- **Heading**: تبلیغات گوگل
- **Text Editor**: Description

Column 3 — طراحی وب‌سایت وردپرسی:
- **Icon Widget**: `fa-desktop` — same styling
- **Heading**: طراحی وب‌سایت وردپرسی
- **Text Editor**: Description

**Row 2 — 2 Columns centered (each 33.3% width, left-aligned to center):**

Column 4 — تبلیغات کلیکی:
- **Icon Widget**: `fa-mouse-pointer` — same styling
- **Heading**: تبلیغات کلیکی
- **Text Editor**: Description

Column 5 — اتوماسیون و هوش مصنوعی:
- **Icon Widget**: `fa-robot` — same styling
- **Heading**: اتوماسیون و هوش مصنوعی
- **Text Editor**: Description

**Hover Effects (Custom CSS on each card container):**
Target by container ID:
```css
selector {
  transition: transform 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
}
selector:hover {
  border-color: #0C8C7C;
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(12,140,124,0.08);
}
```

---

### Section 3 — Testimonials
**Container:** Direction: Column, Align: Center, Text Align: Center
- Background: `#0D1210`
- Padding: 100px top/bottom

1. **Heading**: نظرات مشتریان
2. **Text Editor**: Subtitle

**Inner Container** (Direction: Row, Wrap: Wrap, Gap: 0):

3 equal-width columns, each containing a **Container**:
- Background: `#111916`
- Border: 1px solid `#1A2420`
- Border Right: 4px solid `#0C8C7C`
- Border Radius: 12px
- Padding: 32px 28px

Each card contains:
1. **Star Rating** (HTML Widget — 5 filled SVG stars in gold `#E0A526`):
```html
<div style="display:flex; gap:4px; margin-bottom:16px;">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="#E0A526"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
  <!-- repeat 5 times -->
</div>
```
> Elementor's Star Rating widget exists but may not match the exact styling. Using HTML for precise star SVG control.

2. **Text Editor**: Quote text — Color: `#D1D5DB`, Size: 15px, Style: Italic or Normal
3. **Container** (Direction: Row, Align: Center, Gap: 14px):
   - **Image Widget** or **Icon Widget**: Circle avatar (48x48, `#0C8C7C` background with initial letter, Border Radius: 50%)
   - **Text Editor**: Name (Weight: 600) + Role (Color: `#9CA3AF`, Size: 13px)

**Card 1**: محمد اسدزاده — مدیر دارالترجمه
**Card 2**: سارا راحیل‌پور — مدیرعامل فروشگاه پوشاک
**Card 3**: علی‌رضا کمالی — مدیر برند مدیکال توریسم

**Hover:**
```css
selector { transition: transform 0.3s ease; }
selector:hover { transform: translateY(-3px); }
```

---

### Section 4 — CTA
**Container:** Background Gradient — From `#0A7270` to `#0C8C7C`, Angle 135deg
- Padding: 80px top/bottom
- Text Align: Center

1. **Heading**: آماده‌اید کسب‌وکارتان را متحول کنید؟ — Color: White, Size: 36px
2. **Text Editor**: Subtitle — Color: White, Opacity: 0.9, Max Width: 500px, Center
3. **Button**: تماس با ما — Bg: `#FFFFFF`, Color: `#1D1D1B`, Radius: 50px, Padding: 18px 40px, Font: Secondary

---

## Phase 5 — Services Page (services.html)

**Page Settings:**
- Template: Elementor Full Width
- Title: خدمات ما
- Status: Draft

### Page Hero
Same structure as homepage hero but with:
- Heading: خدمات ما
- Subtitle: مجموعه‌ای کامل از راهکارهای دیجیتال مارکتینگ برای رشد و موفقیت کسب‌وکار شما
- Height: ~60vh (not full screen)

### Service Blocks (repeat for each of the 5 services)
Each service is a full-width Container with:
- Background: Alternating `#0B0F0D` / `#0D1210`
- Padding: 60px top/bottom

**Inner Container** (Direction: Row on desktop, Column on mobile, Align: Center, Gap: 0):

**Text Column** (55% width, padding: 0 30px):
1. **Icon Widget**: Service icon — `#0C8C7C`, Background: `rgba(12,140,124,0.15)`, Border Radius: 14px, Padding: 14px, Margin Bottom: 20px
2. **Heading**: Service title — Size: 24px, Weight: 700
3. **Text Editor**: Description paragraphs — Color: `#9CA3AF`, Line Height: 2
4. **Icon List Widget**: Feature bullets — Icon: `fa-check` (Color: `#0C8C7C`), Text: `#D1D5DB`, Gap: 10px

**Image Column** (45% width, padding: 0 30px):
- **Image Widget**: Placeholder image
  - Border Radius: 16px
  - Border: 1px solid `#1A2420`
  - Min Height: 300px

**Alternating layout:** For even services (2nd, 4th), reverse the column order using Elementor's Column Order setting or reverse the Container direction.

**Service details:**

| # | Title | Icon (FA5) | Description |
|---|---|---|---|
| 1 | سئو و بهینه‌سازی | `fa-search` | SEO and optimization for Google first page |
| 2 | تبلیغات گوگل | `fa-layer-group` | Google Ads campaign management |
| 3 | طراحی وب‌سایت وردپرسی | `fa-desktop` | WordPress website design |
| 4 | تبلیغات کلیکی | `fa-mouse-pointer` | PPC campaign management |
| 5 | اتوماسیون و هوش مصنوعی | `fa-robot` | AI and automation tools |

---

## Phase 6 — About Page (about.html)

**Page Settings:**
- Template: Elementor Full Width
- Title: درباره ما
- Status: Draft

### Page Hero
Same as services page hero, title: درباره ما

### Brand Story Section
**Container:** Direction: Row, Align: Center, Gap: 0
- Background: `#0B0F0D`
- Padding: 100px

**Text Column** (55%):
1. Divider Widget: Width 60px, Height 4px, Color `#0C8C7C`
2. **Heading**: داستان ما — Size: 30px
3. **Text Editor**: 3 paragraphs about the brand story — Color: `#9CA3AF`, Line Height: 2

**Image Column** (45%):
- **Image Widget**: Placeholder — Border Radius: 16px, Border: 1px solid `#1A2420`, Min Height: 350px

### Stats Section
**Container:** Background: `#0D1210`, Padding: 100px, Direction: Row, Wrap: Wrap, Justify: Center

3 equal containers, each with:
- Background: `#111916`
- Border: 1px solid `#1A2420`
- Border Radius: 16px
- Padding: 36px 24px
- Text Align: Center

Each contains:
1. **Heading**: "۱۰۰+" / "۵۰+" / "۵+" — Size: 44px, Weight: 800, Color: `#0C8C7C`
2. **Text Editor**: Label — Color: `#9CA3AF`

### Values Section
**Container:** Direction: Column, Align: Center, Text Align: Center
- Padding: 100px

1. **Heading**: ارزش‌های ما
2. **Text Editor**: Subtitle

**Inner Container** (Direction: Row, Wrap: Wrap, Gap: 0):

4 equal columns, each a Container:
- Background: `#111916`
- Border: 1px solid `#1A2420`
- Border Radius: 12px
- Padding: 36px 24px
- Text Align: Center

Each contains:
1. **Icon Widget** in circle container:
   - Icon: `fa-shield-alt` / `fa-chart-line` / `fa-lightbulb` / `fa-users`
   - Color: `#0C8C7C`
   - Container: 64x64, Background: `rgba(12,140,124,0.15)`, Border Radius: 50%, Align: Center
2. **Heading**: Value title
3. **Text Editor**: Description — Color: `#9CA3AF`, Size: 14px

Values:
1. شفافیت — `fa-shield-alt`
2. نتیجه‌محور — `fa-chart-line`
3. خلاقیت — `fa-lightbulb`
4. تعهد — `fa-users`

### Team Section
**Container:** Background: `#0D1210`, Padding: 100px

3 equal columns, each containing:
1. **Image Widget**: Circle avatar placeholder — 120x120, Border Radius: 50%, Border: 3px solid `#1A2420`
2. **Heading**: Name — Size: 18px
3. **Text Editor**: Role — Color: `#0C8C7C`, Size: 14px

---

## Phase 7 — Contact Page (contact.html)

**Page Settings:**
- Template: Elementor Full Width
- Title: تماس با ما
- Status: Draft

### Page Hero
Same structure, title: تماس با ما

### Contact Section
**Container:** Direction: Row, Wrap: Wrap, Gap: 0
- Padding: 100px

**Form Column** (60%):
1. **Heading**: پیام بگذارید — Size: 24px
2. **WPForms Widget** (see below)

**Info Column** (40%):
**Container** (Background: `#111916`, Border: 1px solid `#1A2420`, Border Radius: 12px, Padding: 32px):

4 items, each a Container (Direction: Row, Align: Start, Gap: 16px):

1. **Icon Widget**: `fa-phone-alt` — Container: 48x48, Bg: `rgba(12,140,124,0.15)`, Radius: 12px
   - **Text Editor**: Label "تلفن" (Color: `#9CA3AF`, Size: 13px) + Value "۰۹۳۷۳۳۲۵۷۴۹" (Weight: 600)

2. **Icon Widget**: `fa-envelope`
   - Label: ایمیل + Value: info@organicly.ir

3. **Icon Widget**: `fa-map-marker-alt`
   - Label: آدرس + Value: تهران

4. **Icon Widget**: `fa-clock`
   - Label: ساعات کاری + Value: شنبه تا پنج‌شنبه — ۹ صبح تا ۶ عصر

### WPForms Setup
1. Go to **WPForms → Add New**
2. Title: "فرم تماس ارگانیکلی"
3. Add fields:
   - Name (Single Line Text, Required)
   - Email (Email, Required)
   - Phone (Phone)
   - Service (Dropdown: سئو و بهینه‌سازی, تبلیغات گوگل, طراحی وب‌سایت وردپرسی, تبلیغات کلیکی, اتوماسیون و هوش مصنوعی)
   - Message (Paragraph/Textarea, Required)
4. Go to **WPForms → Settings → Styling** (or add Custom CSS):

```css
/* WPForms Brand Styling */
.wpforms-field label {
  font-family: 'Vazirmatn', sans-serif !important;
  font-weight: 600 !important;
  color: #D1D5DB !important;
  font-size: 15px !important;
  margin-bottom: 8px !important;
}

.wpforms-field input,
.wpforms-field select,
.wpforms-field textarea {
  font-family: 'Vazirmatn', sans-serif !important;
  background: #111916 !important;
  border: 1px solid #1A2420 !important;
  border-radius: 10px !important;
  color: #FFFFFF !important;
  padding: 14px 18px !important;
  font-size: 16px !important;
  transition: border-color 0.3s ease !important;
  width: 100% !important;
}

.wpforms-field input:focus,
.wpforms-field select:focus,
.wpforms-field textarea:focus {
  border-color: #0C8C7C !important;
  outline: none !important;
  box-shadow: none !important;
}

.wpforms-field textarea {
  min-height: 130px !important;
  resize: vertical !important;
}

.wpforms-submit-container .wpforms-submit {
  font-family: 'Vazirmatn', sans-serif !important;
  background: #0C8C7C !important;
  color: #FFFFFF !important;
  border: none !important;
  border-radius: 50px !important;
  padding: 18px 40px !important;
  font-size: 17px !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  width: 100% !important;
  transition: background 0.3s ease, transform 0.2s ease !important;
}

.wpforms-submit-container .wpforms-submit:hover {
  background: #10B981 !important;
  transform: translateY(-2px) !important;
}
```

5. Embed the form on the contact page using the **WPForms Widget** in Elementor.

### Map Placeholder
- **Google Maps Widget** (or HTML widget with placeholder text)
- Height: 300px
- Border Radius: 12px
- Border: 1px solid `#1A2420`

---

## Phase 7b — Navigation Menu

1. Go to **Appearance → Menus**
2. Create a new menu called "منوی اصلی"
3. Add pages: خانه, خدمات ما, درباره ما, تماس با ما
4. Set as **Primary Menu**
5. Save

---

## Phase 7c — Set Homepage

1. Go to **Settings → Reading**
2. Set "Your homepage displays" to: **A static page**
3. Homepage: خانه
4. Save

---

## Phase 8 — Mobile Responsive Check

For every page, switch to Mobile view in Elementor and verify:
- Header shows hamburger icon, nav hidden
- Hero text wraps properly
- Service cards stack vertically (1 column)
- Testimonial cards stack vertically
- Contact form and info stack vertically
- Footer columns stack vertically
- All text is readable (minimum 14px)
- Buttons are full-width on mobile

---

## Phase 9 — Final Checklist

### HTML Widget Audit
Every section should use native Elementor widgets. The only HTML widgets used are:

1. **Hero decorative background text** — oversized semi-transparent Farsi text as a visual element; no Elementor widget exists for this
2. **Hero gradient blur shapes** — decorative gradient circles with CSS blur; no native Elementor widget
3. **Testimonial star ratings** — SVG star icons with precise sizing; Elementor's Star Rating widget exists but may not match exact design. Can be replaced with native widget if styling matches.

### Widget Verification
- [ ] All containers use Direction: Row or Column (no CSS grid)
- [ ] All containers have Gap: 0, spacing via padding
- [ ] All colors reference Global Colors
- [ ] All fonts reference Global Fonts
- [ ] No hardcoded hex values in widget styles
- [ ] Cards use Image widget Height + object-fit: cover for consistent cropping
- [ ] All icons use Font Awesome 5 names (no FA6-only names)
- [ ] Header: Published, displays on entire site
- [ ] Footer: Published, displays on entire site
- [ ] Contact form: Works, styled to match branding
- [ ] Navigation menu: Links to all 4 pages
- [ ] Homepage: Set as static homepage
- [ ] All pages: Elementor Full Width template
- [ ] All pages: Status changed from Draft to Published (after check)
- [ ] Astra Theme Builder: Display Rules column shows correct rules
- [ ] Mobile responsive: All pages checked

---

## Global CSS (Add to Customizer → Additional CSS)

```css
/* Smooth scroll */
html { scroll-behavior: smooth; }

/* Body base */
body {
  font-family: 'Vazirmatn', sans-serif;
  background: #0B0F0D;
  color: #E8E8E8;
  direction: rtl;
}
```
