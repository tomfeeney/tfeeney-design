<?php
declare(strict_types=1);

// This endpoint sends mail on the server. Keep private copy recipients in the
// host's CONTACT_SECONDARY_EMAIL setting, never in HTML or JavaScript.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.html#contact', true, 303);
    exit;
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function respond(string $title, string $message, int $status, bool $submitted = false): void
{
    http_response_code($status);
    $title = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $message = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="robots" content="noindex,nofollow"><title>' . $title . ' | Tom Feeney</title>';
    echo '<link rel="stylesheet" href="/css/bootstrap.min.css"><link rel="stylesheet" href="/css/styles.css">';
    if ($submitted) {
        echo '<script defer src="/js/analytics.js"></script>';
        echo '<script>document.addEventListener("DOMContentLoaded",function(){if(window.gtag)window.gtag("event","contact_submit",{contact_method:"form"})})</script>';
    }
    echo '</head>';
    echo '<body><main class="inquiry-section" style="min-height:100vh"><div class="container" style="max-width:42rem">';
    echo '<p class="inquiry-eyebrow">Project inquiry</p><h1>' . $title . '</h1><p>' . $message . '</p>';
    echo '<p><a class="hero-text-link" href="/index.html#contact">Return to the contact form</a></p>';
    echo '<p><a class="hero-text-link" href="mailto:tom@tfeeney-design.com">Email Tom directly</a></p>';
    echo '</div></main></body></html>';
    exit;
}

if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 12000) {
    respond('Message too long', 'Please shorten your message and try again.', 413);
}

foreach (['name', 'email', 'company', 'message', 'website'] as $field) {
    if (isset($_POST[$field]) && !is_string($_POST[$field])) {
        respond('Could not send your inquiry', 'Please check the form and try again.', 400);
    }
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');
$website = trim($_POST['website'] ?? '');

// A filled honeypot receives a generic response without mailing anyone.
if ($website !== '') {
    respond('Thanks for reaching out', 'Your inquiry has been received.', 200);
}

if ($name === '' || strlen($name) > 100 || preg_match('/[\r\n]/', $name)
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
    || strlen($company) > 120 || preg_match('/[\r\n]/', $company)
    || strlen($message) < 10 || strlen($message) > 5000) {
    respond('Could not send your inquiry', 'Please enter your name, a valid email address, and at least 10 characters about your project.', 400);
}

// Bound automated submissions without storing inquiry content or visitor IPs.
$rateFile = sys_get_temp_dir() . '/tfeeney-contact-' . hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
$handle = @fopen($rateFile, 'c+');
if ($handle === false || !flock($handle, LOCK_EX)) {
    respond('Could not send your inquiry', 'The form is temporarily unavailable. Please email me directly.', 503);
}
$now = time();
$stored = (string)stream_get_contents($handle);
$hits = array_values(array_filter(array_map('intval', explode(',', $stored)), static fn(int $hit): bool => $hit > $now - 3600));
if (count($hits) >= 5) {
    flock($handle, LOCK_UN);
    fclose($handle);
    respond('Please try again later', 'The form has received too many requests. Please email me directly if your inquiry is urgent.', 429);
}
$hits[] = $now;
rewind($handle);
ftruncate($handle, 0);
fwrite($handle, implode(',', $hits));
fflush($handle);
flock($handle, LOCK_UN);
fclose($handle);

$body = "New project inquiry from tfeeney-design.com\n\n"
    . "Name: {$name}\nEmail: {$email}\nCompany: " . ($company === '' ? 'Not provided' : $company)
    . "\n\nProject:\n{$message}\n";
$headers = [
    'From' => 'Tom Feeney Website <tom@tfeeney-design.com>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$secondary = trim((string)(getenv('CONTACT_SECONDARY_EMAIL') ?: ''));
if ($secondary !== '') {
    if (!filter_var($secondary, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $secondary)) {
        respond('Could not send your inquiry', 'The form is temporarily unavailable. Please email me directly.', 503);
    }
    $headers['Bcc'] = $secondary;
}

if (!function_exists('mail') || !mail('tom@tfeeney-design.com', 'New project inquiry', $body, $headers)) {
    respond('Could not send your inquiry', 'The form is temporarily unavailable. Please email me directly.', 503);
}

respond('Thanks for reaching out', 'Your inquiry was submitted. I’ll reply to the email address you provided.', 200, true);
