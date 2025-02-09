<?php include __DIR__ . "/header.php"; ?>
<body>
    <div class="container">
        <!-- Sidebar -->
        <?php include __DIR__ . "/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <?php include __DIR__ . "/header2.php"; ?>

            <?php include $content; ?>

        </main>
    </div>

    <?php include __DIR__ . "/footer.php"; ?>
</body>
</html>
