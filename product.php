<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.slug = ? LIMIT 1');
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit('Ürün bulunamadı.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $product['id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    flash('success', 'Ürün sepete eklendi.');
    redirect('cart.php');
}

$seo = [
    'title' => $product['name'] . ' | Swide',
    'description' => mb_substr($product['description'], 0, 150),
];

require __DIR__ . '/includes/header.php';
?>
<article class="card">
    <?php if (!empty($product['image'])): ?><img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>"><?php endif; ?>
    <div class="content">
        <p class="muted"><?= e($product['category_name']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <p><?= e($product['description']) ?></p>
        <p class="price"><?= number_format((float) $product['price'], 2) ?> ₺</p>
        <form method="post">
            <button class="btn" type="submit">Sepete Ekle</button>
        </form>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
