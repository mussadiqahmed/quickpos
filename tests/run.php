<?php
/**
 * QuickPOS — automated contact-form tests (plain PHP, no PHPUnit required).
 *
 * Run locally:   php tests/run.php
 * Exit code 0 = all passed, 1 = at least one failure (so CI fails on regression).
 *
 * Covers the required cases (Task #13.2): empty name, invalid email,
 * empty message, valid input accepted — plus a few edge cases.
 */

declare(strict_types=1);

require __DIR__ . '/../src/validate.php';

$passed = 0;
$failed = 0;

/** Assert that $cond is true, otherwise record a failure. */
function check(string $name, bool $cond): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "  PASS  {$name}\n";
    } else {
        $failed++;
        echo "  FAIL  {$name}\n";
    }
}

echo "QuickPOS contact-form tests\n---------------------------\n";

// 1. Empty name is rejected.
$r = validate_contact(['name' => '', 'email' => 'a@b.com', 'message' => 'Hello there team']);
check('empty name is rejected', $r['valid'] === false && isset($r['errors']['name']));

// 2. Invalid email is rejected.
$r = validate_contact(['name' => 'Ayesha', 'email' => 'not-an-email', 'message' => 'Hello there team']);
check('invalid email is rejected', $r['valid'] === false && isset($r['errors']['email']));

// 3. Empty message is rejected.
$r = validate_contact(['name' => 'Ayesha', 'email' => 'a@b.com', 'message' => '']);
check('empty message is rejected', $r['valid'] === false && isset($r['errors']['message']));

// 4. Valid input is accepted.
$r = validate_contact(['name' => 'Ayesha Khan', 'email' => 'ayesha@example.com', 'message' => 'I would like a demo of QuickPOS for my store.']);
check('valid input is accepted', $r['valid'] === true && $r['errors'] === []);

// 5. Missing keys entirely are treated as empty, not a PHP warning/crash.
$r = validate_contact([]);
check('missing keys are handled gracefully', $r['valid'] === false && count($r['errors']) === 3);

// 6. Whitespace-only fields are rejected (trimmed).
$r = validate_contact(['name' => '   ', 'email' => '   ', 'message' => '   ']);
check('whitespace-only fields are rejected', $r['valid'] === false && count($r['errors']) === 3);

// 7. Too-short message is rejected.
$r = validate_contact(['name' => 'Bilal', 'email' => 'b@b.com', 'message' => 'hi']);
check('too-short message is rejected', $r['valid'] === false && isset($r['errors']['message']));

// 8. Clean values are trimmed on success.
$r = validate_contact(['name' => '  Bilal  ', 'email' => '  b@example.com  ', 'message' => '  Please send pricing details.  ']);
check('valid values are trimmed', $r['valid'] === true && $r['clean']['name'] === 'Bilal');

// 9. Regression guard for QPOS-7: an email with no domain dot is rejected.
$r = validate_contact(['name' => 'Omar', 'email' => 'omar@localhost', 'message' => 'Please send pricing details.']);
check('email without a valid domain is rejected (QPOS-7 regression)', $r['valid'] === false && isset($r['errors']['email']));

echo "---------------------------\n";
echo "Passed: {$passed}  Failed: {$failed}\n";

exit($failed === 0 ? 0 : 1);
