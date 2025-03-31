<div id="edit-book-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Book</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/edit/book" method="POST">
            <input type="hidden" id="edit-book-id" name="book_id">
            <div class="form-group">
                <label for="edit-book-title">Book Title</label>
                <input type="text" id="edit-book-title" name="title">
            </div>
            <div class="form-group">
                <label for="edit-book-author">Author</label>
                <input type="text" id="edit-book-author" name="author">
            </div>
            <div class="form-group">
                <label for="edit-book-publisher">Publisher</label>
                <input type="text" id="edit-book-publisher" name="publisher">
            </div>
            <div class="form-group">
                <label for="edit-book-published">Published Year</label>
                <input type="text" id="edit-book-published" name="published_year">
            </div>
            <div class="form-group">
                <label for="edit-book-category">Category</label>
                <select id="edit-book-category" name="category">
                    <option value="">Select Category</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->category_name ?>"><?= $category->category_name ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="edit-book-isbn">ISBN</label>
                <input type="text" id="edit-book-isbn" name="isbn">
            </div>
            <div class="form-actions">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".action-btn.edit").forEach(button => {
        button.addEventListener("click", function () {
            let book_id  = this.getAttribute("data-id");
            let title = this.getAttribute("data-title");
            let author = this.getAttribute("data-author");
            let publisher = this.getAttribute("data-publisher");
            let published_year = this.getAttribute("data-published_year");
            let category = this.getAttribute("data-category");
            let isbn = this.getAttribute("data-isbn");
            document.getElementById("edit-book-id").value = book_id;
            document.getElementById("edit-book-title").value = title;
            document.getElementById("edit-book-author").value = author;
            document.getElementById("edit-book-publisher").value = publisher;
            document.getElementById("edit-book-published").value = published_year;
            document.getElementById("edit-book-category").value = category;
            document.getElementById("edit-book-isbn").value = isbn;
        });
    });
});

</script>
