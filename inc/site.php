<?php

declare(strict_types=1);

const SITE_NAME = 'Dr Michael Wiggett Chiropractic';
const SITE_SHORT = 'Dr Michael Wiggett';
const SITE_LOCATION = 'Durban North';
const PHONE_DISPLAY = '031 563 1314';
const PHONE_LINK = '+27315631314';
const WHATSAPP_LINK = '27716211924';
const EMAIL = 'reception@compasshc.co.za';
const ADDRESS = '75 Adelaide Tambo Drive, Durban North, 4051';
const BOOKING_URL = 'https://compasshealthcentre.au1.cliniko.com/bookings?practitioner_id=98905';
const FACEBOOK_URL = 'https://www.facebook.com/CompassHealthCentre/';
const INSTAGRAM_URL = 'https://www.instagram.com/compasshealthcentre/';
const HERO_IMAGE = '/manus-storage/public/async-images/GcDn5mn0RY63VKxkjYuksK/image-1.webp';
const TREATMENT_IMAGE = '/manus-storage/public/async-images/9yHaYhJNSE9fAMCsO8805S/image-1.webp';
const WELLBEING_IMAGE = '/manus-storage/public/async-images/VgWZ6rLiTKZqW9kJZjw9W1/image-1.webp';

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rtrim($path, '/');
    return $path === '' ? '/' : $path;
}

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = '/'): string
{
    return $path === '/' ? '/' : rtrim($path, '/') . '/';
}

function nav_items(): array
{
    return [
        ['label' => 'Home', 'href' => '/', 'match' => ['/']],
        ['label' => 'Our philosophy', 'href' => '/philosophy/', 'match' => ['/philosophy']],
        ['label' => 'Treatments', 'href' => '/treatment/chiropractic/', 'match' => ['/treatment/chiropractic', '/treatment/shockwave']],
        ['label' => 'Gallery', 'href' => '/gallery/', 'match' => ['/gallery']],
        ['label' => 'Contact', 'href' => '/contact/', 'match' => ['/contact']],
    ];
}

function is_active(array $matches): bool
{
    return in_array(current_path(), $matches, true);
}

function icon(string $name, string $class = ''): string
{
    $attrs = 'class="icon ' . esc($class) . '" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
    $paths = [
        'arrow' => '<path d="M5 12h13M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'phone' => '<path d="M6.5 3.5 9 3l1.6 4-2 1.7a15 15 0 0 0 6.7 6.7l1.7-2 4 1.6-.5 2.5a2 2 0 0 1-2 1.5C10.2 18.4 5.6 13.8 5 5.5a2 2 0 0 1 1.5-2Z"/>',
        'message' => '<path d="M20 11.5a7 7 0 0 1-7 7H8l-4 2v-9a7 7 0 0 1 7-7h2a7 7 0 0 1 7 7Z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
        'pin' => '<path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'check' => '<path d="m5 12 4.2 4L19 7"/>',
        'leaf' => '<path d="M20 4C11 4 5 8 5 14c0 3 2 5 5 5 6 0 10-6 10-15Z"/><path d="M4 20c2-4 6-7 11-9"/>',
        'mail' => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="m4.5 7 7.5 6 7.5-6"/>',
        'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4"/><circle cx="12" cy="12" r="3.5"/><path d="M17.4 6.7h.01"/>',
        'facebook' => '<path d="M14 21v-8h2.7l.4-3H14V8.1c0-.9.3-1.6 1.7-1.6h1.8V3.8c-.3 0-1.4-.1-2.5-.1C12.5 3.7 11 5.2 11 8v2H8.5v3H11v8"/>',
    ];
    return '<svg ' . $attrs . '>' . ($paths[$name] ?? '') . '</svg>';
}

function page_title(string $title = ''): string
{
    return $title === '' ? SITE_NAME . ' | Chiropractic care in Durban North' : $title . ' | ' . SITE_SHORT;
}

function page_description(string $description = ''): string
{
    return $description === '' ? 'Personalised chiropractic care, shockwave treatment and practical support for everyday movement in Durban North.' : $description;
}

