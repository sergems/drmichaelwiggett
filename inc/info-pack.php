<?php

declare(strict_types=1);

const INFO_PACK_TOKEN_TTL = 604800;

function info_pack_secret(): string
{
    $secret = (string) (getenv('INFO_PACK_SECRET') ?: '');
    if ($secret !== '') {
        return $secret;
    }

    $secret_file = dirname(__DIR__) . '/private/.info-pack-secret';
    if (is_file($secret_file)) {
        $stored = trim((string) file_get_contents($secret_file));
        if ($stored !== '') {
            return $stored;
        }
    }

    return hash('sha256', SITE_NAME . '|private-info-pack-token|fallback');
}

function info_pack_file(): string
{
    return (string) (getenv('INFO_PACK_FILE') ?: dirname(__DIR__) . '/private/dr-michael-wiggett-info-pack.pdf');
}

function info_pack_base_url(): string
{
    $forwarded = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    $scheme = in_array($forwarded, ['http', 'https'], true) ? $forwarded : ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host;
}

function info_pack_b64(string $value): string
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

function info_pack_unb64(string $value): string
{
    return base64_decode(strtr($value, '-_', '+/') . str_repeat('=', (4 - strlen($value) % 4) % 4), true) ?: '';
}

function info_pack_token(string $email): string
{
    $payload = json_encode([
        'email' => strtolower(trim($email)),
        'issued' => time(),
        'expires' => time() + INFO_PACK_TOKEN_TTL,
        'nonce' => bin2hex(random_bytes(18)),
    ], JSON_UNESCAPED_SLASHES);
    if ($payload === false) {
        throw new RuntimeException('Could not create the download token.');
    }

    $key = hash('sha256', info_pack_secret(), true);
    $iv = random_bytes(12);
    $tag = '';
    $ciphertext = openssl_encrypt($payload, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    if ($ciphertext === false) {
        throw new RuntimeException('Could not secure the download token.');
    }

    return 'v1.' . info_pack_b64($iv) . '.' . info_pack_b64($tag) . '.' . info_pack_b64($ciphertext);
}

function info_pack_token_payload(string $token): ?array
{
    $parts = explode('.', $token);
    if (count($parts) !== 4 || $parts[0] !== 'v1') {
        return null;
    }
    $iv = info_pack_unb64($parts[1]);
    $tag = info_pack_unb64($parts[2]);
    $ciphertext = info_pack_unb64($parts[3]);
    if (strlen($iv) !== 12 || $tag === '' || $ciphertext === '') {
        return null;
    }

    $payload = openssl_decrypt($ciphertext, 'aes-256-gcm', hash('sha256', info_pack_secret(), true), OPENSSL_RAW_DATA, $iv, $tag);
    if ($payload === false) {
        return null;
    }
    $data = json_decode($payload, true);
    if (!is_array($data) || !filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL) || (int) ($data['expires'] ?? 0) < time()) {
        return null;
    }
    return $data;
}

function info_pack_send_mail(string $to, string $subject, string $body, string $reply_to = ''): bool
{
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . SITE_NAME . ' <' . EMAIL . '>',
    ];
    if ($reply_to !== '' && filter_var($reply_to, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $reply_to;
    }
    return function_exists('mail') && @mail($to, $subject, $body, implode("\r\n", $headers));
}

