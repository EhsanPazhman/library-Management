<div id="edit-member-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Member</h2>
            <a href="#" class="close-modal">&times;</a>
        </div>
        <form action="/dashboard/edit/member" method="POST">
            <input type="hidden" id="edit-member-id" name="user_id">

            <div class="form-group">
                <label for="edit-member-first-name">First Name</label>
                <input type="text" id="edit-member-first-name" name="first_name">
            </div>

            <div class="form-group">
                <label for="edit-member-last-name">Last Name</label>
                <input type="text" id="edit-member-last-name" name="last_name">
            </div>

            <div class="form-group">
                <label for="edit-member-email">Email</label>
                <input type="text" id="edit-member-email" name="email">
            </div>

            <div class="form-group">
                <label for="edit-member-phone">Phone Number</label>
                <input type="text" id="edit-member-phone" name="phone_number">
            </div>

            <div class="form-group">
                <label for="edit-member-role">Member Role</label>
                <select id="edit-member-role" name="role">
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit-member-password">Password</label>
                <input type="text" id="edit-member-password" name="password">
                <small>Leave empty if you don't want to change the password.</small>
            </div>

            <div class="form-actions">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Member</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".action-btn.edit").forEach(button => {
            button.addEventListener("click", function() {
                let userId = this.getAttribute("data-id");
                let firstName = this.getAttribute("data-first-name");
                let lastName = this.getAttribute("data-last-name");
                let email = this.getAttribute("data-email");
                let phone = this.getAttribute("data-phone");
                let role = this.getAttribute("data-role");

                document.getElementById("edit-member-id").value = userId;
                document.getElementById("edit-member-first-name").value = firstName;
                document.getElementById("edit-member-last-name").value = lastName;
                document.getElementById("edit-member-email").value = email;
                document.getElementById("edit-member-phone").value = phone;
                document.getElementById("edit-member-role").value = role;
            });
        });
    });
</script>