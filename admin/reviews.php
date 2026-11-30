<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Обработка ответа
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_review'])) {
    $review_id = (int)$_POST['review_id'];
    $reply = trim($_POST['admin_reply'] ?? '');
    if (!empty($reply)) {
        $stmt = $connect->prepare("UPDATE reviews SET admin_reply = ?, admin_reply_at = NOW() WHERE id_review = ?");
        $stmt->bind_param("si", $reply, $review_id);
        $stmt->execute();
    }
    header('Location: reviews.php');
    exit();
}

// Удаление ответа
if (isset($_GET['delete_reply'])) {
    $id = (int)$_GET['delete_reply'];
    $stmt = $connect->prepare("UPDATE reviews SET admin_reply = NULL, admin_reply_at = NULL WHERE id_review = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: reviews.php');
    exit();
}

// Удаление отзыва
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $connect->prepare("DELETE FROM reviews WHERE id_review = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: reviews.php');
    exit();
}

$reviews = $connect->query("
    SELECT r.*, u.full_name, s.name AS service_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id_user
    JOIN bookings b ON r.booking_id = b.id_booking
    JOIN services s ON b.service_id = s.id_service
    ORDER BY r.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Управление отзывами</h1>

    <div class="admin-reviews-list">
        <?php foreach ($reviews as $r): ?>
            <div class="admin-review-card">
                <div class="admin-review-header">
                    <div>
                        <strong><?php echo htmlspecialchars($r['full_name']); ?></strong>
                        <div class="meta">Услуга: <?php echo htmlspecialchars($r['service_name']); ?> · <?php echo date('d.m.Y H:i', strtotime($r['created_at'])); ?></div>
                    </div>
                    <div style="color: var(--primary); font-size: 20px;">
                        <?php echo str_repeat('★', $r['rating']) . str_repeat('☆', 5 - $r['rating']); ?>
                    </div>
                </div>

                <div class="admin-review-text"><?php echo nl2br(htmlspecialchars($r['text'])); ?></div>

                <?php if (!empty($r['admin_reply'])): ?>
                    <!-- Ответ без красной полоски -->
                    <div class="admin-review-reply">
                        <div style="font-size: 12px; font-weight: 700; color: var(--primary); text-transform: uppercase; margin-bottom: 5px;">Ответ администратора</div>
                        <p><?php echo nl2br(htmlspecialchars($r['admin_reply'])); ?></p>
                        <a href="?delete_reply=<?php echo $r['id_review']; ?>" style="font-size: 12px; color: #999; text-decoration: underline; margin-top: 10px; display: inline-block;" onclick="return confirm('Удалить ответ?')">Удалить ответ</a>
                    </div>
                <?php else: ?>
                    <form method="POST" style="margin-bottom: 20px;">
                        <input type="hidden" name="review_id" value="<?php echo $r['id_review']; ?>">
                        <textarea name="admin_reply" rows="3" placeholder="Напишите ответ..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Inter', sans-serif; margin-bottom: 10px;" required></textarea>
                        <button type="submit" name="reply_review" class="btn" style="padding: 8px 20px; font-size: 14px;">Ответить</button>
                    </form>
                <?php endif; ?>

                <a href="?delete=<?php echo $r['id_review']; ?>" class="btn-delete" style="font-size: 14px; font-weight: 500;" onclick="return confirm('Удалить отзыв полностью?')">Удалить отзыв</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>