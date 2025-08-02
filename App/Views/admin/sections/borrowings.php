<?php include __DIR__ . '/../layout/all.php'; ?>
<?php include __DIR__ . '/../../errors/flash-errors.php'; ?>

<section id="borrowings-section" class="content-section">
    <div class="section-header">
        <h2 class="section-title">Borrowings</h2>
        <a href="#add-borrow-modal" class="add-button">New Borrow</a>
    </div>

    <div class="categories-grid">
        <?php if (!empty($borrowings)): ?>
            <?php foreach ($borrowings as $borrow): ?>
                <div class="category-card">
                    <h3><?= htmlspecialchars($borrow->first_name) ?></h3>
                    <p><strong>Book:</strong> <?= $borrow->book_title ?></p>
                    <p><strong>Borrowed Date:</strong> <?= $borrow->borrow_date ?></p>
                    <p><strong>Return Date:</strong> <?= $borrow->return_date ?></p>
                    <p><strong>Status:</strong> <?= ucfirst($borrow->status) ?></p>

                    <a href="#edit-borrow-modal" class="action-btn edit"
                        data-id="<?= $borrow->borrow_id ?>"
                        data-user-id="<?= $borrow->first_name ?>"
                        data-book-id="<?= $borrow->book_title ?>"
                        data-borrow-date="<?= $borrow->borrow_date ?>"
                        data-due-date="<?= $borrow->return_date ?>"
                        data-status="<?= $borrow->status ?>">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form action="delete/borrow/<?= $borrow->borrow_id ?>" method="POST">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<!-- Add Borrow Modal -->
<?php include __DIR__ . "/../modals/add_borrow.php"; ?>
<!-- Edit Borrow Modal -->
<?php include __DIR__ . "/../modals/edit_borrow.php"; ?>