<?php
require_once 'config/db.php';

$activePage = 'blog';
$showCartCheckout = false;
$footerRevealClass = 'reveal-on-scroll';

$posts = [
    'mengenal-roast-level-biji-kopi' => [
        'title'    => 'Mengenal Light, Medium, dan Dark Roast untuk Seduhan Harian',
        'category' => 'Roasting & Profil Rasa • 4 menit baca',
        'img'      => 'img/kopi.jpg',
        'sections' => [
            [
                'heading' => 'Kenapa Roast Level Berpengaruh pada Rasa?',
                'body'    => 'Selama proses sangrai (roasting), suhu dan waktu memengaruhi karamelisasi gula alami serta keasaman bawaan biji kopi. Semakin lama dan gelap penyangraiannya, karakter asli asal daerah cenderung bergeser ke arah rasa sangrai yang lebih kuat dan pahit manis.',
            ],
            [
                'heading' => 'Karakter Umum Tiap Tingkat Sangrai',
                'body'    => 'Medium Roast umumnya menyeimbangkan manis, acidity yang ramah, dan body yang nyaman untuk dinikmati tanpa terasa terlalu tajam. Sementara Medium-Dark hingga Dark Roast menonjolkan body lebih penuh dengan nuansa cokelat hitam, rempah, atau kacang panggang yang cocok untuk espresso maupun kopi susu.',
            ],
        ],
    ],
    'karakter-single-origin-nusantara' => [
        'title'    => 'Membedah Karakter Aceh Gayo dan Sumatra Mandheling',
        'category' => 'Single Origin • 5 menit baca',
        'img'      => 'img/promo/promo2.jpg',
        'sections' => [
            [
                'heading' => 'Aceh Gayo: Aromatik dan Seimbang',
                'body'    => 'Biji kopi asal dataran tinggi Gayo dikenal memiliki aroma yang kaya, sentuhan rempah halus, serta keseimbangan rasa yang bersih sehingga enak diseduh dengan metode pour-over maupun drip.',
            ],
            [
                'heading' => 'Sumatra Mandheling: Body Tebal dan Rendah Asam',
                'body'    => 'Sumatra Mandheling sering dicari penikmat kopi yang menyukai sensasi mulut (body) tebal dengan tingkat keasaman rendah dan aftertaste cokelat gelap yang bertahan lama.',
            ],
        ],
    ],
    'menyimpan-biji-kopi-agar-tetap-segar' => [
        'title'    => 'Cara Menyimpan Biji Kopi Sangrai Agar Aroma Tetap Terjaga',
        'category' => 'Tips Penyimpanan • 3 menit baca',
        'img'      => 'img/promo/promo1.jpg',
        'sections' => [
            [
                'heading' => 'Jauhkan dari Udara, Cahaya, dan Panas',
                'body'    => 'Simpan biji kopi di wadah kedap udara pada suhu ruang yang sejuk dan terhindar dari sinar matahari langsung. Biarkan dalam bentuk whole bean jika memungkinkan, lalu giling sesaat sebelum diseduh.',
            ],
            [
                'heading' => 'Beli Secukupnya Sesuai Ritme Seduh',
                'body'    => 'Menyiapkan stok untuk 2–4 minggu pemakaian membantu menjaga kesegaran aroma dan rasa dibanding menyimpan terlalu lama dalam jumlah berlebih.',
            ],
        ],
    ],
];

$slug = $_GET['slug'] ?? 'mengenal-roast-level-biji-kopi';
$post = $posts[$slug] ?? $posts['mengenal-roast-level-biji-kopi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($post['title']) ?> | Kopi Kenangan Senja</title>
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

  <section class="blog-detail">
    <div class="container reveal-on-scroll">
      <p style="text-align:center; color:var(--primary); font-size:1.3rem; font-weight:600; margin-bottom:0.8rem;">
        <?= htmlspecialchars($post['category']) ?>
      </p>
      <h2><?= htmlspecialchars($post['title']) ?></h2>
      <img src="<?= htmlspecialchars($post['img']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">

      <?php foreach ($post['sections'] as $sec): ?>
        <h3><?= htmlspecialchars($sec['heading']) ?></h3>
        <p><?= htmlspecialchars($sec['body']) ?></p>
      <?php endforeach; ?>

      <div style="margin-top: 3.5rem; display: flex; flex-wrap: wrap; gap: 1.4rem; justify-content: space-between; align-items: center;">
        <a href="blog.php" class="cta">Kembali ke Blog</a>
        <a href="product.php" style="color: var(--primary); font-size: 1.45rem; font-weight: 600;">Lihat Katalog Beans &rarr;</a>
      </div>
    </div>
  </section>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>