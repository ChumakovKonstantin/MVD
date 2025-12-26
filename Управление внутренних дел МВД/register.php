<?php
require_once 'config.php';
if (isLoggedIn()) header('Location: profile.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $pass = $_POST['password'] ?? '';
    $name = $_POST['name'] ?? '';
    
    if (isset($_SESSION['users'][$login])) {
        showMsg('Логин занят', 'error');
    } else {
        $_SESSION['users'][$login] = [
            'pass' => password_hash($pass, PASSWORD_DEFAULT),
            'name' => $name,
            'role' => 'user'
        ];
        $_SESSION['user_id'] = $login;
        $_SESSION['user_role'] = 'user';
        header('Location: profile.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - МВД</title>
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
            <h1>Регистрация</h1>
        </div>
        
        <?php showFlash(); ?>
        
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> ФИО</label>
                <input type="text" name="name" required placeholder="Ваше имя">
            </div>
            <div class="form-group">
                <label><i class="fas fa-at"></i> Логин</label>
                <input type="text" name="login" required placeholder="Придумайте логин">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Пароль</label>
                <input type="password" name="password" required placeholder="Минимум 6 символов">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
        </form>
        
        <div style="margin-top: 1rem; text-align: center;">
            <a href="index.php">На главную</a> | <a href="login.php">Уже есть аккаунт?</a>
        </div>
    </div>
</body>
</html>