function render_header(string $title = '', string $description = ''): void
{
    $path = current_path();
    $title = page_title($title);
    $description = page_description($description);
    ?>
    <!doctype html>
    <html lang="en-ZA">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f4ef">
        <meta name="description" content="<?= esc($description) ?>">
        <meta property="og:title" content="<?= esc($title) ?>">
        <meta property="og:description" content="<?= esc($description) ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="https://drmichaelwiggett.co.za<?= esc($path === '/' ? '/' : $path . '/') ?>">
        <meta property="og:image" content="<?= esc(HERO_IMAGE) ?>">
        <link rel="canonical" href="https://drmichaelwiggett.co.za<?= esc($path === '/' ? '/' : $path . '/') ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500;6..72,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/assets/style.css">
        <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'MedicalBusiness',
            'name' => SITE_NAME,
            'description' => $description,
            'url' => 'https://drmichaelwiggett.co.za/',
            'telephone' => '+27 31 563 1314',
            'email' => EMAIL,
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => '75 Adelaide Tambo Drive', 'addressLocality' => 'Durban North', 'postalCode' => '4051', 'addressCountry' => 'ZA'],
            'areaServed' => 'Durban North',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
        </script>
        <title><?= esc($title) ?></title>
    </head>
    <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="topline"><div class="shell topline-inner"><span>Chiropractic care in Durban North</span><span class="topline-contact"><a href="tel:<?= PHONE_LINK ?>"><?= icon('phone') ?> <?= PHONE_DISPLAY ?></a><span class="topline-divider"></span><a href="https://wa.me/<?= WHATSAPP_LINK ?>">WhatsApp us</a></span></div></div>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="wordmark" href="/" aria-label="Dr Michael Wiggett Chiropractic home">
                <span class="wordmark-mark">MW</span>
                <span class="wordmark-copy"><strong>Michael Wiggett</strong><small>Chiropractic · Durban North</small></span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation"><span class="sr-only">Toggle menu</span><?= icon('menu') ?></button>
            <nav id="site-navigation" class="site-nav" aria-label="Primary navigation">
                <div class="nav-links">
                <?php foreach (nav_items() as $item): ?>
                    <a class="nav-link<?= is_active($item['match']) ? ' is-active' : '' ?>" href="<?= esc($item['href']) ?>"><?= esc($item['label']) ?></a>
                <?php endforeach; ?>
                </div>
                <a class="button button-small button-dark nav-cta" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener">Book an appointment <?= icon('arrow-up-right') ?></a>
            </nav>
        </div>
    </header>
    <main id="main-content">
    <?php
}

function render_footer(): void
{
    ?>
    </main>
    <footer class="site-footer">
        <div class="shell footer-grid">
            <div class="footer-brand">
                <a class="wordmark wordmark-light" href="/" aria-label="Dr Michael Wiggett Chiropractic home"><span class="wordmark-mark">MW</span><span class="wordmark-copy"><strong>Michael Wiggett</strong><small>Chiropractic · Durban North</small></span></a>
                <p>Health is your single most important asset. We make care easier to understand, access and use in everyday life.</p>
                <div class="socials"><a href="<?= FACEBOOK_URL ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a></div>
            </div>
            <div class="footer-column"><p class="eyebrow eyebrow-light">Explore</p><a href="/philosophy/">Our philosophy</a><a href="/treatment/chiropractic/">Chiropractic care</a><a href="/treatment/shockwave/">Shockwave treatment</a><a href="/gallery/">Gallery</a></div>
            <div class="footer-column"><p class="eyebrow eyebrow-light">Contact</p><a href="tel:<?= PHONE_LINK ?>"><?= PHONE_DISPLAY ?></a><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a><span><?= ADDRESS ?></span><a href="/contact/">Contact details &amp; hours <?= icon('arrow-up-right') ?></a></div>
            <div class="footer-column"><p class="eyebrow eyebrow-light">Start here</p><p class="footer-note">Have a question or ready to book? Choose the next step that feels easiest.</p><a class="button button-light" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener">Book online <?= icon('arrow-up-right') ?></a></div>
        </div>
        <div class="shell footer-bottom"><span>© <?= date('Y') ?> Dr Michael Wiggett. All rights reserved.</span><span class="footer-legal"><a href="/legal/">Legal &amp; privacy</a><span>·</span><span>Medical information is for general education only.</span></span></div>
    </footer>
    <script src="/assets/app.js" defer></script>
    </body>
    </html>
    <?php
}

function section_intro(string $eyebrow, string $title, string $copy = ''): void
{
    echo '<div class="section-intro"><p class="eyebrow">' . esc($eyebrow) . '</p><h2>' . $title . '</h2>' . ($copy !== '' ? '<p class="intro-copy">' . $copy . '</p>' : '') . '</div>';
}

function cta_band(string $eyebrow, string $title, string $copy, string $href = BOOKING_URL, string $label = 'Book an appointment'): void
{
    ?>
    <section class="cta-band"><div class="shell cta-band-inner"><div><p class="eyebrow eyebrow-light"><?= esc($eyebrow) ?></p><h2><?= $title ?></h2><p><?= $copy ?></p></div><a class="button button-light" href="<?= esc($href) ?>"<?= str_starts_with($href, 'http') ? ' target="_blank" rel="noopener"' : '' ?>><?= esc($label) ?> <?= icon('arrow-up-right') ?></a></div></section>
    <?php
}

function render_breadcrumb(string $label): void
{
    echo '<div class="shell breadcrumb"><a href="/">Home</a><span>/</span><span>' . esc($label) . '</span></div>';
}

function render_legal_card(string $title, string $body): void
{
    echo '<article class="legal-card"><h2>' . esc($title) . '</h2><div>' . $body . '</div></article>';
}
