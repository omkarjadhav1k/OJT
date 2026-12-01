<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - The Bakery</title>
</head>
<body>
    <div class="admin-layout">
        <?php require __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <h1>Dashboard Page</h1>
        </main>
    </div>
</body>
</html>
