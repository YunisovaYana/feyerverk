<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['id_user'];
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$old_password = $_POST['old_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';

// Если пользователь хочет сменить пароль
if (!empty($new_password)) {
    // Проверяем старый пароль
    $stmt = $connect->prepare("SELECT password FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!password_verify($old_password, $user['password'])) {
        $_SESSION['profile_error'] = 'Старый пароль введен неверно!';
        header('Location: ../profile/index.php');
        exit();
    }

    // Хешируем новый
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $connect->prepare("UPDATE users SET full_name=?, email=?, phone=?, password=? WHERE id_user=?");
    $stmt->bind_param("ssssi", $full_name, $email, $phone, $hashed, $user_id);
} else {
    // Меняем только данные без пароля
    $stmt = $connect->prepare("UPDATE users SET full_name=?, email=?, phone=? WHERE id_user=?");
    $stmt->bind_param("sssi", $full_name, $email, $phone, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['user_name'] = $full_name;
    $_SESSION['user_email'] = $email;
    $_SESSION['phone'] = $phone;
    $_SESSION['profile_success'] = 'Данные профиля успешно обновлены!';
}

header('Location: ../profile/index.php');
exit();
?>