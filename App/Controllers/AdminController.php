<?php 
namespace App\Controllers;

class AdminController{
    public function __construct()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            die("Access denied! You do not have permission to access this page.");
        }
    }
        public function admin()
        {
            view('admin.index');
        }
        public function members()
        {
            view('admin.sections.members');
        }
        public function books()
        {
            view('admin.sections.books');
        }
        public function categories()
        {
            view('admin.sections.categories');
        }
}