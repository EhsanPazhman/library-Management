<section class="hero" id="home">
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="flash-message"><?= ($_SESSION['success']) ?></div>
    <?php
        unset($_SESSION['success']);
    endif;
    ?>
    <h1>Welcome to LibraryHub</h1>
    <p>Discover thousands of books, from classics to contemporary bestsellers. Your next great read is waiting for you.</p>
</section>