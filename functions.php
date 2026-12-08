<?php
require_once __DIR__ . '/../config/database.php';

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf($token) {
    return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token ?? '');
}

function flash($key, $msg = null) {
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return; }
    $m = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $m;
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff/60) . ' min ago';
    if ($diff < 86400) return floor($diff/3600) . ' hr ago';
    return date('M j, Y g:i A', strtotime($datetime));
}

function severity_badge($sev) {
    $map = [
        'info' => 'bg-blue-100 text-blue-800',
        'advisory' => 'bg-yellow-100 text-yellow-800',
        'warning' => 'bg-orange-100 text-orange-800',
        'critical' => 'bg-red-100 text-red-800',
    ];
    $cls = $map[$sev] ?? 'bg-gray-100 text-gray-800';
    return '<span class="px-2 py-1 rounded text-xs font-semibold uppercase ' . $cls . '">' . e($sev) . '</span>';
}

function category_icon($cat) {
    $map = [
        'typhoon' => '🌀', 'flood' => '🌊', 'earthquake' => '🌍',
        'tsunami' => '🌊', 'landslide' => '⛰️', 'general' => '📢',
    ];
    return $map[$cat] ?? '📢';
}