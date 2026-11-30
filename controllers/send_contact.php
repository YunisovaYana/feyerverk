<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // if (empty($name) || empty($email) || empty($message)) {
    if (empty($name) || empty($message)) {
        $_SESSION['contact_error'] = 'Заполните все обязательные поля';
        header('Location: ../application/contacts.php');
        exit();
    }

    $stmt = $connect->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
        $_SESSION['contact_success'] = 'Спасибо! Ваше сообщение отправлено. Мы перезвоним в течение 15 минут.';
    } else {
        $_SESSION['contact_error'] = 'Ошибка при отправке. Попробуйте позже.';
    }

    header('Location: ../application/contacts.php');
    exit();
}

header('Location: ../application/contacts.php');
exit();
?>