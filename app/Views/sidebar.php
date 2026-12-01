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
<link rel="preload" as="font" type="font/woff2" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/webfonts/fa-solid-900.woff2" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="<?= clean(baseUrl('Public/css/sidebar.css')) ?>">

<header class="top-navbar">
    <a href="<?= baseUrl('dashboard') ?>" class="navbar-brand">
        <i class="fa-solid fa-bread-slice" aria-hidden="true"></i>
        <span>The Bakery</span>
    </a>

    <div class="navbar-profile" id="profileMenu">
        <button type="button" class="profile-trigger" id="profileTrigger" aria-expanded="false" aria-haspopup="true" title="<?= clean($userName) ?>">
            <div class="user-avatar">
                <?php if ($picUrl !== ''): ?>
                    <img src="<?= clean($picUrl) ?>" alt="<?= clean($userName) ?>">
                <?php else: ?>
                    <span><?= clean($firstLetter) ?></span>
                <?php endif; ?>
            </div>
            <i class="fa-solid fa-chevron-down profile-chevron" aria-hidden="true"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown" role="menu">
            <div class="dropdown-user-info">
                <span class="user-name"><?= clean($userName) ?></span>
            </div>
            <a href="<?= baseUrl('admin-settings') ?>" class="dropdown-item <?= $activePage === 'admin-settings' ? 'active' : '' ?>" role="menuitem">
                <i class="fa-solid fa-gear" aria-hidden="true"></i>
                <span>Settings</span>
            </a>
            <a href="<?= baseUrl('logout') ?>" class="dropdown-item dropdown-item-logout" role="menuitem">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</header>

<aside class="sidebar">
    <ul class="sidebar-menu">
        <li>
            <a href="<?= baseUrl('dashboard') ?>" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-orders') ?>" class="<?= $activePage === 'manage-orders' ? 'active' : '' ?>">
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                <span>Manage Orders</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-products') ?>" class="<?= $activePage === 'manage-products' ? 'active' : '' ?>">
                <i class="fa-solid fa-bread-slice" aria-hidden="true"></i>
                <span>Manage Products</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-categories') ?>" class="<?= $activePage === 'manage-categories' ? 'active' : '' ?>">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <span>Manage Categories</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('manage-customers') ?>" class="<?= $activePage === 'manage-customers' ? 'active' : '' ?>">
                <i class="fa-solid fa-users" aria-hidden="true"></i>
                <span>Manage Customers</span>
            </a>
        </li>
        <li>
            <a href="<?= baseUrl('admin-settings') ?>" class="<?= $activePage === 'admin-settings' ? 'active' : '' ?>">
                <i class="fa-solid fa-gear" aria-hidden="true"></i>
                <span>Admin Settings</span>
            </a>
        </li>
    </ul>
</aside>

<script>
(function () {
    const profileMenu = document.getElementById('profileMenu');
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    if (!profileMenu || !profileTrigger || !profileDropdown) return;

    function closeDropdown() {
        profileDropdown.classList.remove('open');
        profileTrigger.setAttribute('aria-expanded', 'false');
    }

    profileTrigger.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = profileDropdown.classList.toggle('open');
        profileTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (e) {
        if (!profileMenu.contains(e.target)) {
            closeDropdown();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDropdown();
        }
    });
})();
</script>
