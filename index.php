<?php
/**
 * QuickPOS landing page + contact-form handler.
 *
 * Uses the POST / Redirect / GET pattern: a valid submission is flashed to the
 * session and the browser is redirected to thankyou.php, so a refresh never
 * re-submits. Invalid submissions re-render this page with messages and the
 * user's previous input (escaped). No database or email delivery is used.
 *
 * Page sections live in src/partials/ and map 1:1 to the six Jira Epics.
 */

declare(strict_types=1);

require __DIR__ . '/src/validate.php';

session_start();

$errors = [];
$old    = ['name' => '', 'email' => '', 'message' => ''];

// Only process the form on a genuine POST. A GET simply renders the page,
// which is the correct, safe response to an incorrect HTTP method here.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_contact($_POST);
    $old    = $result['clean'];

    if ($result['valid']) {
        // Simulate a successful submission — no email is sent, no data stored.
        $_SESSION['flash_name'] = $result['clean']['name'];
        header('Location: thankyou.php', true, 303);
        exit;
    }

    $errors = $result['errors'];
}

/** Escape a value for safe output in HTML. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$year = date('Y');
$partials = __DIR__ . '/src/partials';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickPOS — The point of sale that keeps the line moving</title>
    <meta name="description" content="QuickPOS is a fast, modern point-of-sale system for shops, cafes and restaurants. Ring up sales, track inventory and understand your customers in one place.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%2316A86B'/><text x='50' y='70' font-size='62' font-family='monospace' font-weight='bold' text-anchor='middle' fill='white'>Q</text></svg>">
</head>
<body>
<?php include "$partials/header.php"; ?>
<main>
    <?php include "$partials/hero.php"; ?>
    <?php include "$partials/features.php"; ?>
    <?php include "$partials/pricing.php"; ?>
    <?php include "$partials/contact.php"; ?>
</main>
<?php include "$partials/footer.php"; ?>
<script src="assets/app.js"></script>
</body>
</html>
