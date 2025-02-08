<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<main class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Sign in to continue to LibraryHub</p>
        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $error): ?>
                        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form class="auth-form" action="/login" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password">
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox">
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>
            <button type="submit" class="auth-button">Sign In</button>
        </form>

        <p class="auth-redirect">
            Don't have an account? <a href="/register">Sign up</a>
        </p>
    </div>
</main>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>