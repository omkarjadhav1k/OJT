<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$activePage = $activePage ?? 'manage-customers';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
</head>
<body>
    <div class="admin-layout">
        <?php require __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <h1>Manage Customers</h1>
        </main>
    </div>
</body>
</html>
