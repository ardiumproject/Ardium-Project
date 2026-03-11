<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if ($categoryId && $name && $slug && $description && $price > 0) {
        try {
            $stmt = db()->prepare('INSERT INTO products (category_id, name, slug, description, price, image) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $image]);
            flash('success', 'Ürün eklendi.');
            redirect('admin/products.php');
        } catch (Throwable $e) {
            flash('error', 'Ürün eklenemedi. Slug benzersiz olmalı.');
        }
    } else {
        flash('error', 'Tüm zorunlu alanları doldurun.');
    }
}

$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$products = db()->query('SELECT p.*, c.name category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC')->fetchAll();
$seo = ['title' => 'Ürünler | Swide'];
require __DIR__ . '/../includes/header.php';
?>
<h1>Ürün Yönetimi</h1>
<form method="post">
    <label>Kategori</label>
    <select name="category_id" required>
        <option value="">Seçiniz</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Ürün Adı</label><input name="name" required>
    <label>Slug</label><input name="slug" required>
    <label>Açıklama</label><textarea name="description" required></textarea>
    <label>Fiyat</label><input type="number" step="0.01" name="price" required>
    <label>Görsel URL</label><input name="image">
    <button class="btn" type="submit">Ürün Ekle</button>
</form>

<div class="table-wrap">
<table>
<thead><tr><th>ID</th><th>Kategori</th><th>Ad</th><th>Fiyat</th></tr></thead>
<tbody>
<?php foreach ($products as $product): ?>
<tr>
    <td><?= (int)$product['id'] ?></td>
    <td><?= e($product['category_name']) ?></td>
    <td><?= e($product['name']) ?></td>
    <td><?= number_format((float)$product['price'],2) ?> ₺</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
