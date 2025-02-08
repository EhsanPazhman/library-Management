<?php include 'layouts/header.php'; ?>
<body>
    <div class="container">
        <!-- Sidebar -->
        <?php include 'layouts/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <?php include "layouts/header2.php"; ?>
            <!-- Categories Section -->
             <?php include 'sections/categories.php' ?>
            <!-- Members Section -->
            <?php include 'sections/members.php' ?>
            <!-- Settings Section -->
            <?php include 'sections/settings.php' ?>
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
    <?php include "modals/add_book.php"; ?>
    <!-- Edit Book Modal -->
     <?php include "modals/edit_book.php"; ?>
    <!-- Add Category Modal -->
    <?php include "modals/add_category.php"; ?>
    <!-- Edit Category Modal -->
    <?php include "modals/Edit_category.php"; ?>
    <!-- Add Member Modal -->
     <?php include "modals/add_member.php"; ?>
</body>
</html>