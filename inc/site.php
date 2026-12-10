<?php

declare(strict_types=1);

const SITE_NAME = 'Dr Michael Wiggett Chiropractic';
const SITE_SHORT = 'Dr Michael Wiggett';
const PHONE_DISPLAY = '031 563 1314';
const PHONE_LINK = '+27315631314';
const WHATSAPP_LINK = '27716211924';
const WHATSAPP_DISPLAY = '071 621 1924';
const EMAIL = 'reception@compasshc.co.za';
const ADDRESS = '75 Adelaide Tambo Drive, Durban North, 4051';
const BOOKING_URL = 'https://compasshealthcentre.au1.cliniko.com/bookings?practitioner_id=98905';
const FACEBOOK_URL = 'https://www.facebook.com/CompassHealthCentre/';
const INSTAGRAM_URL = 'https://www.instagram.com/compasshealthcentre/';
const GOOGLE_URL = 'https://www.google.com/maps/search/?api=1&query=Dr+Michael+Wiggett+Chiropractor+75+Adelaide+Tambo+Drive+Durban+North';
const POPI_URL = 'https://www.chiro.durban/assets/POPI_MANUAL.pdf';
const LOGO_PATH = '/assets/brand/ChiroLogo.jpg';
const FAVICON_PATH = '/assets/brand/favicon.ico';

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rtrim($path, '/');
    return $path === '' ? '/' : $path;
}

