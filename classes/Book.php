<?php

class Book {
  private $title;
  private $author;
  private $year;
  private $stock;

  public function __construct($title, $author, $year, $stock) {
    $this -> title = $title;
    $this -> author = $author;
    $this -> year = $year;
    $this -> stock = $stock;
  }

  public function getTitle() {
    return $this -> title;
  }

  public function getAuthor() {
    return $this -> author;
  }

  public function getYear() {
    return $this -> year;
  }

  public function getStock() {
    return $this -> stock;
  }

  public function checkAvailability() {
    return $this -> stock > 0;
  }
}