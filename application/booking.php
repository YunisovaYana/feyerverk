<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$service_id = (int)($_GET['service_id'] ?? 0);
$stmt = $connect->prepare("SELECT * FROM services WHERE id_service = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if (!$service) {
    header('Location: catalog.php');
    exit();
}
$base_price = $service['price'];
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="section" style="background: var(--bg-light); min-height: 80vh;">
    <div class="container">
        <h1 class="section-title" style="text-align: left; margin-bottom: 30px;">Оформление бронирования</h1>

        <div class="booking-wrapper">

            <div class="booking-info-card">
                <span style="font-size:12px; color:var(--primary); text-transform:uppercase; font-weight:700;"><?php echo getCategoryText($service['category']); ?></span>
                <h2 style="font-size: 28px; margin: 10px 0 20px;"><?php echo htmlspecialchars($service['name']); ?></h2>
                <p style="color: #666; line-height: 1.6; margin-bottom: 25px;"><?php echo htmlspecialchars($service['description']); ?></p>

                <div class="price-block" style="background: var(--bg-light); padding: 25px; border-radius: 8px;">
                    <p style="display: flex; justify-content: space-between; margin-bottom: 12px; color: #666;">Базовая цена: <span><?php echo formatPrice($base_price); ?></span></p>
                    <p style="display: flex; justify-content: space-between; margin-bottom: 12px; color: #666;">Доплата за гостей: <span id="extraChargeDisplay">0 ₽</span></p>
                    <hr style="border: none; border-top: 1px dashed #ccc; margin: 15px 0;">
                    <p style="display: flex; justify-content: space-between; font-size: 22px; font-weight: 800;">Итого: <span id="finalPriceDisplay" style="color: var(--primary);"><?php echo formatPrice($base_price); ?></span></p>
                    <p style="font-size: 12px; color: #999; margin-top: 10px;">* Доплата 1 000 ₽ за каждые 10 гостей сверх 1-го.</p>
                </div>
            </div>

            <div class="booking-form-card">
                <form method="POST" action="../controllers/add_booking.php">
                    <input type="hidden" name="service_id" value="<?php echo $service['id_service']; ?>">
                    <input type="hidden" name="total_price" id="totalPriceHidden" value="<?php echo $base_price; ?>">

                    <div class="form-group">
                        <label>Дата мероприятия</label>
                        <input type="date" name="event_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Время начала</label>
                        <input type="time" name="event_time" required>
                    </div>
                    <div class="form-group">
                        <label>Количество гостей</label>
                        <input type="number" name="guests_count" id="guestsCount" min="1" max="500" value="1" required oninput="updateTotalPrice()">
                    </div>
                    <div class="form-group">
                        <label>Особые пожелания</label>
                        <textarea name="special_requests" rows="3" placeholder="Опишите ваши пожелания..."></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 16px;">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>