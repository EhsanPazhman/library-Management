<?php include __DIR__ . '/../layout/all.php'; ?>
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
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>The Great Gatsby</td>
                    <td>F. Scott Fitzgerald</td>
                    <td>Fiction</td>
                    <td><span class="status borrowed">Borrowed</span></td>
                    <td class="actions">
                        <a href="#edit-book-modal" class="action-btn edit"><i class="fas fa-edit"></i></a>
                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<!-- Add Book Modal -->
<?php include __DIR__ . "/../modals/add_book.php"; ?>
<!-- Edit Book Modal -->
<?php include __DIR__ . "/../modals/edit_book.php"; ?>