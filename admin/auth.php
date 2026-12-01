<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentAdmin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    return [
        'id'       => (int)$_SESSION['admin_id'],
        'username' => (string)($_SESSION['admin_username'] ?? ''),
    ];
}

function requireAdminLogin(string $redirectTo = 'login.php'): void
{
    if (!currentAdmin()) {
        header("Location: {$redirectTo}");
        exit;
    }
}