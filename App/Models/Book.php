<?php
namespace App;
class Book{
    private $title;
    private $author;
    private $year;
    private $price;
    public function __construct($title, $author, $year, $price){
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->price = $price;
    }
    public function getTitle(){
        return $this->title;
    }
    public function getPrice(){
        return $this->price;
    }
    public function getAuthor(){
        return $this->author;
    }
    public function __toString(){
        return "Title: {$this->title}\n Author: {$this->author}\n Relase: {$this->year}\n Price: {$this->price}\n" ;
    }
}