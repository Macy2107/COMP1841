<?php
// test_validation.php
// Data-driven white-box test: test cases are loaded from a table, then run in a loop.

// Shown at the CLI terminal
if (PHP_SAPI !== 'cli') {
    echo '<pre>';
}

// == Input Validation functions
function validateAdoption(array $in, ?array $pet): array {
    $errors = [];

    // Check adoption status
    if ($pet === null) {
        return ['pet' => 'Pet not found'];
    }
    if (strtolower($pet['status'] ?? '') === 'adopted') {
        return ['pet' => 'Pet already adopted'];
    }

    // Name length
    $name = trim($in['name'] ?? '');
    if ($name === '') {
        $errors['name'] = 'Name is required';
    } elseif (mb_strlen($name) > 100) {
        $errors['name'] = 'Name too long';
    }

    // Email validation
    $email = trim($in['email'] ?? '');
    if ($email === '') {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email';
    }

    // Message length
    $message = $in['message'] ?? '';
    if (mb_strlen($message) > 500) {
        $errors['message'] = 'Message too long';
    }

    return $errors;
}

// == Load Test Cases ==
$availablePet = ['id' => 1, 'status' => 'available'];
$adoptedPet   = ['id' => 2, 'status' => 'Adopted'];
$valid        = ['name' => 'Hello', 'email' => 'hello@example.com', 'message' => 'Hi'];

// Format TestCases as Lists
$testCases = [
    ['TC01', 'D1 true: pet does not exist',      $valid,                                         null,          ['pet']],
    ['TC02', 'D2 true: pet already adopted',     $valid,                                         $adoptedPet,   ['pet']],

    ['TC03', 'D3 true: name is empty',           array_merge($valid, ['name' => '']),            $availablePet, ['name']],
    ['TC04', 'D3 true: name is only spaces',     array_merge($valid, ['name' => '   ']),         $availablePet, ['name']],
    ['TC05', 'D4 true: name 101 characters',     array_merge($valid, ['name' => str_repeat('a', 101)]), $availablePet, ['name']],
    ['TC06', 'D4 edge: name 100 characters',     array_merge($valid, ['name' => str_repeat('a', 100)]), $availablePet, []],

    ['TC07', 'D5 true: email is empty',          array_merge($valid, ['email' => '']),           $availablePet, ['email']],
    ['TC08', 'D6 true: email "abc@"',            array_merge($valid, ['email' => 'abc@']),       $availablePet, ['email']],
    ['TC09', 'D6 true: email "abc.com"',         array_merge($valid, ['email' => 'abc.com']),    $availablePet, ['email']],
    ['TC10', 'D6 true: newline in email',        array_merge($valid, ['email' => "a@b.com\nBcc: x@y.com"]), $availablePet, ['email']],

    ['TC11', 'D7 true: message 501 characters',  array_merge($valid, ['message' => str_repeat('a', 501)]), $availablePet, ['message']],
    ['TC12', 'D7 edge: message 500 characters',  array_merge($valid, ['message' => str_repeat('a', 500)]), $availablePet, []],
    ['TC13', 'D7 false: message is empty',       array_merge($valid, ['message' => '']),         $availablePet, []],

    ['TC14', 'All false: everything valid',      $valid,                                         $availablePet, []],
    ['TC15', 'Missing keys in the input',        [],                                             $availablePet, ['name', 'email']],
    ['TC16', 'Three errors at once',             ['name' => '', 'email' => 'x', 'message' => str_repeat('a', 501)], $availablePet, ['name', 'email', 'message']],
];

// == Runner
$passed = 0;
$failed = 0;

printf("%-5s | %-34s | %-22s | %-22s | %s\n", 'ID', 'Test case', 'Expected errors', 'Actual errors', 'Result');
echo str_repeat('-', 105) . "\n";

foreach ($testCases as [$id, $title, $input, $pet, $expected]) {
    $actual = array_keys(validateAdoption($input, $pet));
    $ok     = ($actual === $expected);

    $ok ? $passed++ : $failed++;

    printf(
        "%-5s | %-34s | %-22s | %-22s | %s\n",
        $id,
        $title,
        $expected ? implode(',', $expected) : '(none)',
        $actual   ? implode(',', $actual)   : '(none)',
        $ok ? 'PASS' : 'FAIL'
    );
}

echo str_repeat('-', 105) . "\n";
echo "Total: " . count($testCases) . "   Passed: $passed   Failed: $failed\n";
exit($failed > 0 ? 1 : 0);