function esc(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function img(int|string $number): string { return '/assets/source-gallery/DrMichaelWiggett-' . str_pad((string)$number, 2, '0', STR_PAD_LEFT) . '.jpg'; }
function page_title(string $title = ''): string { return $title === '' ? SITE_NAME . ' | Chiropractor in Durban North' : $title . ' | ' . SITE_SHORT; }
function page_description(string $description = ''): string { return $description === '' ? 'Dr Michael Wiggett is a chiropractor in Durban North offering a natural approach to health care, chiropractic treatment and wellness support.' : $description; }

function nav_items(): array
{
    return [
        ['label' => 'Home', 'href' => '/', 'match' => ['/']],
        ['label' => 'Free info pack', 'href' => '/free-info-pack/', 'match' => ['/free-info-pack']],
        ['label' => 'Our philosophy', 'href' => '/philosophy/', 'match' => ['/philosophy']],
        ['label' => 'Treatment', 'href' => '/treatment/chiropractic/', 'match' => ['/treatment/chiropractic', '/treatment/shockwave']],
        ['label' => 'Gallery', 'href' => '/gallery/', 'match' => ['/gallery']],
        ['label' => 'Contact', 'href' => '/contact/', 'match' => ['/contact']],
    ];
}
function is_active(array $matches): bool { return in_array(current_path(), $matches, true); }

function icon(string $name, string $class = ''): string
{
    $attrs = 'class="icon ' . esc($class) . '" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"';
    $paths = [
        'arrow' => '<path d="M5 12h13M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'phone' => '<path d="M6.5 3.5 9 3l1.6 4-2 1.7a15 15 0 0 0 6.7 6.7l1.7-2 4 1.6-.5 2.5a2 2 0 0 1-2 1.5C10.2 18.4 5.6 13.8 5 5.5a2 2 0 0 1 1.5-2Z"/>',
        'message' => '<path d="M20 11.5a7 7 0 0 1-7 7H8l-4 2v-9a7 7 0 0 1 7-7h2a7 7 0 0 1 7 7Z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/>',
        'whatsapp' => '<path d="M20.4 11.4a8.3 8.3 0 0 1-12.5 7.2L4 20l1.5-3.7a8.3 8.3 0 1 1 14.9-4.9Z"/><path d="M8.5 8.2c.2-.4.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.3.1.5-.1.7l-.5.6c.7 1.2 1.7 2.2 3 2.9l.6-.5c.2-.2.4-.2.7-.1l1.7.7c.3.1.4.3.4.5v.5c0 .3-.1.5-.4.7-1 .5-2.2.3-3.2-.2-2.4-1.2-4.4-3.2-5.6-5.6-.5-1-.7-2.2-.2-3.2Z"/>',
        'pin' => '<path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'check' => '<path d="m5 12 4.2 4L19 7"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4"/><circle cx="12" cy="12" r="3.5"/><path d="M17.4 6.7h.01"/>',
        'facebook' => '<path d="M14 21v-8h2.7l.4-3H14V8.1c0-.9.3-1.6 1.7-1.6h1.8V3.8c-.3 0-1.4-.1-2.5-.1C12.5 3.7 11 5.2 11 8v2H8.5v3H11v8"/>',
        'google' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 8h4M16 8v4M16 8l-5 5"/>',
    ];
    return '<svg ' . $attrs . '>' . ($paths[$name] ?? '') . '</svg>';
}

function render_header(string $title = '', string $description = ''): void
{
    $path = current_path(); $title = page_title($title); $description = page_description($description);
    ?>
    <!doctype html><html lang="en-ZA"><head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1f33"><meta name="description" content="<?= esc($description) ?>">
        <meta property="og:title" content="<?= esc($title) ?>"><meta property="og:description" content="<?= esc($description) ?>"><meta property="og:type" content="website"><meta property="og:image" content="<?= img(2) ?>">
        <link rel="canonical" href="https://drmichaelwiggett.co.za<?= esc($path === '/' ? '/' : $path . '/') ?>">
        <link rel="icon" href="<?= FAVICON_PATH ?>" type="image/x-icon">
        <link rel="apple-touch-icon" href="<?= LOGO_PATH ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/assets/style.css"><title><?= esc($title) ?></title>
        <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'MedicalBusiness','name'=>SITE_NAME,'description'=>$description,'url'=>'https://drmichaelwiggett.co.za/','telephone'=>'+27 31 563 1314','email'=>EMAIL,'address'=>['@type'=>'PostalAddress','streetAddress'=>'75 Adelaide Tambo Drive','addressLocality'=>'Durban North','postalCode'=>'4051','addressCountry'=>'ZA']], JSON_UNESCAPED_SLASHES) ?></script>
    </head><body><a class="skip-link" href="#main-content">Skip to content</a>
    <div class="utility-bar"><div class="shell utility-inner"><span>Chiropractor in Durban North</span><div class="utility-links"><a href="tel:<?= PHONE_LINK ?>"><?= icon('phone') ?> <?= PHONE_DISPLAY ?></a><a href="https://wa.me/<?= WHATSAPP_LINK ?>"><?= icon('whatsapp') ?> <?= WHATSAPP_DISPLAY ?></a><a href="<?= FACEBOOK_URL ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a><a href="<?= GOOGLE_URL ?>" target="_blank" rel="noopener" aria-label="Google Maps"><?= icon('google') ?></a></div></div></div>
    <header class="site-header"><div class="shell header-inner"><a class="brand" href="/" aria-label="Dr Michael Wiggett Chiropractic home"><img class="brand-logo" src="<?= LOGO_PATH ?>" alt="Dr Michael Wiggett Chiropractic"><span class="brand-caption"><strong>CHIROPRACTIC</strong><small>Durban North</small></span></a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation"><span class="sr-only">Toggle menu</span><?= icon('menu') ?></button><nav id="site-navigation" class="site-nav" aria-label="Primary navigation"><div class="nav-links"><?php foreach (nav_items() as $item): ?><a class="nav-link<?= is_active($item['match']) ? ' is-active' : '' ?><?= $item['href'] === '/free-info-pack/' ? ' js-info-pack-trigger' : '' ?>" href="<?= esc($item['href']) ?>"><?= esc($item['label']) ?></a><?php endforeach; ?></div><a class="button button-accent nav-button" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener">Book online <?= icon('arrow-up-right') ?></a></nav></div></header><main id="main-content">
    <?php
}

