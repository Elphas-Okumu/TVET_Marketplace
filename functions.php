<?php

require_once __DIR__ . '/db.php';

function sanitizeText(string $value): string
{
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function verifyAdmin(string $username, string $password): bool
{
    $user = getUserByUsername($username);
    return $user !== null && $user['role'] === 'admin' && password_verify($password, $user['password_hash']);
}

function verifyCustomer(string $username, string $password): bool
{
    $user = getUserByUsername($username);
    return $user !== null && $user['role'] === 'customer' && password_verify($password, $user['password_hash']);
}

function requireAdmin(): void
{
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

function requireCustomer(): void
{
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
        header('Location: index.php');
        exit;
    }
}
