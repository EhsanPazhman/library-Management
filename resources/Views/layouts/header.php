<?php
require_once __DIR__ . "/../../../app/Helpers/Url.php";
use App\Helpers\Url;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= Url::assets('css/style.css') ?>">
    <title>LibraryHub</title>
</head>
<body>
    <header>
        <nav>
            <div class="logo">LibraryHub</div>
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#books">Books</a></li>
                <li><a href="#categories">Categories</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>