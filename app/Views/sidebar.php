<?php
if (!function_exists('baseUrl')) {
    header('Location: ../../login');
    exit;
}
$activePage = $activePage ?? '';
$userName = trim($user['user_name'] ?? 'Admin');
$firstLetter = strtoupper(substr($userName ?: 'A', 0, 1));
$userPic = trim($user['profile_pic'] ?? '');
$picUrl = '';

if ($userPic !== '') {
    if (preg_match('#^https?://#i', $userPic)) {
        $picUrl = $userPic;
    } elseif (file_exists(__DIR__ . '/../../' . ltrim($userPic, '/'))) {
        $picUrl = baseUrl($userPic);
    } elseif (file_exists(__DIR__ . '/../../Public/uploads/' . ltrim($userPic, '/'))) {
        $picUrl = baseUrl('Public/uploads/' . ltrim($userPic, '/'));
    }
}
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="ti ti-chef-hat"></i>
        <h5>The Bakery</h5>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="<?= baseUrl('dashboard') ?>" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <i class="ti ti-layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-orders') ?>" class="<?= $activePage === 'manage-orders' ? 'active' : '' ?>">
                <i class="ti ti-shopping-bag"></i>
                <span>Manage Orders</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-products') ?>" class="<?= $activePage === 'manage-products' ? 'active' : '' ?>">
                <i class="ti ti-bread"></i>
                <span>Manage Products</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-categories') ?>" class="<?= $activePage === 'manage-categories' ? 'active' : '' ?>">
                <i class="ti ti-category"></i>
                <span>Manage Categories</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-customers') ?>" class="<?= $activePage === 'manage-customers' ? 'active' : '' ?>">
                <i class="ti ti-users"></i>
                <span>Manage Customers</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('admin-settings') ?>" class="<?= $activePage === 'admin-settings' ? 'active' : '' ?>">
                <i class="ti ti-settings"></i>
                <span>Admin Settings</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-user">
        <div class="user-avatar">
            <?php if ($picUrl !== ''): ?>
                <img src="<?= clean($picUrl) ?>" alt="<?= clean($userName) ?>">
            <?php else: ?>
                <span><?= clean($firstLetter) ?></span>
            <?php endif; ?>
        </div>
        <span class="user-name"><?= clean($userName) ?></span>
    </div>

    <div class="sidebar-logout">
        <a href="<?= baseUrl('logout') ?>">
            <i class="ti ti-logout"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
