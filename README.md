# Ezee Racks — Professional Website v2
**PHP + HTML + CSS + JavaScript | Red & White Theme**

---

## 📁 Complete File Structure

```
ezee-racks-v2/
├── index.php                     ← Homepage
├── 404.php                       ← Custom error page
├── sitemap.xml                   ← SEO sitemap
├── .htaccess                     ← Apache config, clean URLs, security
│
├── pages/
│   ├── about.php                 ← About Us — story, values, stats
│   ├── products.php              ← Products with JS filter + spec table
│   ├── industries.php            ← Industries — detailed per-sector cards
│   ├── gallery.php               ← Project gallery showcase
│   ├── testimonials.php          ← Full testimonials with industry filter
│   ├── quote.php                 ← Dedicated multi-step quote request form
│   ├── faq.php                   ← FAQ with accordion
│   └── contact.php               ← Contact form (AJAX) + map
│
├── includes/
│   ├── config.php                ← ⭐ ALL site data — edit this first!
│   ├── header.php                ← Topbar + sticky navbar with logo
│   ├── footer.php                ← 4-col footer + floating buttons
│   └── contact_handler.php       ← PHP AJAX form processor (JSON)
│
├── assets/
│   ├── css/style.css             ← Complete CSS (1000+ lines, responsive)
│   ├── js/main.js                ← Navbar, scroll-reveal, counters, filter
│   └── images/
│       └── logo.png              ← Ezee Racks logo
│
└── logs/
    └── enquiries.log             ← Auto-created on first form submission
```

---

## 🚀 Quick Start Installation

### XAMPP / WAMP (Local Development)
```
1. Unzip ezee-racks-v2/ into htdocs/ (XAMPP) or www/ (WAMP)
2. Start Apache in control panel
3. Open: http://localhost/ezee-racks-v2/
```

### Live Hosting (cPanel / Shared Hosting)
```
1. Upload contents of ezee-racks-v2/ to public_html/ via FTP
2. Set permissions: 644 for files, 755 for folders
3. Visit your domain
```

### VPS / Ubuntu Server
```bash
sudo cp -r ezee-racks-v2/ /var/www/html/
sudo chown -R www-data:www-data /var/www/html/ezee-racks-v2/
sudo chmod -R 755 /var/www/html/ezee-racks-v2/
sudo a2enmod rewrite && sudo systemctl restart apache2
```

---

## ⚙️ Configuration (includes/config.php)

Edit this file to customise your site:

| Constant | Purpose |
|---|---|
| `SITE_NAME` | Business name |
| `SITE_TAGLINE` | Tagline below name |
| `SITE_EMAIL` | Email for enquiry notifications |
| `SITE_PHONE` | Primary phone number |
| `SITE_PHONE2` | Secondary/support phone |
| `SITE_ADDRESS` | Full business address |
| `SITE_WHATSAPP` | WhatsApp number (digits only, no +) |
| `$products[]` | Add/edit/remove products |
| `$industries[]` | Add/edit/remove industries |
| `$testimonials[]` | Homepage testimonials |
| `$nav_links[]` | Navigation menu items |

---

## 📄 Pages Summary

| Page | URL | Key Features |
|---|---|---|
| Home | `/` | Hero, ticker, stats, products, industries, why-us, testimonials, CTA |
| About | `/pages/about.php` | Story, values grid, animated counters |
| Products | `/pages/products.php` | JS category filter, product cards, specs table |
| Industries | `/pages/industries.php` | Detailed per-industry sections (alternating layout) |
| Gallery | `/pages/gallery.php` | Project showcase grid with hover overlays |
| Testimonials | `/pages/testimonials.php` | All reviews with industry filter |
| Quote | `/pages/quote.php` | Multi-section quote request form |
| FAQ | `/pages/faq.php` | Accordion FAQ — 10 Q&As |
| Contact | `/pages/contact.php` | AJAX contact form, info panel, map |

---

## 🎨 Customisation

### Colours
All colours are CSS variables at the top of `assets/css/style.css`:
```css
:root {
  --red:       #c0392b;   /* Primary brand red */
  --red-dark:  #922b21;   /* Darker red (hover/accents) */
  --red-light: #e74c3c;   /* Lighter red (highlights) */
  --red-pale:  #fdecea;   /* Pale red backgrounds */
  --white:     #ffffff;
  --charcoal:  #1a1a1a;   /* Dark text */
}
```
Change `--red` and `--red-dark` to any colour to re-theme the entire site instantly.

### Logo
Replace `assets/images/logo.png` — recommended size: 200×80px minimum.

### Fonts
Currently using **Oswald** (headings) + **DM Sans** (body) from Google Fonts.
Edit the `<link>` in `includes/header.php` to change fonts.

### WhatsApp Number
Update `SITE_WHATSAPP` in `config.php`. The number should be digits only, no `+` or spaces (e.g. `919876543210`).

### Google Maps Embed
In `pages/contact.php`, replace the Google Maps URL with your actual location embed URL from `maps.google.com`.

---

## 📧 Email / Form Setup

The contact form sends to `SITE_EMAIL` via PHP `mail()`.

**On shared hosting:** Works out of the box if hosting is configured correctly.

**For reliable email (recommended):** Use PHPMailer + SMTP:
```bash
composer require phpmailer/phpmailer
```
```php
// In includes/contact_handler.php
use PHPMailer\PHPMailer\PHPMailer;
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'your@gmail.com';
$mail->Password   = 'app-specific-password';
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;
```

**Backup:** All enquiries are always logged to `logs/enquiries.log` regardless of email status.

---

## ✅ Feature Checklist

- [x] Fully responsive — mobile, tablet, desktop
- [x] Red & white brand theme throughout
- [x] Your Ezee Racks logo integrated
- [x] Sticky navbar with scroll effect
- [x] Mobile hamburger menu (full-screen)
- [x] Animated counter numbers (on scroll)
- [x] Scroll-reveal animations
- [x] Product category JS filter
- [x] AJAX contact form with validation
- [x] Multi-section quote request form
- [x] Testimonials page with industry filter
- [x] FAQ page with accordion
- [x] Enquiry logging to file
- [x] WhatsApp floating button
- [x] Back-to-top button
- [x] Running ticker/marquee strip
- [x] Custom 404 error page
- [x] Apache .htaccess (security, clean URLs, caching)
- [x] SEO meta tags + sitemap.xml
- [x] Print stylesheet
- [x] Accessibility focus styles
- [x] Product ribbons (featured badge)

---

## 🛠️ Requirements

- PHP 7.4 or higher
- Apache with `mod_rewrite` enabled
- Modern web browser

---

*© Ezee Racks — Manufacturer & Distributor of Storage Racks, India.*
