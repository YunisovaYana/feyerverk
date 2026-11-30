<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['new_status'] ?? '';

    // Проверяем текущий статус
    $check = $connect->prepare("SELECT status FROM bookings WHERE id_booking = ?");
    $check->bind_param("i", $booking_id);
    $check->execute();
    $current = $check->get_result()->fetch_assoc();

    if (!$current) {
        $_SESSION['admin_error'] = 'Заявка не найдена';
        header('Location: ../admin/bookings.php');
        exit();
    }

    // ЗАПРЕЩЁННЫЕ переходы:
    // 1. Если статус 'cancelled' — ничего менять нельзя
    // 2. Если статус 'completed' — ничего менять нельзя
    // 3. Нельзя установить статус 'new' (только пользователь изначально создаёт новую)
    // 4. Нельзя установить статус 'cancelled' вручную (это делает пользователь)

    $forbidden = false;
    $error_msg = '';

    if ($current['status'] == 'cancelled') {
        $forbidden = true;
        $error_msg = 'Отменённую заявку изменить нельзя';
    } elseif ($current['status'] == 'completed') {
        $forbidden = true;
        $error_msg = 'Завершённую заявку изменить нельзя';
    } elseif ($new_status == 'new') {
        $forbidden = true;
        $error_msg = 'Нельзя вернуть заявку в статус «Новая»';
    } elseif ($new_status == 'cancelled') {
        $forbidden = true;
        $error_msg = 'Отменить заявку может только клиент';
    }

    // Разрешённые переходы:
    // new → in_progress
    // new → completed (маловероятно, но можно)
    // in_progress → completed
    // in_progress → cancelled (админ может отменить принятую заявку)
    // (если статус new, а админ хочет completed — нелогично, но разрешим)

    if (!$forbidden) {
        $allowed = ['in_progress', 'completed', 'cancelled'];
        if (in_array($new_status, $allowed)) {
            $stmt = $connect->prepare("UPDATE bookings SET status = ? WHERE id_booking = ?");
            $stmt->bind_param("si", $new_status, $booking_id);
            $stmt->execute();
            $_SESSION['admin_success'] = 'Статус заявки обновлён';
        }
    } else {
        $_SESSION['admin_error'] = $error_msg;
    }
}

header('Location: ../admin/bookings.php');
exit();
?>