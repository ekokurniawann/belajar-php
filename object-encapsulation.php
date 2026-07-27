<?php

declare(strict_types=1);

class Book
{
    /* public string $title; */
    private string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function rename(string $title): void
    {
        if ($title === '') {
            throw new InvalidArgumentException();
        }

        $this->title = $title;
    }

    public function title(): string
    {
        return $this->title;
    }
}

$book = new Book("Clean Code");

/* $book->title = ""; */
/* var_dump($book) */

$book->rename("");

$book->title();
