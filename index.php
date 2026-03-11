<?php
require_once __DIR__ . '/includes/functions.php';

$seo = ['title' => 'Swide | Dijital Ürün Mağazası'];
$categories = db()->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
$products = db()->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC LIMIT 9')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Minecraft Plugin, Discord Bot ve Web Site Scriptleri</h1>
    <p>Hızlı, SEO uyumlu ve karanlık temalı Swide mağazası ile dijital ürünlerini güvenle sat. Shopier ödeme adımıyla siparişlerini kolayca tamamla.</p>
    <div class="actions">
        <a class="btn" href="#products">Ürünlere Git</a>
        <a class="btn secondary" href="register.php">Mağazana Katıl</a>
    </div>
</section>

<h2 id="categories">Kategoriler</h2>
<div class="grid cols-3">
    <?php foreach ($categories as $category): ?>
        <article class="card">
            <div class="content">
                <h3><?= e($category['name']) ?></h3>
                <p class="muted"><?= e($category['description'] ?? '') ?></p>
                <a class="btn secondary" href="category.php?slug=<?= e($category['slug']) ?>">Kategoriyi İncele</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<h2 id="products">Yeni Ürünler</h2>
<div class="grid cols-3">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <?php if (!empty($product['image'])): ?>
                <img loading="lazy" src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" />
            <?php endif; ?>
            <div class="content">
                <p class="muted"><?= e($product['category_name']) ?></p>
                <h3><?= e($product['name']) ?></h3>
                <p><?= e($product['description']) ?></p>
                <p class="price"><?= number_format((float) $product['price'], 2) ?> ₺</p>
                <a class="btn" href="product.php?slug=<?= e($product['slug']) ?>">Detay</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
