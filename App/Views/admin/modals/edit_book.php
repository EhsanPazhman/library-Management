<div id="edit-book-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Book</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form>
                <div class="form-group">
                    <label for="edit-book-title">Book Title</label>
                    <input type="text" id="edit-book-title" value="The Great Gatsby" required>
                </div>
                <div class="form-group">
                    <label for="edit-book-author">Author</label>
                    <input type="text" id="edit-book-author" value="F. Scott Fitzgerald" required>
                </div>
                <div class="form-group">
                    <label for="edit-book-category">Category</label>
                    <select id="edit-book-category" required>
                        <option value="fiction" selected>Fiction</option>
                        <option value="non-fiction">Non-Fiction</option>
                        <option value="science-fiction">Science Fiction</option>
                        <option value="mystery">Mystery</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit-book-isbn">ISBN</label>
                    <input type="text" id="edit-book-isbn" value="978-0743273565" required>
                </div>
                <div class="form-group">
                    <label for="edit-book-description">Description</label>
                    <textarea id="edit-book-description">The Great Gatsby is a 1925 novel by American writer F. Scott Fitzgerald.</textarea>
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>