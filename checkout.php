<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$items = cartItems();
if (!$items) {
    flash('error', 'Ödeme için sepetinizde ürün olmalı.');
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $total = cartTotal();
        $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total, payment_method, payment_status) VALUES (?, ?, ?, ?)');
        $orderStmt->execute([currentUser()['id'], $total, 'Shopier', 'paid']);
        $orderId = (int) $pdo->lastInsertId();

        $ids = array_keys($items);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $productStmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
        $productStmt->execute($ids);
        $prices = [];
        foreach ($productStmt->fetchAll() as $row) {
            $prices[$row['id']] = (float) $row['price'];
        }

        $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
        foreach ($items as $productId => $qty) {
            $itemStmt->execute([$orderId, (int) $productId, (int) $qty, $prices[$productId] ?? 0]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        flash('success', 'Shopier ödeme simülasyonu başarılı! Siparişiniz alındı.');
        redirect('profile.php');
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash('error', 'Ödeme sırasında hata oluştu.');
        redirect('checkout.php');
    }
}

$seo = ['title' => 'Ödeme | Swide'];
require __DIR__ . '/includes/header.php';
?>
<h1>Ödeme</h1>
<p>Bu demo projede Shopier ödeme adımı simüle edilir. Gerçek entegrasyonda Shopier API formu kullanılmalıdır.</p>
<form method="post">
    <label>Ödenecek Tutar</label>
    <input type="text" value="<?= number_format(cartTotal(), 2) ?> ₺" disabled>
    <button class="btn" type="submit">Shopier ile Ödemeyi Tamamla</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
