<?php
require_once 'config/db.php';

$activePage = 'about';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami | Kopi Kenangan Senja</title>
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

  <!-- About Section -->
  <section class="about" id="about">
    <h2 class="reveal-on-scroll"><span>Tentang</span> Kami</h2>
    <p class="reveal-on-scroll">Mengenal lebih dekat perjalanan Kopi Kenangan Senja dalam menyangrai dan menghadirkan biji kopi nusantara serta pilihan terbaik untuk seduhanmu.</p>

    <div class="row reveal-on-scroll">
      <div class="about-img">
        <img src="img/kopi.jpg" alt="Tentang Kopi Kenangan Senja">
      </div>

      <div class="content">
        <h3>Dari Biji Pilihan ke Cangkir Penuh Cerita</h3>
        <p>Kopi Kenangan Senja lahir dari kecintaan pada proses penyangraian yang presisi dan karakter alami setiap biji kopi. Kami menyeleksi beans dari berbagai daerah penghasil kopi unggulan agar aroma dan kekayaan rasanya tetap terjaga.</p>
        <p>Baik untuk seduhan manual brew di rumah maupun espresso harian, setiap batch kami sangrai dengan perhatian penuh terhadap tingkat kematangan (roast level) dan kesegaran kemasan.</p>
        <a href="product.php" class="cta">Jelajahi Katalog Beans</a>
      </div>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>