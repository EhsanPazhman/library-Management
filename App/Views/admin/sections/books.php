<?php include __DIR__ . '/../layout/all.php'; ?>
<?php include __DIR__ . '/../../errors/flash-errors.php'; ?>
<div class="books-section">
    <div class="section-header">
        <h2>Recent Books</h2>
        <a href="#add-book-modal" class="add-button">Add New Book</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Publisher</th>
                    <th>Published Year</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= $book->title ?></td>
                            <td><?= $book->author ?></td>
                            <td><?= $book->publisher ?></td>
                            <td><?= $book->published_year ?></td>
                            <td><?= $book->category ?></td>
                            <td class="actions">
                                <a href="#edit-book-modal" class="action-btn edit"
                                    data-id="<?= htmlspecialchars($book->book_id, ENT_QUOTES, 'UTF-8') ?>"
                                    data-title="<?= htmlspecialchars($book->title, ENT_QUOTES, 'UTF-8') ?>"
                                    data-author="<?= htmlspecialchars($book->author, ENT_QUOTES, 'UTF-8') ?>"
                                    data-publisher="<?= htmlspecialchars($book->publisher, ENT_QUOTES, 'UTF-8') ?>"
                                    data-published_year="<?= htmlspecialchars($book->published_year, ENT_QUOTES, 'UTF-8') ?>"
                                    data-category="<?= htmlspecialchars($book->category, ENT_QUOTES, 'UTF-8') ?>"
                                    data-isbn="<?= htmlspecialchars($book->isbn, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fas fa-edit"></i></a>
                                <form action="delete/book/<?= $book->book_id ?>" method="POST">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                </form>
                                </form>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Add Book Modal -->
<?php include __DIR__ . "/../modals/add_book.php"; ?>
<!-- Edit Book Modal -->
<?php include __DIR__ . "/../modals/edit_book.php"; ?>