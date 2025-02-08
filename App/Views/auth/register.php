<?php require_once __DIR__ . '/../layouts/header.php'; ?>
    <main class="auth-container">
        <div class="auth-card">
        <?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $fieldErrors): ?>
            <?php foreach ($fieldErrors as $error): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

            <h2>Create Account</h2>
            <form class="auth-form" action="/register" method="POST">
                <div class="form-group">
                    <label for="name">First Name</label>
                    <input type="text" name="first_name" id="name" placeholder="Enter your First name">
                </div>
                <div class="form-group">
                    <label for="name">Last Name</label>
                    <input type="text" id="name" name="last_name" placeholder="Enter your Last name">
                </div>
                <div class="form-group">
                    <label for="name">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter your Phone Number">
                </div>
                <div class="form-group">
                    <label for="email" >Email</label>
                    <input type="text" id="email" name="email" placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password">
                </div>
                <button type="submit" class="auth-button">Create Account</button>
            </form>
            <p class="auth-redirect">
                Already have an account? <a href="/login">Sign in</a>
            </p>
        </div>
    </main>
</body>
</html>