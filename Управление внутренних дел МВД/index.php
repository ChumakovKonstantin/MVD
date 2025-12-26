<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>УВД МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Дополнительные стили для прижатого футера */
        html, body {
            height: 100%;
            margin: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .content-wrapper {
            flex: 1;
        }
        
        .sticky-footer {
            margin-top: auto;
            background: #002766;
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        /* Стили для сетки новостей */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .news-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #0039a6;
        }
        
        .news-date {
            display: block;
            color: #666;
            font-size: 0.9rem;
            margin-top: 1rem;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Навигация -->
    <nav class="nav">
        <div><i class="fas fa-shield-alt"></i> МВД</div>
        <div>
            <a href="index.php" class="active">Главная</a>
            <a href="services.php">Услуги</a>
            <a href="contacts.php">Контакты</a>
            <?php if (isLoggedIn()): ?>
                <?php if (hasRole('admin')): ?><a href="admin.php">Админ</a><?php endif; ?>
                <a href="profile.php">Кабинет</a>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Уведомления -->
    <?php showFlash(); ?>

    <!-- Основной контент -->
    <div class="content-wrapper">
        <!-- Герой -->
        <section class="hero">
            <h1>Управление внутренних дел МВД</h1>
            <p style="max-width: 600px; margin: 0 auto 1.5rem;">Обеспечение безопасности, правопорядка и защита прав граждан Российской Федерации</p>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-primary">Начать работу</a>
            <?php else: ?>
                <a href="profile.php" class="btn btn-primary">Личный кабинет</a>
            <?php endif; ?>
        </section>

        <!-- Контент -->
        <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
            <!-- Фичи -->
            <h2 style="text-align: center; color: #0039a6; margin-bottom: 2rem;">Основные направления</h2>
            <div class="grid">
                <?php 
                $features = [
                    ['icon' => 'fa-user-shield', 'title' => 'Охрана правопорядка', 'desc' => 'Борьба с преступностью и обеспечение общественной безопасности'],
                    ['icon' => 'fa-car', 'title' => 'Дорожная безопасность', 'desc' => 'Контроль за соблюдением правил дорожного движения'],
                    ['icon' => 'fa-passport', 'title' => 'Миграционный учет', 'desc' => 'Регистрация и учет иностранных граждан'],
                    ['icon' => 'fa-file-contract', 'title' => 'Лицензирование', 'desc' => 'Выдача разрешений на частную детективную деятельность']
                ];
                
                foreach ($features as $f): ?>
                <div class="card" style="text-align: center;">
                    <i class="fas <?= $f['icon'] ?>" style="font-size: 2.5rem; color: #0039a6; margin-bottom: 1rem;"></i>
                    <h3 style="color: #0039a6; margin-bottom: 0.5rem;"><?= $f['title'] ?></h3>
                    <p><?= $f['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Новости -->
            <section style="margin-top: 3rem;">
                <h2 style="text-align: center; color: #0039a6; margin-bottom: 1.5rem;">Последние новости</h2>
                <div class="news-grid">
                    <?php 
                    $news = [
                        ['title' => 'Обновление регламента', 'content' => 'С 1 января вступают в силу изменения в порядке приема заявлений.', 'date' => '15.12.2025'],
                        ['title' => 'Новые онлайн-услуги', 'content' => 'Запущен сервис онлайн-записи на получение справок.', 'date' => '10.12.2023'],
                        ['title' => 'Электронные пропуска', 'content' => 'Внедрена система электронных пропусков для служебного транспорта.', 'date' => '05.12.2025']
                    ];
                    
                    foreach ($news as $item): ?>
                    <div class="news-card">
                        <h3 style="color: #0039a6; margin-bottom: 0.5rem;"><?= $item['title'] ?></h3>
                        <p><?= $item['content'] ?></p>
                        <span class="news-date"><?= $item['date'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Статистика -->
            <section style="margin-top: 3rem;">
                <div class="card" style="text-align: center; background: #f0f7ff;">
                    <h2 style="color: #0039a6; margin-bottom: 1.5rem;">Статистика за 2025 год</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem;">
                        <div>
                            <div style="font-size: 2rem; color: #0039a6; font-weight: bold;">85%</div>
                            <div>Удовлетворенность</div>
                        </div>
                        <div>
                            <div style="font-size: 2rem; color: #4CAF50; font-weight: bold;">247K</div>
                            <div>Обработано заявок</div>
                        </div>
                        <div>
                            <div style="font-size: 2rem; color: #2196F3; font-weight: bold;">1.2M</div>
                            <div>Оказано услуг</div>
                        </div>
                        <div>
                            <div style="font-size: 2rem; color: #9C27B0; font-weight: bold;">24/7</div>
                            <div>Работаем для вас</div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Футер прижатый к низу -->
    <footer class="sticky-footer">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 1.5rem;">
                <div>
                    <h4 style="color: white; margin-bottom: 1rem;">УВД МВД России</h4>
                    <p>© <?= date('Y') ?> Министерство внутренних дел РФ</p>
                </div>
                <div>
                    <h4 style="color: white; margin-bottom: 1rem;">Контакты</h4>
                    <p><i class="fas fa-phone" style="margin-right: 0.5rem;"></i> 8 (800) 222-74-47</p>
                    <p><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i> info@mvd.gov.ru</p>
                </div>
                <div>
                    <h4 style="color: white; margin-bottom: 1rem;">Адрес</h4>
                    <p><i class="fas fa-map-marker-alt" style="margin-right: 0.5rem;"></i> г. Белово, ул. Советская, д. 23</p>
                </div>
            </div>
            <p style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 1rem; font-size: 0.9rem;">
                Официальный сайт Управления внутренних дел Министерства внутренних дел Российской Федерации
            </p>
        </div>
    </footer>

    <script>
    // Простые анимации
    document.addEventListener('DOMContentLoaded', function() {
        // Анимация карточек при скролле
        const cards = document.querySelectorAll('.card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s, transform 0.5s';
            observer.observe(card);
        });
        
        // Обновление года в футере
        document.getElementById('current-year').textContent = new Date().getFullYear();
    });
    </script>
</body>
</html>