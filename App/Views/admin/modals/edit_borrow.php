<div id="edit-borrow-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Borrowing</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/edit/borrowing" method="POST">
            <input type="hidden" id="edit-borrow-id" name="borrow_id">

            <div class="form-group">
                <label for="edit-user-name">User</label>
                <input type="text" id="edit-user-name" name="user_name" readonly>
            </div>

            <div class="form-group">
                <label for="edit-book-title">Book</label>
                <input type="text" id="edit-book-title" name="book_title" readonly>
            </div>

            <div class="form-group">
                <label for="edit-borrow-date">Borrow Date</label>
                <input type="date" id="edit-borrow-date" name="borrow_date">
            </div>

            <div class="form-group">
                <label for="edit-due-date">Due Date</label>
                <input type="date" id="edit-due-date" name="due_date">
            </div>

            <div class="form-group">
                <label for="edit-return-date">Return Date</label>
                <input type="date" id="edit-return-date" name="return_date">
            </div>

            <div class="form-group">
                <label for="edit-status">Status</label>
                <select id="edit-status" name="status">
                    <option value="borrowed">Borrowed</option>
                    <option value="returned">Returned</option>
                    <option value="overdue">Overdue</option>
                </select>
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
            document.getElementById("edit-borrow-id").value = this.getAttribute("data-id");
            document.getElementById("edit-user-name").value = this.getAttribute("data-user");
            document.getElementById("edit-book-title").value = this.getAttribute("data-book");
            document.getElementById("edit-borrow-date").value = this.getAttribute("data-borrow-date");
            document.getElementById("edit-due-date").value = this.getAttribute("data-due-date");
            document.getElementById("edit-return-date").value = this.getAttribute("data-return-date");
            document.getElementById("edit-status").value = this.getAttribute("data-status");
        });
    });
});
</script>
