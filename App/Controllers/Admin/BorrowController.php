<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;
use App\Models\BookModel;
use App\Models\BorrowingModel;
use App\Utils\Validator;

class BorrowController
{
    private $request;
    private $borrowingsModel;
    public function __construct()
    {
        global $request;
        $this->request = $request;
        $this->borrowingsModel = new BorrowingModel();
    }
    public function index()
    {
        $borrowings = $this->borrowingsModel->getWithDetails();
        $userModel = new UserModel();
        $bookModel = new BookModel();
        $users = $userModel->findAll();
        $books = $bookModel->findAll();
        $data = [
            'borrowings' => $borrowings,
            'users' => $users,
            'books' => $books
        ];
        view('admin.sections.borrowings', $data);
    }

    public function addBorrow()
    {
        if ($this->request->method() === 'post') {
            $data = [
                'user_id' => $this->request->input('user_id'),
                'book_title' => $this->request->input('book_title'),
                'borrow_date' => $this->request->input('borrow_date'),
                'return_date' => $this->request->input('return_date'),
                'status' => $this->request->input('status') ?? 'borrowed',
            ];                  
            $errors = Validator::validateBorrow($data);
            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
                return $this->request->redirect('dashboard/borrowings');
            }
            $insertedId = $this->borrowingsModel->insert($data);
            if ($insertedId) {
                $_SESSION['success'] = "Borrowing added successfully.";
            } else {
                $_SESSION['errors'][] = 'Failed to add borrowing. Please try again.';
            }
            return $this->request->redirect('dashboard/borrowings');
        } else {
            return $this->request->redirect('dashboard/borrowings');
        }
    }
}
