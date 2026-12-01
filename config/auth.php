<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentCustomer(): ?array
{
    if (empty($_SESSION['customer_id'])) {
        return null;
    }

    return [
        'id'      => (int)$_SESSION['customer_id'],
        'name'    => (string)($_SESSION['customer_name'] ?? ''),
        'email'   => (string)($_SESSION['customer_email'] ?? ''),
        'phone'   => (string)($_SESSION['customer_phone'] ?? ''),
        'address' => (string)($_SESSION['customer_address'] ?? ''),
    ];
}

function requireCustomerLogin(string $redirectTo = 'login.php'): void
{
    if (!currentCustomer()) {
        header("Location: {$redirectTo}");
        exit;
    }
}