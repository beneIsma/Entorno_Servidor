<?php

class Book{
    //Para poder acceder desde el index a estos atributos ha de ser publicos.
    public String $isbn, $title, $author, $category;
    public bool $available;

    public function __construct($isbn, $title, $author, $category, $available){
        $this->isbn = $isbn;
        $this->title = $title;
        $this->author = $author;
        $this->category = $category;
        $this->available = $available;
    }

    public function markAsUnavailable() {
        if ($this->available === true) {
            $this->available = false;
        }
    }

    public function markAsAvailable() {
        $this->available = true;
    }
}