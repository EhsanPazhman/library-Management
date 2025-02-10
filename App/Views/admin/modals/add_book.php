<div id="add-book-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Book</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form>
                <div class="form-group">
                    <label for="book-title">Book Title</label>
                    <input type="text" id="book-title">
                </div>
                <div class="form-group">
                    <label for="book-author">Author</label>
                    <input type="text" id="book-author">
                </div>
                <div class="form-group">
                    <label for="book-publisher">Publisher</label>
                    <input type="text" id="book-publisher">
                </div>
                <div class="form-group">
                    <label for="book-published">Published Year</label>
                    <input type="text" id="book-published">
                </div>
                <div class="form-group">
                    <label for="book-category">Category</label>
                    <select id="book-category">
                        <option value="">Select Category</option>
                        <option value="fiction">Fiction</option>
                        <option value="non-fiction">Non-Fiction</option>
                        <option value="science-fiction">Science Fiction</option>
                        <option value="mystery">Mystery</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="book-isbn">ISBN</label>
                    <input type="text" id="book-isbn">
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Book</button>
                </div>
            </form>
        </div>
    </div>