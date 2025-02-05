<?php
namespace App\Controllers;

use App\Utils\Validator;
use App\Models\UserModel;
use Core\Request;
class AuthController
{
    private $user;
    private $request;

    public function __construct()
    {
        $this->user = new UserModel();
        global $request;
        $this->request = $request;
    }

    public function login()
    {
        if ($this->request->method() == 'post') {
            $data = [
                'email'    => trim($this->request->input('email')),
                'password' => $this->request->input('password')
            ];
            $errors = Validator::validateLogin($data);
            if (!empty($errors)) {
                return view('login', ['errors' => $errors, 'old' => $data]);
            }
            $user = $this->user->findByEmail($data['email']);
            if (!$user || !password_verify($data['password'], $user['password'])) {
                $errors['email'][] = "Invalid email or password.";
                return view('login', ['errors' => $errors, 'old' => $data]);
            }
            $_SESSION['user'] = [
                'id'        => $user['id'],
                'name'      => $user['first_name'] . ' ' . $user['last_name'],
                'email'     => $user['email']
            ];
            $_SESSION['success'] = "Login successful!";
            return $this->request->redirect('/');
        }
        view('login');
    }
    public function logout()
    {
        session_unset();
        session_destroy();
        return $this->request->redirect('/login');
    }
    public function register()
    {
        if ($this->request->method() == 'post') {
            $data = [
                'first_name'    => trim($this->request->input('first_name')),
                'last_name'     => trim($this->request->input('last_name')),
                'phone_number'  => trim($this->request->input('phone')),
                'email'         => trim($this->request->input('email')),
                'password'      => $this->request->input('password')
            ];
            $errors = Validator::validateRegister($data);
            if (!empty($errors)) {
                return view('register', ['errors' => $errors, 'old' => $data]);
            }
            $this->user->createUser($data);
            $_SESSION['success'] = "Registration successful!";
            return $this->request->redirect('/');
        }
        view('register');
    }
}
