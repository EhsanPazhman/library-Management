<?php include __DIR__ . '/../layout/all.php'; ?>
<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $fieldErrors): ?>
            <?php foreach ($fieldErrors as $error): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="flash-message"><?= ($_SESSION['success']) ?? null ?></div>
<?php
    unset($_SESSION['success']);
endif;
?>
<section id="categories-section" class="content-section">
    <div class="section-header">
        <h2 class="section-title">Categories</h2>
        <a href="#add-category-modal" class="add-button">Add Category</a>
    </div>
    <div class="categories-grid">
        <?php foreach ($categories as $category): ?>
            <div class="category-card">
                <h3><?= $category->category_name ?></h3>
                <a href="#edit-category-modal" class="action-btn edit"
                        data-id="<?= $category->category_id ?>"
                        data-category-name="<?= htmlspecialchars($category->category_name, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fas fa-edit"></i></a>
                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<!-- Add Category Modal -->
<?php include __DIR__ . "/../modals/add_category.php"; ?>
<!-- Edit Category Modal -->
<?php include __DIR__ . "/../modals/Edit_category.php"; ?>