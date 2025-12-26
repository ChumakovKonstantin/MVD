<?php
// Проверяем, есть ли доступ к функциям из config.php
if (!function_exists('isLoggedIn')) {
    require_once 'config.php';
}
$user = currentUser();
?>
<!-- Навигация -->
<nav class="nav">
    <div><i class="fas fa-shield-alt"></i> МВД</div>
    <div>
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Главная</a>
        <a href="services.php" class="<?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">Услуги</a>
        <?php if (isLoggedIn()): ?>
            <?php if (hasRole('admin')): ?>
                <a href="admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : '' ?>">Админ</a>
            <?php endif; ?>
            <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">Кабинет</a>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php" class="<?= basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : '' ?>">Вход</a>
            <a href="register.php" class="<?= basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : '' ?>">Регистрация</a>
        <?php endif; ?>
    </div>
</nav>