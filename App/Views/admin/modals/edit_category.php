<div id="edit-category-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Category</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form action="/dashboard/edit-category" method="POST">
            <input type="hidden" id="edit-category-id" name="category_id">
                <div class="form-group">
                    <label for="category-name">Category Name</label>
                    <input type="text" id="edit-category-name" name="category_name">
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
            let categoryId = this.getAttribute("data-id");
            let categoryName = this.getAttribute("data-category-name");
            document.getElementById("edit-category-id").value = categoryId;
            document.getElementById("edit-category-name").value = categoryName;
        });
    });
});

</script>