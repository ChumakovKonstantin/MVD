<?php
session_start();

// Конфиг
define('SITE_NAME', 'УВД МВД');
define('PRIMARY_COLOR', '#0039a6');
define('ACCENT_COLOR', '#d32f2f');

// Роли
$roles = ['guest', 'user', 'admin'];

// Инициализация данных
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        'admin' => ['pass' => password_hash('admin123', PASSWORD_DEFAULT), 'name' => 'Админ', 'role' => 'admin'],
        'user' => ['pass' => password_hash('user123', PASSWORD_DEFAULT), 'name' => 'Иванов И.И.', 'role' => 'user']
    ];
}

// Функции
function isLoggedIn() { return isset($_SESSION['user_id']); }
function currentUser() { return isLoggedIn() ? $_SESSION['users'][$_SESSION['user_id']] : null; }
function hasRole($role) { $user = currentUser(); return $user && $user['role'] === $role; }
function requireAuth($role = 'user') { 
    if (!isLoggedIn()) header('Location: login.php'); 
    if (currentUser()['role'] !== $role && $role !== 'guest') header('Location: index.php');
}
function showMsg($msg, $type = 'info') { $_SESSION['flash'] = [$msg, $type]; }
function showFlash() {
    if (isset($_SESSION['flash'])) {
        [$msg, $type] = $_SESSION['flash'];
        echo "<div class='flash $type'>$msg</div>";
        unset($_SESSION['flash']);
    }
}
?>