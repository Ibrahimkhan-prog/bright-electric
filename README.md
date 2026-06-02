# Bright-Electric Home Services — Website

## What Changed from Electrika Clone
- **Brand**: All "Electrika" replaced with "Bright-Electric"
- **Logo**: New original SVG logo (hexagon + lightning bolt + wordmark) in `assets/images/logo.svg`
- **Nav**: Reduced to 3 tabs — Home Services (with dropdown), About, Contact
- **Removed tabs**: Electrical, HVAC, Generator, Home Protection Plan, Grants & Tax Credits
- **Removed**: Top blue phone bar, Emergency Service 24/7 header text
- **New page**: `pages/services.php` — full Electrical + HVAC service detail page
- **Rich About page**: Team values, stats, service area tags
- **DB**: Renamed to `bright_electric`

---

## Setup Steps (XAMPP)

### 1. Copy files to XAMPP htdocs
```
C:\xampp\htdocs\bright-electric\
```

### 2. Set up database
- Start XAMPP → start **Apache** and **MySQL**
- Open http://localhost/phpmyadmin
- Click **Import** → choose `setup.sql` → click **Go**
- Database `bright_electric` and `contact_submissions` table will be created

### 3. Open the site
Go to: **http://localhost/bright-electric/**

---

## File Structure
```
bright-electric/
├── index.php               ← Homepage (generator + membership plans)
├── submit.php              ← Form submission handler (AJAX POST)
├── setup.sql               ← Run this once in phpMyAdmin
├── .htaccess               ← Pretty URL rewrites
├── assets/
│   ├── css/style.css       ← All styles (unchanged design)
│   ├── js/main.js          ← All JS behaviours
│   └── images/
│       ├── logo.svg        ← Bright-Electric logo (dark version)
│       └── logo-white.svg  ← Bright-Electric logo (white, for footer/CTA)
├── includes/
│   ├── header.php          ← Site header (logo + 3-tab nav)
│   ├── footer.php          ← CTA band + footer + cookie bar
│   └── db.php              ← PDO database connection
└── pages/
    ├── services.php        ← Home Services (Electrical + HVAC full detail)
    ├── about.php           ← About page (rich content)
    ├── contact.php         ← Book Appointment / Contact form
    ├── faq.php             ← FAQ
    ├── blog.php            ← Blog
    ├── careers.php         ← Careers
    └── privacy.php         ← Privacy Policy
```

---

## Troubleshooting
| Problem | Fix |
|---|---|
| White page | Check Apache is running in XAMPP |
| DB error on submit | Run `setup.sql` in phpMyAdmin first |
| Logo not showing | Confirm `assets/images/logo.svg` exists |
| Old Electrika nav showing | Hard refresh (Ctrl+Shift+R) to clear cache |
