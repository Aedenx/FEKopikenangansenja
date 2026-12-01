<?php
require_once 'config/db.php';

$activePage = 'faq';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$faqs = [
    [
        'question' => 'Apakah biji kopi dikirim dalam bentuk whole bean (biji utuh) atau sudah digiling?',
        'answer'   => 'Secara default kami mengirimkan dalam bentuk biji utuh (whole bean) agar aroma dan kesegaran alaminya bertahan lebih lama. Kamu bisa menuliskan catatan preferensi gilingan saat pemesanan bila diperlukan.',
    ],
    [
        'question' => 'Bagaimana cara memilih roast level yang sesuai dengan selera?',
        'answer'   => 'Pilih Medium Roast untuk keseimbangan karakter rasa yang ramah di lidah, atau Medium-Dark / Dark Roast bila kamu menyukai body lebih tebal dengan nuansa cokelat hitam atau rempah yang cocok untuk espresso maupun kopi susu.',
    ],
    [
        'question' => 'Bagaimana cara mengecek status atau riwayat pesanan saya?',
        'answer'   => 'Kamu bisa <a href="login.php">masuk ke akun pelanggan</a> lalu membuka halaman <a href="orders.php">Cek Pesanan</a> untuk melihat kode order, tanggal transaksi, rincian biji kopi, serta status pesanan.',
    ],
    [
        'question' => 'Berapa lama proses pengemasan dan pengiriman setelah checkout?',
        'answer'   => 'Pesanan diproses dalam waktu maksimal 1&times;24 jam setelah konfirmasi pembayaran. Jika ada pertanyaan tambahan, kamu bisa menghubungi kami melalui halaman <a href="contact.php">Kontak</a>.',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FAQ | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <!-- FAQ Section -->
  <section class="faq" id="faq">
    <h2 class="reveal-on-scroll">Pertanyaan <span>Umum</span></h2>
    <p class="reveal-on-scroll">Jawaban singkat seputar biji kopi, proses sangrai, pemesanan, dan pengecekan riwayat order di Kopi Kenangan Senja.</p>

    <div class="faq-list reveal-on-scroll">
      <?php foreach ($faqs as $item): ?>
        <div class="faq-item">
          <h3><?= htmlspecialchars($item['question']) ?></h3>
          <p><?= $item['answer'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>