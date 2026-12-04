<?php

class UserController {
    private $model;

    public function __construct() {
        $this->model = new User();
    }

    private function isAdminRole($role) {
        return strcasecmp(trim((string)$role), 'Admin') === 0;
    }

    public function showLogin($error = '', $oldEmail = '', $remembered = false) {
        startSession();

        if (
            $error === ''
            && empty($_SESSION['error'])
            && !empty($_SESSION['user_id'])
            && $this->isAdminRole($_SESSION['user_role'] ?? '')
        ) {
            redirect('dashboard');
        }

        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['success']);

        if (empty($error) && !empty($_SESSION['error'])) {
            $error = $_SESSION['error'];
            unset($_SESSION['error']);
        }

        if ($oldEmail === '' && !empty($_COOKIE['remembered_email'])) {
            $oldEmail = $_COOKIE['remembered_email'];
            $remembered = true;
        }

        $loggedInUser = null;
        if (!empty($_SESSION['user_id'])) {
            $loggedInUser = [
                'user_id'     => $_SESSION['user_id'],
                'user_name'   => $_SESSION['user_name'] ?? '',
                'user_email'  => $_SESSION['user_email'] ?? '',
                'role'        => $_SESSION['user_role'] ?? 'Customer',
                'profile_pic' => $_SESSION['profile_pic'] ?? null
            ];
        }

