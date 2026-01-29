<?php

// Enable static typing, similar to TypeScript's strict mode.
// Use static typing to catch type errors early and improve code reliability.
declare(strict_types=1);

// Type declaration

// Parameters
function add(int $a, int $b): int
{
    return $a + $b;
}
$result = add(1, 2);
echo 'Result: '.$result.'<br>';

function greet(string $name): void
{
    echo "Hello, {$name}!<br>";
}
greet('John Doe');
// greet(5); // ❌ Throws a TypeError when `declare(strict_types=1)` is enabled

function hey(string $name): string
{
    return "Hey, {$name}!";
}
$message = hey('Mary Jane');
echo $message.'<br>';

function getUser(?int $id): ?string
{
    if ($id === null) {
        return null;
    }

    return "User: {$id}";
}
$user = getUser(1);
echo $user.'<br>';

$null_user = getUser(null);
echo $null_user.'<br>';
var_dump($null_user);
