<?php
require_once __DIR__ . '/includes/functions.php';

if (isset($_GET['remove'])) {
    $removeId = (int) $_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    flash('success', 'Ürün sepetten kaldırıldı.');
    redirect('cart.php');
}

$items = cartItems();
$products = [];
if ($items) {
    $ids = array_keys($items);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $product) {
        $products[$product['id']] = $product;
    }
}

$seo = ['title' => 'Sepet | Swide'];
require __DIR__ . '/includes/header.php';
?>
<h1>Sepetim</h1>
<?php if (!$items): ?>
    <p class="muted">Sepetiniz boş görünüyor.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Ürün</th><th>Adet</th><th>Fiyat</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $id => $qty): $p = $products[$id] ?? null; if (!$p) continue; ?>
                <tr>
                    <td><?= e($p['name']) ?></td>
                    <td><?= (int) $qty ?></td>
                    <td><?= number_format((float) $p['price'] * $qty, 2) ?> ₺</td>
                    <td><a class="btn secondary" href="cart.php?remove=<?= (int) $id ?>">Kaldır</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="price">Toplam: <?= number_format(cartTotal(), 2) ?> ₺</p>
    <a class="btn" href="checkout.php">Shopier ile Öde</a>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
