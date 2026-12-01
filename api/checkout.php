<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';
require_once '../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (
    !$input ||
    empty($input['items']) ||
    !is_array($input['items']) ||
    empty(trim($input['name'] ?? '')) ||
    empty(trim($input['phone'] ?? '')) ||
    empty(trim($input['address'] ?? ''))
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Data pesanan dan alamat pengiriman wajib diisi.']);
    exit;
}

$loggedCustomer = currentCustomer();

$name    = trim($input['name']);
$email   = trim($input['email'] ?? ($loggedCustomer['email'] ?? '-'));
if ($email === '') {
    $email = '-';
}
$phone   = trim($input['phone']);
$address = trim($input['address']);

$aggregatedQty = [];
foreach ($input['items'] as $item) {
    $prodId = (int)($item['id'] ?? 0);
    $qty    = (int)($item['quantity'] ?? 0);
    if ($prodId > 0 && $qty > 0) {
        $aggregatedQty[$prodId] = ($aggregatedQty[$prodId] ?? 0) + $qty;
    }
}

if (empty($aggregatedQty)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong.']);
    exit;
}

mysqli_begin_transaction($conn);

try {
    $totalAmount = 0;
    $validatedItems = [];

    $stmtSelect = mysqli_prepare(
        $conn,
        "SELECT id, name, price, stock FROM products WHERE id = ? FOR UPDATE"
    );
    $stmtUpdateStock = mysqli_prepare(
        $conn,
        "UPDATE products SET stock = stock - ? WHERE id = ?"
    );

    foreach ($aggregatedQty as $prodId => $qty) {
        mysqli_stmt_bind_param($stmtSelect, "i", $prodId);
        mysqli_stmt_execute($stmtSelect);
        $res = mysqli_stmt_get_result($stmtSelect);
        $prod = mysqli_fetch_assoc($res);

        if (!$prod) {
            throw new Exception("Produk dengan ID {$prodId} tidak ditemukan.");
        }

        $currentStock = (int)$prod['stock'];
        $unitPrice    = (int)$prod['price'];

        if ($currentStock < $qty) {
            throw new Exception("Stok '{$prod['name']}' tidak mencukupi (tersisa {$currentStock}).");
        }

        $subtotal = $unitPrice * $qty;
        $totalAmount += $subtotal;

        $validatedItems[] = [
            'product_id'   => (int)$prod['id'],
            'product_name' => $prod['name'],
            'price'        => $unitPrice,
            'quantity'     => $qty,
            'subtotal'     => $subtotal,
        ];

        mysqli_stmt_bind_param($stmtUpdateStock, "ii", $qty, $prod['id']);
        mysqli_stmt_execute($stmtUpdateStock);
    }

    mysqli_stmt_close($stmtSelect);
    mysqli_stmt_close($stmtUpdateStock);

    $orderCode = 'KS-' . date('YmdHis') . '-' . random_int(1000, 9999);

    $stmtOrder = mysqli_prepare(
        $conn,
        "INSERT INTO orders (order_code, customer_name, customer_email, customer_phone, shipping_address, total_amount)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param(
        $stmtOrder,
        "sssssi",
        $orderCode,
        $name,
        $email,
        $phone,
        $address,
        $totalAmount
    );
    mysqli_stmt_execute($stmtOrder);
    $orderId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmtOrder);

    $stmtItem = mysqli_prepare(
        $conn,
        "INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    foreach ($validatedItems as $vItem) {
        mysqli_stmt_bind_param(
            $stmtItem,
            "iisiii",
            $orderId,
            $vItem['product_id'],
            $vItem['product_name'],
            $vItem['price'],
            $vItem['quantity'],
            $vItem['subtotal']
        );
        mysqli_stmt_execute($stmtItem);
    }

    mysqli_stmt_close($stmtItem);
    mysqli_commit($conn);

    echo json_encode([
        'success'      => true,
        'order_code'   => $orderCode,
        'total_amount' => $totalAmount,
        'items'        => $validatedItems,
    ]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}