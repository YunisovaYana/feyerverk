<?php
require_once 'functions/connect.php';
require_once 'functions/functions.php';

$result = $connect->query("SELECT * FROM services LIMIT 3");
$featuredServices = [];
while ($row = $result->fetch_assoc()) {
    $featuredServices[] = $row;
}

$reviews_result = $connect->query("
    SELECT r.*, u.full_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id_user
    ORDER BY r.created_at DESC LIMIT 6
");
$sliderReviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $sliderReviews[] = $row;
}
?>
<?php include 'include/header.php'; ?>

<section class="hero">
    <div class="container">
        <h1 class="hero-title"><span class="accent-red">Праздник</span>, который запомнится <span class="accent-red">навсегда</span></h1>
        <p class="hero-text">Организация мероприятий под ключ. От идеи до фейерверка в финале.</p>
        <div class="hero-bg"></div>

        <div class="features-grid">
            <div class="feature-item"><div class="num">01</div><h3>10+ лет опыта</h3><p>Более 1000 мероприятий</p></div>
            <div class="feature-item"><div class="num">02</div><h3>Под ключ</h3><p>Берем на себя все заботы</p></div>
            <div class="feature-item"><div class="num">03</div><h3>Прозрачные цены</h3><p>Никаких скрытых платежей</p></div>
            <div class="feature-item"><div class="num">04</div><h3>Гарантия качества</h3><p>Отвечаем за результат</p></div>
        </div>
    </div>
</section>

<section class="catalog-preview">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Каталог услуг</h2>
            <a href="application/catalog.php" class="section-link">Смотреть всё</a>
        </div>
        <div class="catalog-grid-large">
            <a href="application/catalog.php?category=decoration" class="catalog-card-large">
                <div class="icon-simple"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg></div>
                <h3>Оформление залов</h3>
            </a>
            <a href="application/catalog.php?category=host" class="catalog-card-large">
                <div class="icon-simple"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg></div>
                <h3>Ведущие</h3>
            </a>
            <a href="application/catalog.php?category=photographer" class="catalog-card-large">
                <div class="icon-simple"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg></div>
                <h3>Фотографы</h3>
            </a>
            <a href="application/catalog.php?category=catering" class="catalog-card-large">
                <div class="icon-simple"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg></div>
                <h3>Кейтеринг</h3>
            </a>
        </div>
    </div>
</section>

<section class="popular-section">
    <div class="container">
        <h2 class="section-title">Популярные услуги</h2>
        <div class="popular-grid">
            <?php foreach ($featuredServices as $service): ?>
                <div class="popular-card">
                    <img src="/prazdnik/localhost/<?php echo getServiceImage($service); ?>"
                         alt="<?php echo htmlspecialchars($service['name']); ?>"
                         class="card-image"
                         loading="lazy">

                    <div class="content">
                        <span class="category" style="font-size:12px; color:var(--primary); text-transform:uppercase; font-weight:600;"><?php echo getCategoryText($service['category']); ?></span>
                        <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                        <p style="font-size:14px; color:var(--text-muted);"><?php echo truncate($service['description'], 70); ?></p>
                        <div class="price-row">
                            <span class="price"><?php echo formatPrice($service['price']); ?></span>
                            <a href="application/booking.php?service_id=<?php echo $service['id_service']; ?>" class="btn">Заказать</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <a href="application/catalog.php" class="btn btn-outline">Смотреть все услуги</a>
        </div>
    </div>
</section>

<section class="why-us-home">
    <div class="container">
        <div class="why-us-inner">
            <div class="why-us-text">
                <h2>Мы делаем праздники <span style="color: var(--primary);">особенными</span></h2>
                <p class="subtitle">Каждое мероприятие – это уникальная история. Мы берем на себя все хлопоты, чтобы вы могли просто наслаждаться моментом.</p>

                <ul class="why-us-list">
                    <li>
                        <div class="check-icon">✓</div>
                        <div>
                            <h4>Собственная база</h4>
                            <p>Лучшие ведущие, фотографы и декораторы в одном месте.</p>
                        </div>
                    </li>
                    <li>
                        <div class="check-icon">✓</div>
                        <div>
                            <h4>Прозрачная смета</h4>
                            <p>Никаких скрытых платежей. Вы знаете, за что платите.</p>
                        </div>
                    </li>
                    <li>
                        <div class="check-icon">✓</div>
                        <div>
                            <h4>Полный контроль</h4>
                            <p>Мы на связи 24/7 и решаем любые вопросы на месте.</p>
                        </div>
                    </li>
                </ul>

                <a href="application/about.php" class="btn">Узнать больше о нас</a>
            </div>
            <!-- Правая часть с картинкой -->
            <div class="why-us-img"></div>
        </div>
    </div>
</section>

<?php if (!empty($sliderReviews)): ?>
<section class="reviews-slider-section" style="padding: 80px 0; background: var(--white);">
    <div class="container">
        <h2 class="section-title">Отзывы наших клиентов</h2>
        <div class="reviews-slider" id="reviewsSlider">
            <?php foreach ($sliderReviews as $review): ?>
                <div class="review-slide">
                    <div class="stars"><?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?></div>
                    <div class="text">"<?php echo htmlspecialchars(truncate($review['text'], 120)); ?>"</div>
                    <div class="author">
                        <div class="avatar"><?php echo mb_substr($review['full_name'], 0, 1); ?></div>
                        <div>
                            <div class="name"><?php echo htmlspecialchars($review['full_name']); ?></div>
                            <div style="font-size:12px; color:var(--text-muted);">Клиент</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="slider-controls">
            <button id="prevBtn">&larr;</button>
            <button id="nextBtn">&rarr;</button>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'include/footer.php'; ?>