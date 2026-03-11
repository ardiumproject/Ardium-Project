<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    exit('Kategori bulunamadı.');
}

$seo = [
    'title' => $category['name'] . ' | Swide',
    'description' => $category['description'] ?: seoDefaults()['description'],
];

$pstmt = db()->prepare('SELECT * FROM products WHERE category_id = ? ORDER BY id DESC');
$pstmt->execute([$category['id']]);
$products = $pstmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<h1><?= e($category['name']) ?></h1>
<p class="muted"><?= e($category['description'] ?? '') ?></p>

<div class="grid cols-3">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <?php if (!empty($product['image'])): ?><img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>"><?php endif; ?>
            <div class="content">
                <h3><?= e($product['name']) ?></h3>
                <p><?= e($product['description']) ?></p>
                <p class="price"><?= number_format((float)$product['price'], 2) ?> ₺</p>
                <a class="btn" href="product.php?slug=<?= e($product['slug']) ?>">Detay</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