function info_pack_process_submission(): array
{
    $first = trim((string) ($_POST['first_name'] ?? ''));
    $surname = trim((string) ($_POST['surname'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $cell = trim((string) ($_POST['cell'] ?? ''));
    $interest = trim((string) ($_POST['interest'] ?? 'General information'));
    $honeypot = trim((string) ($_POST['website'] ?? ''));

    if ($honeypot !== '') {
        return ['ok' => true, 'message' => 'Your request has been received.'];
    }
    if ($first === '' || $surname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($_POST['permission'])) {
        return ['ok' => false, 'message' => 'Please complete your first name, surname, email address and consent before continuing.'];
    }
    if (strlen($first) > 80 || strlen($surname) > 80 || strlen($email) > 180 || strlen($cell) > 40 || strlen($interest) > 120) {
        return ['ok' => false, 'message' => 'One or more entries are too long. Please check the form and try again.'];
    }

    try {
        $token = info_pack_token($email);
    } catch (Throwable $exception) {
        return ['ok' => false, 'message' => 'We could not prepare your secure download. Please contact the practice directly.'];
    }
    $download_url = info_pack_base_url() . '/info-pack-download/?token=' . rawurlencode($token);
    $practice_body = "A new free info pack request was submitted.\n\nName: {$first} {$surname}\nEmail: {$email}\nCell: {$cell}\nInterest: {$interest}\n\nPrivate download link: {$download_url}\nThis link expires in seven days and is bound to the submitted email address.\n";
    $visitor_body = "Hi {$first},\n\nThank you for requesting the Dr Michael Wiggett Chiropractic free info pack. Your private download link is below:\n\n{$download_url}\n\nFor your privacy, the link will ask you to confirm the same email address used in your request. It expires in seven days.\n\nDr Michael Wiggett Chiropractic\n";

    $practice_sent = info_pack_send_mail(EMAIL, 'New free info pack request: ' . $first . ' ' . $surname, $practice_body, $email);
    $visitor_sent = info_pack_send_mail($email, 'Your private Dr Michael Wiggett info pack link', $visitor_body);
    if (!$practice_sent || !$visitor_sent) {
        error_log('Info-pack email delivery failed for ' . $email . '. Configure the PHP mail transport before production use.');
        return ['ok' => false, 'message' => 'Your details were not sent because the email service is not configured yet. Please contact the practice directly or try again later.'];
    }

    return ['ok' => true, 'message' => 'Your private download link has been emailed to you.'];
}

function info_pack_download_page(string $token): void
{
    $data = info_pack_token_payload($token);
    if ($data === null) {
        http_response_code(410);
        echo '<!doctype html><html lang="en-ZA"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Download link expired | ' . esc(SITE_SHORT) . '</title><link rel="stylesheet" href="/assets/style.css"></head><body><main class="download-page"><div class="download-card"><img src="' . LOGO_PATH . '" alt="' . esc(SITE_NAME) . '"><p class="kicker">PRIVATE DOWNLOAD</p><h1>This link has expired.</h1><p>Please request a new free info pack link from the practice.</p><a class="button button-accent" href="/free-info-pack/">Request a new link</a></div></main></body></html>';
        exit;
    }

    $error = '';
    $unlocked = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $entered = strtolower(trim((string) ($_POST['email'] ?? '')));
        if ($entered !== strtolower((string) $data['email'])) {
            $error = 'Please enter the same email address used when requesting the info pack.';
        } elseif (!is_file(info_pack_file())) {
            $error = 'The info pack is being prepared. Please contact the practice if you need assistance.';
        } else {
            $unlocked = true;
        }
    }

    if ($unlocked) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="dr-michael-wiggett-info-pack.pdf"');
        header('Content-Length: ' . (string) filesize(info_pack_file()));
        header('X-Content-Type-Options: nosniff');
        readfile(info_pack_file());
        exit;
    }

    echo '<!doctype html><html lang="en-ZA"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Private info pack download | ' . esc(SITE_SHORT) . '</title><link rel="icon" href="' . FAVICON_PATH . '" type="image/x-icon"><link rel="stylesheet" href="/assets/style.css"></head><body><main class="download-page"><div class="download-card"><img src="' . LOGO_PATH . '" alt="' . esc(SITE_NAME) . '"><p class="kicker">PRIVATE DOWNLOAD</p><h1>Your info pack is ready.</h1><p>Confirm the email address used for your request to unlock this private download.</p>' . ($error !== '' ? '<p class="form-error" role="alert">' . esc($error) . '</p>' : '') . '<form method="post"><label for="download-email">Email address</label><input id="download-email" name="email" type="email" autocomplete="email" required><button class="button button-accent" type="submit">Unlock my info pack ' . icon('arrow-up-right') . '</button></form><a class="download-back" href="/">Return to the website</a></div></main></body></html>';
    exit;
}
