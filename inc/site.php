<?php

declare(strict_types=1);

const SITE_NAME = 'Dr Michael Wiggett Chiropractic';
const SITE_SHORT = 'Dr Michael Wiggett';
const SITE_URL = 'https://drmichaelwiggett.co.za';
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
const GOOGLE_REVIEW_URL = 'https://www.google.com/maps/place/Dr+Michael+Wiggett+-+Durban+North+Chiropractor/@-29.7824146,31.040687,17z/data=!3m1!4b1!4m6!3m5!1s0x1ef7064496005a41:0xb11b057cd3a07ff7!8m2!3d-29.7824146!4d31.040687!16s%2Fg%2F11bxfk9sr9?hl=en';
const POPI_URL = 'https://www.chiro.durban/assets/POPI_MANUAL.pdf';
const AHPCSA_REGISTER_URL = 'https://ahpcsa.co.za/wp-content/uploads/2021/09/CHIROPRACTIC-1.pdf';
const PRACTITIONER_PROFILE_URL = 'https://www.compasshc.co.za/about-us/michael-wigget/';
const TESTIMONIALS_URL = 'https://www.compasshc.co.za/services/shockwave-therapy/shockwave-therapy-testimonials/';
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
function img_webp(int|string $number, int $width = 900): string { return '/assets/source-gallery/DrMichaelWiggett-' . str_pad((string)$number, 2, '0', STR_PAD_LEFT) . '-' . $width . '.webp'; }
function picture(int|string $number, string $alt, string $class = '', string $loading = 'lazy', string $fetchpriority = ''): string
{
    $fetch = $fetchpriority !== '' ? ' fetchpriority="' . esc($fetchpriority) . '"' : '';
    return '<picture class="' . esc($class) . '"><source type="image/webp" srcset="' . img_webp($number, 450) . ' 450w, ' . img_webp($number, 900) . ' 900w" sizes="(max-width: 720px) 100vw, 900px"><img src="' . img($number) . '" srcset="' . img($number) . ' 900w" sizes="(max-width: 720px) 100vw, 900px" width="900" height="600" alt="' . esc($alt) . '" loading="' . esc($loading) . '" decoding="async"' . $fetch . '></picture>';
}
function page_title(string $title = ''): string { return $title === '' ? SITE_NAME . ' | Chiropractor in Durban North' : $title . ' | ' . SITE_SHORT; }
function page_description(string $description = ''): string { return $description === '' ? 'Dr Michael Wiggett is a chiropractor in Durban North offering a natural approach to health care, chiropractic treatment and wellness support.' : $description; }
function analytics_id(): string { return trim((string) (getenv('GA4_MEASUREMENT_ID') ?: getenv('ANALYTICS_ID') ?: '')); }
function analytics_attr(string $event): string { return ' data-analytics-event="' . esc($event) . '"'; }
function request_value(string $key): string { return esc((string) ($_POST[$key] ?? '')); }

