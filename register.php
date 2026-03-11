<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('error', 'Lütfen geçerli bilgiler girin.');
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
            flash('success', 'Kayıt başarılı. Şimdi giriş yapabilirsin.');
            redirect('login.php');
        } catch (Throwable $e) {
            flash('error', 'Bu e-posta zaten kayıtlı olabilir.');
        }
    }
}

$seo = ['title' => 'Kayıt Ol | Swide'];
require __DIR__ . '/includes/header.php';
?>
<h1>Kayıt Ol</h1>
<form method="post">
    <label>Ad Soyad</label>
    <input name="name" required>
    <label>E-posta</label>
    <input type="email" name="email" required>
    <label>Şifre</label>
    <input type="password" name="password" minlength="6" required>
    <button class="btn" type="submit">Kayıt Ol</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
