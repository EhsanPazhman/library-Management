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

                    <button id="profile-button">Profile</button>

                    <div id="profile-container">
                        <h2>User Profile</h2>
                        <div id="user-info">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user']['name'] ?? 'Guest'); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email'] ?? 'Unknown'); ?></p>
                            <?php if ($_SESSION['user']['role'] == 'admin') {
                                echo '<a id="logout-link" href="/admin-panel">admin-panel</a>';
                            } ?>
                        </div>
                        <a id="logout-link" href="/logout">Logout</a>
                    </div>
                    <script>
                        document.getElementById('profile-button').addEventListener('click', function() {
                            var profileContainer = document.getElementById('profile-container');
                            profileContainer.style.display = (profileContainer.style.display === 'none' || profileContainer.style.display === '') ? 'block' : 'none';
                        });
                    </script>

                <?php endif; ?>
            </ul>
        </nav>
    </header>