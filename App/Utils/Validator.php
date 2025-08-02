<?php

namespace App\Utils;

use App\Models\UserModel;

class Validator
{
    public static function validateBook($data)
    {
        $errors = [];
        if (empty($data['title'])) {
            $errors['title'][] = "title is required.";
        } 
        if (empty($data['author'])) {
            $errors['author'][] = "author is required.";
        }
        if (empty($data['publisher'])) {
            $errors['publisher'][] = "publisher is required.";
        }
        if (empty($data['published_year'])) {
            $errors['published_year'][] = "published_year is required.";
        }
        if (empty($data['category'])) {
            $errors['category'][] = "category is required.";
        }
        if (empty($data['isbn'])) {
            $errors['isbn'][] = "isbn is required.";
        }

        return $errors;
    }
    public static function validateCategory($data)
    {
        $errors = [];
        if (empty($data['category_name'])) {
            $errors['category_name'][] = 'Category name is required';
        }
        return $errors;
    }
    public static function validateRegister($data)
    {
        $errors = [];

        // Validate First Name
        if (empty($data['first_name'])) {
            $errors['first_name'][] = "First name is required.";
        } elseif (strlen($data['first_name']) < 2) {
            $errors['first_name'][] = "First name must be at least 2 characters.";
        }

        // Validate Last Name
        if (empty($data['last_name'])) {
            $errors['last_name'][] = "Last name is required.";
        } elseif (strlen($data['last_name']) < 2) {
            $errors['last_name'][] = "Last name must be at least 2 characters.";
        }

        // Validate Email
        if (empty($data['email'])) {
            $errors['email'][] = "Email is required.";
        } elseif (!self::validateEmail($data['email'])) {
            $errors['email'][] = "Invalid email format.";
        } else {
            $userModel = new UserModel();
            if ($userModel->existsByEmail($data['email'])) {
                $errors['email'][] = "Email is already taken.";
            }
        }

        // Validate Phone Number
        if (empty($data['phone_number'])) {
            $errors['phone_number'][] = "Phone number is required.";
        } elseif (!preg_match('/^07[0-9]{8}$/', $data['phone_number'])) {
            $errors['phone_number'][] = "Invalid phone number format. It should start with '07' and have 10 digits.";
        } else {
            $userModel = new UserModel();
            if ($userModel->existsByPhone($data['phone_number'])) {
                $errors['phone_number'][] = "Phone number is already registered.";
            }
        }

        // Validate Password
        if (empty($data['password'])) {
            $errors['password'][] = "Password is required.";
        } elseif (strlen($data['password']) < 6) {
            $errors['password'][] = "Password must be at least 6 characters.";
        }

        return $errors;
    }
    public static function validateBorrow($data)
{
    $errors = [];

    if (empty($data['user_id'])) {
        $errors['user_id'][] = "User is required.";
    }

    if (empty($data['book_title'])) {
        $errors['book_title'][] = "Book is required.";
    }

    if (empty($data['borrow_date'])) {
        $errors['borrow_date'][] = "Borrow date is required.";
    }

    if (empty($data['return_date'])) {
        $errors['return_date'][] = "Due date is required.";
    }

    if (!in_array($data['status'], ['borrowed', 'returned'])) {
        $errors['status'][] = "Invalid status.";
    }

    return $errors;
}


    public static function validateLogin($data)
    {
        $errors = [];

        // Validate Email
        if (empty($data['email'])) {
            $errors['email'][] = "Email is required.";
        } elseif (!self::validateEmail($data['email'])) {
            $errors['email'][] = "Invalid email format.";
        }

        // Validate Password
        if (empty($data['password'])) {
            $errors['password'][] = "Password is required.";
        }

        return $errors;
    }

    public static function validateCredentials($email, $password)
    {
        $errors = [];

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $errors['email'][] = "Invalid email or password.";
        }

        return [$errors, $user];
    }

    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    public static function validateEdit($data)
    {
        $errors = [];

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        }

        if (!empty($data['phone_number']) && !preg_match('/^\d{10,15}$/', $data['phone_number'])) {
            $errors['phone_number'] = "Invalid phone number.";
        }

        return $errors;
    }
}
