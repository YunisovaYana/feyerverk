<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

// Проверяем, может ли текущий пользователь оставить отзыв
$canReview = false;
$pendingBooking = null;

if (isLoggedIn()) {
    $id_user = $_SESSION['id_user'];
    $stmt = $connect->prepare("
        SELECT b.id_booking, s.name as service_name
        FROM bookings b
        JOIN services s ON b.service_id = s.id_service
        LEFT JOIN reviews r ON r.booking_id = b.id_booking
        WHERE b.user_id = ? AND b.status = 'completed' AND r.id_review IS NULL
        LIMIT 1
    ");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $pendingBooking = $stmt->get_result()->fetch_assoc();
    if ($pendingBooking) {
        $canReview = true;
    }
}

$result = $connect->query("
    SELECT r.*, u.full_name, s.name AS service_name, b.event_date
    FROM reviews r
    JOIN users u ON r.user_id = u.id_user
    JOIN bookings b ON r.booking_id = b.id_booking
    JOIN services s ON b.service_id = s.id_service
    ORDER BY r.created_at DESC
");
$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="reviews-page-section">
    <div class="container">
        <h1 class="section-title">Отзывы наших клиентов</h1>
        <p style="text-align:center; color:var(--text-muted); margin-bottom: 40px;">Реальные истории праздников, которые мы создали вместе</p>

        <?php if ($canReview): ?>
            <a href="../controllers/add_review.php?booking_id=<?php echo $pendingBooking['id_booking']; ?>" class="btn btn-leave-review">Оставить отзыв</a>
        <?php endif; ?>

        <div class="reviews-list">
            <?php foreach ($reviews as $rev): ?>
                <div class="review-item">
                    <div class="stars">
                        <?php echo str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']); ?>
                    </div>
                    <div class="text">"<?php echo nl2br(htmlspecialchars($rev['text'])); ?>"</div>

                    <?php if (!empty($rev['admin_reply'])): ?>
                        <div class="reply">
                            <strong style="color:var(--primary); font-size:13px; text-transform:uppercase;">Ответ агентства:</strong><br>
                            <?php echo nl2br(htmlspecialchars($rev['admin_reply'])); ?>
                        </div>
                    <?php endif; ?>

                    <div class="author-info">
                        <div class="avatar"><?php echo mb_substr($rev['full_name'], 0, 1); ?></div>
                        <div>
                            <div style="font-weight:600; font-size:16px;"><?php echo htmlspecialchars($rev['full_name']); ?></div>
                            <div style="font-size:13px; color:var(--text-muted);">
                                <?php echo htmlspecialchars($rev['service_name']); ?> · <?php echo date('d.m.Y', strtotime($rev['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>