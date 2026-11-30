<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM services WHERE 1=1";
$count_sql = "SELECT COUNT(*) as total FROM services WHERE 1=1";
$params = [];
$types = "";

if (!empty($category)) {
    $sql .= " AND category = ?";
    $count_sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}
if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $count_sql .= " AND (name LIKE ? OR description LIKE ?)";
    $s = "%$search%";
    $params[] = $s;
    $params[] = $s;
    $types .= "ss";
}
if (!empty($min_price)) {
    $sql .= " AND price >= ?";
    $count_sql .= " AND price >= ?";
    $params[] = $min_price;
    $types .= "d";
}
if (!empty($max_price)) {
    $sql .= " AND price <= ?";
    $count_sql .= " AND price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$stmt = $connect->prepare($count_sql);
if(!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$total_rows = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

$sql .= " ORDER BY id_service LIMIT ? OFFSET ?";
$stmt = $connect->prepare($sql);
$params_with_limit = $params;
$params_with_limit[] = $limit;
$params_with_limit[] = $offset;
$types_with_limit = $types . "ii";
$stmt->bind_param($types_with_limit, ...$params_with_limit);
$stmt->execute();
$result = $stmt->get_result();
$services = [];
while($row = $result->fetch_assoc()) { $services[] = $row; }

$cat_result = $connect->query("SELECT DISTINCT category FROM services");
$categories = [];
while($row = $cat_result->fetch_assoc()) { $categories[] = $row; }

function buildPageUrl($page) {
    $params = $_GET;
    $params['page'] = $page;
    return '?' . http_build_query($params);
}
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="catalog-section">
    <div class="container">
        <h1 class="catalog-page-title">Каталог услуг</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 40px;">Выберите идеальное решение для вашего праздника</p>

        <!-- Фильтры -->
        <div class="filters-wrapper">
            <form method="GET" class="filters-form">
                <div style="flex: 1;">
                    <label style="font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Поиск</label>
                    <input type="text" name="search" placeholder="Название..." value="<?php echo htmlspecialchars($search); ?>" style="width:100%;">
                </div>
                <div style="flex: 1;">
                    <label style="font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Категория</label>
                    <select name="category" style="width:100%;">
                        <option value="">Все категории</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['category']; ?>" <?php echo $category == $cat['category'] ? 'selected' : ''; ?>><?php echo getCategoryText($cat['category']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label style="font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Цена (₽)</label>
                    <div style="display:flex; gap:10px;">
                        <input type="number" name="min_price" placeholder="от" value="<?php echo htmlspecialchars($min_price); ?>" style="width:100%;">
                        <input type="number" name="max_price" placeholder="до" value="<?php echo htmlspecialchars($max_price); ?>" style="width:100%;">
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn">Применить</button>
                    <a href="catalog.php" class="btn btn-outline">Сбросить</a>
                </div>
            </form>
        </div>

        <!-- Карточки (ИСПОЛЬЗУЕМ КЛАССЫ ИЗ CSS) -->
        <?php if(empty($services)): ?>
            <div style="text-align:center; padding: 40px;">По вашему запросу ничего не найдено</div>
        <?php else: ?>
            <div class="catalog-grid">
                <?php foreach($services as $service): ?>
                    <div class="catalog-card">
                        <!-- ТУТ БЫЛА ОШИБКА: картинка была фоном, а текст вылезал -->
                        <div class="card-img" style="background-image: url('/prazdnik/localhost/<?php echo getServiceImage($service); ?>');"></div>

                        <div class="card-content">
                            <span style="font-size:12px; color:var(--primary); text-transform:uppercase; font-weight:700; margin-bottom:5px; display:block;">
                                <?php echo getCategoryText($service['category']); ?>
                            </span>
                            <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                            <p><?php echo truncate($service['description'], 80); ?></p>

                            <div class="price"><?php echo formatPrice($service['price']); ?></div>

                            <div class="btn-group">
                                <a href="service_detail.php?id=<?php echo $service['id_service']; ?>" class="btn btn-outline">Подробнее</a>
                                <a href="booking.php?service_id=<?php echo $service['id_service']; ?>" class="btn">Забронировать</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Пагинация -->
            <?php if($total_pages > 1): ?>
                <div class="pagination">
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="<?php echo buildPageUrl($i); ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>