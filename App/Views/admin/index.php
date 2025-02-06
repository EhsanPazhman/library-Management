<?php include 'layouts/header.php'; ?>
<body>
    <div class="container">
        <!-- Sidebar -->
        <?php include 'layouts/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header>
                <div class="search-bar">
                    <input type="text" placeholder="Search...">
                    <i class="fas fa-search"></i>
                </div>
                <div class="header-right">
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                    <div class="admin-profile">
                        <img src="https://ui-avatars.com/api/?name=Admin+User" alt="Admin">
                        <span>Admin User</span>
                    </div>
                </div>
            </header>

            <!-- Categories Section -->
            <section id="categories-section" class="content-section">
                <div class="section-header">
                    <h2 class="section-title">Categories</h2>
                    <a href="#add-category-modal" class="add-button">Add Category</a>
                </div>
                <div class="categories-grid">
                    <div class="category-card">
                        <h3>Fiction</h3>
                        <p>Novels, short stories, and other fictional works</p>
                    </div>
                    <div class="category-card">
                        <h3>Non-Fiction</h3>
                        <p>Educational and informative literature</p>
                    </div>
                    <div class="category-card">
                        <h3>Science Fiction</h3>
                        <p>Futuristic and scientific themed books</p>
                    </div>
                    <div class="category-card">
                        <h3>Mystery</h3>
                        <p>Detective stories and thriller novels</p>
                    </div>
                </div>
            </section>

            <!-- Members Section -->
            <section id="members-section" class="content-section">
                <div class="section-header">
                    <h2 class="section-title">Library Members</h2>
                    <a href="#add-member-modal" class="add-button">Add Member</a>
                </div>
                <div class="members-list">
                    <div class="member-item">
                        <img src="https://ui-avatars.com/api/?name=John+Doe" alt="John Doe" class="member-avatar">
                        <div class="member-info">
                            <h4>John Doe</h4>
                            <p>Student Member</p>
                        </div>
                    </div>
                    <div class="member-item">
                        <img src="https://ui-avatars.com/api/?name=Jane+Smith" alt="Jane Smith" class="member-avatar">
                        <div class="member-info">
                            <h4>Jane Smith</h4>
                            <p>Faculty Member</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings-section" class="content-section">
                <h2 class="section-title">Settings</h2>
                <div class="settings-section">
                    <div class="settings-group">
                        <h3>General Settings</h3>
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Library Name</h4>
                                <p>Change the name of your library</p>
                            </div>
                            <button class="btn btn-primary">Edit</button>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Email Notifications</h4>
                                <p>Configure email notification settings</p>
                            </div>
                            <button class="btn btn-primary">Configure</button>
                        </div>
                    </div>
                    <div class="settings-group">
                        <h3>System Settings</h3>
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Backup Database</h4>
                                <p>Create a backup of your library data</p>
                            </div>
                            <button class="btn btn-primary">Backup Now</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Dashboard section -->
            <div class="dashboard">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #e3f2fd;">
                            <i class="fas fa-book" style="color: #1976d2;"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Total Books</h3>
                            <p>2,547</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #e8f5e9;">
                            <i class="fas fa-users" style="color: #388e3c;"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Active Members</h3>
                            <p>847</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #fff3e0;">
                            <i class="fas fa-hand-holding" style="color: #f57c00;"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Books Borrowed</h3>
                            <p>185</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #fce4ec;">
                            <i class="fas fa-exclamation-circle" style="color: #c2185b;"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Overdue Returns</h3>
                            <p>23</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="recent-activities">
                    <h2>Recent Activities</h2>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon borrowed">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <div class="activity-details">
                                <h4>Book Borrowed</h4>
                                <p>"The Great Gatsby" borrowed by John Doe</p>
                                <span class="time">2 hours ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon returned">
                                <i class="fas fa-arrow-left"></i>
                            </div>
                            <div class="activity-details">
                                <h4>Book Returned</h4>
                                <p>"1984" returned by Jane Smith</p>
                                <span class="time">4 hours ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon new-member">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="activity-details">
                                <h4>New Member</h4>
                                <p>Sarah Johnson joined the library</p>
                                <span class="time">6 hours ago</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Books Table -->
                <div class="books-section">
                    <div class="section-header">
                        <h2>Recent Books</h2>
                        <a href="#add-book-modal" class="add-button">Add New Book</a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>The Great Gatsby</td>
                                    <td>F. Scott Fitzgerald</td>
                                    <td>Fiction</td>
                                    <td><span class="status borrowed">Borrowed</span></td>
                                    <td class="actions">
                                        <a href="#edit-book-modal" class="action-btn edit"><i class="fas fa-edit"></i></a>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>To Kill a Mockingbird</td>
                                    <td>Harper Lee</td>
                                    <td>Fiction</td>
                                    <td><span class="status available">Available</span></td>
                                    <td class="actions">
                                        <a href="#edit-book-modal" class="action-btn edit"><i class="fas fa-edit"></i></a>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1984</td>
                                    <td>George Orwell</td>
                                    <td>Science Fiction</td>
                                    <td><span class="status maintenance">Maintenance</span></td>
                                    <td class="actions">
                                        <a href="#edit-book-modal" class="action-btn edit"><i class="fas fa-edit"></i></a>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Book Modal -->
    <div id="add-book-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Book</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form>
                <div class="form-group">
                    <label for="book-title">Book Title</label>
                    <input type="text" id="book-title" required>
                </div>
                <div class="form-group">
                    <label for="book-author">Author</label>
                    <input type="text" id="book-author" required>
                </div>
                <div class="form-group">
                    <label for="book-category">Category</label>
                    <select id="book-category" required>
                        <option value="">Select Category</option>
                        <option value="fiction">Fiction</option>
                        <option value="non-fiction">Non-Fiction</option>
                        <option value="science-fiction">Science Fiction</option>
                        <option value="mystery">Mystery</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="book-isbn">ISBN</label>
                    <input type="text" id="book-isbn" required>
                </div>
                <div class="form-group">
                    <label for="book-description">Description</label>
                    <textarea id="book-description"></textarea>
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Book</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Book Modal -->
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

    <!-- Add Category Modal -->
    <div id="add-category-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Category</h2>
                <a href="#" class="close-modal">&times;</a>
            </div>
            <form>
                <div class="form-group">
                    <label for="category-name">Category Name</label>
                    <input type="text" id="category-name" required>
                </div>
                <div class="form-group">
                    <label for="category-description">Description</label>
                    <textarea id="category-description"></textarea>
                </div>
                <div class="form-actions">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Member Modal -->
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
</body>
</html>