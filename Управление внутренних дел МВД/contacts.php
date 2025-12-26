<?php
require_once 'config.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты - УВД МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Навигация -->
    <?php include 'navigation.php'; ?>
    
    <!-- Уведомления -->
    <?php showFlash(); ?>

    <!-- Контакты -->
    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        <div class="card" style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #0039a6;"><i class="fas fa-address-book"></i> Контакты</h1>
            <p>Свяжитесь с нами удобным для вас способом</p>
        </div>

        <div class="grid">
            <div class="card">
                <i class="fas fa-map-marker-alt icon"></i>
                <h3>Адрес</h3>
                <p>г. Москва, ул. Житная, д. 16</p>
                <small>Ближайшая станция метро: Добрынинская</small>
            </div>
            
            <div class="card">
                <i class="fas fa-phone icon"></i>
                <h3>Телефоны</h3>
                <p><strong>Горячая линия:</strong><br>8 (800) 222-74-47</p>
                <p><strong>Приемная:</strong><br>+7 (495) 667-07-01</p>
            </div>
            
            <div class="card">
                <i class="fas fa-envelope icon"></i>
                <h3>Email</h3>
                <p><strong>Общие вопросы:</strong><br>info@mvd.gov.ru</p>
                <p><strong>Поддержка системы:</strong><br>support@mvd.gov.ru</p>
            </div>
            
            <div class="card">
                <i class="fas fa-clock icon"></i>
                <h3>Часы работы</h3>
                <p><strong>Пн-Чт:</strong> 9:00-18:00</p>
                <p><strong>Пт:</strong> 9:00-16:45</p>
                <p><strong>Сб-Вс:</strong> выходной</p>
            </div>
        </div>
    </main>

    <footer style="background: #002766; color: white; padding: 2rem; text-align: center;">
        <p>© <?= date('Y') ?> Министерство внутренних дел Российской Федерации</p>
    </footer>
</body>
</html>