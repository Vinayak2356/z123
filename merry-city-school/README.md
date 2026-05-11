# Merry City School & Hostel — PHP / HTML / CSS / JS

A clone of merrycityschool.in built with vanilla PHP (no framework), HTML5, CSS3, and JavaScript.

## Run locally
You need PHP 7.4+ installed. From this folder:

```bash
php -S localhost:8000
```

Then open http://localhost:8000

## Structure
- `index.php` — Home page
- `admissions.php` — Admission enquiry with PHP form processing
- `contact.php` — Contact form (PHP)
- `login.php` — Demo login (user: `demo`, pass: `demo123`)
- `about.php`, `academics.php`, `foundation.php`, `leadership.php`, `facilities.php`, `gallery.php`, `live-classes.php`, `careers.php`, `affiliation.php`
- `includes/header.php`, `includes/footer.php` — shared layout
- `css/style.css` — design system (light + dark mode)
- `js/main.js` — mobile menu, dark mode, font-size controls, scroll reveal

## Features
- Responsive layout (mobile menu)
- Dark mode toggle (saved in localStorage)
- A+/A/A− text size controls
- PHP form validation + log file output (`admissions.log`, `contact.log`)
- Session-based login demo
- QR code generation via api.qrserver.com
- SEO-friendly per-page titles and descriptions
