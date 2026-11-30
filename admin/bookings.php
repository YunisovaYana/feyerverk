<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['new_status'];

    // Проверяем, можно ли менять статус (нельзя, если отменен или завершен)
    $stmt = $connect->prepare("SELECT status FROM bookings WHERE id_booking = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();

    if ($current && $current['status'] != 'cancelled' && $current['status'] != 'completed') {
        if (in_array($new_status, ['in_progress', 'completed'])) {
            $stmt = $connect->prepare("UPDATE bookings SET status = ? WHERE id_booking = ?");
            $stmt->bind_param("si", $new_status, $booking_id);
            if ($stmt->execute()) {
                $_SESSION['admin_success'] = 'Статус заявки №' . $booking_id . ' успешно обновлен!';
            }
        }
    } else {
        $_SESSION['admin_error'] = 'Нельзя изменить статус завершенной или отмененной заявки.';
    }
    header('Location: bookings.php');
    exit();
}

$filter_status = $_GET['status'] ?? '';
$sql = "SELECT b.*, u.full_name, u.email, u.phone, s.name AS service_name
        FROM bookings b
        JOIN users u ON b.user_id = u.id_user
        JOIN services s ON b.service_id = s.id_service";
$params = [];
$types = "";

if (!empty($filter_status)) {
    $sql .= " WHERE b.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}
$sql .= " ORDER BY b.created_at DESC";

$stmt = $connect->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$success = $_SESSION['admin_success'] ?? '';
$error = $_SESSION['admin_error'] ?? '';
unset($_SESSION['admin_success'], $_SESSION['admin_error']);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Управление бронированиями</h1>

    <!-- Уведомления об успехе/ошибке -->
    <?php if ($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="admin-actions">
        <a href="bookings.php" class="btn <?php echo empty($filter_status) ? '' : 'btn-outline'; ?>">Все</a>
        <a href="?status=new" class="btn <?php echo $filter_status == 'new' ? '' : 'btn-outline'; ?>">Новые</a>
        <a href="?status=in_progress" class="btn <?php echo $filter_status == 'in_progress' ? '' : 'btn-outline'; ?>">В работе</a>
        <a href="?status=completed" class="btn <?php echo $filter_status == 'completed' ? '' : 'btn-outline'; ?>">Завершённые</a>
        <a href="?status=cancelled" class="btn <?php echo $filter_status == 'cancelled' ? '' : 'btn-outline'; ?>">Отменённые</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Услуга</th>
                    <th>Дата</th>
                    <th>Стоимость</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?php echo $b['id_booking']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($b['full_name']); ?></strong><br>
                        <small style="color:#999;"><?php echo htmlspecialchars($b['phone']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($b['service_name']); ?></td>
                    <td><?php echo date('d.m.Y', strtotime($b['event_date'])); ?></td>
                    <td><?php echo formatPrice($b['total_price']); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $b['status']; ?>">
                            <?php echo getStatusText($b['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['status'] != 'cancelled' && $b['status'] != 'completed'): ?>
                            <!-- Форма с кнопкой Сохранить (без авто-отправки) -->
                            <form method="POST" style="display: flex; gap: 10px; align-items: center;">
                                <input type="hidden" name="booking_id" value="<?php echo $b['id_booking']; ?>">
                                <select name="new_status" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                                    <option value="in_progress" <?php echo $b['status'] == 'in_progress' ? 'selected' : ''; ?>>В работу</option>
                                    <option value="completed" <?php echo $b['status'] == 'completed' ? 'selected' : ''; ?>>Завершить</option>
                                </select>
                                <button type="submit" class="btn" style="padding: 8px 16px; font-size: 13px;">Сохранить</button>
                            </form>
                        <?php else: ?>
                            <span style="color:#ccc;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>