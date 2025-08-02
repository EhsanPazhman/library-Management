<div id="add-book-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Book</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/add/book" method="POST">
            <!-- Book Title -->
            <div class="form-group">
                <label for="book-title">Book Title *</label>
                <input type="text" id="book-title" name="title" required>
            </div>

            <!-- Author Section -->
            <div class="form-group">
                <label>Author *</label>
                <select id="author-select" name="author_action" required>
                    <option value="">Select Author</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="existing-<?= $author->author_id ?>">
                            <?= htmlspecialchars($author->author_name) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="new">Add New Author</option>
                </select>

                <!-- New Author Fields -->
                <div id="new-author-fields" style="display: none;">
                    <div class="sub-form-group">
                        <label>Author Name *</label>
                        <input type="text" name="new_author_name">
                    </div>
                    <div class="sub-form-group">
                        <label>Birth Date</label>
                        <input type="date" name="new_author_birth">
                    </div>
                    <div class="sub-form-group">
                        <label>Death Date</label>
                        <input type="date" name="new_author_death">
                    </div>
                </div>
            </div>

            <!-- Publisher Section -->
            <div class="form-group">
                <label>Publisher *</label>
                <select id="publisher-select" name="publisher_action" required>
                    <option value="">Select Publisher</option>
                    <?php foreach ($publishers as $publisher): ?>
                        <option value="existing-<?= $publisher->publisher_id ?>">
                            <?= htmlspecialchars($publisher->publisher_name) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="new">Add New Publisher</option>
                </select>

                <!-- New Publisher Fields -->
                <div id="new-publisher-fields" style="display: none;">
                    <div class="sub-form-group">
                        <label>Publisher Name *</label>
                        <input type="text" name="new_publisher_name">
                    </div>
                    <div class="sub-form-group">
                        <label>Contact Info</label>
                        <textarea name="new_publisher_contact"></textarea>
                    </div>
                </div>
            </div>

            <!-- Category Section -->
            <div class="form-group">
                <label>Category *</label>
                <select id="category-select" name="category_action" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="existing-<?= $category->category_id ?>">
                            <?= htmlspecialchars($category->category_name) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="new">Add New Category</option>
                </select>

                <!-- New Category Field -->
                <div id="new-category-field" style="display: none;">
                    <div class="sub-form-group">
                        <label>New Category Name *</label>
                        <input type="text" name="new_category_name">
                    </div>
                </div>
            </div>

            <!-- Other Book Fields -->
            <div class="form-group">
                <label for="book-published">Published Year *</label>
                <input type="number" id="book-published" name="published_year" required>
            </div>
            <div class="form-group">
                <label for="book-isbn">ISBN *</label>
                <input type="text" id="book-isbn" name="isbn" required>
            </div>
            <div class="form-actions">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Book</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Author Toggle
    document.getElementById('author-select').addEventListener('change', function() {
        document.getElementById('new-author-fields').style.display = 
            this.value === 'new' ? 'block' : 'none';
    });

    // Publisher Toggle
    document.getElementById('publisher-select').addEventListener('change', function() {
        document.getElementById('new-publisher-fields').style.display = 
            this.value === 'new' ? 'block' : 'none';
    });

    // Category Toggle
    document.getElementById('category-select').addEventListener('change', function() {
        document.getElementById('new-category-field').style.display = 
            this.value === 'new' ? 'block' : 'none';
    });
});
</script>