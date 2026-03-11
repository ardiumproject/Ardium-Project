<?php

declare(strict_types=1);

const DB_PATH = __DIR__ . '/../database/swide.sqlite';

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $isNew = !file_exists(DB_PATH);
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');

        if ($isNew) {
            bootstrapDatabase($pdo);
        }
    }

    return $pdo;
}

function bootstrapDatabase(PDO $pdo): void
{
    $schema = <<<'SQL'
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price REAL NOT NULL,
    image TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    total REAL NOT NULL,
    payment_method TEXT NOT NULL,
    payment_status TEXT NOT NULL DEFAULT 'pending',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    unit_price REAL NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
SQL;

    $pdo->exec($schema);

    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $stmt->execute(['Admin', 'admin@swide.com', $adminPassword, 'admin']);

    $categories = [
        ['Minecraft Plugin', 'minecraft-plugin', 'Sunucu yönetimi ve mini oyun eklentileri'],
        ['Discord Bot', 'discord-bot', 'Moderasyon, ticket ve otomasyon botları'],
        ['Web Site', 'web-site', 'Hazır modern web site scriptleri'],
    ];

    $catStmt = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }

    $products = [
        [1, 'SkyBlock Economy', 'skyblock-economy', 'SkyBlock sunucuları için ekonomi ve market plugini.', 299.90, 'https://images.unsplash.com/photo-1614294149010-950b698f72c0?auto=format&fit=crop&w=1200&q=80'],
        [1, 'Practice PvP Core', 'practice-pvp-core', 'ELO sistemi ve arena yönetimi içeren PvP plugini.', 449.90, 'https://images.unsplash.com/photo-1607853202273-797f1c22a38e?auto=format&fit=crop&w=1200&q=80'],
        [2, 'Ticket Pro Bot', 'ticket-pro-bot', 'Gelişmiş destek/ticket sistemi Discord botu.', 199.90, 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=1200&q=80'],
        [3, 'Agency Landing Kit', 'agency-landing-kit', 'SEO odaklı agency tanıtım web sitesi.', 599.90, 'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=1200&q=80'],
    ];

    $prodStmt = $pdo->prepare('INSERT INTO products (category_id, name, slug, description, price, image) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($products as $product) {
        $prodStmt->execute($product);
    }
}
