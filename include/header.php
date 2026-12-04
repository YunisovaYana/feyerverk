<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= isset($pageTitle) ? $pageTitle : 'Фейерверк - Агентство организации праздников'; ?></title>
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yunisovayana.github.io/feyerverk/">
    <meta property="og:title" content="Фейерверк — Организация праздников под ключ">
    <meta property="og:description" content="Детские дни рождения, свадьбы и корпоративы. Идеи декора, чек-листы и спецпредложения для подписчиков канала.">
    <meta property="og:image" content="https://yunisovayana.github.io/feyerverk/assets/media/og/home-preview.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="description" content="<?= isset($pageDescription) ? $pageDescription : 'Организация праздников под ключ'; ?>">
    <meta name="description" content="<?= isset($pageDescription) ? $pageDescription : 'Организация праздников под ключ'; ?>">
    <!-- <title>Фейерверк – Агентство праздников</title> -->
    <link rel="stylesheet" href="/prazdnik/localhost/assets/style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
     <!-- <style>
        .site-header {
            background: #fff;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-text {
            font-size: 28px;
            font-weight: 800;
            color: #1A1818;
        }
        .main-nav {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        .main-nav a {
            color: #1A1818;
            font-size: 15px;
            font-weight: 500;
        }
        .hero {
            padding: 60px 0 40px;
            text-align: center;
        }
        .hero-title {
            font-size: 64px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
            color: #1A1818;
        }
        .hero-bg {
            width: 100%;
            height: 450px;
            background-image: url('/prazdnik/localhost/assets/media/about/five.webp');
            background-size: cover;
            background-position: center;
            border-radius: 8px;
            margin-bottom: 40px;
        }
    </style>  -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js', 'ym');
        ym(00000000, 'init', {clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true});
    </script>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <a href="/prazdnik/localhost/index.php" class="logo">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z" fill="#C05A46"/>
                        <circle cx="19" cy="5" r="2" fill="#C05A46"/>
                        <circle cx="5" cy="19" r="1.5" fill="#C05A46"/>
                    </svg>
                    <span class="logo-text">Фейерверк</span>
                </a>

                <nav class="main-nav" id="mainNav">
                    <a href="/prazdnik/localhost/index.php">Главная</a>
                    <a href="/prazdnik/localhost/application/catalog.php">Услуги</a>
                    <a href="/prazdnik/localhost/application/reviews.php">Отзывы</a>
                    <a href="/prazdnik/localhost/application/about.php">О нас</a>
                    <a href="/prazdnik/localhost/application/contacts.php">Контакты</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="/prazdnik/localhost/profile/index.php">Личный кабинет</a>
                        <?php if (isAdmin()): ?>
                            <a href="/prazdnik/localhost/admin/index.php">Админ панель</a>
                        <?php endif; ?>
                        <a href="/prazdnik/localhost/controllers/logout.php" class="logout-link">Выйти</a>
                    <?php else: ?>
                        <a href="/prazdnik/localhost/login.php">Войти</a>
                        <a href="/prazdnik/localhost/register/index.php" class="btn-register">Регистрация</a>
                    <?php endif; ?>
                </nav>

                <button class="mobile-menu-btn" id="mobileMenuBtn">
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
