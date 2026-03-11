<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$stats = [
    'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'categories' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'products' => (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
];

$seo = ['title' => 'Yönetim Paneli | Swide'];
require __DIR__ . '/../includes/header.php';
?>
<h1>Yönetim Paneli</h1>
<div class="grid cols-3">
    <div class="card"><div class="content"><h3>Kullanıcı</h3><p class="price"><?= $stats['users'] ?></p></div></div>
    <div class="card"><div class="content"><h3>Kategori</h3><p class="price"><?= $stats['categories'] ?></p></div></div>
    <div class="card"><div class="content"><h3>Ürün</h3><p class="price"><?= $stats['products'] ?></p></div></div>
</div>
<div class="actions" style="margin-top:16px;">
    <a class="btn" href="users.php">Kullanıcıları Gör</a>
    <a class="btn" href="categories.php">Kategori Ekle/Gör</a>
    <a class="btn" href="products.php">Ürün Ekle/Gör</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
