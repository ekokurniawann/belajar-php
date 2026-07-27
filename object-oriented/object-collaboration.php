<?php 

declare(strict_types=1);

// Program creates Book
class Book{
  public function __construct(
    private string $title,
  ){}

  public function title(): string{
    return $this->title;
  }
}

// BookPrinter only uses Book.
class BookPrinter{
  public function print(Book $book): void {
    echo $book->title(), PHP_EOL;
  }
}

$book = new Book("Clean Code");
$anotherBook = new Book("Refactoring");

$printer = new BookPrinter();

$printer->print($book);
$printer->print($anotherBook);

// BadBookPrinter creates Book itself.
// It now has two responsibilities:
// - create book 
// - print book
class BadBookPrinter{
  public function print(): void{
    $book = new Book("Cook");

    echo $book->title(),PHP_EOL;
  }
}

$badPrinter = new BadBookPrinter();

$badPrinter->print();

