<?php
namespace App;
class Library{
    private $books = [];
    public function addBook($book){
        $this->books[] = $book;
    }
    public function deleteBook($bookTitle){
      foreach ($this->books as $index => $book) {
            if ($book->getTitle() === $bookTitle) {
                unset($this->books[$index]);
                return "Book '$bookTitle' removed successfully.\n";
            }
        }
        return "Book {$bookTitle} Not found!\n";
    }
    public function searchBook($searchType){
        foreach ($this->books as $book) {
            if ($book->getTitle() === $searchType || $book->getAuthor() === $searchType) {
                echo "Your search results: {$searchType}\n";
            }
        }
    }
    public function booksList(){
        foreach ($this->books as $book) {
            echo $book;
        }
    }
}