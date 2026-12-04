<?php

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function baseUrl($path = '') {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $base = rtrim($scriptDir, '/');
    $path = ltrim($path, '/');

    if ($path !== '') {
        return $base . '/' . $path;
    }

    return $base !== '' ? $base : '/';
}

function loadView($viewName, $data = []) {
    extract($data);
    $viewFile = __DIR__ . '/../app/Views/' . $viewName . '.php';

    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        echo "View not found: " . clean($viewName);
    }
}

function redirect($path) {
    header("Location: " . baseUrl($path));
    exit;
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function resolveProfilePicUrl($profilePic) {
    $pic = trim((string)$profilePic);
    if ($pic === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $pic)) {
        return $pic;
    }

    $rootDir  = dirname(__DIR__);
    $relative = ltrim(str_replace('\\', '/', $pic), '/');

    if (strpos($relative, '..') !== false) {
        return '';
    }

    if (is_file($rootDir . '/' . $relative)) {
        return baseUrl($relative);
    }

    if (is_file($rootDir . '/Public/uploads/' . $relative)) {
        return baseUrl('Public/uploads/' . $relative);
    }

    return '';
}
