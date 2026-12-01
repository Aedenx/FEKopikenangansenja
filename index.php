<?php
require_once 'config/db.php';

$activePage = 'home';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$featuredRes = mysqli_query(
    $conn,
    "SELECT id, name, origin, weight_gram, roast_level, description, price, stock, img
     FROM products
     WHERE stock > 0
     ORDER BY id DESC
     LIMIT 3"
);

$featuredProducts = [];
if ($featuredRes) {
    while ($row = mysqli_fetch_assoc($featuredRes)) {
        $featuredProducts[] = [
            'id'          => (int)$row['id'],
            'name'        => $row['name'],
            'origin'      => $row['origin'],
            'weight_gram' => (int)$row['weight_gram'],
            'roast_level' => $row['roast_level'],
            'description' => $row['description'],
            'price'       => (int)$row['price'],
            'stock'       => (int)$row['stock'],
            'img'         => $row['img'],
        ];
    }
}

$promoSlides = [
    ['img' => 'img/promo/banner2.png', 'alt' => 'Slide Banner Promo 1 - Kopi Kenangan Senja'],
    ['img' => 'img/promo/banner3.png', 'alt' => 'Slide Banner Promo 2 - Kopi Kenangan Senja'],
    ['img' => 'img/promo/banner.jpg', 'alt' => 'Slide Banner Promo 3 - Kopi Kenangan Senja'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | Kopi Kenangan Senja</title>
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

  <!-- Hero Section -->
  <section class="hero" id="home">
    <main class="content">
      <h1>Mari Nikmati Biji <span>Kopi</span> Pilihan</h1>
      <p>Biarkan Kopi Kenangan Senja menjadi teman seduhmu setiap hari. Selamat datang di katalog biji kopi pilihan yang disangrai segar dengan presisi untuk menjaga aroma dan karakter rasa terbaik di setiap cangkir.</p>
      <a href="product.php" class="cta">Lihat Katalog Beans</a>
    </main>
  </section>

  <!-- Running Text Below Hero -->
  <div class="ticker-bar" aria-label="Informasi Promo dan Roastery">
    <div class="ticker-track">
      <div class="ticker-group">
        <div class="ticker-item"><span class="dot"></span> <strong>FRESH ROAST</strong> setiap minggu untuk menjaga aroma &amp; rasa</div>
        <div class="ticker-item"><span class="dot"></span> Promo bulan ini: <strong>Beli 2 Gratis 1</strong> biji kopi 250g</div>
        <div class="ticker-item"><span class="dot"></span> Tersedia varian <strong>Aceh Gayo, Sumatra Mandheling &amp; Arabica Blend</strong></div>
        <div class="ticker-item"><span class="dot"></span> Pengiriman diproses <strong>1&times;24 jam</strong> setelah konfirmasi pembayaran</div>
      </div>
      <div class="ticker-group" aria-hidden="true">
        <div class="ticker-item"><span class="dot"></span> <strong>FRESH ROAST</strong> setiap minggu untuk menjaga aroma &amp; rasa</div>
        <div class="ticker-item"><span class="dot"></span> Promo bulan ini: <strong>Beli 2 Gratis 1</strong> biji kopi 250g</div>
        <div class="ticker-item"><span class="dot"></span> Tersedia varian <strong>Aceh Gayo, Sumatra Mandheling &amp; Arabica Blend</strong></div>
        <div class="ticker-item"><span class="dot"></span> Pengiriman diproses <strong>1&times;24 jam</strong> setelah konfirmasi pembayaran</div>
      </div>
    </div>
  </div>

  <!-- Featured Products Preview Section -->
  <section class="featured-products" id="featured-products">
    <h2 class="reveal-on-scroll"><span>Biji Kopi</span> Unggulan</h2>
    <p class="reveal-on-scroll">Cuplikan pilihan biji kopi segar hasil sangrai kami. Temukan karakter rasa favoritmu sebelum menjelajahi katalog lengkap.</p>

    <div class="featured-grid">
      <?php if (empty($featuredProducts)): ?>
        <p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">
          Belum ada produk biji kopi yang tersedia saat ini.
        </p>
      <?php else: ?>
        <?php foreach ($featuredProducts as $idx => $fp): ?>
          <?php
            $fpJson = htmlspecialchars(json_encode($fp), ENT_QUOTES, 'UTF-8');
            $delayMs = $idx * 110;
          ?>
          <article class="featured-card reveal-on-scroll" style="--reveal-delay: <?= $delayMs ?>ms;">
            <div>
              <img src="img/product/<?= htmlspecialchars($fp['img']) ?>" alt="<?= htmlspecialchars($fp['name']) ?>">
              <div class="featured-meta">
                <?= htmlspecialchars($fp['origin']) ?> &bull; <?= (int)$fp['weight_gram'] ?>g &bull; <?= htmlspecialchars($fp['roast_level']) ?>
              </div>
              <h3><?= htmlspecialchars($fp['name']) ?></h3>
              <p class="featured-desc"><?= htmlspecialchars($fp['description'] ?: 'Biji kopi berkualitas tinggi hasil sangrai segar.') ?></p>
            </div>
            <div>
              <div class="featured-price">Rp <?= number_format($fp['price'], 0, ',', '.') ?></div>
              <div class="featured-actions">
                <button type="button" class="btn-cart-mini" @click="$store.cart.add(<?= $fpJson ?>)">
                  <i data-feather="shopping-cart" width="16" height="16"></i>
                  <span>+ Keranjang</span>
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="featured-more reveal-on-scroll">
      <a href="product.php" class="cta">Lihat Selengkapnya</a>
    </div>
  </section>

  <!-- Slideshow Image Promo Banner -->
  <section class="promo-banner reveal-on-scroll" id="promo-banner" aria-label="Slideshow Banner Promo">
    <div class="banner-slider" id="banner-slider" role="region" aria-roledescription="carousel" aria-label="Banner Promo">
      <div class="banner-slides-track">
        <?php foreach ($promoSlides as $slide): ?>
          <a href="promo.php" class="banner-slide" title="Lihat Promo">
            <img src="<?= htmlspecialchars($slide['img']) ?>" alt="<?= htmlspecialchars($slide['alt']) ?>" class="banner-slide-img">
          </a>
        <?php endforeach; ?>
      </div>

      <button type="button" class="banner-nav-btn prev" id="banner-prev" aria-label="Slide Sebelumnya">
        <i data-feather="chevron-left"></i>
      </button>
      <button type="button" class="banner-nav-btn next" id="banner-next" aria-label="Slide Berikutnya">
        <i data-feather="chevron-right"></i>
      </button>

      <div class="banner-dots" role="tablist" aria-label="Pilih Slide Banner">
        <?php foreach ($promoSlides as $idx => $slide): ?>
          <button type="button"
                  class="banner-dot <?= $idx === 0 ? 'active' : '' ?>"
                  role="tab"
                  aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                  aria-label="Slide <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Video Tentang Kopi -->
  <section class="video-section reveal-on-scroll">
    <h2>Fakta Menarik Tentang Kopi</h2>
    <p>Nikmati video singkat tentang kopi yang akan menambah wawasan dan kecintaanmu pada setiap seduhan.</p>
    <div class="video-container">
      <iframe src="https://www.youtube.com/embed/qZ8F21JsTOU"
              title="10 Fakta Menarik Tentang Kopi"
              allowfullscreen>
      </iframe>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>