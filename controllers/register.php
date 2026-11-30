<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

log_request('register.php', $_POST);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $_SESSION['old_full_name'] = $full_name;
    $_SESSION['old_username'] = $username;
    $_SESSION['old_email'] = $email;
    $_SESSION['old_phone'] = $phone;

    if (empty($full_name)) {
        $errors[] = 'Введите ФИО';
    } elseif (mb_strlen($full_name) < 3) {
        $errors[] = 'ФИО должно содержать минимум 3 символа';
    } elseif (!preg_match("/^[А-Яа-яЁё\s\-]+$/u", $full_name)) {
        $errors[] = 'ФИО должно содержать только кириллицу, пробелы и дефис';
    }

    if (empty($username)) {
        $errors[] = 'Введите логин';
    } elseif (!preg_match("/^[A-Za-z0-9_\-\.]{6,}$/", $username)) {
        $errors[] = 'Логин должен содержать от 6 символов: латиница (A-Z, a-z), цифры и спецсимволы (_, -, .)';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }

    if (!isValidPhone($phone)) {
        $errors[] = 'Телефон должен содержать 11 цифр (например, +7 (999) 123-45-67)';
    }

    if (empty($password)) {
        $errors[] = 'Введите пароль';
    } elseif (!isValidPassword($password)) {
        $errors[] = 'Пароль должен содержать минимум 8 символов, включая буквы, цифры и спецсимволы (!@#$%^&* и др.)';
    }

    // Совпадение паролей
    if ($password !== $confirm_password) {
        $errors[] = 'Пароли не совпадают';
    }

    // Уникальность логина
    if (empty($errors)) {
        $check = $connect->prepare("SELECT id_user FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'Пользователь с таким логином уже существует';
        }
    }

    // Уникальность email
    if (empty($errors)) {
        $check = $connect->prepare("SELECT id_user FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'Пользователь с таким email уже существует';
        }
    }

    // Регистрация
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $formatted_phone = formatPhone($phone);

        $stmt = $connect->prepare("INSERT INTO users (username, password, full_name, phone, email, role_id) VALUES (?, ?, ?, ?, ?, 2)");
        $stmt->bind_param("sssss", $username, $hashed, $full_name, $formatted_phone, $email);

        if ($stmt->execute()) {
            $new_id = $connect->insert_id;

            $_SESSION['id_user'] = $new_id;
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $formatted_phone;
            $_SESSION['role_id'] = 2;
            $_SESSION['register_success'] = 'Добро пожаловать в «Фейерверк», ' . $full_name . '!';

            unset($_SESSION['old_full_name'], $_SESSION['old_username'], $_SESSION['old_email'], $_SESSION['old_phone']);

            header('Location: ../profile/index.php');
            exit();
        } else {
            $errors[] = 'Ошибка регистрации: ' . $connect->error;
        }
    }

    if (!empty($errors)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => implode('<br>', $errors)]);
        exit();
    }
}

header('Location: ../register/index.php');
exit();
?>