<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$byStatus = $connect->query("
    SELECT status, COUNT(*) AS cnt, SUM(total_price) AS total
    FROM bookings GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

$byCategory = $connect->query("
    SELECT s.category, COUNT(b.id_booking) AS cnt, SUM(b.total_price) AS total
    FROM services s
    LEFT JOIN bookings b ON b.service_id = s.id_service
    GROUP BY s.category
")->fetch_all(MYSQLI_ASSOC);

$topServices = $connect->query("
    SELECT s.name, COUNT(b.id_booking) AS cnt
    FROM services s
    LEFT JOIN bookings b ON b.service_id = s.id_service
    GROUP BY s.id_service
    ORDER BY cnt DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="stats-page">
    <div class="container">
        <h1 class="section-title">Статистика</h1>

        <!-- Блок 1 -->
        <div class="stats-block">
            <h2>Бронирования по статусам</h2>
            <table>
                <thead>
                    <tr><th>Статус</th><th>Количество</th><th>Сумма</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($byStatus as $row): ?>
                    <tr>
                        <td><strong><?php echo getStatusText($row['status']); ?></strong></td>
                        <td><?php echo $row['cnt']; ?></td>
                        <td><?php echo formatPrice($row['total'] ?? 0); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Блок 2 -->
        <div class="stats-block">
            <h2>Услуги по категориям</h2>
            <table>
                <thead>
                    <tr><th>Категория</th><th>Заказано</th><th>Сумма</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($byCategory as $row): ?>
                    <tr>
                        <td><strong><?php echo getCategoryText($row['category']); ?></strong></td>
                        <td><?php echo $row['cnt']; ?></td>
                        <td><?php echo formatPrice($row['total'] ?? 0); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Блок 3 -->
        <div class="stats-block">
            <h2>Топ-5 популярных услуг</h2>
            <table>
                <thead>
                    <tr><th>#</th><th>Услуга</th><th>Заказано</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($topServices as $i => $row): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo $row['cnt']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>