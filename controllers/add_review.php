<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

log_request('add_review.php', $_POST);

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$booking_id = (int)($_GET['booking_id'] ?? 0);
$id_user = $_SESSION['id_user'];

// Проверяем, что бронь принадлежит пользователю и завершена
$stmt = $connect->prepare("
    SELECT b.id_booking, s.name as service_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id_service
    LEFT JOIN reviews r ON r.booking_id = b.id_booking
    WHERE b.id_booking = ? AND b.user_id = ? AND b.status = 'completed' AND r.id_review IS NULL
");
$stmt->bind_param("ii", $booking_id, $id_user);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Вы можете оставить отзыв только к своему завершенному бронированию.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int)($_POST['rating'] ?? 5);
    $text = trim($_POST['text'] ?? '');

    if (!empty($text)) {
        $stmt = $connect->prepare("INSERT INTO reviews (booking_id, user_id, rating, text) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $booking_id, $id_user, $rating, $text);
        $stmt->execute();

        $_SESSION['review_success'] = 'Спасибо за ваш отзыв!';
        header('Location: ../application/reviews.php');
        exit();
    }
}
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="section" style="background: var(--bg-light); min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="review-form-card">
            <h1>Оставить отзыв</h1>
            <p class="service-name">Услуга: <strong><?php echo htmlspecialchars($booking['service_name']); ?></strong></p>

            <form method="POST">
                <div class="rating-stars">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" id="star<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo $i == 5 ? 'checked' : ''; ?>>
                        <label for="star<?php echo $i; ?>">★</label>
                    <?php endfor; ?>
                </div>

                <textarea name="text" placeholder="Расскажите, как прошло ваше мероприятие..." required></textarea>

                <button type="submit" class="btn">Отправить отзыв</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>