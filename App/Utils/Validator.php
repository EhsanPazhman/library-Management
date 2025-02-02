<?php
namespace App\Utils;
class Validator {
    public static function validateRegister($data) {
        $errors = [];
     // Validate First Name
     if (empty($data['first_name'])) {
        $errors['first_name'] = "First name is required.";
    } elseif (strlen($data['first_name']) < 2) {
        $errors['first_name'] = "First name must be at least 2 characters.";
    }
    
    // Validate Last Name
    if (empty($data['last_name'])) {
        $errors['last_name'] = "Last name is required.";
    } elseif (strlen($data['last_name']) < 2) {
        $errors['last_name'] = "Last name must be at least 2 characters.";
    }
    
    // Validate Email
    if (empty($data['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }
    
    // Validate Phone Number
    if (empty($data['phone_number'])) {
        $errors['phone_number'] = "Phone number is required.";
    }
    
    // Validate Password
    if (empty($data['password'])) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($data['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }
        return $errors;
    }
}
