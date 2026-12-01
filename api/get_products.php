<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$query = "SELECT id, name, origin, weight_gram, roast_level, description, price, stock, img, created_at
          FROM products
          WHERE stock > 0
          ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal mengambil data produk.']);
    exit;
}

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['price'] = (int)$row['price'];
    $row['stock'] = (int)$row['stock'];
    $row['weight_gram'] = (int)$row['weight_gram'];
    $products[] = $row;
}

echo json_encode($products);