function render_footer(): void
{
    ?>
    <div class="info-modal" id="info-pack-modal" aria-hidden="true"><div class="info-modal-backdrop" data-info-pack-close></div><section class="info-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="info-modal-title"><button class="info-modal-close" type="button" data-info-pack-close aria-label="Close free info pack form">&times;</button><div class="info-modal-top"><div class="info-modal-mark"><img src="<?= LOGO_PATH ?>" alt="<?= esc(SITE_NAME) ?>"></div><div><p class="kicker kicker-light">PRIVATE HEALTH GUIDE</p><h2 id="info-modal-title">Start with better<br><em>information.</em></h2><p>Tell us where to send your free chiropractic info pack. Your private link is created for your email address only.</p></div></div><div class="info-modal-body"><div class="info-modal-benefits"><p class="kicker">YOUR PRIVATE PACK</p><h3>Useful guidance for your next step.</h3><p>We will send your details to the practice and email you a secure, time-limited download link.</p><a href="<?= POPI_URL ?>" target="_blank" rel="noopener" class="quiet-link">How we look after your information <?= icon('arrow-up-right') ?></a></div><div class="info-modal-form"><form method="post" action="/free-info-pack/"><div class="form-grid"><div><label for="modal-first-name">First name</label><input id="modal-first-name" name="first_name" type="text" autocomplete="given-name" required></div><div><label for="modal-surname">Surname</label><input id="modal-surname" name="surname" type="text" autocomplete="family-name" required></div></div><div class="form-grid"><div><label for="modal-email">Email address</label><input id="modal-email" name="email" type="email" autocomplete="email" required></div><div><label for="modal-cell">Cell number</label><input id="modal-cell" name="cell" type="tel" autocomplete="tel"></div></div><label for="modal-interest">What would you like help with?</label><select id="modal-interest" name="interest"><option>General information</option><?php foreach (condition_items() as $condition): ?><option><?= esc($condition) ?></option><?php endforeach; ?></select><label class="consent"><input type="checkbox" name="permission" required><span>I agree that Dr Michael Wiggett may keep my details to send me the info pack and follow up on my enquiry.</span></label><label class="form-honeypot" aria-hidden="true">Leave this empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label><button class="button button-accent" type="submit">Email my private link <?= icon('arrow-up-right') ?></button></form></div></div></section></div></main><footer class="site-footer"><div class="shell footer-top"><div><a class="brand brand-footer" href="/"><img class="brand-logo" src="<?= LOGO_PATH ?>" alt="Dr Michael Wiggett Chiropractic"><span class="brand-caption"><strong>CHIROPRACTIC</strong><small>Durban North</small></span></a><p class="footer-statement">Where health is made simple. A natural approach to health care, with health tips and holistic wellbeing in mind.</p></div><div class="footer-links"><p class="footer-label">Explore</p><a class="js-info-pack-trigger" href="/free-info-pack/">Free info pack</a><a href="/philosophy/">Our philosophy</a><a href="/treatment/chiropractic/">Chiropractic treatment</a><a href="/gallery/">Gallery</a></div><div class="footer-links"><p class="footer-label">Contact</p><a href="tel:<?= PHONE_LINK ?>"><?= PHONE_DISPLAY ?></a><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a><span><?= ADDRESS ?></span><a href="/contact/">Contact us <?= icon('arrow-up-right') ?></a></div><div class="footer-cta"><p class="footer-label">Ready to start?</p><p>Book your first visit online or get in touch with the practice team.</p><a class="button button-light" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener">Book an appointment <?= icon('arrow-up-right') ?></a></div></div><div class="shell footer-bottom"><span>© <?= date('Y') ?> Dr Michael Wiggett. All rights reserved.</span><span><a href="/legal/">Legal &amp; privacy</a> · <a href="<?= POPI_URL ?>" target="_blank" rel="noopener">POPI manual</a></span></div></footer><script src="/assets/app.js" defer></script></body></html>
    <?php
}

function render_breadcrumb(string $label): void { echo '<div class="shell breadcrumb"><a href="/">Home</a><span>/</span><span>' . esc($label) . '</span></div>'; }
function button(string $label, string $href, string $class = 'button button-primary', bool $external = false): void { $modal = str_starts_with($href, '/free-info-pack') ? ' js-info-pack-trigger' : ''; echo '<a class="' . esc($class . $modal) . '" href="' . esc($href) . '"' . ($external ? ' target="_blank" rel="noopener"' : '') . '>' . esc($label) . ' ' . icon('arrow-up-right') . '</a>'; }
function condition_items(): array { return ['Lower back pain','Upper back pain and neck pain','Sciatica','Slipped disc','Headaches and migraines','Frozen shoulder','Joint pain','Hip pain','Knee pain','Pinched nerve','Pregnancy','Muscle spasms','Osteoarthritis','Shoulder pain','Tennis elbow','Stress']; }
function condition_slug(string $label): string { return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $label), '-')); }
function legal_card(string $title, string $body): void { echo '<article class="legal-card"><h2>' . esc($title) . '</h2>' . $body . '</article>'; }
