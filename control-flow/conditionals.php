<?php


declare(strict_types=1);

echo "=== IF ===", PHP_EOL;

$isLoggedIn = true;

if ($isLoggedIn) {
    echo "Welcome", PHP_EOL;
}

echo "Program Finished", PHP_EOL;

echo PHP_EOL;

echo "=== IF ELSE ===", PHP_EOL;

$isAdmin = false;

if ($isAdmin) {
    echo "Admin Panel", PHP_EOL;
} else {
    echo "Access Denied", PHP_EOL;
}

echo "Program Finished", PHP_EOL;

echo PHP_EOL;

echo "=== IF ELSEIF ELSE ===", PHP_EOL;

$score = 75;

if ($score >= 90) {
    echo "Grade A", PHP_EOL;
} elseif ($score >= 80) {
    echo "Grade B", PHP_EOL;
} elseif ($score >= 70) {
    echo "Grade C", PHP_EOL;
} else {
    echo "Grade D", PHP_EOL;
}

echo "Program Finished", PHP_EOL;

echo PHP_EOL;

echo "=== IF ELSEIF VS MULTIPLE IF ===", PHP_EOL;

$number = 75;

echo "--- if elseif ---", PHP_EOL;

if ($number >= 70) {
    echo ">= 70", PHP_EOL;
} elseif ($number >= 60) {
    echo ">= 60", PHP_EOL;
}

echo PHP_EOL;

echo "--- multiple if ---", PHP_EOL;

if ($number >= 70) {
    echo ">= 70", PHP_EOL;
}

if ($number >= 60) {
    echo ">= 60", PHP_EOL;
}
