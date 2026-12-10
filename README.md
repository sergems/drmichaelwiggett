# Dr Michael Wiggett Chiropractic

A mobile-first PHP site for Dr Michael Wiggett Chiropractic in Durban North.

## Run locally

```bash
php -S 0.0.0.0:3000 -t public
```

The project uses a small PHP router in `public/index.php`, shared content and UI helpers in `inc/site.php`, and plain CSS/JavaScript assets under `public/assets/`.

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
