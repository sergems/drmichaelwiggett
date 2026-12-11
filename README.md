# Dr Michael Wiggett Chiropractic

A mobile-first PHP site for Dr Michael Wiggett Chiropractic in Durban North.

## cPanel shared-hosting deployment

1. In cPanel, select **PHP 8.1 or newer** for the domain. PHP 8.2 or 8.3 is recommended. Confirm that the `openssl` extension is enabled; it is required for the private info-pack token links.
2. Upload and extract the complete project archive outside the public web root, for example `/home/CPANEL_USER/drwiggett/`.
3. Set the domain or addon domain document root to `/home/CPANEL_USER/drwiggett/public/`. This keeps `inc/` and `private/` outside direct web access.
4. If the host requires `public_html` as the document root, upload the **contents of `public/`** into `public_html/`, and place `inc/` and `private/` beside it at `/home/CPANEL_USER/inc/` and `/home/CPANEL_USER/private/`. The relative paths in the PHP front controller will then continue to work.
5. Ensure `private/dr-michael-wiggett-info-pack.pdf` exists. The private info-pack PDF is intentionally outside the public document root and is delivered only after token and email verification.
6. Create the practice mailbox used by the site, or ask the host to enable PHP `mail()` for the domain. The info-pack flow sends from `reception@compasshc.co.za`; if the host restricts the From address, update `EMAIL` in `inc/site.php` to a mailbox on the hosted domain.
7. Submit the free info-pack form once in production and confirm both the practice notification and visitor email arrive. Also test the private download link and its email confirmation step.

The included `public/.htaccess` enables the pretty URLs used by the site on Apache/cPanel. It leaves real assets, images and PDFs untouched and routes application paths to `public/index.php`. The `inc/.htaccess` and `private/.htaccess` files provide an additional protection layer against accidental directory exposure.

## Local development

```bash
php -S 0.0.0.0:3000 -t public public/router.php
```

The PHP front controller is `public/index.php`; shared content and UI helpers are in `inc/site.php`; the private info-pack flow is in `inc/info-pack.php`; and CSS/JavaScript/assets are under `public/assets/`.

## Core routes

- `/`
- `/philosophy/`
- `/treatment/chiropractic/`
- `/treatment/shockwave/`
- `/gallery/`
- `/contact/`
- `/free-info-pack/`
- `/legal/`

Booking continues to the existing Cliniko booking flow. Phone, WhatsApp, email, social, address and opening-hours details are carried over from the practice’s public information.
