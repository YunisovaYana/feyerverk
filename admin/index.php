<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$totalUsers = $connect->query("SELECT COUNT(*) AS cnt FROM users WHERE role_id = 2")->fetch_assoc()['cnt'];
$totalBookings = $connect->query("SELECT COUNT(*) AS cnt FROM bookings")->fetch_assoc()['cnt'];
$totalRevenue = $connect->query("SELECT SUM(total_price) AS sum FROM bookings WHERE status = 'completed'")->fetch_assoc()['sum'] ?? 0;
$pendingBookings = $connect->query("SELECT COUNT(*) AS cnt FROM bookings WHERE status = 'new'")->fetch_assoc()['cnt'];
$totalServices = $connect->query("SELECT COUNT(*) AS cnt FROM services")->fetch_assoc()['cnt'];
$totalReviews = $connect->query("SELECT COUNT(*) AS cnt FROM reviews")->fetch_assoc()['cnt'];
$avgRating = $connect->query("SELECT AVG(rating) AS avg_r FROM reviews")->fetch_assoc()['avg_r'] ?? 0;
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Панель управления</h1>

    <!-- Красивая сетка статистики -->
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo $totalUsers; ?></div>
                <div class="label">Пользователей</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo $totalBookings; ?></div>
                <div class="label">Бронирований</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo formatPrice($totalRevenue); ?></div>
                <div class="label">Выручка</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo $pendingBookings; ?></div>
                <div class="label">Новых заявок</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo $totalServices; ?></div>
                <div class="label">Услуг</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-info">
                <div class="value"><?php echo number_format($avgRating, 1); ?>★</div>
                <div class="label">Рейтинг (<?php echo $totalReviews; ?> отз.)</div>
            </div>
        </div>
    </div>

    <div class="admin-actions">
        <a href="bookings.php" class="btn">Управление бронированиями</a>
        <a href="services.php" class="btn">Управление услугами</a>
        <a href="users.php" class="btn">Управление пользователями</a>
        <a href="reviews.php" class="btn">Управление отзывами</a>
        <a href="contacts.php" class="btn">Управление обращениями</a>
        <a href="statistics.php" class="btn">Статистика</a>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>