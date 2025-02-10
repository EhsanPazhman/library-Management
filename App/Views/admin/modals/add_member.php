<div id="add-member-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Member</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form action="/dashboard/add-member" method="POST">
                <div class="form-group">
                    <label for="member-name">First Name</label>
                    <input type="text" id="member-name" name="first_name">
                </div>
                <div class="form-group">
                    <label for="member-name">Last Name</label>
                    <input type="text" id="member-name" name="last_name">
                </div>
                <div class="form-group">
                    <label for="member-email">Email</label>
                    <input type="text" id="member-email" name="email">
                </div>
                <div class="form-group">
                    <label for="member-phone">Phone Number</label>
                    <input type="tel" id="member-phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="member-type">Member Role</label>
                    <select id="member-type" name="role">
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="member-email">Password</label>
                    <input type="text" id="member-email" name="password">
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>