<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['id_user'];

// Получаем актуальные данные пользователя из БД
$stmt = $connect->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$currentUser = $stmt->get_result()->fetch_assoc();

// Получаем бронирования (добавили LEFT JOIN с отзывами, чтобы узнать, есть ли уже отзыв)
$stmt = $connect->prepare("
    SELECT b.*, s.name as service_name, r.id_review
    FROM bookings b
    JOIN services s ON b.service_id = s.id_service
    LEFT JOIN reviews r ON r.booking_id = b.id_booking
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$success = $_SESSION['profile_success'] ?? '';
$error = $_SESSION['profile_error'] ?? '';
$review_success = $_SESSION['review_success'] ?? '';
unset($_SESSION['profile_success'], $_SESSION['profile_error'], $_SESSION['review_success']);
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="section" style="background: var(--bg-light); min-height: 80vh;">
    <div class="container">
        <h1 class="section-title" style="text-align: left; margin-bottom: 30px;">Личный кабинет</h1>

        <?php if ($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($review_success): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;"><?php echo $review_success; ?></div>
        <?php endif; ?>

        <!-- Вкладки -->
        <div class="profile-tabs">
            <button class="profile-tab-btn active" data-tab="tab-bookings">Мои бронирования</button>
            <button class="profile-tab-btn" data-tab="tab-settings">Мои данные</button>
        </div>

        <!-- Вкладка 1: Бронирования -->
        <div id="tab-bookings" class="profile-tab-content active">
            <?php if(empty($bookings)): ?>
                <div style="background: #fff; padding: 40px; border-radius: 8px; text-align: center; border: 1px solid #eee;">
                    <p style="margin-bottom: 20px; color: #666;">У вас пока нет бронирований.</p>
                    <a href="../application/catalog.php" class="btn">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div style="display: grid; gap: 20px;">
                    <?php foreach($bookings as $b): ?>
                        <div style="background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 25px; border: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                            <div>
                                <h3 style="font-size: 20px; margin-bottom: 5px;"><?php echo htmlspecialchars($b['service_name']); ?></h3>
                                <p style="color: #777; font-size: 14px;">Дата: <?php echo date('d.m.Y', strtotime($b['event_date'])); ?> · Гостей: <?php echo $b['guests_count']; ?></p>
                                <p style="font-size: 20px; font-weight: 800; margin-top: 10px; color: var(--text-dark);"><?php echo formatPrice($b['total_price']); ?></p>
                            </div>
                            <div style="text-align: right;">
                                <span style="padding: 8px 16px; border-radius: 4px; font-size: 13px; color: #fff; background: <?php echo getStatusColor($b['status']); ?>; display: inline-block; margin-bottom: 15px; font-weight: 600; text-transform: uppercase;">
                                    <?php echo getStatusText($b['status']); ?>
                                </span><br>

                                <?php if($b['status'] == 'new'): ?>

                                    <form method="POST" action="../controllers/cancel_booking.php">
                                        <input type="hidden" name="booking_id" value="<?php echo $b['id_booking']; ?>">
                                        <button type="submit" class="btn btn-outline" style="padding: 8px 20px; font-size: 13px; color: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Отменить заявку?')">Отменить</button>
                                    </form>
                                <?php elseif($b['status'] == 'completed'): ?>

                                    <?php if(empty($b['id_review'])): ?>
                                        <a href="../controllers/add_review.php?booking_id=<?php echo $b['id_booking']; ?>" class="btn" style="padding: 8px 20px; font-size: 13px;">Оставить отзыв</a>
                                    <?php else: ?>
                                        <span style="display: inline-block; color: #2ecc71; font-weight: 600; font-size: 14px; padding: 8px 0;">✓ Отзыв оставлен</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="tab-settings" class="profile-tab-content">
            <div style="max-width: 600px;">
                <form method="POST" action="../controllers/update_profile.php" class="profile-form-custom" style="background: #fff; padding: 40px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <div class="form-group">
                        <label>ФИО</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($currentUser['phone']); ?>" required>
                    </div>

                    <hr style="margin: 30px 0; border: none; border-top: 1px dashed #ddd;">

                    <p style="font-size: 14px; color: #777; margin-bottom: 20px;">Для смены пароля заполните оба поля ниже (иначе оставьте пустыми):</p>
                    <div class="form-group">
                        <label>Старый пароль</label>
                        <input type="password" name="old_password" placeholder="Введите текущий пароль">
                    </div>
                    <div class="form-group">
                        <label>Новый пароль</label>
                        <input type="password" name="new_password" placeholder="Минимум 8 символов">
                    </div>

                    <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Сохранить изменения</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.profile-tab-btn');
    const tabContents = document.querySelectorAll('.profile-tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.getAttribute('data-tab');

            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            tabContents.forEach(content => {
                content.classList.remove('active');
                if (content.id === tabId) {
                    content.classList.add('active');
                }
            });
        });
    });
});
</script>

<?php include __DIR__ . '/../include/footer.php'; ?>