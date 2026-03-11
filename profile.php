<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Geçerli bilgi girin.');
    } else {
        try {
            $stmt = db()->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
            $stmt->execute([$name, $email, $user['id']]);
            flash('success', 'Profil güncellendi.');
            redirect('profile.php');
        } catch (Throwable $e) {
            flash('error', 'E-posta başka bir hesapta kayıtlı olabilir.');
        }
    }
}

$orderStmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$orderStmt->execute([$user['id']]);
$orders = $orderStmt->fetchAll();

$seo = ['title' => 'Profil | Swide'];
require __DIR__ . '/includes/header.php';
?>
<h1>Profil Düzenleme</h1>
<form method="post">
    <label>Ad Soyad</label>
    <input name="name" value="<?= e($user['name']) ?>" required>
    <label>E-posta</label>
    <input type="email" name="email" value="<?= e($user['email']) ?>" required>
    <button class="btn" type="submit">Güncelle</button>
</form>

<h2>Siparişlerim</h2>
<div class="table-wrap">
<table>
<thead><tr><th>#</th><th>Tutar</th><th>Ödeme</th><th>Tarih</th></tr></thead>
<tbody>
<?php foreach ($orders as $order): ?>
<tr>
<td><?= (int)$order['id'] ?></td>
<td><?= number_format((float)$order['total'], 2) ?> ₺</td>
<td><?= e($order['payment_method']) ?> / <?= e($order['payment_status']) ?></td>
<td><?= e($order['created_at']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
