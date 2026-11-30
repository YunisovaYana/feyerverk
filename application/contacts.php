<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

$success = $_SESSION['contact_success'] ?? '';
$error = $_SESSION['contact_error'] ?? '';
unset($_SESSION['contact_success'], $_SESSION['contact_error']);
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="contacts-section">
    <div class="container">
        <h1 class="section-title" style="text-align: center; margin-bottom: 40px;">Контакты</h1>

        <div class="contacts-grid">
            <div class="contact-info-side">
                <div class="contact-info-block">
                    <h4>Телефон</h4>
                    <p>+7 (999) 123-45-67</p>
                    <p>+7 (999) 987-65-43 (отдел бронирования)</p>
                </div>
                <div class="contact-info-block">
                    <h4>Email</h4>
                    <p>info@feyerverk.ru</p>
                    <p>booking@feyerverk.ru</p>
                </div>
                <div class="contact-info-block">
                    <h4>Адрес</h4>
                    <p>г. Москва, ул. Праздничная, д. 10</p>
                    <p>Бизнес-центр «Фейерверк», 3 этаж</p>
                </div>
                <div class="contact-info-block">
                    <h4>Режим работы</h4>
                    <p>Пн-Пт: 10:00 - 20:00</p>
                    <p>Сб: 11:00 - 18:00</p>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <h3>Свяжитесь с нами</h3>
                <p>Оставьте заявку, и мы перезвоним в течение 15 минут.</p>

                <?php if ($success): ?>
                    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="../controllers/send_contact.php" method="POST">
                    <input type="text" name="name" placeholder="Ваше имя" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="tel" name="phone" placeholder="Телефон">
                    <textarea name="message" placeholder="Сообщение" rows="4" required></textarea>
                    <button type="submit" class="btn">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>