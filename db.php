<?php

$dbFile = __DIR__ . '/database.sqlite';
$dbDsn = "sqlite:$dbFile";

function getDb(): PDO
{
    static $pdo = null;
    global $dbDsn;

    if ($pdo === null) {
        $pdo = new PDO($dbDsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    return $pdo;
}

function initializeDatabase(): void
{
    $db = getDb();

    $db->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            email TEXT,
            role TEXT NOT NULL CHECK(role IN ("admin", "customer")),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS payment_requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            phone TEXT NOT NULL,
            amount REAL NOT NULL,
            status TEXT NOT NULL DEFAULT "pending",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id)
        )'
    );

    $insert = $db->prepare(
        'INSERT OR IGNORE INTO users (username, password_hash, email, role) VALUES (:username, :password_hash, :email, :role)'
    );

    $insert->execute([
        ':username' => 'admin',
        ':password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        ':email' => 'admin@example.com',
        ':role' => 'admin',
    ]);

    $insert->execute([
        ':username' => 'alice',
        ':password_hash' => password_hash('pass123', PASSWORD_DEFAULT),
        ':email' => 'alice@example.com',
        ':role' => 'customer',
    ]);

    $insert->execute([
        ':username' => 'bob',
        ':password_hash' => password_hash('pass456', PASSWORD_DEFAULT),
        ':email' => 'bob@example.com',
        ':role' => 'customer',
    ]);
}

function getUserByUsername(string $username): ?array
{
    $db = getDb();
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

function getCustomers(): array
{
    $db = getDb();
    $stmt = $db->query('SELECT id, username, email, created_at FROM users WHERE role = "customer" ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function getPaymentRequests(): array
{
    $db = getDb();
    $stmt = $db->query(
        'SELECT pr.id, u.username, pr.phone, pr.amount, pr.status, pr.created_at
         FROM payment_requests pr
         JOIN users u ON pr.user_id = u.id
         ORDER BY pr.created_at DESC'
    );
    return $stmt->fetchAll();
}

function savePaymentRequest(string $username, string $phone, float $amount): bool
{
    $user = getUserByUsername($username);
    if ($user === null) {
        return false;
    }

    $db = getDb();
    $stmt = $db->prepare('INSERT INTO payment_requests (user_id, phone, amount, status) VALUES (:user_id, :phone, :amount, :status)');
    return $stmt->execute([
        ':user_id' => $user['id'],
        ':phone' => $phone,
        ':amount' => $amount,
        ':status' => 'pending',
    ]);
}
