<?php include __DIR__ . '/../layout/all.php'; ?>
<section id="categories-section" class="content-section">
    <div class="section-header">
        <h2 class="section-title">Categories</h2>
        <a href="#add-category-modal" class="add-button">Add Category</a>
    </div>
    <div class="categories-grid">
        <div class="category-card">
            <h3>Mystery</h3>
            <p>Detective stories and thriller novels</p>
            <a href="#edit-category-modal" class="action-btn edit"><i class="fas fa-edit"></i></a>
            <button class="action-btn delete"><i class="fas fa-trash"></i></button>
        </div>
    </div>
</section>
<!-- Add Category Modal -->
<?php include __DIR__ . "/../modals/add_category.php"; ?>
<!-- Edit Category Modal -->
<?php include __DIR__ . "/../modals/Edit_category.php"; ?>