<?php
require_once 'config/db.php';

$activePage = 'promo';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$promos = [
    [
        'badge'       => 'Promo Spesial',
        'title'       => 'Beli 2 Gratis 1 Beans 250g',
        'description' => 'Berlaku untuk pembelian minimal 2 pack biji kopi pilihan ukuran 250g. Hemat stok seduhan harianmu tanpa mengurangi kesegaran hasil sangrai.',
        'img'         => 'img/promo/promo1.jpg',
        'cta_text'    => 'Pilih Beans Promo',
        'cta_link'    => 'product.php',
    ],
    [
        'badge'       => 'Roaster Bundle',
        'title'       => 'Paket Eksplorasi Single Origin',
        'description' => 'Kombinasi varian single origin favorit seperti Aceh Gayo dan Sumatra Mandheling untuk membandingkan karakter aroma, body, dan aftertaste.',
        'img'         => 'img/promo/promo2.jpg',
        'cta_text'    => 'Lihat Katalog Beans',
        'cta_link'    => 'product.php',
    ],
    [
        'badge'       => 'Member & Repeat Order',
        'title'       => 'Akses Riwayat & Checkout Lebih Praktis',
        'description' => 'Masuk ke akun pelanggan untuk menyimpan data pengiriman utama dan memantau riwayat pesanan biji kopimu kapan saja.',
        'img'         => 'img/promo/promo3.jpg',
        'cta_text'    => 'Masuk Akun',
        'cta_link'    => 'login.php',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Promo | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .promo-badge-pill {
      display: inline-block;
      padding: 0.45rem 1.2rem;
      border-radius: 50px;
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--primary);
      background-color: rgba(197, 155, 103, 0.14);
      border: 1px solid var(--border-color);
      margin-bottom: 0.8rem;
    }
    .promo-card-footer {
      margin-top: 1.8rem;
    }
    .promo-card-footer .cta {
      padding: 0.95rem 2rem;
      font-size: 1.35rem;
    }
  </style>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <!-- Promo Section -->
  <section class="promo" id="promo">
    <h2 class="reveal-on-scroll"><span>Promo</span> Spesial</h2>
    <p class="reveal-on-scroll">Manfaatkan penawaran terbaik dari Kopi Kenangan Senja untuk melengkapi stok biji kopi segar di rumah atau kedaimu.</p>

    <div class="row">
      <?php foreach ($promos as $idx => $item): ?>
        <?php $delayMs = $idx * 110; ?>
        <article class="promo-card reveal-on-scroll" style="--reveal-delay: <?= $delayMs ?>ms;">
          <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
          <div style="margin-top: 1.6rem;">
            <span class="promo-badge-pill"><?= htmlspecialchars($item['badge']) ?></span>
            <h3 style="margin-top: 0.2rem;"><?= htmlspecialchars($item['title']) ?></h3>
            <p><?= htmlspecialchars($item['description']) ?></p>
            <div class="promo-card-footer">
              <a href="<?= htmlspecialchars($item['cta_link']) ?>" class="cta"><?= htmlspecialchars($item['cta_text']) ?></a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>