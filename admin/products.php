<?php
require_once '../config/db.php';

$allowedRoasts = ['Light Roast', 'Medium Roast', 'Medium-Dark', 'Dark Roast'];
$allowedExts   = ['jpg', 'jpeg', 'png', 'webp'];

// Tambah Produk Baru
if (isset($_POST['add_product'])) {
    $name   = trim($_POST['name'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $weight = max(1, (int)($_POST['weight_gram'] ?? 250));
    $roast  = in_array($_POST['roast_level'] ?? '', $allowedRoasts, true) ? $_POST['roast_level'] : 'Medium Roast';
    $desc   = trim($_POST['description'] ?? '');
    $price  = max(0, (int)($_POST['price'] ?? 0));
    $stock  = max(0, (int)($_POST['stock'] ?? 0));

    $imgName = '1.jpg';
    if (!empty($_FILES['img']['name']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowedExts, true)) {
            $imgName = 'bean_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            move_uploaded_file($_FILES['img']['tmp_name'], '../img/product/' . $imgName);
        }
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO products (name, origin, weight_gram, roast_level, description, price, stock, img) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssissiis", $name, $origin, $weight, $roast, $desc, $price, $stock, $imgName);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: products.php?msg=added');
    exit;
}

// Hapus Produk
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: products.php?msg=deleted');
    exit;
}

// Update Stok & Harga Cepat
if (isset($_POST['quick_update'])) {
    $id    = (int)($_POST['id'] ?? 0);
    $price = max(0, (int)($_POST['price'] ?? 0));
    $stock = max(0, (int)($_POST['stock'] ?? 0));

    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE products SET price = ?, stock = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $price, $stock, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: products.php?msg=updated');
    exit;
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

$pageTitle = 'Katalog Biji Kopi';
$pageSubtitle = 'Tambah varian baru, atur harga, dan kelola stok kemasan';
require_once 'includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert">
        <?php
        if ($_GET['msg'] === 'added') echo 'Varian biji kopi baru berhasil ditambahkan.';
        elseif ($_GET['msg'] === 'updated') echo 'Harga dan stok produk berhasil diperbarui.';
        elseif ($_GET['msg'] === 'deleted') echo 'Produk berhasil dihapus dari katalog.';
        ?>
    </div>
<?php endif; ?>

<!-- FORM TAMBAH PRODUK -->
<div class="panel">
    <div class="panel-header">
        <h2>+ Tambah Varian Biji Kopi Baru</h2>
    </div>
    <div class="panel-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Biji Kopi</label>
                    <input type="text" name="name" required placeholder="Contoh: Toraja Sapan">
                </div>
                <div class="form-group">
                    <label>Asal Daerah (Origin)</label>
                    <input type="text" name="origin" required placeholder="Toraja, Sulawesi Selatan">
                </div>
                <div class="form-group">
                    <label>Berat Kemasan (gram)</label>
                    <input type="number" name="weight_gram" value="250" min="1" required>
                </div>
                <div class="form-group">
                    <label>Tingkat Sangrai (Roast Level)</label>
                    <select name="roast_level">
                        <?php foreach ($allowedRoasts as $r): ?>
                            <option value="<?= $r ?>" <?= $r === 'Medium Roast' ? 'selected' : '' ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga Jual (Rp)</label>
                    <input type="number" name="price" min="0" required placeholder="45000">
                </div>
                <div class="form-group">
                    <label>Stok Awal (pack)</label>
                    <input type="number" name="stock" value="20" min="0" required>
                </div>
                <div class="form-group">
                    <label>Foto Kemasan</label>
                    <input type="file" name="img" accept="image/*" required>
                </div>
            </div>
            <div class="form-group" style="margin-top:1rem;">
                <label>Catatan Rasa (Tasting Notes &amp; Proses)</label>
                <textarea name="description" rows="2" placeholder="Contoh: Full washed, aroma cokelat hitam, karamel, keasaman rendah..."></textarea>
            </div>
            <button type="submit" name="add_product" class="btn btn-primary" style="margin-top:1rem;">
                <i data-feather="plus-circle" width="16" height="16"></i> Simpan ke Katalog
            </button>
        </form>
    </div>
</div>

<!-- TABEL DAFTAR PRODUK -->
<div class="panel">
    <div class="panel-header">
        <h2>Daftar Stok Biji Kopi Aktif</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Varian &amp; Origin</th>
                    <th>Spesifikasi</th>
                    <th>Harga (Rp)</th>
                    <th>Stok (Pack)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td>
                        <img src="../img/product/<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width:56px; height:56px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                        <small style="color:var(--text-muted);"><?= htmlspecialchars($p['origin']) ?></small>
                    </td>
                    <td><?= (int)$p['weight_gram'] ?>g &bull; <?= htmlspecialchars($p['roast_level']) ?></td>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <td><input type="number" name="price" value="<?= (int)$p['price'] ?>" min="0" style="width:115px;"></td>
                        <td><input type="number" name="stock" value="<?= (int)$p['stock'] ?>" min="0" style="width:80px;"></td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <button type="submit" name="quick_update" class="btn btn-primary btn-sm">Update</button>
                                <a href="products.php?delete=<?= (int)$p['id'] ?>" onclick="return confirm('Hapus varian biji kopi ini?')" class="btn btn-danger btn-sm">Hapus</a>
                            </div>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>