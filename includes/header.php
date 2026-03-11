<?php
$seo = array_merge(seoDefaults(), $seo ?? []);
$user = currentUser();
$flashMessages = getFlash();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($seo['title']) ?></title>
    <meta name="description" content="<?= e($seo['description']) ?>" />
    <meta name="keywords" content="<?= e($seo['keywords']) ?>" />
    <link rel="preconnect" href="https://images.unsplash.com" />
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a href="index.php" class="logo">Swide</a>
        <nav>
            <a href="index.php">Ana Sayfa</a>
            <a href="index.php#categories">Kategoriler</a>
            <a href="cart.php">Sepet (<?= cartCount() ?>)</a>
            <?php if ($user): ?>
                <a href="profile.php">Profil</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin/index.php">Yönetim</a>
                <?php endif; ?>
                <a href="logout.php">Çıkış</a>
            <?php else: ?>
                <a href="login.php">Giriş Yap</a>
                <a href="register.php">Kayıt Ol</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php foreach ($flashMessages as $type => $messages): ?>
        <?php foreach ($messages as $message): ?>
            <div class="alert <?= e($type) ?>"><?= e($message) ?></div>
        <?php endforeach; ?>
    <?php endforeach; ?>
