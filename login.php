<?php
require_once 'functions/connect.php';
require_once 'functions/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) { header('Location: admin/index.php'); }
    else { header('Location: profile/index.php'); }
    exit();
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<?php include 'include/header.php'; ?>

<section class="auth-section">
    <div class="auth-card">
        <h2>Вход в аккаунт</h2>
        <?php if ($error): ?>
            <div class="alert alert-error" style="color: red; margin-bottom: 15px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="controllers/login.php">
            <input type="text" name="login" placeholder="Логин или Email" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit" class="btn">Войти</button>
        </form>
        <p class="auth-footer">Ещё нет аккаунта? <a href="register/index.php">Зарегистрируйтесь</a></p>
    </div>
</section>

<?php include 'include/footer.php'; ?>