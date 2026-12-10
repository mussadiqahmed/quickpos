<?php
/**
 * Thank-you page shown after a valid contact submission (POST/Redirect/GET).
 * Reads a one-time flash value from the session; if reached directly without
 * submitting, it still renders sensibly.
 */

declare(strict_types=1);

session_start();

$name = '';
if (isset($_SESSION['flash_name'])) {
    $name = (string) $_SESSION['flash_name'];
    unset($_SESSION['flash_name']); // one-time use
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$greeting = $name !== '' ? 'Thanks, ' . e($name) . '.' : 'Thanks for reaching out.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanks — QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%2316A86B'/><text x='50' y='70' font-size='62' font-family='monospace' font-weight='bold' text-anchor='middle' fill='white'>Q</text></svg>">
</head>
<body>
<header class="site-header">
    <div class="wrap nav">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true">Q</span>
            <span class="brand-name">QuickPOS</span>
        </a>
    </div>
</header>

<main class="thanks">
    <div class="wrap thanks-card">
        <span class="thanks-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <h1><?= $greeting ?></h1>
        <p>Your message is in. In the real product we'd reply within a day with a demo booked on a counter like yours. For this student project, nothing was emailed or stored.</p>
        <a class="btn btn-primary" href="index.php">Back to the homepage</a>
    </div>
</main>
</body>
</html>
