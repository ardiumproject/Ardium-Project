<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name && $slug) {
        try {
            $stmt = db()->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
            $stmt->execute([$name, $slug, $description]);
            flash('success', 'Kategori eklendi.');
            redirect('admin/categories.php');
        } catch (Throwable $e) {
            flash('error', 'Slug benzersiz olmalı.');
        }
    } else {
        flash('error', 'Ad ve slug zorunlu.');
    }
}

$categories = db()->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
$seo = ['title' => 'Kategoriler | Swide'];
require __DIR__ . '/../includes/header.php';
?>
<h1>Kategori Yönetimi</h1>
<form method="post">
    <label>Kategori Adı</label><input name="name" required>
    <label>Slug</label><input name="slug" required>
    <label>Açıklama</label><textarea name="description"></textarea>
    <button class="btn" type="submit">Kategori Ekle</button>
</form>

<div class="table-wrap">
<table>
<thead><tr><th>ID</th><th>Ad</th><th>Slug</th><th>Açıklama</th></tr></thead>
<tbody>
<?php foreach ($categories as $category): ?>
<tr>
    <td><?= (int)$category['id'] ?></td>
    <td><?= e($category['name']) ?></td>
    <td><?= e($category['slug']) ?></td>
    <td><?= e($category['description'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
