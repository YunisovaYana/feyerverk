<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель – Фейерверк</title>
    <link rel="stylesheet" href="/prazdnik/localhost/assets/style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <a href="index.php" class="logo">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z" fill="#C05A46"/>
                        <circle cx="19" cy="5" r="2" fill="#C05A46"/>
                        <circle cx="5" cy="19" r="1.5" fill="#C05A46"/>
                    </svg>
                    <span class="logo-text">Фейерверк <span style="font-size: 14px; font-weight: normal; color: var(--primary);">Админ</span></span>
                </a>

                <!-- Добавили id для меню -->
                <nav class="main-nav" id="adminNav">
                    <a href="index.php">Главная</a>
                    <a href="bookings.php">Бронирования</a>
                    <a href="services.php">Услуги</a>
                    <a href="users.php">Пользователи</a>
                    <a href="reviews.php">Отзывы</a>
                    <a href="statistics.php">Статистика</a>
                    <a href="contacts.php">Обращения</a>
                    <a href="../controllers/logout.php" class="logout-link">Выйти</a>
                </nav>

                <!-- Добавили id для кнопки -->
                <button class="mobile-menu-btn" id="adminBurgerBtn">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#C05A46" stroke-width="2.5" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="17" x2="20" y2="17"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>
    <main>