function nav_items(): array
{
    return [
        ['label' => 'Home', 'href' => '/', 'match' => ['/']],
        ['label' => 'Free info pack', 'href' => '/free-info-pack/', 'match' => ['/free-info-pack']],
        ['label' => 'Our philosophy', 'href' => '/philosophy/', 'match' => ['/philosophy']],
        ['label' => 'Treatment', 'href' => '/treatment/chiropractic/', 'match' => ['/treatment/chiropractic', '/treatment/shockwave', '/conditions/lower-back-pain', '/conditions/upper-back-pain-and-neck-pain', '/conditions/sciatica', '/conditions/slipped-disc', '/conditions/headaches-and-migraines', '/conditions/frozen-shoulder', '/conditions/joint-pain', '/conditions/hip-pain', '/conditions/knee-pain', '/conditions/pinched-nerve', '/conditions/pregnancy', '/conditions/muscle-spasms', '/conditions/osteoarthritis', '/conditions/shoulder-pain', '/conditions/tennis-elbow', '/conditions/stress', '/conditions/sports-injuries']],
        ['label' => 'FAQs', 'href' => '/faq/', 'match' => ['/faq']],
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

function faq_items(): array
{
    return [
        ['question' => 'What happens at a first visit?', 'answer' => 'A first visit usually starts with a conversation about your symptoms, health history, goals and any relevant medicines or conditions. The practitioner can then explain the assessment and options before you decide how to proceed.'],
        ['question' => 'What can chiropractic care help with?', 'answer' => 'People seek chiropractic care for movement-related pain and stiffness. A consultation helps determine whether care is appropriate for you or whether another healthcare professional should be involved.'],
        ['question' => 'Is chiropractic treatment safe?', 'answer' => 'Temporary soreness, stiffness, increased pain or headache can occur after manipulation. Serious complications are rare. Share your health history and medicines with the practitioner so risks, benefits and alternatives can be discussed.'],
        ['question' => 'Do you treat children or people who are pregnant?', 'answer' => 'Please contact the practice before booking so the team can confirm whether the service is appropriate and explain any precautions. Severe or persistent symptoms during pregnancy should also be discussed with the person’s obstetric or medical provider.'],
        ['question' => 'When should I seek urgent medical care?', 'answer' => 'Seek urgent care for back pain with bilateral leg weakness or numbness, saddle numbness, bladder or bowel changes, chest pain, serious trauma, sudden severe headache, confusion, speech or balance problems, seizure, fever or a rapidly worsening condition.'],
        ['question' => 'How do I book an appointment?', 'answer' => 'Use the online booking link, call the practice on 031 563 1314, or start a WhatsApp conversation on 071 621 1924.'],
    ];
}

function condition_items(): array { return ['Lower back pain','Upper back pain and neck pain','Sciatica','Slipped disc','Headaches and migraines','Frozen shoulder','Joint pain','Hip pain','Knee pain','Pinched nerve','Pregnancy','Muscle spasms','Osteoarthritis','Shoulder pain','Tennis elbow','Sports injuries','Stress']; }
function condition_slug(string $label): string { return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $label), '-')); }
function legal_card(string $title, string $body): void { echo '<article class="legal-card"><h2>' . esc($title) . '</h2>' . $body . '</article>'; }

function condition_details(): array
{
    return [
        'lower-back-pain' => ['title' => 'Lower back pain', 'intro' => 'Lower back pain can have many possible causes. A careful conversation and examination help decide what support is suitable.', 'body' => 'Care may include practical advice about movement and activity alongside hands-on treatment where appropriate. The plan should be reviewed as your symptoms and function change.', 'safety' => 'Seek urgent medical care for new bladder or bowel changes, saddle numbness, serious trauma, or weakness in both legs.'],
        'sciatica' => ['title' => 'Sciatica', 'intro' => 'Sciatica symptoms can involve pain, tingling or altered sensation along the leg. An assessment helps clarify the pattern and whether referral is needed.', 'body' => 'A plan may include activity guidance, symptom monitoring and treatment options that fit your presentation. The practice can discuss when medical assessment or imaging is more appropriate.', 'safety' => 'Get urgent care for worsening weakness, numbness around the groin or anus, or changes in bladder or bowel control.'],
        'upper-back-pain-and-neck-pain' => ['title' => 'Upper back and neck pain', 'intro' => 'Neck and upper-back symptoms can affect movement, work and sleep. The first step is understanding the symptoms and screening for signs that need another form of care.', 'body' => 'Treatment options are discussed after assessment. The conversation can include posture, movement, activity and the risks and benefits of any hands-on technique.', 'safety' => 'Urgent assessment is needed for new weakness, severe headache, speech or balance problems, fever with a stiff neck, or symptoms after significant trauma.'],
        'headaches-and-migraines' => ['title' => 'Headaches and migraines', 'intro' => 'Headaches have different causes, and not every headache is suitable for chiropractic care. A consultation should start with a clear symptom history and appropriate safety screening.', 'body' => 'Where appropriate, care may focus on movement, muscle tension and practical support. The practitioner should explain alternatives and recommend medical review when symptoms fall outside the practice scope.', 'safety' => 'Emergency care is needed for a sudden extreme headache, new weakness, confusion, seizure, loss of vision, speech or balance problems, or a severe headache with fever or a stiff neck.'],
        'shoulder-pain' => ['title' => 'Shoulder pain', 'intro' => 'Shoulder pain can follow an injury, repeated activity or changes in movement. An assessment helps identify the right next step and whether another clinician should be involved.', 'body' => 'The plan may combine advice about activity and movement with treatment options suited to the findings. The goal is to give you a clear, shared plan rather than a one-size-fits-all routine.', 'safety' => 'Seek urgent assessment after major trauma, for a deformed shoulder, inability to move the arm, persistent pins and needles, or chest-related symptoms.'],
        'sports-injuries' => ['title' => 'Sports injuries', 'intro' => 'Sports injuries need a clear history of how the injury happened, what you can do now and what you need to return to.', 'body' => 'Assessment can guide activity modification, recovery planning and referral when required. Return-to-sport decisions should be based on symptoms, function and the advice of the appropriate healthcare professional.', 'safety' => 'Urgent assessment may be needed for obvious deformity, severe swelling, loss of sensation, inability to bear weight or symptoms that are rapidly worsening.'],
    ];
}

