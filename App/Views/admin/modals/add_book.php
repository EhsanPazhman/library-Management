<div id="add-book-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Book</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/add-book" method="POST">
            <div class="form-group">
                <label for="book-title">Book Title</label>
                <input type="text" id="book-title" name="title">
            </div>
            <div class="form-group">
                <label for="book-author">Author</label>
                <input type="text" id="book-author" name="author">
            </div>
            <div class="form-group">
                <label for="book-publisher">Publisher</label>
                <input type="text" id="book-publisher" name="publisher">
            </div>
            <div class="form-group">
                <label for="book-published">Published Year</label>
                <input type="text" id="book-published" name="published_year">
            </div>
            <?php if (!empty($categories)): ?>
                <div class="form-group">
                    <label for="book-category">Category</label>
                    <select id="book-category" name="category">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->category_name ?>"><?= $category->category_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="book-isbn">ISBN</label>
                <input type="text" id="book-isbn" name="isbn">
            </div>
            <div class="form-actions">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Add Book</button>
            </div>
        </form>
    </div>
</div>
