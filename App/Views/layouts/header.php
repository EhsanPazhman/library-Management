<?php
require_once __DIR__ . "/../../../helpers/url-helpers.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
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
                <?php if (empty($_SESSION['user'])): ?>
                    <li><a href="/login">Login</a></li>
                    <li><a href="/register">Register</a></li>
                <?php else: ?>
                    <li><a href="/logout">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>