function review_items(): array
{
    return [
        ['provider' => 'Google review', 'author' => 'Pingla Tulsi', 'rating' => '5 stars', 'text' => 'Dr Wiggett is the chiropractor that i go to and I\'ve been so happy with my treatments. He has made a world of difference to my health. I would recommend him anytime. He treats what is wrong and then gets feedback from you as to how u feel. … More', 'url' => GOOGLE_REVIEW_URL],
        ['provider' => 'Google review', 'author' => 'Nonto Mdlalose', 'rating' => '5 stars', 'text' => 'Exceptional service!! After struggling with severe tension headaches, muscle pain, anxiety, and concentration difficulties for nearly a decade, and finding little relief from many doctors. I finally experienced a breakthrough. In just two … More', 'url' => GOOGLE_REVIEW_URL],
        ['provider' => 'Google review', 'author' => 'Dina Faulds', 'rating' => '5 stars', 'text' => 'What a legend!! 👏 With this being my first ever Chiropractor experience I was blown away and deeply grateful for Mike\'s calming yet stern approach in presenting his phenomenal expertise which inevitably provided me with much needed relief … More', 'url' => GOOGLE_REVIEW_URL],
        ['provider' => 'Practice testimonial', 'author' => 'Jarryd Pretorius', 'rating' => '5 stars', 'text' => 'As soon as you enter you are made to feel welcome and at home. Dr Michael Wiggett got to the heart of my problem in next to no time and spent the rest of the time treating it. Truly professional service and highly recommend.', 'url' => TESTIMONIALS_URL],
        ['provider' => 'Practice testimonial', 'author' => 'Dhiran Sukhdeo', 'rating' => '5 stars', 'text' => 'After over 2 years of having to walk with pain in my knees, after a month of seeing Dr Mike it was as if there was never any pain to begin with. Could not be happier with the results.', 'url' => TESTIMONIALS_URL],
        ['provider' => 'Practice testimonial', 'author' => 'Teigs Erasmus', 'rating' => '5 stars', 'text' => 'I had back problems for over a year, seeing physiotherapists and biokineticists without much change. I saw Mike for two sessions and my back issues literally disappeared.', 'url' => TESTIMONIALS_URL],
        ['provider' => 'Practice testimonial', 'author' => 'Gugulethu Mkhize', 'rating' => '5 stars', 'text' => 'I am impressed by Dr Bruce Grant\'s treatment approach that is focused on long-term resolution. Integrated approach that involves guidance on body workout and occupational life together with medical intervention.', 'url' => TESTIMONIALS_URL],
    ];
}