        loadView('login', [
            'error'        => $error,
            'success'      => $success,
            'oldEmail'     => $oldEmail,
            'remembered'   => $remembered,
            'loggedInUser' => $loggedInUser
        ]);
    }

    public function login() {
        startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showLogin();
            return;
        }

        $email    = trim($_POST['user_email'] ?? '');
        $password = $_POST['user_password'] ?? '';
        $remember = !empty($_POST['remember_me']);

        if ($email === '' || $password === '') {
            $this->showLogin('Please enter both email and password.', $email, $remember);
            return;
        }

        $user = $this->model->verifyLogin($email, $password);

        if (!$user) {
            $this->showLogin('Invalid email or password.', $email, $remember);
            return;
        }

        if (!$this->isAdminRole($user['role'] ?? '')) {
            $this->showLogin('Access denied. Only Admin users can login.', $email, $remember);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']     = $user['user_id'];
        $_SESSION['user_name']   = $user['user_name'];
        $_SESSION['user_email']  = $user['user_email'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['profile_pic'] = $user['profile_pic'] ?? null;

        if ($remember) {
            setcookie('remembered_email', $user['user_email'], time() + (86400 * 30), '/');
        } else {
            setcookie('remembered_email', '', time() - 3600, '/');
        }

        $_SESSION['success'] = 'User login successful!';

        redirect('dashboard');
    }

    private function getDashboardData() {
        $db = Database::connect();

        $todaySale = (float)$db->query(
            "SELECT COALESCE(SUM(total_amount), 0) FROM sales WHERE DATE(sale_date) = CURDATE()"
        )->fetchColumn();

        $todayCustomers = (int)$db->query(
            "SELECT COUNT(*) FROM customers WHERE DATE(created_at) = CURDATE()"
        )->fetchColumn();

        $totalOrders = (int)$db->query(
            "SELECT COUNT(*) FROM orders"
        )->fetchColumn();

        $totalCategories = (int)$db->query(
            "SELECT COUNT(*) FROM categories"
        )->fetchColumn();

        $totalProducts = (int)$db->query(
            "SELECT COUNT(*) FROM products"
        )->fetchColumn();

        $pendingOrders = (int)$db->query(
            "SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'"
        )->fetchColumn();

        $stmt = $db->query(
            "SELECT DATE(sale_date) AS sale_day, COALESCE(SUM(total_amount), 0) AS daily_total
             FROM sales
             WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY DATE(sale_date)
             ORDER BY sale_day ASC"
        );
        $rows = $stmt->fetchAll();

        $salesByDay = [];
        foreach ($rows as $row) {
            $salesByDay[$row['sale_day']] = (float)$row['daily_total'];
        }

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $chartLabels[] = date('d M', strtotime($dateKey));
            $chartValues[] = $salesByDay[$dateKey] ?? 0.0;
        }

        return [
            'stats' => [
                'todaySale'       => $todaySale,
                'todayCustomers'  => $todayCustomers,
                'totalOrders'     => $totalOrders,
                'totalCategories' => $totalCategories,
                'totalProducts'   => $totalProducts,
                'pendingOrders'   => $pendingOrders,
            ],
            'salesChart' => [
                'labels' => $chartLabels,
                'values' => $chartValues,
                'total'  => array_sum($chartValues),
            ],
        ];
    }

    private function handleProfilePicUpload($fieldName) {
        if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
            return ['uploaded' => false, 'path' => null, 'error' => ''];
        }

        $file  = $_FILES[$fieldName];
        $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error === UPLOAD_ERR_NO_FILE) {
            return ['uploaded' => false, 'path' => null, 'error' => ''];
        }

        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Profile picture exceeds the maximum allowed size of 2 MB.'];
        }

        if ($error !== UPLOAD_ERR_OK) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Failed to upload profile picture. Please try again.'];
        }

        $tmpPath = $file['tmp_name'] ?? '';
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Invalid file upload.'];
        }

        $maxBytes = 2 * 1024 * 1024;
        if ((int)($file['size'] ?? 0) > $maxBytes || filesize($tmpPath) > $maxBytes) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Profile picture must be 2 MB or smaller.'];
        }

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime  = $finfo ? finfo_file($finfo, $tmpPath) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        $imageInfo = @getimagesize($tmpPath);
        $infoMime  = is_array($imageInfo) ? ($imageInfo['mime'] ?? '') : '';
        $resolvedMime = $mime !== '' ? $mime : $infoMime;

        if (!isset($allowedMimes[$resolvedMime]) || $imageInfo === false || !isset($allowedMimes[$infoMime])) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Please upload a valid JPG, PNG, WEBP, or GIF image.'];
        }

        $relativeDir = 'Public/uploads/profiles';
        $absDir      = dirname(__DIR__, 2) . '/' . $relativeDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Could not prepare upload directory.'];
        }

        $filename = 'avatar_' . bin2hex(random_bytes(10)) . '.' . $allowedMimes[$resolvedMime];
        $destPath = $absDir . '/' . $filename;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            return ['uploaded' => false, 'path' => null, 'error' => 'Could not save uploaded profile picture.'];
        }

        return ['uploaded' => true, 'path' => $relativeDir . '/' . $filename, 'error' => ''];
    }

    private function deleteProfilePicFile($relativePath) {
        $path = trim((string)$relativePath);
        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return;
        }

        $profilesDir = realpath(dirname(__DIR__, 2) . '/Public/uploads/profiles');
        if ($profilesDir === false) {
            return;
        }

        $candidate = realpath(dirname(__DIR__, 2) . '/' . ltrim(str_replace('\\', '/', $path), '/'));
        if ($candidate !== false && is_file($candidate) && strpos($candidate, $profilesDir . DIRECTORY_SEPARATOR) === 0) {
            @unlink($candidate);
        }
    }

    private function handleAdminSettingsPost($user) {
        if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $_SESSION['settings_error'] = 'Uploaded file is too large.';
            redirect('admin-settings');
        }

        $action = $_POST['action_override'] ?? ($_POST['action'] ?? '');
        $userId = (int)$user['user_id'];

        if ($action === 'remove_profile_pic') {
            $oldPic = $user['profile_pic'] ?? '';
            $this->model->updateProfilePic($userId, null);
            $this->deleteProfilePicFile($oldPic);
            $_SESSION['profile_pic'] = null;
            $_SESSION['settings_success'] = 'Profile picture removed successfully.';
            redirect('admin-settings');
        }

        if ($action === 'update_profile') {
            $name  = trim($_POST['user_name'] ?? '');
            $email = trim($_POST['user_email'] ?? '');

            if ($name === '' || $email === '') {
                $_SESSION['settings_error'] = 'Name and email are required.';
                redirect('admin-settings');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['settings_error'] = 'Please enter a valid email address.';
                redirect('admin-settings');
            }

            $existing = $this->model->findByEmail($email);
            if ($existing && (int)$existing['user_id'] !== $userId) {
                $_SESSION['settings_error'] = 'That email is already used by another account.';
                redirect('admin-settings');
            }

            $upload = $this->handleProfilePicUpload('profile_pic');
            if ($upload['error'] !== '') {
                $_SESSION['settings_error'] = $upload['error'];
                redirect('admin-settings');
            }

            $this->model->updateProfile($userId, $name, $email);
            if ($upload['uploaded']) {
                $oldPic = $user['profile_pic'] ?? '';
                $this->model->updateProfilePic($userId, $upload['path']);
                $this->deleteProfilePicFile($oldPic);
                $_SESSION['profile_pic'] = $upload['path'];
            }

            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['settings_success'] = 'Profile updated successfully.';
            redirect('admin-settings');
        }

        if ($action === 'change_password') {
            $current = $_POST['current_password'] ?? '';
            $newPass = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if ($current === '' || $newPass === '' || $confirm === '') {
                $_SESSION['settings_error'] = 'All password fields are required.';
                redirect('admin-settings');
            }

            if (!$this->model->verifyPasswordById($userId, $current)) {
                $_SESSION['settings_error'] = 'Current password is incorrect.';
                redirect('admin-settings');
            }

            if (strlen($newPass) < 6) {
                $_SESSION['settings_error'] = 'New password must be at least 6 characters.';
                redirect('admin-settings');
            }

            if ($newPass !== $confirm) {
                $_SESSION['settings_error'] = 'New password and confirmation do not match.';
                redirect('admin-settings');
            }

            $this->model->updatePassword($userId, $newPass);
            $_SESSION['settings_success'] = 'Password updated successfully.';
            redirect('admin-settings');
        }

        if ($action === 'add_user') {
            $name     = trim($_POST['new_user_name'] ?? '');
            $email    = trim($_POST['new_user_email'] ?? '');
            $password = $_POST['new_user_password'] ?? '';
            $role     = ($_POST['new_user_role'] ?? 'Admin') === 'Customer' ? 'Customer' : 'Admin';

            if ($name === '' || $email === '' || $password === '') {
                $_SESSION['settings_error'] = 'Name, email, and password are required for new user.';
                redirect('admin-settings');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['settings_error'] = 'Please enter a valid email address.';
                redirect('admin-settings');
            }

            if (strlen($password) < 6) {
                $_SESSION['settings_error'] = 'Password must be at least 6 characters.';
                redirect('admin-settings');
            }

            if ($this->model->findByEmail($email)) {
                $_SESSION['settings_error'] = 'Email is already registered.';
                redirect('admin-settings');
            }

            $upload = $this->handleProfilePicUpload('new_user_profile_pic');
            if ($upload['error'] !== '') {
                $_SESSION['settings_error'] = $upload['error'];
                redirect('admin-settings');
            }

            $this->model->create($name, $email, $password, $role, $upload['path']);
            $_SESSION['settings_success'] = 'New user added successfully.';
            redirect('admin-settings');
        }
    }

    public function showAdminPage($viewName, $activePage = '') {
        startSession();

        if (empty($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Please login first.';
            redirect('login');
        }

        $user = $this->model->getById($_SESSION['user_id']);

        if (!$user || !$this->isAdminRole($user['role'] ?? '')) {
            unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role'], $_SESSION['profile_pic']);
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('login');
        }

        $_SESSION['user_name']   = $user['user_name'];
        $_SESSION['user_email']  = $user['user_email'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['profile_pic'] = $user['profile_pic'] ?? null;
        $success = $_SESSION['success'] ?? 'User login successful!';
        unset($_SESSION['success']);

        $viewData = [
            'user'       => $user,
            'success'    => $success,
            'activePage' => $activePage !== '' ? $activePage : strtolower($viewName)
        ];

        if ($viewName === 'dashboard') {
            $viewData = array_merge($viewData, $this->getDashboardData());
        } elseif ($viewName === 'ManageOrders') {
            $orderModel = new Order();
            $customerModel = new Customer();
            $viewData['orders'] = $orderModel->getAll();
            $viewData['customers'] = $customerModel->getAll();
        } elseif ($viewName === 'ManageProducts') {
            $productModel = new Product();
            $categoryModel = new Category();
            $viewData['products'] = $productModel->getAll();
            $viewData['categories'] = $categoryModel->getAll();
        } elseif ($viewName === 'ManageCategories') {
            $categoryModel = new Category();
            $viewData['categories'] = $categoryModel->getAll();
        } elseif ($viewName === 'ManageCustomers') {
            $customerModel = new Customer();
            $viewData['customers'] = $customerModel->getAll();
        } elseif ($viewName === 'AdminSettings') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->handleAdminSettingsPost($user);
            }
            $viewData['users'] = $this->model->getAll();
            $viewData['settingsSuccess'] = $_SESSION['settings_success'] ?? '';
            $viewData['settingsError'] = $_SESSION['settings_error'] ?? '';
            unset($_SESSION['settings_success'], $_SESSION['settings_error']);
        }

        loadView($viewName, $viewData);
    }

    public function showDashboard() {
        $this->showAdminPage('dashboard', 'dashboard');
    }

    public function logout() {
        startSession();
        $_SESSION = [];
        session_destroy();

        startSession();
        $_SESSION['success'] = 'You have been logged out successfully.';
        redirect('login');
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function register() {
        $name     = trim($_POST['user_name'] ?? '');
        $email    = trim($_POST['user_email'] ?? '');
        $password = $_POST['user_password'] ?? '';
        $role     = $_POST['role'] ?? 'Customer';

        if ($name === '' || $email === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'Name, email, and password are required.'
            ];
        }

        if ($this->model->findByEmail($email)) {
            return [
                'success' => false,
                'message' => 'Email is already registered.'
            ];
        }

        $userId = $this->model->create($name, $email, $password, $role);

        return [
            'success' => true,
            'message' => 'User registered successfully.',
            'user_id' => $userId
        ];
    }
}
