    <?php include 'layouts/header.php'; ?>
    <main>
        <!-- Hero Section -->
        <section class="hero" id="home">
            <?php
            if (!empty($_SESSION['success'])) {
                echo '<div class="flash-message">' . htmlspecialchars($_SESSION['success']) . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            <h1>Welcome to LibraryHub</h1>
            <p>Discover thousands of books, from classics to contemporary bestsellers. Your next great read is waiting for you.</p>
        </section>

        <!-- Books Section -->
        <section id="books">
            <h2 class="section-title">Featured Books</h2>
            <div class="books-grid">
                <!-- Book 1 -->
                <div class="book-card">
                    <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f" alt="Book cover" class="book-cover">
                    <div class="book-info">
                        <h3 class="book-title">The Great Gatsby</h3>
                        <p class="book-author">F. Scott Fitzgerald</p>
                        <p class="book-description">A story of decadence and excess, Gatsby explores the darker aspects of the American Dream.</p>
                        <div class="book-meta">
                            <span>Fiction</span>
                            <span>4.5 ★</span>
                        </div>
                    </div>
                </div>

                <!-- Book 2 -->
                <div class="book-card">
                    <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e" alt="Book cover" class="book-cover">
                    <div class="book-info">
                        <h3 class="book-title">Pride and Prejudice</h3>
                        <p class="book-author">Jane Austen</p>
                        <p class="book-description">A classic tale of love, marriage, and social status in Georgian England.</p>
                        <div class="book-meta">
                            <span>Classic</span>
                            <span>4.7 ★</span>
                        </div>
                    </div>
                </div>

                <!-- Book 3 -->
                <div class="book-card">
                    <img src="https://images.unsplash.com/photo-1589998059171-988d887df646" alt="Book cover" class="book-cover">
                    <div class="book-info">
                        <h3 class="book-title">1984</h3>
                        <p class="book-author">George Orwell</p>
                        <p class="book-description">A dystopian social science fiction that explores surveillance and totalitarianism.</p>
                        <div class="book-meta">
                            <span>Sci-Fi</span>
                            <span>4.8 ★</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="categories" id="categories">
            <h2>Browse by Category</h2>
            <div class="category-grid">
                <div class="category-card">
                    <div class="category-icon">📚</div>
                    <h3 class="category-name">Fiction</h3>
                    <p class="category-count">1,234 books</p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🎭</div>
                    <h3 class="category-name">Drama</h3>
                    <p class="category-count">856 books</p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🔬</div>
                    <h3 class="category-name">Science</h3>
                    <p class="category-count">1,567 books</p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🎨</div>
                    <h3 class="category-name">Art</h3>
                    <p class="category-count">943 books</p>
                </div>
            </div>
        </section>
    </main>
    <?php require_once 'layouts/footer.php' ?>