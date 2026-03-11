<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$users = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$seo = ['title' => 'Kullanıcılar | Swide'];
require __DIR__ . '/../includes/header.php';
?>
<h1>Kullanıcılar</h1>
<div class="table-wrap">
<table>
<thead><tr><th>ID</th><th>Ad</th><th>Email</th><th>Rol</th><th>Tarih</th></tr></thead>
<tbody>
<?php foreach ($users as $user): ?>
<tr>
    <td><?= (int)$user['id'] ?></td>
    <td><?= e($user['name']) ?></td>
    <td><?= e($user['email']) ?></td>
    <td><?= e($user['role']) ?></td>
    <td><?= e($user['created_at']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
