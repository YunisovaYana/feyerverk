<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

log_request('add_booking.php', $_POST);

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    $service_id = (int)$_POST['service_id'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $guests_count = (int)$_POST['guests_count'];
    $special_requests = trim($_POST['special_requests'] ?? '');

    $current_datetime = date('Y-m-d H:i:s');
    $booking_datetime = $event_date . ' ' . $event_time . ':00';

    if ($booking_datetime <= $current_datetime) {
        http_response_code(400);
        $_SESSION['booking_error'] = 'Невозможно забронировать услугу на прошедшую дату или время.';
        exit();
    }

    $stmt = $connect->prepare("SELECT price FROM services WHERE id_service = ?");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $service = $stmt->get_result()->fetch_assoc();

    if ($service) {
        $base = $service['price'];
        $extra = floor(($guests_count - 1) / 10) * 1000;
        $total = $base + $extra;

        file_put_contents(
            $_SERVER['DOCUMENT_ROOT'] . '/debug.log',
            "Получено event_date: " . $event_date . "\n" .
            "Получено event_time: " . $event_time . "\n" .
            "Текущая дата сервера: " . date('Y-m-d') . "\n" .
            "Текущее время сервера: " . date('H:i:s') . "\n" .
            "Проверка даты и времени не выполняется, сразу идёт INSERT\n\n",
            FILE_APPEND
        );

        $stmt = $connect->prepare("
            INSERT INTO bookings (user_id, service_id, event_date, event_time, guests_count, special_requests, total_price, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'new')
        ");
        $stmt->bind_param("iissisd", $id_user, $service_id, $event_date, $event_time, $guests_count, $special_requests, $total);

        if ($stmt->execute()) {
            $_SESSION['booking_success'] = 'Ваша заявка успешно отправлена! Менеджер свяжется с вами.';
        }
    }

    header('Location: ../profile/index.php');
    exit();
}

header('Location: ../application/catalog.php');
exit();
?>