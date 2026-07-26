<?php


declare(strict_types=1);

// An if statement executes its block only when the condtion is true.

$isLoggedIn = true;

if ($isLoggedIn) {
    echo "Welcome", PHP_EOL;
}

echo "Finished", PHP_EOL;

// Compare if/elseif with mutliple if statements.

$number = 75;

if ($number >= 70) {
    echo ">= 70", PHP_EOL;
} elseif ($number >= 60) {
    echo ">= 60", PHP_EOL;
}

echo PHP_EOL;

if ($number >= 70) {
    echo ">= 70", PHP_EOL;
}

if ($number >= 60) {
    echo ">= 60", PHP_EOL;
}
