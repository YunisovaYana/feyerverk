<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

// Добавление
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image_url = '';

    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
        $upload_dir = __DIR__ . '/../assets/media/services/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext = pathinfo($_FILES['service_image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['service_image']['tmp_name'], $upload_dir . $filename)) {
            $image_url = 'assets/media/services/' . $filename;
        }
    }

    $stmt = $connect->prepare("INSERT INTO services (name, category, price, description, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $category, $price, $description, $image_url);
    $stmt->execute();
    header('Location: services.php');
    exit();
}

// Редактирование
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_service'])) {
    $id = $_POST['service_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image_url = $_POST['existing_image'] ?? '';

    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
        $upload_dir = __DIR__ . '/../assets/media/services/';
        $ext = pathinfo($_FILES['service_image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['service_image']['tmp_name'], $upload_dir . $filename)) {
            if (!empty($image_url) && file_exists(__DIR__ . '/../' . $image_url)) {
                unlink(__DIR__ . '/../' . $image_url);
            }
            $image_url = 'assets/media/services/' . $filename;
        }
    }

    $stmt = $connect->prepare("UPDATE services SET name=?, category=?, price=?, description=?, image_url=? WHERE id_service=?");
    $stmt->bind_param("ssdssi", $name, $category, $price, $description, $image_url, $id);
    $stmt->execute();
    header('Location: services.php');
    exit();
}

// Удаление
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $connect->prepare("SELECT image_url FROM services WHERE id_service = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $s = $stmt->get_result()->fetch_assoc();
    if (!empty($s['image_url']) && file_exists(__DIR__ . '/../' . $s['image_url'])) {
        unlink(__DIR__ . '/../' . $s['image_url']);
    }
    $stmt = $connect->prepare("DELETE FROM services WHERE id_service = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('Location: services.php');
    exit();
}

$edit_service = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $connect->prepare("SELECT * FROM services WHERE id_service = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_service = $stmt->get_result()->fetch_assoc();
}

$services = $connect->query("SELECT * FROM services ORDER BY category, id_service")->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/admin_header.php'; ?>

<div class="admin-container">
    <h1 class="section-title">Управление услугами</h1>

    <div class="admin-form">
        <h3><?php echo $edit_service ? 'Редактировать услугу' : 'Добавить новую услугу'; ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_service): ?>
                <input type="hidden" name="service_id" value="<?php echo $edit_service['id_service']; ?>">
                <input type="hidden" name="existing_image" value="<?php echo $edit_service['image_url']; ?>">
            <?php endif; ?>

            <input type="text" name="name" placeholder="Название услуги" value="<?php echo $edit_service ? htmlspecialchars($edit_service['name']) : ''; ?>" required>

            <select name="category" required>
                <?php
                $cats = ['decoration'=>'Оформление','host'=>'Ведущие','photographer'=>'Фотографы','catering'=>'Кейтеринг','entertainment'=>'Развлечения','additional'=>'Дополнительно'];
                foreach ($cats as $k => $v): ?>
                    <option value="<?php echo $k; ?>" <?php echo $edit_service && $edit_service['category'] == $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                <?php endforeach; ?>
            </select>

            <input type="number" name="price" placeholder="Цена (₽)" value="<?php echo $edit_service ? $edit_service['price'] : ''; ?>" required>
            <textarea name="description" rows="3" placeholder="Описание" required><?php echo $edit_service ? htmlspecialchars($edit_service['description']) : ''; ?></textarea>

            <label style="display:block; margin-bottom: 10px; font-weight:600;">Фото (если нужно заменить)</label>
            <input type="file" name="service_image" accept="image/*">

            <button type="submit" name="<?php echo $edit_service ? 'edit_service' : 'add_service'; ?>" class="btn">
                <?php echo $edit_service ? 'Сохранить изменения' : 'Добавить услугу'; ?>
            </button>
            <?php if ($edit_service): ?>
                <a href="services.php" class="btn btn-outline" style="display:block; text-align:center; margin-top:10px;">Отмена</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $s): ?>
                <tr>
                    <td><img src="/prazdnik/localhost/<?php echo getServiceImage($s); ?>" width="60" height="60"></td>
                    <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                    <td><?php echo getCategoryText($s['category']); ?></td>
                    <td><?php echo formatPrice($s['price']); ?></td>
                    <td>
                        <a href="?edit=<?php echo $s['id_service']; ?>" class="btn-edit">Редактировать</a>
                        <a href="?delete=<?php echo $s['id_service']; ?>" class="btn-delete" onclick="return confirm('Удалить?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../include/admin_footer.php'; ?>