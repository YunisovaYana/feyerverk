<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (isLoggedIn()) {
    header('Location: ../profile/index.php');
    exit();
}

$error = $_SESSION['register_error'] ?? '';
$old_full_name = $_SESSION['old_full_name'] ?? '';
$old_username = $_SESSION['old_username'] ?? '';
$old_email = $_SESSION['old_email'] ?? '';
$old_phone = $_SESSION['old_phone'] ?? '';

unset($_SESSION['register_error'], $_SESSION['old_full_name'], $_SESSION['old_username'], $_SESSION['old_email'], $_SESSION['old_phone']);
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="auth-section">
    <div class="auth-card">
        <h2>Регистрация</h2>
        <?php if ($error): ?>
            <div class="alert alert-error" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="../controllers/register.php">
            <input type="text" name="full_name" placeholder="ФИО" value="<?php echo htmlspecialchars($old_full_name); ?>" required>
            <input type="text" name="username" placeholder="Логин (латиница, от 6 символов)" value="<?php echo htmlspecialchars($old_username); ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($old_email); ?>" required>
            <input type="tel" name="phone" placeholder="Телефон" value="<?php echo htmlspecialchars($old_phone); ?>" required>
            <input type="password" name="password" placeholder="Пароль (от 8 символов)" required>
            <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>
        <p class="auth-footer">Уже есть аккаунт? <a href="../login.php">Войти</a></p>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>