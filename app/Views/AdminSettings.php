<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle       = 'Admin Settings - The Bakery';
$activePage      = $activePage ?? 'admin-settings';
$users           = $users ?? [];
$settingsSuccess = $settingsSuccess ?? '';
$settingsError   = $settingsError ?? '';

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Admin Settings</h1>
        <p class="page-subtitle">Manage your profile, password, and staff accounts.</p>
    </div>
</div>

<?php if ($settingsSuccess !== ''): ?>
    <div class="alert alert-success" role="status">
        <i class="fa-solid fa-circle-check"></i>
        <span><?= clean($settingsSuccess) ?></span>
    </div>
<?php endif; ?>

<?php if ($settingsError !== ''): ?>
    <div class="alert alert-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?= clean($settingsError) ?></span>
    </div>
<?php endif; ?>

<div class="settings-grid">
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Profile Information</h2>
                <p class="panel-subtitle">Update your account name and email address.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= clean(baseUrl('admin-settings')) ?>" class="form-grid">
                <input type="hidden" name="action" value="update_profile">

                <div class="form-group">
                    <label for="userNameInput">Full Name</label>
                    <input type="text" id="userNameInput" name="user_name" value="<?= clean($user['user_name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="userEmailInput">Email Address</label>
                    <input type="email" id="userEmailInput" name="user_email" value="<?= clean($user['user_email'] ?? '') ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="userRoleInput">Role</label>
                        <input type="text" id="userRoleInput" value="<?= clean($user['role'] ?? 'Admin') ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="userJoinedInput">Member Since</label>
                        <input type="text" id="userJoinedInput" value="<?= !empty($user['created_at']) ? clean(date('d M Y', strtotime($user['created_at']))) : '-' ?>" readonly>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Save Profile</button>
                </div>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Change Password</h2>
                <p class="panel-subtitle">Choose a password with at least 6 characters.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= clean(baseUrl('admin-settings')) ?>" class="form-grid">
                <input type="hidden" name="action" value="change_password">

                <div class="form-group">
                    <label for="currentPasswordInput">Current Password</label>
                    <input type="password" id="currentPasswordInput" name="current_password" placeholder="Enter current password" required>
                </div>

                <div class="form-group">
                    <label for="newPasswordInput">New Password</label>
                    <input type="password" id="newPasswordInput" name="new_password" placeholder="Minimum 6 characters" minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="confirmPasswordInput">Confirm New Password</label>
                    <input type="password" id="confirmPasswordInput" name="confirm_password" placeholder="Re-enter new password" minlength="6" required>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </section>

    <section class="panel settings-card-full">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">User Accounts</h2>
                <p class="panel-subtitle">Create new admin or customer logins and view registered users.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= clean(baseUrl('admin-settings')) ?>" class="form-grid">
                <input type="hidden" name="action" value="add_user">
                <div class="form-row">
                    <div class="form-group">
                        <label for="newUserNameInput">Name</label>
                        <input type="text" id="newUserNameInput" name="new_user_name" placeholder="e.g., Bakery Manager" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserEmailInput">Email</label>
                        <input type="email" id="newUserEmailInput" name="new_user_email" placeholder="manager@bakery.com" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="newUserPasswordInput">Password</label>
                        <input type="password" id="newUserPasswordInput" name="new_user_password" placeholder="Minimum 6 characters" minlength="6" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserRoleInput">Role</label>
                        <select id="newUserRoleInput" name="new_user_role">
                            <option value="Admin">Admin</option>
                            <option value="Customer">Customer</option>
                        </select>
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </div>
            </form>

            <hr class="settings-divider">

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <?php $isAdmin = strcasecmp($u['role'] ?? '', 'Admin') === 0; ?>
                            <tr>
                                <td class="row-id">#<?= (int)$u['user_id'] ?></td>
                                <td class="cell-primary"><?= clean($u['user_name'] ?? '') ?></td>
                                <td><?= clean($u['user_email'] ?? '') ?></td>
                                <td>
                                    <span class="badge <?= $isAdmin ? 'badge-warning' : 'badge-info' ?>">
                                        <?= clean($u['role'] ?? 'Customer') ?>
                                    </span>
                                </td>
                                <td><?= !empty($u['created_at']) ? clean(date('d M Y', strtotime($u['created_at']))) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
