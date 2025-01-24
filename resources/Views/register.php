<?php require_once 'layouts/header.php'; ?>
    <main class="auth-container">
        <div class="auth-card">
            <h2>Create Account</h2>
            <p class="auth-subtitle">Join LibraryHub today</p>
            
            <form class="auth-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" required placeholder="Create a password">
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" required placeholder="Confirm your password">
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" required>
                        <span>I agree to the Terms of Service and Privacy Policy</span>
                    </label>
                </div>

                <button type="submit" class="auth-button">Create Account</button>
            </form>

            <p class="auth-redirect">
                Already have an account? <a href="login.html">Sign in</a>
            </p>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="contact-section">
                <h3>Contact Us</h3>
                <div class="social-links">
                    <a href="https://twitter.com/libraryhub" class="social-link">Twitter</a>
                    <a href="https://facebook.com/libraryhub" class="social-link">Facebook</a>
                    <a href="https://instagram.com/libraryhub" class="social-link">Instagram</a>
                    <a href="mailto:contact@libraryhub.com" class="social-link">Email</a>
                </div>
            </div>
            <p>&copy; 2024 LibraryHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>