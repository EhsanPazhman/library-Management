<?php

namespace App\Controllers\Admin;

use App\Utils\Validator;
use App\Models\CategoryModel;

class CategoriesController
{
    private $request;
    private $categoriesModel;
    public function __construct()
    {
        $this->categoriesModel = new CategoryModel();
        global $request;
        $this->request = $request;
    }
    public function index()
    {
        $categories = $this->categoriesModel->findAll();
        $data = [
            'categories' => $categories,
        ];
        view('admin.sections.categories', $data);
    }
    public function addCategory()
    {
        if ($this->request->method() === 'post') {
            $data = ['category_name' => trim($this->request->input('category_name'))];
        }
        $errors = Validator::validateCategory($data);
        if (!empty($errors)) {
            return view('admin.sections.categories', ['errors' => $errors, 'old' => $data]);
        }
        $this->categoriesModel->insert($data);
        $_SESSION['success'] = "Category added successfully!";
        return $this->request->redirect('dashboard/categories');
    }
    public function editCategory()
    {
        if ($this->request->method() === 'post') {
            $id = $this->request->input('category_id');
            if (!$id) {
                $_SESSION['error'] = "Category ID is required!";
                return $this->request->redirect('dashboard/categories');
            }
            $data = ['category_name' => trim($this->request->input('category_name'))];
        }
        $errors = Validator::validateCategory($data);
        if (!empty($errors)) {
            return view('admin.sections.categories', ['errors' => $errors, 'old' => $data]);
        }
        $this->categoriesModel->update($id, $data);
        $_SESSION['success'] = "Category edited successfully!";
        return $this->request->redirect('dashboard/categories');
    }
    public function deleteCategory()
    {
        $id = $this->request->get_route_param('id');
        $this->categoriesModel->delete($id);
        $_SESSION['success'] = "Category Successfully Deleted!";
        return $this->request->redirect('dashboard/categories');
    }
}
