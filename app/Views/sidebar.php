<?php
if (!function_exists('baseUrl')) {
    header('Location: ../../login');
    exit;
}

$activePage  = $activePage ?? '';
$userName    = trim($user['user_name'] ?? 'Admin');
$userRole    = trim($user['role'] ?? 'Admin');
$firstLetter = strtoupper(substr($userName ?: 'A', 0, 1));
$userPic     = trim($user['profile_pic'] ?? '');
$picUrl      = '';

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
<header class="top-navbar">
    <div class="navbar-left">
        <button type="button" class="menu-toggle" id="sidebarToggle" aria-label="Toggle navigation" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
        <a href="<?= clean(baseUrl('dashboard')) ?>" class="navbar-brand">
            <span class="brand-mark">
                <i class="fa-solid fa-cake-candles"></i>
            </span>
            <span class="brand-name">The Bakery</span>
        </a>
    </div>

    <div class="navbar-profile" id="profileMenu">
        <button type="button" class="profile-trigger" id="profileTrigger" aria-expanded="false" aria-haspopup="true">
            <span class="user-avatar">
                <?php if ($picUrl !== ''): ?>
                    <img src="<?= clean($picUrl) ?>" alt="<?= clean($userName) ?>">
                <?php else: ?>
                    <span><?= clean($firstLetter) ?></span>
                <?php endif; ?>
            </span>
            <span class="profile-meta">
                <span class="profile-trigger-name"><?= clean($userName) ?></span>
                <span class="profile-trigger-role"><?= clean($userRole) ?></span>
            </span>
            <i class="fa-solid fa-chevron-down profile-chevron"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown" role="menu">
            <div class="dropdown-user-info">
                <span class="user-name"><?= clean($userName) ?></span>
                <?php if (!empty($user['user_email'])): ?>
                    <span class="user-email"><?= clean($user['user_email']) ?></span>
                <?php endif; ?>
            </div>
            <a href="<?= clean(baseUrl('admin-settings')) ?>" class="dropdown-item <?= $activePage === 'admin-settings' ? 'active' : '' ?>" role="menuitem">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>
            <a href="<?= clean(baseUrl('logout')) ?>" class="dropdown-item dropdown-item-logout" role="menuitem">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</header>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-section">
        <span class="sidebar-heading">Overview</span>
        <ul class="sidebar-menu">
            <li>
                <a href="<?= clean(baseUrl('dashboard')) ?>" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-section">
        <span class="sidebar-heading">Bakery</span>
        <ul class="sidebar-menu">
            <li>
                <a href="<?= clean(baseUrl('manage-orders')) ?>" class="<?= $activePage === 'manage-orders' ? 'active' : '' ?>">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span>Manage Orders</span>
                </a>
            </li>
            <li>
                <a href="<?= clean(baseUrl('manage-products')) ?>" class="<?= $activePage === 'manage-products' ? 'active' : '' ?>">
                    <i class="fa-solid fa-bread-slice"></i>
                    <span>Manage Products</span>
                </a>
            </li>
            <li>
                <a href="<?= clean(baseUrl('manage-categories')) ?>" class="<?= $activePage === 'manage-categories' ? 'active' : '' ?>">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Manage Categories</span>
                </a>
            </li>
            <li>
                <a href="<?= clean(baseUrl('manage-customers')) ?>" class="<?= $activePage === 'manage-customers' ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Manage Customers</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-section sidebar-bottom">
        <span class="sidebar-heading">System</span>
        <ul class="sidebar-menu">
            <li>
                <a href="<?= clean(baseUrl('admin-settings')) ?>" class="<?= $activePage === 'admin-settings' ? 'active' : '' ?>">
                    <i class="fa-solid fa-gear"></i>
                    <span>Admin Settings</span>
                </a>
            </li>
           
        </ul>
    </div>
</aside>
