<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

session_start();

function appName(): string
{
    return 'Swide';
}

function baseUrl(): string
{
    return '/';
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    static $cache = null;
    if ($cache !== null && $cache['id'] === $_SESSION['user_id']) {
        return $cache;
    }

    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        logout();
        return null;
    }

    $cache = $user;
    return $user;
}

function isAdmin(): bool
{
    $user = currentUser();
    return $user !== null && $user['role'] === 'admin';
}

function requireLogin(): void
{
    if (!currentUser()) {
        flash('error', 'Bu sayfaya erişmek için giriş yapmalısın.');
        redirect('login.php');
    }
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        http_response_code(403);
        exit('Yetkisiz erişim.');
    }
}

function login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user_id'] = $user['id'];
    return true;
}

function logout(): void
{
    session_unset();
    session_destroy();
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][$type][] = $message;
}

function getFlash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function redirect(string $path): void
{
    header('Location: ' . baseUrl() . ltrim($path, '/'));
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function cartItems(): array
{
    return $_SESSION['cart'] ?? [];
}

function cartCount(): int
{
    return array_sum(cartItems());
}

function cartTotal(): float
{
    $items = cartItems();
    if (!$items) {
        return 0.0;
    }

    $ids = array_keys($items);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $prices = [];
    foreach ($stmt->fetchAll() as $row) {
        $prices[$row['id']] = (float) $row['price'];
    }

    $sum = 0.0;
    foreach ($items as $id => $qty) {
        $sum += ($prices[$id] ?? 0) * $qty;
    }

    return $sum;
}

function seoDefaults(): array
{
    return [
        'title' => appName() . ' | Minecraft Plugin, Discord Bot ve Web Site',
        'description' => 'Swide ile premium Minecraft plugin, Discord bot ve hazır web site scriptlerini güvenli ödeme ile satın alın.',
        'keywords' => 'minecraft plugin, discord bot, web site script, shopier ödeme',
    ];
}
