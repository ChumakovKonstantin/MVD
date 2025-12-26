<?php
require_once 'config.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Услуги - УВД МВД</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Дополнительные стили для страницы услуг */
        .services-hero {
            background: linear-gradient(rgba(0,57,166,0.9), rgba(0,39,102,0.9));
            color: white;
            text-align: center;
            padding: 4rem 1rem;
            margin-bottom: 2rem;
        }
        
        .service-category {
            margin-bottom: 3rem;
        }
        
        .service-item {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
            border-left: 4px solid #0039a6;
            transition: transform 0.3s;
        }
        
        .service-item:hover {
            transform: translateX(5px);
        }
        
        .service-icon {
            font-size: 2rem;
            color: #0039a6;
            margin-bottom: 1rem;
        }
        
        .service-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .status-available {
            background: #4CAF50;
            color: white;
        }
        
        .status-online {
            background: #2196F3;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Навигация -->
    <?php include 'navigation.php'; ?>
    
    <!-- Уведомления -->
    <?php showFlash(); ?>

    <!-- Заголовок -->
    <section class="services-hero">
        <h1>Услуги Управления внутренних дел</h1>
        <p>Государственные услуги, предоставляемые МВД России</p>
    </section>

    <!-- Основной контент -->
    <main style="max-width: 1200px; margin: 0 auto; padding: 0 1rem 3rem;">
        
        <!-- Популярные услуги -->
        <section class="service-category">
            <h2 style="color: #0039a6; margin-bottom: 1.5rem; border-bottom: 2px solid #eee; padding-bottom: 0.5rem;">
                <i class="fas fa-star"></i> Популярные услуги
            </h2>
            
            <div class="grid">
                <?php
                $popularServices = [
                    [
                        'icon' => 'fa-id-card',
                        'title' => 'Паспорт гражданина РФ',
                        'desc' => 'Выдача и замена паспорта',
                        'time' => '10 дней',
                        'status' => 'available'
                    ],
                    [
                        'icon' => 'fa-car',
                        'title' => 'Водительское удостоверение',
                        'desc' => 'Получение и замена прав',
                        'time' => '15 дней',
                        'status' => 'available'
                    ],
                    [
                        'icon' => 'fa-passport',
                        'title' => 'Заграничный паспорт',
                        'desc' => 'Биометрический паспорт',
                        'time' => '1 месяц',
                        'status' => 'available'
                    ],
                    [
                        'icon' => 'fa-shield-alt',
                        'title' => 'Справка о несудимости',
                        'desc' => 'Справка об отсутствии судимости',
                        'time' => '30 дней',
                        'status' => 'available'
                    ]
                ];
                
                foreach ($popularServices as $service): ?>
                <div class="service-item">
                    <i class="fas <?= $service['icon'] ?> service-icon"></i>
                    <h3><?= $service['title'] ?></h3>
                    <p><?= $service['desc'] ?></p>
                    <p><small>Срок: <?= $service['time'] ?></small></p>
                    <span class="service-status status-<?= $service['status'] ?>">
                        <?= $service['status'] == 'available' ? 'Доступно' : 'Онлайн' ?>
                    </span>
                    <?php if (isLoggedIn()): ?>
                        <button class="btn btn-primary" style="margin-top: 1rem; width: 100%;">Подать заявку</button>
                    <?php else: ?>
                        <button class="btn btn-secondary" style="margin-top: 1rem; width: 100%;" onclick="alert('Для подачи заявки необходимо авторизоваться')">Войти для подачи</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Онлайн услуги -->
        <section class="service-category">
            <h2 style="color: #0039a6; margin-bottom: 1.5rem; border-bottom: 2px solid #eee; padding-bottom: 0.5rem;">
                <i class="fas fa-laptop"></i> Онлайн услуги
            </h2>
            
            <div class="grid">
                <?php
                $onlineServices = [
                    [
                        'icon' => 'fa-file-signature',
                        'title' => 'Электронное заявление',
                        'desc' => 'Подача заявления онлайн',
                        'online' => true
                    ],
                    [
                        'icon' => 'fa-search',
                        'title' => 'Проверка штрафов',
                        'desc' => 'Проверка штрафов ГИБДД',
                        'online' => true
                    ],
                    [
                        'icon' => 'fa-history',
                        'title' => 'Отслеживание заявки',
                        'desc' => 'Статус вашей заявки',
                        'online' => true
                    ],
                    [
                        'icon' => 'fa-print',
                        'title' => 'Электронные копии',
                        'desc' => 'Получение документов онлайн',
                        'online' => true
                    ]
                ];
                
                foreach ($onlineServices as $service): ?>
                <div class="service-item" style="border-left-color: #2196F3;">
                    <i class="fas <?= $service['icon'] ?> service-icon"></i>
                    <h3><?= $service['title'] ?></h3>
                    <p><?= $service['desc'] ?></p>
                    <span class="service-status status-online">
                        <i class="fas fa-wifi"></i> Онлайн
                    </span>
                    <button class="btn btn-primary" style="margin-top: 1rem; width: 100%;">
                        <i class="fas fa-external-link-alt"></i> Перейти
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Категории услуг -->
        <section class="service-category">
            <h2 style="color: #0039a6; margin-bottom: 1.5rem; border-bottom: 2px solid #eee; padding-bottom: 0.5rem;">
                <i class="fas fa-list"></i> Категории услуг
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <?php
                $categories = [
                    [
                        'title' => 'Документы',
                        'services' => ['Паспорт РФ', 'Загранпаспорт', 'Свидетельства'],
                        'icon' => 'fa-id-card'
                    ],
                    [
                        'title' => 'Транспорт',
                        'services' => ['Регистрация ТС', 'Водительские права', 'Штрафы'],
                        'icon' => 'fa-car'
                    ],
                    [
                        'title' => 'Безопасность',
                        'services' => ['Лицензия на оружие', 'Разрешения', 'Справки'],
                        'icon' => 'fa-shield-alt'
                    ],
                    [
                        'title' => 'Миграция',
                        'services' => ['ВНЖ', 'Разрешение на работу', 'Гражданство'],
                        'icon' => 'fa-globe'
                    ]
                ];
                
                foreach ($categories as $category): ?>
                <div class="card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <i class="fas <?= $category['icon'] ?>" style="font-size: 2rem; color: #0039a6;"></i>
                        <h3 style="margin: 0;"><?= $category['title'] ?></h3>
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem;">
                        <?php foreach ($category['services'] as $service): ?>
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid #eee;">
                            <i class="fas fa-check" style="color: #4CAF50; margin-right: 0.5rem;"></i>
                            <?= $service ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#" class="btn btn-secondary" style="width: 100%;">Все услуги категории</a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Информация -->
        <div class="card" style="background: #e3f2fd; border-left: 4px solid #2196F3;">
            <div style="display: flex; align-items: start; gap: 1.5rem;">
                <i class="fas fa-info-circle" style="font-size: 2rem; color: #2196F3;"></i>
                <div>
                    <h3>Как получить услугу?</h3>
                    <ol style="margin: 1rem 0; padding-left: 1.5rem;">
                        <li>Авторизуйтесь в системе</li>
                        <li>Выберите нужную услугу</li>
                        <li>Заполните электронное заявление</li>
                        <li>Отслеживайте статус в личном кабинете</li>
                    </ol>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-primary">Зарегистрироваться</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </main>

    <!-- Футер -->
    <footer style="background: #002766; color: white; padding: 2rem; text-align: center; margin-top: 3rem;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h3>Контакты для справок</h3>
            <div style="display: flex; justify-content: center; gap: 3rem; margin: 1.5rem 0; flex-wrap: wrap;">
                <div>
                    <i class="fas fa-phone" style="margin-right: 0.5rem;"></i>
                    8 (800) 222-74-47
                </div>
                <div>
                    <i class="fas fa-envelope" style="margin-right: 0.5rem;"></i>
                    info@mvd.gov.ru
                </div>
                <div>
                    <i class="fas fa-clock" style="margin-right: 0.5rem;"></i>
                    Пн-Пт: 9:00-18:00
                </div>
            </div>
            <p>© <?= date('Y') ?> Министерство внутренних дел Российской Федерации</p>
        </div>
    </footer>

    <script>
    // Простые функции для страницы услуг
    document.addEventListener('DOMContentLoaded', function() {
        // Анимация при наведении на услуги
        const serviceItems = document.querySelectorAll('.service-item');
        serviceItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });
        
        // Обработка кнопок подачи заявок
        document.querySelectorAll('.btn-primary').forEach(btn => {
            if (btn.textContent.includes('Подать заявку')) {
                btn.addEventListener('click', function() {
                    alert('Функция подачи заявки будет доступна после полной авторизации');
                });
            }
        });
    });
    </script>
</body>
</html>