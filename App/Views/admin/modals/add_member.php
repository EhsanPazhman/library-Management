<div id="add-member-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Member</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form>
                <div class="form-group">
                    <label for="member-name">Full Name</label>
                    <input type="text" id="member-name" required>
                </div>
                <div class="form-group">
                    <label for="member-email">Email</label>
                    <input type="email" id="member-email" required>
                </div>
                <div class="form-group">
                    <label for="member-phone">Phone Number</label>
                    <input type="tel" id="member-phone" required>
                </div>
                <div class="form-group">
                    <label for="member-address">Address</label>
                    <textarea id="member-address"></textarea>
                </div>
                <div class="form-group">
                    <label for="member-type">Membership Type</label>
                    <select id="member-type" required>
                        <option value="">Select Type</option>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="regular">Regular</option>
                    </select>
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>