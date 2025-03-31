<?php

namespace App\Controllers\Admin;

use Core\Request;
use App\Utils\Validator;
use App\Models\BookModel;
use App\Models\CategoryModel;

class BooksController
{
    private $booksModel;
    private $categoriesModel;
    private $request;
    public function __construct()
    {
        $this->categoriesModel = new CategoryModel();
        $this->booksModel = new BookModel();
        global $request;
        $this->request = $request;
    }
    public function index()
    {
        $categories = $this->categoriesModel->findAll();
        $books = $this->booksModel->findAll();

        $data = [
            'categories' => $categories,
            'books' => $books,
        ];
        view('admin.sections.books', $data);
    }

    public function addBook()
    {
        if ($this->request->method() === 'post') {
            $data = [
                'title'   => trim($this->request->input('title')),
                'author'    => trim($this->request->input('author')),
                'publisher' => trim($this->request->input('publisher')),
                'published_year'  => trim($this->request->input('published_year')),
                'category'     => $this->request->input('category'),
                'isbn'         => $this->request->input('isbn')
            ];

            $errors = Validator::validateBook($data);
            if (!empty($errors)) {
                return view('admin.sections.books', ['errors' => $errors, 'old' => $data]);
            }

            $this->booksModel->insert($data);
            $_SESSION['success'] = "Book added successfully!";
            return $this->request->redirect('dashboard/books');
        }
        view('admin.sections.books');
    }
    public function editBook()
    {
        if ($this->request->method() === 'post') {
            $id = $this->request->input('book_id');
            if (!$id) {
                $_SESSION['error'] = "Book ID is required!";
                return $this->request->redirect('dashboard/books');
            }

            $data = [
                'title' => trim($this->request->input('title')),
                'author' => trim($this->request->input('author')),
                'publisher' => trim($this->request->input('publisher')),
                'published_year' => trim($this->request->input('published_year')),
                'category' => trim($this->request->input('category')),
                'isbn' => trim($this->request->input('isbn')),
            ];
            $errors = Validator::validateBook($data);
            if (!empty($errors)) {
                return view('admin.sections.books', ['errors' => $errors, 'old' => $data]);
            }
            $this->booksModel->update($id, $data);
            $_SESSION['success'] = "Book updated successfully!";
            return $this->request->redirect('dashboard/books');
        }
    }
    public function deleteBook()
    {
        $id = $this->request->get_route_param('id');
        $this->booksModel->delete($id);
        $_SESSION['success'] = "Book Successfully Deleted!";
        return $this->request->redirect('dashboard/books');
    }
}
