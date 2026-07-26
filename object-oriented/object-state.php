<?php


class Book
{
    public string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }
}

$book1 = new Book("Clean Code");
$book2 = new Book("Refactoring");

var_dump($book1);
var_dump($book2);
