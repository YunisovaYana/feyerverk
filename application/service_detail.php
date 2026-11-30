<?php
require_once __DIR__ . '/../functions/connect.php';
require_once __DIR__ . '/../functions/functions.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: catalog.php'); exit(); }

$stmt = $connect->prepare("SELECT * FROM services WHERE id_service = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if (!$service) { header('Location: catalog.php'); exit(); }

$stmt = $connect->prepare("SELECT * FROM services WHERE category = ? AND id_service != ? LIMIT 3");
$stmt->bind_param("si", $service['category'], $service['id_service']);
$stmt->execute();
$similar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php include __DIR__ . '/../include/header.php'; ?>

<section class="section">
    <div class="container">
        <!-- Хлебные крошки -->
        <div style="font-size: 14px; color: #999; margin-bottom: 30px;">
            <a href="/prazdnik/localhost/index.php" style="color: #C05A46;">Главная</a> /
            <a href="catalog.php" style="color: #C05A46;">Каталог</a> /
            <span style="color: #333;"><?php echo htmlspecialchars($service['name']); ?></span>
        </div>

        <!-- Основная карточка (добавили класс service-detail-wrapper) -->
        <div class="service-detail-wrapper" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 60px; border: 1px solid #eee;">
            <!-- Фото -->
            <div style="background: #F9F6F0; min-height: 450px; display: flex; align-items: center; justify-content: center;">
                <img src="/prazdnik/localhost/<?php echo getServiceImage($service); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" style="width: 100%; height: 100%; object-fit: contain; max-height: 500px;">
            </div>

            <!-- Инфо -->
            <div style="padding: 40px 40px 40px 0; display: flex; flex-direction: column; justify-content: center;">
                <span style="display: inline-block; background: #F5EBE1; color: #C05A46; padding: 6px 16px; border-radius: 30px; font-size: 13px; font-weight: 600; margin-bottom: 15px; width: fit-content; text-transform: uppercase;">
                    <?php echo getCategoryText($service['category']); ?>
                </span>
                <h1 style="font-size: 36px; margin-bottom: 20px; font-weight: 800;"><?php echo htmlspecialchars($service['name']); ?></h1>
                <div style="font-size: 32px; font-weight: 800; color: #C05A46; margin-bottom: 25px;">
                    <?php echo formatPrice($service['price']); ?>
                </div>
                <p style="font-size: 16px; line-height: 1.8; color: #666; margin-bottom: 30px;">
                    <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                </p>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="booking.php?service_id=<?php echo $service['id_service']; ?>" class="btn" style="padding: 15px 40px; font-size: 16px;">Забронировать</a>
                    <a href="catalog.php" class="btn btn-outline" style="padding: 15px 30px;">В каталог</a>
                </div>
            </div>
        </div>

        <!-- Похожие услуги (добавили класс similar-services-grid) -->
        <?php if (!empty($similar)): ?>
            <h2 class="section-title" style="text-align: left; font-size: 28px;">Похожие услуги</h2>
            <div class="catalog-grid similar-services-grid" style="grid-template-columns: repeat(3, 1fr);">
                <?php foreach ($similar as $s): ?>
                    <div class="catalog-card">
                        <div class="card-img" style="background-image: url('/prazdnik/localhost/<?php echo getServiceImage($s); ?>');"></div>
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($s['name']); ?></h3>
                            <div class="price"><?php echo formatPrice($s['price']); ?></div>
                            <a href="service_detail.php?id=<?php echo $s['id_service']; ?>" class="btn btn-outline" style="width: 100%; text-align: center;">Подробнее</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../include/footer.php'; ?>