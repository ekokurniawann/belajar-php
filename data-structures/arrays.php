<?php


declare(strict_types=1);

$book = [
  "Clean Code",
  "Robert C. Martin",
  464,
];

echo $book[0], PHP_EOL;
echo $book[1], PHP_EOL;
echo $book[2], PHP_EOL;

$copy = $book;

$copy[0] = "The Clean Coder";

echo "Book:", PHP_EOL;
echo $book[0], PHP_EOL;

echo "Copy:", PHP_EOL;
echo $copy[0], PHP_EOL;
