<?php
require_once 'config.php';
if (isLoggedIn()) header('Location: ' . (currentUser()['role'] === 'admin' ? 'admin.php' : 'profile.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $pass = $_POST['password'] ?? '';
    
    if (isset($_SESSION['users'][$login]) && password_verify($pass, $_SESSION['users'][$login]['pass'])) {
        $_SESSION['user_id'] = $login;
        $_SESSION['user_role'] = $_SESSION['users'][$login]['role'];
        header('Location: profile.php');
    } else {
        showMsg('Неверные данные', 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-page { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: linear-gradient(135deg, #0039a6, #002766); }
        .auth-box { background: white; padding: 2rem; border-radius: 10px; width: 100%; max-width: 400px; }
    </style>
</head>
<body class="auth-page">
    <div class="auth-box">
        <div style="text-align: center; margin-bottom: 2rem;">
            <i class="fas fa-shield-alt" style="font-size: 3rem; color: #0039a6;"></i>
            <h1>Вход в систему</h1>
        </div>
        
        <?php showFlash(); ?>
        
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Логин</label>
                <input type="text" name="login" required placeholder="Введите логин">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Пароль</label>
                <input type="password" name="password" required placeholder="Введите пароль">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Войти</button>
        </form>
        
        <div style="margin-top: 1rem; text-align: center;">
            <small>Тест: admin/admin123 или user/user123</small><br>
            <a href="index.php">На главную</a> | <a href="register.php">Регистрация</a>
        </div>
    </div>
</body>
</html>