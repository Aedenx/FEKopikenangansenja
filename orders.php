<?php
require_once 'config/db.php';
require_once 'config/auth.php';

requireCustomerLogin('login.php');

$customer = currentCustomer();
$customerEmail = trim((string)($customer['email'] ?? ''));

$activePage = 'orders';
$showCartCheckout = true;
$footerRevealClass = '';

$statusLabels = [
    'pending'   => 'Menunggu Pembayaran',
    'paid'      => 'Dibayar',
    'shipped'   => 'Dikirim',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
];

$stmtOrders = mysqli_prepare(
    $conn,
    "SELECT id, order_code, customer_name, customer_email, customer_phone, shipping_address, total_amount, status, created_at
     FROM orders
     WHERE LOWER(customer_email) = LOWER(?)
     ORDER BY id DESC"
);
mysqli_stmt_bind_param($stmtOrders, "s", $customerEmail);
mysqli_stmt_execute($stmtOrders);
$resOrders = mysqli_stmt_get_result($stmtOrders);

$orders = [];
$orderIds = [];
while ($row = mysqli_fetch_assoc($resOrders)) {
    $oid = (int)$row['id'];
    $orderIds[] = $oid;
    $rawStatus = strtolower((string)($row['status'] ?? 'pending'));
    $orders[$oid] = [
        'id'               => $oid,
        'order_code'       => $row['order_code'],
        'customer_name'    => $row['customer_name'],
        'customer_email'   => $row['customer_email'],
        'customer_phone'   => $row['customer_phone'],
        'shipping_address' => $row['shipping_address'],
        'total_amount'     => (int)$row['total_amount'],
        'status_label'     => $statusLabels[$rawStatus] ?? ucfirst($rawStatus),
        'created_at'       => $row['created_at'],
        'items'            => [],
    ];
}
mysqli_stmt_close($stmtOrders);

if (!empty($orderIds)) {
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $types = str_repeat('i', count($orderIds));
    $stmtItems = mysqli_prepare(
        $conn,
        "SELECT order_id, product_name, price, quantity, subtotal
         FROM order_items
         WHERE order_id IN ($placeholders)
         ORDER BY id ASC"
    );
    mysqli_stmt_bind_param($stmtItems, $types, ...$orderIds);
    mysqli_stmt_execute($stmtItems);
    $resItems = mysqli_stmt_get_result($stmtItems);

    while ($itemRow = mysqli_fetch_assoc($resItems)) {
        $oid = (int)$itemRow['order_id'];
        if (isset($orders[$oid])) {
            $orders[$oid]['items'][] = [
                'product_name' => $itemRow['product_name'],
                'price'        => (int)$itemRow['price'],
                'quantity'     => (int)$itemRow['quantity'],
                'subtotal'     => (int)$itemRow['subtotal'],
            ];
        }
    }
    mysqli_stmt_close($stmtItems);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Riwayat Pesanan | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .orders-section {
      padding: 8rem 7% 5rem;
      max-width: 105rem;
      margin: 0 auto;
    }
    .orders-header-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1.5rem;
      background-color: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 16px;
      padding: 2rem 2.5rem;
      margin-bottom: 3rem;
    }
    .orders-header-bar h3 {
      font-size: 1.9rem;
      color: #fff;
    }
    .orders-header-bar p {
      font-size: 1.35rem;
      color: var(--text-muted);
      margin: 0.2rem 0 0;
    }
    .btn-logout-link {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.9rem 1.6rem;
      border-radius: 10px;
      background-color: var(--bg-card);
      border: 1px solid var(--border-color);
      color: #ff8a95;
      font-size: 1.35rem;
      font-weight: 600;
    }
    .btn-logout-link:hover {
      border-color: #ff4757;
    }
    .order-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 18px;
      padding: 2.5rem;
      margin-bottom: 2.2rem;
    }
    .order-top {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      padding-bottom: 1.4rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      margin-bottom: 1.6rem;
    }
    .order-code-badge {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--primary);
    }
    .order-status-pill {
      padding: 0.45rem 1.2rem;
      border-radius: 50px;
      font-size: 1.25rem;
      font-weight: 600;
      background: rgba(197, 155, 103, 0.14);
      color: var(--primary);
      border: 1px solid var(--border-color);
    }
    .order-items-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1.6rem;
      font-size: 1.4rem;
    }
    .order-items-table th,
    .order-items-table td {
      padding: 0.9rem 0.6rem;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }
    .order-items-table th {
      color: var(--text-muted);
      font-weight: 600;
    }
    .order-bottom {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      font-size: 1.4rem;
    }
    .order-total-val {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--primary);
    }
  </style>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <section class="orders-section">
    <h2 style="text-align:center; font-size:3.4rem; margin-bottom:1rem;">Riwayat <span>Pesanan</span></h2>
    <p style="text-align:center; color:var(--text-muted); font-size:1.5rem; max-width:56rem; margin:0 auto 3rem;">
      Pantau kode order, status, dan rincian biji kopi yang sudah kamu pesan.
    </p>

    <div class="orders-header-bar">
      <div>
        <h3>Halo, <?= htmlspecialchars($customer['name']) ?></h3>
        <p><?= htmlspecialchars($customer['email']) ?> &bull; <?= htmlspecialchars($customer['phone']) ?></p>
      </div>
      <a href="logout.php" class="btn-logout-link">
        <i data-feather="log-out" width="16" height="16"></i>
        <span>Keluar</span>
      </a>
    </div>

    <?php if (empty($orders)): ?>
      <div class="order-card" style="text-align:center;">
        <p style="font-size:1.5rem; color:var(--text-muted); margin-bottom:1.8rem;">
          Belum ada pesanan yang tercatat untuk akun ini.
        </p>
        <a href="product.php" class="cta">Mulai Belanja Beans</a>
      </div>
    <?php else: ?>
      <?php foreach ($orders as $ord): ?>
        <article class="order-card">
          <div class="order-top">
            <div>
              <div class="order-code-badge"><?= htmlspecialchars($ord['order_code']) ?></div>
              <div style="font-size:1.3rem; color:var(--text-muted);">
                Tanggal: <?= htmlspecialchars($ord['created_at']) ?>
              </div>
            </div>
            <span class="order-status-pill"><?= htmlspecialchars($ord['status_label']) ?></span>
          </div>

          <table class="order-items-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ord['items'] as $it): ?>
                <tr>
                  <td><?= htmlspecialchars($it['product_name']) ?></td>
                  <td>Rp <?= number_format($it['price'], 0, ',', '.') ?></td>
                  <td><?= (int)$it['quantity'] ?></td>
                  <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <div class="order-bottom">
            <div style="color:var(--text-muted);">
              Alamat: <strong style="color:var(--text-main); font-weight:500;"><?= htmlspecialchars($ord['shipping_address']) ?></strong>
            </div>
            <div>
              Total: <span class="order-total-val">Rp <?= number_format($ord['total_amount'], 0, ',', '.') ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>