<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Изменение статуса обращения
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_id'])) {
    $contact_id = (int)$_POST['contact_id'];
    $new_status = $_POST['status'];
    $stmt = $connect->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $contact_id);
    $stmt->execute();
    header('Location: contacts.php');
    exit();
}

// Удаление обращения
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $connect->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: contacts.php');
    exit();
}

$contacts = $connect->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Обращения с сайта</h1>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Сообщение</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?php echo date('d.m.Y H:i', strtotime($c['created_at'])); ?></td>
                    <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($c['email']); ?></td>
                    <td><?php echo htmlspecialchars($c['phone'] ?? '—'); ?></td>
                    <td style="max-width: 300px;"><?php echo htmlspecialchars($c['message']); ?></td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 4px; font-size: 12px; color: #fff; font-weight: 600; background: <?php echo $c['status'] == 'new' ? '#F5A623' : '#2ecc71'; ?>">
                            <?php echo $c['status'] == 'new' ? 'Новое' : 'Обработано'; ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="contact_id" value="<?php echo $c['id']; ?>">
                            <select name="status" onchange="this.form.submit()" style="padding: 5px; border-radius: 4px;">
                                <option value="new" <?php echo $c['status'] == 'new' ? 'selected' : ''; ?>>Новое</option>
                                <option value="processed" <?php echo $c['status'] == 'processed' ? 'selected' : ''; ?>>Обработано</option>
                            </select>
                        </form>
                        <a href="?delete=<?php echo $c['id']; ?>" class="btn-cancel" style="margin-left: 10px;" onclick="return confirm('Удалить?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>