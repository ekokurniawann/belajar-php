<?php


declare(strict_types=1);

function changeBook(array &$book): void
{
    $book["title"] = "The Clean Coder";
}

$book = [
  "title" => "Clean Code",
  "author" => "Robert C. Martin",
];

changeBook($book);

echo $book["title"], PHP_EOL;
