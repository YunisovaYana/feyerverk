<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Удаление
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $connect->prepare("DELETE FROM users WHERE id_user = ? AND role_id != 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: users.php');
    exit();
}

$users = $connect->query("
    SELECT u.*, r.role_name,
    (SELECT COUNT(*) FROM bookings WHERE user_id = u.id_user) AS bookings_count,
    (SELECT COUNT(*) FROM reviews WHERE user_id = u.id_user) AS reviews_count
    FROM users u
    JOIN role r ON u.role_id = r.id_role
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Управление пользователями</h1>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Логин / ФИО</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Роль</th>
                    <th>Заказы</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo $u['id_user']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($u['username']); ?></strong><br>
                        <small style="color:#999;"><?php echo htmlspecialchars($u['full_name']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['phone']); ?></td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; background: <?php echo $u['role_id'] == 1 ? '#C05A46' : '#999'; ?>">
                            <?php echo $u['role_id'] == 1 ? 'Админ' : 'Клиент'; ?>
                        </span>
                    </td>
                    <td><?php echo $u['bookings_count']; ?></td>
                    <td>
                        <?php if ($u['role_id'] != 1): ?>
                            <a href="?delete=<?php echo $u['id_user']; ?>" class="btn-delete" onclick="return confirm('Удалить?')">Удалить</a>
                        <?php else: ?>
                            <span style="color:#ccc;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>