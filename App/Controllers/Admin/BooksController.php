<?php

namespace App\Controllers\Admin;

use Core\Request;
use App\Utils\Validator;
use App\Models\BookModel;
use App\Models\authorModel;
use App\Models\publisherModel;
use App\Models\CategoryModel;

class BooksController
{
    private $booksModel;
    private $authorsModel;
    private $publishersModel;
    private $categoriesModel;
    private $request;
    public function __construct()
    {
        $this->categoriesModel = new CategoryModel();
        $this->booksModel = new BookModel();
        $this->authorsModel = new authorModel();
        $this->publishersModel = new publisherModel();
        global $request;
        $this->request = $request;
    }
    public function index()
    {
        $books = $this->booksModel->getAllWithDetails();
        $authors = $this->authorsModel->findAll();
        $publishers = $this->publishersModel->findAll();
        $categories = $this->categoriesModel->findAll();
        return view('admin.sections.books', [
            'books' => $books,
            'authors' => $authors,
            'publishers' => $publishers,
            'categories' => $categories
        ]);
    }
    public function addBook()
    {
        if ($this->request->method() === 'post') {
            // STEP 1: گرفتن اطلاعات اصلی کتاب
            $data = [
                'title'          => trim($this->request->input('title')),
                'published_year' => trim($this->request->input('published_year')),
                'isbn'           => trim($this->request->input('isbn')),
            ];

            // STEP 2: رسیدگی به نویسنده (Author)
            $authorAction = $this->request->input('author_action');
            if ($authorAction === 'new') {
                $authorName = trim($this->request->input('new_author_name'));
                $birthDate  = $this->request->input('new_author_birth') ?: null;
                $deathDate  = $this->request->input('new_author_death') ?: null;

                $authorId = $this->authorsModel->insert([
                    'author_name' => $authorName,
                    'birth_date'  => $birthDate,
                    'death_date'  => $deathDate
                ]);
            } else {
                $authorId = (int) str_replace('existing-', '', $authorAction);
            }
            $data['author_id'] = $authorId;
            $data['author'] = $authorId; // برای اعتبارسنجی

            // STEP 3: رسیدگی به ناشر (Publisher)
            $publisherAction = $this->request->input('publisher_action');
            if ($publisherAction === 'new') {
                $publisherName = trim($this->request->input('new_publisher_name'));
                $contactInfo   = $this->request->input('new_publisher_contact') ?: null;

                $publisherId = $this->publishersModel->insert([
                    'publisher_name' => $publisherName,
                    'contact_info'   => $contactInfo
                ]);
            } else {
                $publisherId = (int) str_replace('existing-', '', $publisherAction);
            }
            $data['publisher_id'] = $publisherId;
            $data['publisher'] = $publisherId; // برای اعتبارسنجی

            // STEP 4: رسیدگی به دسته‌بندی (Category)
            $categoryAction = $this->request->input('category_action');
            if ($categoryAction === 'new') {
                $categoryName = trim($this->request->input('new_category_name'));
                $categoryId = $this->categoriesModel->insert([
                    'category_name' => $categoryName
                ]);
            } else {
                $categoryId = (int) str_replace('existing-', '', $categoryAction);
            }
            $data['category_id'] = $categoryId;
            $data['category'] = $categoryId; // برای اعتبارسنجی

            // STEP 5: اعتبارسنجی (Validation)
            $errors = Validator::validateBook($data);
            if (!empty($errors)) {
                return view('admin.sections.books', ['errors' => $errors, 'old' => $data]);
            }
            unset($data['author'], $data['publisher'], $data['category']);
            // STEP 6: ثبت کتاب
            $this->booksModel->insert($data);

            $_SESSION['success'] = "Book added successfully!";
            return $this->request->redirect('dashboard/books');
        }

        // اگر GET بود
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
    public function searchBook()
    {
        usleep(500000);
        if ($this->request->method() === 'post') {
            $keyword = trim($_POST['keyword'] ?? '');
            $searchedWord = $this->booksModel->search($keyword, ['title', 'author_id']);
            if (empty($searchedWord)) {
                echo "<div class='result-item'>Not Found...</div>";
                return;
            }
            foreach ($searchedWord as $word) {
                echo "<select class='result-item'>
                <option class='book-name'>" . $word->title . "</option>
                </select>";
                exit;
            }
        }
    }
}
