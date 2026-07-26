<?php

class Book
{
    public string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function printTitle(): void
    {
        echo $this->title, PHP_EOL;
    }
}

$book1 = new Book("Clean Code");
$book2 = new Book("Refactoring");

$book1->printTitle();
$book2->printTitle();
