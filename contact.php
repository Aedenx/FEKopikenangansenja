<?php
require_once 'config/db.php';

$activePage = 'contact';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$statusMsg = '';
$isError = false;

$name = '';
$email = '';
$phone = '';
$messageText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $messageText = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $phone === '') {
        $isError = true;
        $statusMsg = 'Nama, email, dan nomor HP wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $isError = true;
        $statusMsg = 'Format email tidak valid.';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO messages (name, email, phone, message) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $messageText);

        if (mysqli_stmt_execute($stmt)) {
            $isError = false;
            $statusMsg = 'Pesan kamu sudah terkirim. Terima kasih telah menghubungi Kopi Kenangan Senja!';
            $name = '';
            $email = '';
            $phone = '';
            $messageText = '';
        } else {
            $isError = true;
            $statusMsg = 'Gagal menyimpan pesan ke database. Silakan coba lagi.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .contact-alert {
      max-width: 96rem;
      margin: 0 auto 2.5rem;
      padding: 1.3rem 1.8rem;
      border-radius: 12px;
      font-size: 1.4rem;
      text-align: center;
    }
    .contact-alert.success {
      background: rgba(197, 155, 103, 0.14);
      border: 1px solid var(--primary);
      color: var(--primary);
    }
    .contact-alert.error {
      background: rgba(255, 71, 87, 0.14);
      border: 1px solid #ff4757;
      color: #ff8a95;
    }
    .contact-textarea-group {
      display: flex;
      align-items: flex-start !important;
      padding-top: 1.4rem;
    }
    .contact-textarea-group i {
      margin-top: 0.2rem;
    }
    .contact-textarea-group textarea {
      width: 100%;
      min-height: 11rem;
      padding: 0 1.5rem 1.2rem;
      font-size: 1.5rem;
      font-family: 'Poppins', sans-serif;
      background: none;
      color: #fff;
      resize: vertical;
    }
  </style>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <!-- Contact Section -->
  <section class="contact" id="contact">
    <h2 class="reveal-on-scroll"><span>Kontak</span> Kami</h2>
    <p class="reveal-on-scroll">Punya pertanyaan seputar biji kopi, pesanan khusus, atau kerja sama roastery? Kirim pesan langsung ke tim Kopi Kenangan Senja.</p>

    <?php if ($statusMsg !== ''): ?>
      <div class="contact-alert <?= $isError ? 'error' : 'success' ?>">
        <?= htmlspecialchars($statusMsg) ?>
      </div>
    <?php endif; ?>

    <div class="row reveal-on-scroll">
      <iframe
        class="map"
        src="https://www.openstreetmap.org/export/embed.html?bbox=106.6150%2C-6.2150%2C106.6550%2C-6.1850&amp;layer=mapnik"
        title="Lokasi Kopi Kenangan Senja"
        loading="lazy">
      </iframe>

      <form method="POST" action="contact.php">
        <div class="input-group">
          <i data-feather="user" width="18" height="18"></i>
          <input type="text" name="name" required placeholder="Nama Lengkap" value="<?= htmlspecialchars($name) ?>">
        </div>

        <div class="input-group">
          <i data-feather="mail" width="18" height="18"></i>
          <input type="email" name="email" required placeholder="Alamat Email" value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="input-group">
          <i data-feather="phone" width="18" height="18"></i>
          <input type="text" name="phone" required placeholder="No. HP / WhatsApp" value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="input-group contact-textarea-group">
          <i data-feather="message-square" width="18" height="18"></i>
          <textarea name="message" placeholder="Tulis pesan, pertanyaan, atau catatan pesananmu..."><?= htmlspecialchars($messageText) ?></textarea>
        </div>

        <button type="submit" class="btn">Kirim Pesan</button>
      </form>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>