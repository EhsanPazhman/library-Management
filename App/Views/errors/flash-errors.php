<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $fieldErrors): ?>
            <?php foreach ($fieldErrors as $error): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="flash-message"><?= ($_SESSION['success']) ?? null ?></div>
<?php
    unset($_SESSION['success']);
endif;
?>