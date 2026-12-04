<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle = 'Admin Settings - The Bakery';
$activePage = $activePage ?? 'admin-settings';
$users = $users ?? [];
$settingsSuccess = $settingsSuccess ?? '';
$settingsError = $settingsError ?? '';
$currentName = trim($user['user_name'] ?? 'Admin');
$firstLetter = strtoupper(substr($currentName ?: 'A', 0, 1));
$currentPicUrl = resolveProfilePicUrl($user['profile_pic'] ?? '');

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
                <p class="panel-subtitle">Update your profile picture, name, and email address.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= clean(baseUrl('admin-settings')) ?>" enctype="multipart/form-data"
                class="form-grid" id="profileSettingsForm">
                <input type="hidden" name="action" value="update_profile">

                <div class="profile-pic-field">
                    <div class="profile-avatar-preview" id="profileAvatarPreview"
                        data-original-src="<?= clean($currentPicUrl) ?>" data-initial="<?= clean($firstLetter) ?>"
                        data-name="<?= clean($currentName) ?>">
                        <?php if ($currentPicUrl !== ''): ?>
                            <img src="<?= clean($currentPicUrl) ?>" alt="<?= clean($currentName) ?>" width="56" height="56">
                        <?php else: ?>
                            <span><?= clean($firstLetter) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="profile-pic-controls">
                        <span class="profile-pic-label">Profile Picture</span>
                        <div class="profile-pic-actions">
                            <input type="file" id="profilePicInput" name="profile_pic" class="profile-file-input"
                                accept="image/jpeg,image/png,image/webp,image/gif">
                            <label for="profilePicInput" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-camera"></i>
                                <span><?= $currentPicUrl !== '' ? 'Change Photo' : 'Add Photo' ?></span>
                            </label>
                            <button type="button" id="clearSelectedPicBtn" class="btn btn-secondary btn-sm" hidden>
                                Clear
                            </button>
                            <?php if ($currentPicUrl !== ''): ?>
                                <button type="submit" name="action_override" value="remove_profile_pic"
                                    class="btn btn-danger-outline btn-sm" formnovalidate
                                    onclick="return confirm('Remove your current profile picture?');">
                                    <i class="fa-solid fa-trash"></i>
                                    <span>Remove</span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <p class="profile-pic-hint" id="profilePicHint">Max Size 2 MB.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="userNameInput">Full Name</label>
                    <input type="text" id="userNameInput" name="user_name"
                        value="<?= clean($user['user_name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="userEmailInput">Email Address</label>
                    <input type="email" id="userEmailInput" name="user_email"
                        value="<?= clean($user['user_email'] ?? '') ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="userRoleInput">Role</label>
                        <input type="text" id="userRoleInput" value="<?= clean($user['role'] ?? 'Admin') ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="userJoinedInput">Member Since</label>
                        <input type="text" id="userJoinedInput"
                            value="<?= !empty($user['created_at']) ? clean(date('d M Y', strtotime($user['created_at']))) : '-' ?>"
                            readonly>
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
                    <input type="password" id="currentPasswordInput" name="current_password"
                        placeholder="Enter current password" required>
                </div>

                <div class="form-group">
                    <label for="newPasswordInput">New Password</label>
                    <input type="password" id="newPasswordInput" name="new_password" placeholder="Minimum 6 characters"
                        minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="confirmPasswordInput">Confirm New Password</label>
                    <input type="password" id="confirmPasswordInput" name="confirm_password"
                        placeholder="Re-enter new password" minlength="6" required>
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
            <form method="POST" action="<?= clean(baseUrl('admin-settings')) ?>" enctype="multipart/form-data"
                class="form-grid">
                <input type="hidden" name="action" value="add_user">
                <div class="form-row">
                    <div class="form-group">
                        <label for="newUserNameInput">Name</label>
                        <input type="text" id="newUserNameInput" name="new_user_name" placeholder="e.g., Bakery Manager"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="newUserEmailInput">Email</label>
                        <input type="email" id="newUserEmailInput" name="new_user_email"
                            placeholder="manager@bakery.com" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="newUserPasswordInput">Password</label>
                        <input type="password" id="newUserPasswordInput" name="new_user_password"
                            placeholder="Minimum 6 characters" minlength="6" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserRoleInput">Role</label>
                        <select id="newUserRoleInput" name="new_user_role">
                            <option value="Admin">Admin</option>
                            <option value="Customer">Customer</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="newUserProfilePicInput">Profile Picture <span
                            class="label-optional">(Optional)</span></label>
                    <input type="file" id="newUserProfilePicInput" name="new_user_profile_pic"
                        class="file-input-control" accept="image/jpeg,image/png,image/webp,image/gif">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </div>
            </form>

            <!--<hr class="settings-divider">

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
                            <?php
                            $isAdmin = strcasecmp($u['role'] ?? '', 'Admin') === 0;
                            $rowName = trim($u['user_name'] ?? '');
                            $rowInitial = strtoupper(substr($rowName ?: 'U', 0, 1));
                            $rowPicUrl = resolveProfilePicUrl($u['profile_pic'] ?? '');
                            ?>
                            <tr>
                                <td class="row-id">#<?= (int) $u['user_id'] ?></td>
                                <td>
                                    <div class="user-cell">
                                        <span class="table-avatar">
                                            <?php if ($rowPicUrl !== ''): ?>
                                                <img src="<?= clean($rowPicUrl) ?>" alt="<?= clean($rowName) ?>" width="28"
                                                    height="28">
                                            <?php else: ?>
                                                <span><?= clean($rowInitial) ?></span>
                                            <?php endif; ?>
                                        </span>
                                        <span class="cell-primary"><?= clean($rowName) ?></span>
                                    </div>
                                </td>
                                <td><?= clean($u['user_email'] ?? '') ?></td>
                                <td>
                                    <span class="badge <?= $isAdmin ? 'badge-warning' : 'badge-info' ?>">
                                        <?= clean($u['role'] ?? 'Customer') ?>
                                    </span>
                                </td>
                                <td><?= !empty($u['created_at']) ? clean(date('d M Y', strtotime($u['created_at']))) : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table> -->
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var profileInput = document.getElementById('profilePicInput');
        var previewEl = document.getElementById('profileAvatarPreview');
        var clearBtn = document.getElementById('clearSelectedPicBtn');
        var hintEl = document.getElementById('profilePicHint');
        var newUserInput = document.getElementById('newUserProfilePicInput');

        var allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        var maxBytes = 2 * 1024 * 1024;
        var defaultHint = 'JPG, PNG, WEBP, or GIF. Max 2 MB.';
        var activeObjectUrl = null;

        function revokePreviewUrl() {
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
        }

        function validateImageFile(file) {
            if (!file) return true;
            if (allowedTypes.indexOf(file.type) === -1) {
                BakeryUI.toast('Please choose a JPG, PNG, WEBP, or GIF image.', 'error');
                return false;
            }
            if (file.size > maxBytes) {
                BakeryUI.toast('Profile picture must be 2 MB or smaller.', 'error');
                return false;
            }
            return true;
        }

        function renderAvatar(src, altText, fallbackLetter) {
            if (!previewEl) return;
            previewEl.textContent = '';
            if (src) {
                var img = document.createElement('img');
                img.src = src;
                img.alt = altText || 'Profile picture';
                img.width = 56;
                img.height = 56;
                previewEl.appendChild(img);
            } else {
                var span = document.createElement('span');
                span.textContent = fallbackLetter || 'A';
                previewEl.appendChild(span);
            }
        }

        function resetProfileSelection() {
            revokePreviewUrl();
            if (profileInput) profileInput.value = '';
            if (clearBtn) clearBtn.hidden = true;
            if (hintEl) hintEl.textContent = defaultHint;
            if (previewEl) {
                renderAvatar(
                    previewEl.dataset.originalSrc || '',
                    previewEl.dataset.name || '',
                    previewEl.dataset.initial || 'A'
                );
            }
        }

        if (profileInput && previewEl) {
            profileInput.addEventListener('change', function () {
                var file = profileInput.files && profileInput.files[0];
                if (!file) {
                    resetProfileSelection();
                    return;
                }

                if (!validateImageFile(file)) {
                    resetProfileSelection();
                    return;
                }

                revokePreviewUrl();
                activeObjectUrl = URL.createObjectURL(file);
                renderAvatar(activeObjectUrl, previewEl.dataset.name || '', previewEl.dataset.initial || 'A');
                if (clearBtn) clearBtn.hidden = false;
                if (hintEl) hintEl.textContent = 'Selected: ' + file.name + ' — click "Save Profile" to apply.';
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', resetProfileSelection);
        }

        if (newUserInput) {
            newUserInput.addEventListener('change', function () {
                var file = newUserInput.files && newUserInput.files[0];
                if (file && !validateImageFile(file)) {
                    newUserInput.value = '';
                }
            });
        }

        window.addEventListener('beforeunload', revokePreviewUrl);
    });
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>