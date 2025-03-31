<?php include __DIR__ . '/../layout/all.php'; ?>
<?php include __DIR__ . '/../../errors/flash-errors.php'; ?>
<section id="categories-section" class="content-section">
    <div class="section-header">
        <h2 class="section-title">Categories</h2>
        <a href="#add-category-modal" class="add-button">Add Category</a>
    </div>
    <div class="categories-grid">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <h3><?= $category->category_name ?></h3>
                    <a href="#edit-category-modal" class="action-btn edit"
                        data-id="<?= $category->category_id ?>"
                        data-category-name="<?= htmlspecialchars($category->category_name, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fas fa-edit"></i></a>
                        <form action="delete/category/<?= $category->category_id ?>" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                </form>
                </div>
        <?php endforeach;
        endif; ?>
    </div>
</section>
<!-- Add Category Modal -->
<?php include __DIR__ . "/../modals/add_category.php"; ?>
<!-- Edit Category Modal -->
<?php include __DIR__ . "/../modals/Edit_category.php"; ?>