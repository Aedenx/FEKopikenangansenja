<?php
require_once 'config/db.php';

$activePage = 'blog';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$articles = [
    [
        'slug'     => 'mengenal-roast-level-biji-kopi',
        'tag'      => 'Roasting & Profil Rasa',
        'title'    => 'Mengenal Light, Medium, dan Dark Roast untuk Seduhan Harian',
        'excerpt'  => 'Setiap tingkat penyangraian menonjolkan karakter berbeda—mulai dari keasaman buah yang cerah hingga body tebal bernuansa cokelat hitam dan karamel.',
        'img'      => 'img/kopi.jpg',
        'readTime' => '4 menit baca',
    ],
    [
        'slug'     => 'karakter-single-origin-nusantara',
        'tag'      => 'Single Origin',
        'title'    => 'Membedah Karakter Aceh Gayo dan Sumatra Mandheling',
        'excerpt'  => 'Kenali perbedaan profil aroma, kekentalan seduhan (body), dan aftertaste dari beans nusantara favorit sebelum memilih untuk V60 atau espresso.',
        'img'      => 'img/promo/promo2.jpg',
        'readTime' => '5 menit baca',
    ],
    [
        'slug'     => 'menyimpan-biji-kopi-agar-tetap-segar',
        'tag'      => 'Tips Penyimpanan',
        'title'    => 'Cara Menyimpan Biji Kopi Sangrai Agar Aroma Tetap Terjaga',
        'excerpt'  => 'Hindari paparan cahaya langsung, udara lembap, dan panas berlebih supaya minyak alami serta aroma biji kopi tetap optimal hingga cangkir terakhir.',
        'img'      => 'img/promo/promo1.jpg',
        'readTime' => '3 menit baca',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog | Kopi Kenangan Senja</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/feather-icons"></script>

  <script src="src/app.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .blog-meta-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: 0.9rem;
      font-size: 1.2rem;
    }
    .blog-tag-pill {
      display: inline-block;
      padding: 0.4rem 1.1rem;
      border-radius: 50px;
      font-weight: 600;
      color: var(--primary);
      background-color: rgba(197, 155, 103, 0.14);
      border: 1px solid var(--border-color);
    }
    .blog-read-time {
      color: var(--text-muted);
      font-weight: 400;
    }
    .blog-read-more {
      display: inline-flex !important;
      align-items: center;
      gap: 0.6rem;
    }
  </style>
</head>
<body x-data>

  <?php require_once 'partials/header.php'; ?>

  <!-- Blog Section -->
  <section class="blog" id="blog">
    <h2 class="reveal-on-scroll"><span>Blog</span> Kopi</h2>
    <p class="reveal-on-scroll">Catatan seputar proses sangrai, profil rasa biji kopi, serta panduan seduh praktis untuk menemani ritual ngopi setiap hari.</p>

    <div class="row">
      <?php foreach ($articles as $idx => $post): ?>
        <?php $delayMs = $idx * 110; ?>
        <article class="blog-card reveal-on-scroll" style="--reveal-delay: <?= $delayMs ?>ms;">
          <img src="<?= htmlspecialchars($post['img']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
          <div class="blog-content">
            <div class="blog-meta-top">
              <span class="blog-tag-pill"><?= htmlspecialchars($post['tag']) ?></span>
              <span class="blog-read-time"><?= htmlspecialchars($post['readTime']) ?></span>
            </div>
            <h3><?= htmlspecialchars($post['title']) ?></h3>
            <p><?= htmlspecialchars($post['excerpt']) ?></p>
            <a href="blog-detail.php?slug=<?= urlencode($post['slug']) ?>" class="blog-read-more">
              <span>Baca Selengkapnya</span>
              <i data-feather="arrow-right" width="16" height="16"></i>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>