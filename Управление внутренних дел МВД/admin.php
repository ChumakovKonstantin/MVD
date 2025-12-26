<?php
require_once 'config.php';
requireAuth('admin');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ - МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        .admin-table th, .admin-table td { padding: 1rem; border-bottom: 1px solid #ddd; text-align: left; }
        .admin-table th { background: #0039a6; color: white; }
        .badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem; }
        .badge.admin { background: #d32f2f; color: white; }
        .badge.user { background: #2196F3; color: white; }
    </style>
</head>
<body>
    <!-- Навигация -->
    <nav class="nav">
        <div><i class="fas fa-shield-alt"></i> Админ МВД</div>
        <div>
            <a href="index.php">Главная</a>
            <a href="admin.php" class="active">Панель</a>
            <a href="profile.php">Кабинет</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>

    <!-- Уведомления -->
    <?php showFlash(); ?>

    <!-- Контент -->
    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        <!-- Статистика -->
        <div class="grid">
            <?php 
            $stats = [
                ['icon' => 'fa-users', 'num' => count($_SESSION['users']), 'label' => 'Пользователей'],
                ['icon' => 'fa-user-shield', 'num' => count(array_filter($_SESSION['users'], fn($u) => $u['role'] === 'admin')), 'label' => 'Админов'],
                ['icon' => 'fa-file-alt', 'num' => '247', 'label' => 'Заявок'],
                ['icon' => 'fa-cog', 'num' => '100%', 'label' => 'Система']
            ];
            
            foreach ($stats as $stat): ?>
            <div class="card" style="text-align: center;">
                <i class="fas <?= $stat['icon'] ?>" style="font-size: 2.5rem; color: #0039a6; margin-bottom: 1rem;"></i>
                <div style="font-size: 2rem; font-weight: bold;"><?= $stat['num'] ?></div>
                <div><?= $stat['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Управление пользователями -->
        <div class="card">
            <h2><i class="fas fa-users-cog"></i> Управление пользователями</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Логин</th>
                        <th>Имя</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['users'] as $login => $userData): ?>
                    <tr>
                        <td><?= $login ?></td>
                        <td><?= $userData['name'] ?></td>
                        <td><span class="badge <?= $userData['role'] ?>"><?= $userData['role'] ?></span></td>
                        <td>
                            <?php if ($login !== $_SESSION['user_id']): ?>
                            <button style="padding: 0.3rem 0.8rem; background: #f44336; color: white; border: none; border-radius: 4px;">Удалить</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Настройки -->
        <div class="grid">
            <div class="card">
                <h3><i class="fas fa-lock"></i> Безопасность</h3>
                <label><input type="checkbox" checked> Сложные пароли</label><br>
                <label><input type="checkbox" checked> 2FA</label>
                <button class="btn btn-primary" style="margin-top: 1rem;">Сохранить</button>
            </div>
            <div class="card">
                <h3><i class="fas fa-bell"></i> Уведомления</h3>
                <label><input type="checkbox" checked> Email</label><br>
                <label><input type="checkbox"> SMS</label>
                <button class="btn btn-primary" style="margin-top: 1rem;">Сохранить</button>
            </div>
        </div>
    </main>

    <footer style="background: #002766; color: white; padding: 2rem; text-align: center; margin-top: 2rem;">
        <p><i class="fas fa-exclamation-triangle"></i> Административная панель - доступ ограничен</p>
    </footer>
</body>
</html>