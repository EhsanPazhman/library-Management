<?php
namespace App\Controllers\Admin;

use App\Models\BookModel;

class BooksController {
    private $booksModel;
    private $request;
    public function __construct()
    {
     $this->booksModel = new BookModel();
     global $request;
     $this->request = $request;   
    }
    public function index() {
        $books = $this->booksModel->findAll();
        $data = [
            'books' => $books,
        ];
        view('admin.sections.books', $data);
    }
}
