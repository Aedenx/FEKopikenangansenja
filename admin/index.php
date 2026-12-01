<?php
require_once '../config/db.php';

// Proses Update Status Pesanan
$allowedStatuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];

if (isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = $_POST['status'] ?? '';

    if ($orderId > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $orderId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: index.php?msg=updated');
    exit;
}

// Ambil Statistik KPI
$revRow     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount),0) AS total FROM orders WHERE status IN ('paid','shipped','completed')"));
$pendingRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM orders WHERE status = 'pending'"));
$totalOrd   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM orders"));
$lowStock   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM products WHERE stock <= 10"));

// Filter Status jika ada
$filterStatus = $_GET['status'] ?? '';
if (in_array($filterStatus, $allowedStatuses, true)) {
    $stmtOrders = mysqli_prepare($conn, "SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmtOrders, "s", $filterStatus);
    mysqli_stmt_execute($stmtOrders);
    $orders = mysqli_stmt_get_result($stmtOrders);
} else {
    $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
}

$stmtItems = mysqli_prepare($conn, "SELECT product_name, quantity FROM order_items WHERE order_id = ?");

$pageTitle = 'Dashboard & Pesanan';
$pageSubtitle = 'Ringkasan penjualan biji kopi dan pengelolaan status pengiriman';
require_once 'includes/header.php';
?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert">Status pesanan berhasil diperbarui.</div>
<?php endif; ?>

<!-- KPI SUMMARY CARDS -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <div class="kpi-label">Pendapatan Terkonfirmasi</div>
            <div class="kpi-value">Rp <?= number_format($revRow['total'], 0, ',', '.') ?></div>
            <div class="kpi-sub">Status Paid / Shipped / Completed</div>
        </div>
        <div class="kpi-icon"><i data-feather="dollar-sign"></i></div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-label">Pesanan Menunggu (Pending)</div>
            <div class="kpi-value"><?= $pendingRow['cnt'] ?></div>
            <div class="kpi-sub">Perlu konfirmasi pembayaran</div>
        </div>
        <div class="kpi-icon"><i data-feather="clock"></i></div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-label">Total Semua Pesanan</div>
            <div class="kpi-value"><?= $totalOrd['cnt'] ?></div>
            <div class="kpi-sub">Riwayat transaksi masuk</div>
        </div>
        <div class="kpi-icon"><i data-feather="shopping-cart"></i></div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-label">Varian Stok Menipis (&le; 10)</div>
            <div class="kpi-value"><?= $lowStock['cnt'] ?></div>
            <div class="kpi-sub"><a href="products.php" style="color:var(--primary); text-decoration:none;">Cek stok biji kopi &rarr;</a></div>
        </div>
        <div class="kpi-icon"><i data-feather="alert-triangle"></i></div>
    </div>
</div>

<!-- TABEL PESANAN -->
<div class="panel">
    <div class="panel-header">
        <h2>Daftar Pesanan Biji Kopi</h2>
        <form method="GET" style="display:flex; gap:8px; align-items:center;">
            <select name="status" onchange="this.form.submit()" style="width:auto;">
                <option value="">Semua Status</option>
                <?php foreach ($allowedStatuses as $st): ?>
                    <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Pelanggan</th>
                    <th>Alamat Pengiriman</th>
                    <th>Detail Beans</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($orders) === 0): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:2rem;">Belum ada data pesanan.</td></tr>
                <?php endif; ?>

                <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($o['order_code']) ?></strong><br>
                        <small style="color:var(--text-muted);"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></small>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br>
                        <small style="color:var(--text-muted);"><?= htmlspecialchars($o['customer_phone']) ?></small>
                    </td>
                    <td style="max-width:220px;"><?= htmlspecialchars($o['shipping_address']) ?></td>
                    <td>
                        <?php
                        $orderIdInt = (int)$o['id'];
                        mysqli_stmt_bind_param($stmtItems, "i", $orderIdInt);
                        mysqli_stmt_execute($stmtItems);
                        $itemsRes = mysqli_stmt_get_result($stmtItems);
                        while ($it = mysqli_fetch_assoc($itemsRes)) {
                            echo "&bull; " . htmlspecialchars($it['product_name']) . " <strong>(" . (int)$it['quantity'] . "x)</strong><br>";
                        }
                        ?>
                    </td>
                    <td><strong>Rp <?= number_format($o['total_amount'], 0, ',', '.') ?></strong></td>
                    <td><span class="badge badge-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
                    <td>
                        <form method="POST" style="display:flex; gap:6px;">
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <select name="status" style="width:120px; padding:6px;">
                                <?php foreach ($allowedStatuses as $st): ?>
                                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary btn-sm">Simpan</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
mysqli_stmt_close($stmtItems);
require_once 'includes/footer.php';
?>