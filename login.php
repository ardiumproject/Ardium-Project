<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($email, $password)) {
        flash('success', 'Hoş geldin!');
        redirect('index.php');
    }

    flash('error', 'E-posta veya şifre hatalı.');
}

$seo = ['title' => 'Giriş Yap | Swide'];
require __DIR__ . '/includes/header.php';
?>
<h1>Giriş Yap</h1>
<form method="post">
    <label>E-posta</label>
    <input type="email" name="email" required>
    <label>Şifre</label>
    <input type="password" name="password" required>
    <button class="btn" type="submit">Giriş Yap</button>
</form>
<p class="muted">Demo admin hesabı: admin@swide.com / admin123</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