function render_header(string $title = '', string $description = ''): void
{
    $path = current_path();
    $title = page_title($title);
    $description = page_description($description);
    $analytics = analytics_id();
    $schema_graph = [
        [
            '@type' => 'MedicalClinic',
            '@id' => SITE_URL . '/#clinic',
            'name' => SITE_NAME,
            'alternateName' => 'Compass Health Centre',
            'description' => $description,
            'url' => SITE_URL . '/',
            'telephone' => '+27 31 563 1314',
            'email' => EMAIL,
            'image' => SITE_URL . img(2),
            'hasMap' => GOOGLE_URL,
            'sameAs' => [FACEBOOK_URL, INSTAGRAM_URL, GOOGLE_URL],
            'medicalSpecialty' => 'Chiropractic',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => '75 Adelaide Tambo Drive', 'addressLocality' => 'Durban North', 'postalCode' => '4051', 'addressCountry' => 'ZA'],
            'areaServed' => ['@type' => 'City', 'name' => 'Durban North'],
            'employee' => ['@type' => 'Person', 'name' => SITE_SHORT, 'jobTitle' => 'Chiropractor', 'worksFor' => ['@id' => SITE_URL . '/#clinic'], 'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'Durban University of Technology']],
        ],
        ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => SITE_NAME, 'publisher' => ['@id' => SITE_URL . '/#clinic'], 'inLanguage' => 'en-ZA'],
    ];
    if ($path === '/faq') {
        $schema_graph[] = ['@type' => 'FAQPage', '@id' => SITE_URL . '/faq/#faq', 'mainEntity' => array_map(static fn(array $item): array => ['@type' => 'Question', 'name' => $item['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']]], faq_items())];
    }
    ?>
    <!doctype html><html lang="en-ZA"><head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1f33"><meta name="description" content="<?= esc($description) ?>">
        <meta property="og:title" content="<?= esc($title) ?>"><meta property="og:description" content="<?= esc($description) ?>"><meta property="og:type" content="website"><meta property="og:url" content="<?= esc(SITE_URL . ($path === '/' ? '/' : $path . '/')) ?>"><meta property="og:locale" content="en_ZA"><meta property="og:image" content="<?= SITE_URL . img(2) ?>"><meta name="twitter:card" content="summary_large_image">
        <link rel="canonical" href="<?= esc(SITE_URL . ($path === '/' ? '/' : $path . '/')) ?>">
        <link rel="icon" href="<?= FAVICON_PATH ?>" type="image/x-icon"><link rel="apple-touch-icon" href="<?= LOGO_PATH ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/assets/style.css"><title><?= esc($title) ?></title>
        <script>window.DMW_ANALYTICS_ID = <?= json_encode($analytics, JSON_UNESCAPED_SLASHES) ?>;window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('consent','default',{analytics_storage:'denied',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',wait_for_update:500});</script>
        <?php if ($analytics !== ''): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?= esc($analytics) ?>"></script><?php endif; ?>
        <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $schema_graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    </head><body><a class="skip-link" href="#main-content">Skip to content</a>
    <div class="utility-bar"><div class="shell utility-inner"><span>Chiropractor in Durban North</span><div class="utility-links"><a href="tel:<?= PHONE_LINK ?>"<?= analytics_attr('phone_click') ?>><?= icon('phone') ?> <span><?= PHONE_DISPLAY ?></span></a><a href="https://wa.me/<?= WHATSAPP_LINK ?>" target="_blank" rel="noopener"<?= analytics_attr('whatsapp_click') ?>><?= icon('whatsapp') ?> <span><?= WHATSAPP_DISPLAY ?></span></a><a href="<?= FACEBOOK_URL ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a><a href="<?= GOOGLE_URL ?>" target="_blank" rel="noopener" aria-label="Google Maps"<?= analytics_attr('directions_click') ?>><?= icon('google') ?></a></div></div></div>
    <header class="site-header"><div class="shell header-inner"><a class="brand" href="/" aria-label="Dr Michael Wiggett Chiropractic home"><img class="brand-logo" src="<?= LOGO_PATH ?>" alt="" width="584" height="589"><span class="brand-caption"><strong>CHIROPRACTIC</strong><small>Durban North</small></span></a><button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="site-navigation"><?= icon('menu') ?></button><nav id="site-navigation" class="site-nav" aria-label="Primary navigation"><div class="nav-links"><?php foreach (nav_items() as $item): $active = is_active($item['match']); ?><a class="nav-link<?= $active ? ' is-active' : '' ?><?= $item['href'] === '/free-info-pack/' ? ' js-info-pack-trigger' : '' ?>" href="<?= esc($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?><?= $item['href'] === '/free-info-pack/' ? analytics_attr('free_info_pack_open') : '' ?>><?= esc($item['label']) ?></a><?php endforeach; ?></div><a class="button button-accent nav-button" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener"<?= analytics_attr('booking_click') ?>>Book online <?= icon('arrow-up-right') ?></a></nav></div></header><main id="main-content">
    <?php
}

function render_faq_list(array $items, string $class = ''): void
{
    echo '<div class="faq-list ' . esc($class) . '">';
    foreach ($items as $index => $item) {
        echo '<details class="faq-item"><summary><span>' . esc($item['question']) . '</span>' . icon('plus') . '</summary><div class="faq-answer"><p>' . esc($item['answer']) . '</p>';
        if ($index === 4) echo '<p class="faq-source-note">Read the <a href="https://www.nhs.uk/conditions/back-pain/" target="_blank" rel="noopener">NHS back-pain guidance</a> for urgent warning signs.</p>';
        echo '</div></details>';
    }
    echo '</div>';
}

function render_reviews_section(): void
{
    $reviews = review_items();
    ?>
    <section class="reviews-section" aria-labelledby="reviews-title"><div class="shell"><div class="reviews-heading"><div><p class="kicker">REAL PATIENT FEEDBACK</p><h2 id="reviews-title">Care that people <em>remember.</em></h2></div><div class="review-summary"><strong>5.0</strong><div class="review-summary-stars" aria-label="5 out of 5 stars">★★★★★</div><span class="review-summary-label">Rating on Google Reviews</span><small>172 public reviews</small><span class="review-summary-google" aria-label="Google"><span class="google-wordmark" aria-hidden="true"><b>G</b><i>o</i><em>o</em><b>g</b><span>l</span><i>e</i></span></span></div></div><p class="reviews-note">The first three cards are publicly readable Google review excerpts. The remaining cards are testimonials published by Compass Health Centre and are labelled separately.</p><div class="reviews-carousel" data-review-carousel><div class="reviews-viewport" tabindex="0" aria-label="Patient feedback carousel"><div class="reviews-track"><?php foreach ($reviews as $review): $is_google = $review['provider'] === 'Google review'; $initial = strtoupper(substr($review['author'], 0, 1)); ?><article class="review-card<?= $is_google ? ' review-card-google' : ' review-card-practice' ?>"><header class="review-card-head"><span class="review-avatar" aria-hidden="true"><?= esc($initial) ?></span><div class="review-identity"><div class="review-name"><strong><?= esc($review['author']) ?></strong><?php if ($is_google): ?><span class="review-verified" title="Public Google review" aria-label="Public Google review">✓</span><?php endif; ?></div><span class="review-provider"><?= esc($review['provider']) ?></span></div><span class="review-menu" aria-hidden="true">•••</span></header><div class="review-rating"><span class="review-stars" aria-label="<?= esc($review['rating']) ?>">★★★★★</span><span class="review-rating-text"><?= esc($review['rating']) ?></span></div><blockquote>“<?= esc($review['text']) ?>”</blockquote><footer class="review-author"><a href="<?= esc($review['url']) ?>" target="_blank" rel="noopener">Read source <?= icon('arrow-up-right') ?></a><span class="review-google-mark" aria-label="<?= $is_google ? 'Google' : 'Compass Health Centre' ?>"><?php if ($is_google): ?><span class="google-wordmark" aria-hidden="true"><b>G</b><i>o</i><em>o</em><b>g</b><span>l</span><i>e</i></span><?php else: ?>Compass Health Centre<?php endif; ?></span></footer></article><?php endforeach; ?></div></div><div class="carousel-controls"><button type="button" data-review-prev aria-label="Show previous patient feedback"><?= icon('arrow') ?></button><span data-review-status aria-live="polite">Showing 5 of <?= count($reviews) ?></span><button type="button" data-review-next aria-label="Show more patient feedback"><?= icon('arrow') ?></button></div></div></div></section>
    <?php
}
function render_footer(): void
{
    $analytics = analytics_id();
    ?>
    <div class="info-modal" id="info-pack-modal" aria-hidden="true"><div class="info-modal-backdrop" data-info-pack-close></div><section class="info-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="info-modal-title" aria-describedby="info-modal-description" tabindex="-1"><button class="info-modal-close" type="button" data-info-pack-close aria-label="Close free info pack form"><?= icon('close') ?></button><div class="info-modal-top"><div class="info-modal-mark"><img src="<?= LOGO_PATH ?>" alt="" width="584" height="589"></div><div><p class="kicker kicker-light">PRIVATE HEALTH GUIDE</p><h2 id="info-modal-title">Start with better <em>information.</em></h2><p id="info-modal-description">Tell us where to send your free chiropractic info pack. Your private link is created for your email address only.</p></div></div><div class="info-modal-body"><div class="info-modal-benefits"><p class="kicker">YOUR PRIVATE PACK</p><h3>Useful guidance for your next step.</h3><p>We will send your details to the practice and email you a secure, time-limited download link.</p><a href="<?= POPI_URL ?>" target="_blank" rel="noopener" class="quiet-link">How we look after your information <?= icon('arrow-up-right') ?></a></div><div class="info-modal-form"><form method="post" action="/free-info-pack/" data-analytics-form="free_info_pack"><div class="form-grid"><div><label for="modal-first-name">First name</label><input id="modal-first-name" name="first_name" type="text" autocomplete="given-name" required></div><div><label for="modal-surname">Surname</label><input id="modal-surname" name="surname" type="text" autocomplete="family-name" required></div></div><div class="form-grid"><div><label for="modal-email">Email address</label><input id="modal-email" name="email" type="email" autocomplete="email" required></div><div><label for="modal-cell">Cell number</label><input id="modal-cell" name="cell" type="tel" autocomplete="tel"></div></div><label for="modal-interest">What would you like help with?</label><select id="modal-interest" name="interest"><option>General information</option><?php foreach (condition_items() as $condition): ?><option><?= esc($condition) ?></option><?php endforeach; ?></select><label class="consent" for="modal-permission"><input id="modal-permission" type="checkbox" name="permission" required><span>I agree that Dr Michael Wiggett may keep my details to send me the info pack and follow up on my enquiry.</span></label><div class="form-honeypot"><label for="modal-website">Leave this empty</label><input id="modal-website" name="website" type="text" tabindex="-1" autocomplete="off"></div><button class="button button-accent" type="submit">Email my private link <?= icon('arrow-up-right') ?></button></form></div></div></section></div></main>
    <div class="mobile-contact-bar" aria-label="Quick contact actions"><a href="tel:<?= PHONE_LINK ?>"<?= analytics_attr('phone_click') ?>><?= icon('phone') ?><span>Call</span></a><a href="https://wa.me/<?= WHATSAPP_LINK ?>" target="_blank" rel="noopener"<?= analytics_attr('whatsapp_click') ?>><?= icon('whatsapp') ?><span>WhatsApp</span></a><a href="<?= GOOGLE_URL ?>" target="_blank" rel="noopener"<?= analytics_attr('directions_click') ?>><?= icon('pin') ?><span>Directions</span></a></div>
    <footer class="site-footer"><div class="shell footer-top"><div><a class="brand brand-footer" href="/" aria-label="Dr Michael Wiggett Chiropractic home"><img class="brand-logo" src="<?= LOGO_PATH ?>" alt="" width="584" height="589"><span class="brand-caption"><strong>CHIROPRACTIC</strong><small>Durban North</small></span></a><p class="footer-statement">Where health is made simple. A natural approach to health care, with health tips and holistic wellbeing in mind.</p></div><div class="footer-links"><p class="footer-label">Explore</p><a class="js-info-pack-trigger" href="/free-info-pack/"<?= analytics_attr('free_info_pack_open') ?>>Free info pack</a><a href="/philosophy/">Our philosophy</a><a href="/treatment/chiropractic/">Chiropractic treatment</a><a href="/faq/">FAQs</a><a href="/gallery/">Gallery</a></div><div class="footer-links"><p class="footer-label">Contact</p><a href="tel:<?= PHONE_LINK ?>"<?= analytics_attr('phone_click') ?>><?= PHONE_DISPLAY ?></a><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a><span><?= ADDRESS ?></span><a href="/contact/">Contact us <?= icon('arrow-up-right') ?></a></div><div class="footer-cta"><p class="footer-label">Ready to start?</p><p>Book your first visit online or get in touch with the practice team.</p><a class="button button-light" href="<?= esc(BOOKING_URL) ?>" target="_blank" rel="noopener"<?= analytics_attr('booking_click') ?>>Book an appointment <?= icon('arrow-up-right') ?></a></div></div><div class="shell footer-bottom"><span>© <?= date('Y') ?> Dr Michael Wiggett. All rights reserved.</span><span><a href="/legal/">Legal &amp; privacy</a> · <a href="<?= POPI_URL ?>" target="_blank" rel="noopener">POPI manual</a></span></div></footer><?php if ($analytics !== ''): ?><div class="analytics-consent" id="analytics-consent" role="dialog" aria-labelledby="analytics-consent-title" aria-describedby="analytics-consent-text"><div><strong id="analytics-consent-title">Help us improve this website</strong><p id="analytics-consent-text">We use anonymous, aggregate analytics only after you choose to allow it. We never send names, email addresses, phone numbers or health details.</p></div><div class="analytics-consent-actions"><button type="button" class="button button-light" data-analytics-deny>Not now</button><button type="button" class="button button-accent" data-analytics-allow>Allow anonymous analytics</button></div></div><?php endif; ?><script src="/assets/app.js" defer></script></body></html>
    <?php
}

function render_breadcrumb(string $label): void { echo '<div class="shell breadcrumb"><a href="/">Home</a><span>/</span><span>' . esc($label) . '</span></div>'; }
function button(string $label, string $href, string $class = 'button button-primary', bool $external = false): void
{
    $modal = str_starts_with($href, '/free-info-pack') ? ' js-info-pack-trigger' : '';
    $event = str_starts_with($href, '/free-info-pack') ? 'free_info_pack_open' : ($href === BOOKING_URL ? 'booking_click' : '');
    echo '<a class="' . esc($class . $modal) . '" href="' . esc($href) . '"' . ($external ? ' target="_blank" rel="noopener"' : '') . ($event !== '' ? analytics_attr($event) : '') . '>' . esc($label) . ' ' . icon('arrow-up-right') . '</a>';
}
