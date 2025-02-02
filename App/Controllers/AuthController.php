<?php
namespace App\Controllers;
use App\Utils\Validator;
use App\Models\UserModel;
class AuthController
{
    public function login()
    {
        view('login');
    }
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'first_name' => trim($_POST['first_name'] ?? ''),
                'last_name'  => trim($_POST['last_name'] ?? ''),
                'phone_number'  => trim($_POST['phone'] ?? ''),
                'email'      => trim($_POST['email'] ?? ''),
                'password'   => $_POST['password'] ?? ''
            ];
            $errors = Validator::validateRegister($data);
            if (!empty($errors)) {
                view('register', ['errors' => $errors, 'old' => $data]);
            }
            $user = new UserModel();
            $user->insert($data);
            $_SESSION['success'] = "Registration successful!";
            header("Location: /");
            exit;
        }
        view('register');
    }
}
