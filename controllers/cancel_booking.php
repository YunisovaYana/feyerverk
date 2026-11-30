<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

log_request('cancel_booking.php', $_GET);

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $id_user = $_SESSION['id_user'];
    $booking_id = (int)$_POST['booking_id'];

    $stmt = $connect->prepare("
        UPDATE bookings
        SET status = 'cancelled'
        WHERE id_booking = ? AND user_id = ? AND status = 'new'
    ");
    $stmt->bind_param("ii", $booking_id, $id_user);
    $stmt->execute();

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['cancel_success'] = 'Бронирование успешно отменено.';
        } else {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Невозможно отменить это бронирование (оно уже отменено, завершено или принадлежит другому пользователю).']);
            exit();
        }
    } else {
        http_response_code(500);
        $_SESSION['cancel_error'] = 'Ошибка сервера при отмене бронирования.';
    }
}

header('Location: ../profile/index.php');
exit();
?>