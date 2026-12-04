<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle  = $pageTitle ?? 'The Bakery';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= clean($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<?php
$sidebarCssFile = dirname(__DIR__, 3) . '/Public/css/sidebar.css';
$adminCssFile   = dirname(__DIR__, 3) . '/Public/css/admin.css';
$sidebarCssVer  = is_file($sidebarCssFile) ? (string)filemtime($sidebarCssFile) : '1';
$adminCssVer    = is_file($adminCssFile) ? (string)filemtime($adminCssFile) : '1';
?>
    <link rel="stylesheet" href="<?= clean(baseUrl('Public/css/sidebar.css') . '?v=' . $sidebarCssVer) ?>">
    <link rel="stylesheet" href="<?= clean(baseUrl('Public/css/admin.css') . '?v=' . $adminCssVer) ?>">
</head>
<body>
    <div class="admin-layout">
        <?php require __DIR__ . '/../sidebar.php'; ?>
        <main class="main-content">
            <div class="page-container">
