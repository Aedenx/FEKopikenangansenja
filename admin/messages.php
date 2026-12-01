<?php
require_once '../config/db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM messages WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: messages.php');
    exit;
}

$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");

$pageTitle = 'Pesan Pelanggan';
$pageSubtitle = 'Pertanyaan dan permintaan grosir/roastery dari formulir kontak';
require_once 'includes/header.php';
?>

<div class="panel">
    <div class="panel-header">
        <h2>Kotak Masuk Pelanggan</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($messages) === 0): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:2rem;">Belum ada pesan masuk.</td></tr>
                <?php endif; ?>

                <?php while ($m = mysqli_fetch_assoc($messages)): ?>
                <tr>
                    <td><small style="color:var(--text-muted);"><?= date('d M Y, H:i', strtotime($m['created_at'])) ?></small></td>
                    <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
                    <td><?= htmlspecialchars($m['email']) ?><br><small><?= htmlspecialchars($m['phone']) ?></small></td>
                    <td><?= nl2br(htmlspecialchars($m['message'] ?? '-')) ?></td>
                    <td>
                        <a href="messages.php?delete=<?= (int)$m['id'] ?>" onclick="return confirm('Hapus pesan ini?')" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>