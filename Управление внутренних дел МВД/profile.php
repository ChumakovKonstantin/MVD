<?php
require_once 'config.php';
requireAuth();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кабинет - МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Навигация -->
    <nav class="nav">
        <div><i class="fas fa-shield-alt"></i> МВД</div>
        <div>
            <a href="index.php">Главная</a>
            <?php if (hasRole('admin')): ?><a href="admin.php">Админ</a><?php endif; ?>
            <a href="profile.php" class="active">Кабинет</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>

    <!-- Уведомления -->
    <?php showFlash(); ?>

    <!-- Контент -->
    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        <!-- Профиль -->
        <div class="card" style="display: flex; align-items: center; gap: 2rem;">
            <div style="font-size: 4rem; color: #0039a6;">
                <i class="fas fa-user-<?= $user['role'] === 'admin' ? 'shield' : 'circle' ?>"></i>
            </div>
            <div>
                <h2><?= $user['name'] ?></h2>
                <p><strong>Роль:</strong> <?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></p>
                <p><strong>Логин:</strong> <?= $_SESSION['user_id'] ?></p>
            </div>
        </div>

        <!-- Панель -->
        <h2 style="margin: 2rem 0 1rem;">Панель управления</h2>
        <div class="grid">
            <div class="card">
                <i class="fas fa-file-alt icon"></i>
                <h3>Заявки</h3>
                <p>Создание и отслеживание</p>
                <button class="btn btn-primary">Создать</button>
            </div>
            <div class="card">
                <i class="fas fa-history icon"></i>
                <h3>История</h3>
                <p>Просмотр обращений</p>
                <button class="btn btn-secondary">Открыть</button>
            </div>
            <div class="card">
                <i class="fas fa-user-edit icon"></i>
                <h3>Профиль</h3>
                <p>Изменение данных</p>
                <button class="btn btn-secondary">Изменить</button>
            </div>
        </div>

        <!-- Статистика -->
        <h2 style="margin: 2rem 0 1rem;">Статистика</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
            <div class="card" style="text-align: center;">
                <div style="font-size: 2rem; color: #0039a6; font-weight: bold;">12</div>
                <div>Заявок</div>
            </div>
            <div class="card" style="text-align: center;">
                <div style="font-size: 2rem; color: #4CAF50; font-weight: bold;">8</div>
                <div>Завершено</div>
            </div>
            <div class="card" style="text-align: center;">
                <div style="font-size: 2rem; color: #ff9800; font-weight: bold;">4</div>
                <div>В работе</div>
            </div>
        </div>
    </main>

    <footer style="background: #002766; color: white; padding: 2rem; text-align: center; margin-top: 2rem;">
        <p>Личный кабинет пользователя МВД</p>
    </footer>
</body>
</html>