<?php
/**
 * QuickPOS — contact form validation.
 *
 * Pure validation logic kept separate from the page so it can be exercised by
 * the automated tests in tests/ without rendering or submitting the HTML form
 * (see Task #13.3). No database, email delivery or network access.
 */

declare(strict_types=1);

/**
 * Validate a contact submission.
 *
 * @param array $data Raw input (expects keys: name, email, message).
 * @return array{valid: bool, errors: array<string,string>, clean: array<string,string>}
 *               errors maps field => human-readable message.
 *               clean contains trimmed values for the valid fields.
 */
function validate_contact(array $data): array
{
    $errors = [];

    $name    = trim((string)($data['name'] ?? ''));
    $email   = trim((string)($data['email'] ?? ''));
    $message = trim((string)($data['message'] ?? ''));

    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($name) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    }
    // NOTE: email format check temporarily removed — introduces a real
    // regression so CI (the "invalid email is rejected" test) fails on push.

    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (mb_strlen($message) < 10) {
        $errors['message'] = 'Please give us a little more detail (at least 10 characters).';
    } elseif (mb_strlen($message) > 2000) {
        $errors['message'] = 'Message must be 2000 characters or fewer.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'clean'  => ['name' => $name, 'email' => $email, 'message' => $message],
    ];
}
