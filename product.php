<?php
require_once 'config/db.php';

$activePage = 'product';
$showCartCheckout = true;
$footerRevealClass = '';

$res = mysqli_query(
    $conn,
    "SELECT id, name, origin, weight_gram, roast_level, description, price, stock, img
     FROM products
     WHERE stock > 0
     ORDER BY id DESC"
);

$products = [];
$roastLevels = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $roast = trim((string)$row['roast_level']);
        if ($roast !== '' && !in_array($roast, $roastLevels, true)) {
            $roastLevels[] = $roast;
        }
        $products[] = [
            'id'          => (int)$row['id'],
            'name'        => $row['name'],
            'origin'      => $row['origin'],
            'weight_gram' => (int)$row['weight_gram'],
            'roast_level' => $roast,
            'description' => $row['description'],
            'price'       => (int)$row['price'],
            'stock'       => (int)$row['stock'],
            'img'         => $row['img'],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog Beans | Kopi Kenangan Senja</title>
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

  <!-- Katalog Beans Section -->
  <section class="products" id="catalog">
    <h2><span>Katalog</span> Biji Kopi</h2>
    <p>Pilih biji kopi segar hasil sangrai terbaik sesuai karakter rasa dan metode seduh favoritmu.</p>

    <div class="catalog-toolbar">
      <div class="catalog-filters" role="group" aria-label="Filter Roast Level">
        <button type="button" class="filter-btn active" data-filter="all">Semua</button>
        <?php foreach ($roastLevels as $roast): ?>
          <button type="button" class="filter-btn" data-filter="<?= htmlspecialchars(strtolower($roast)) ?>">
            <?= htmlspecialchars($roast) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="catalog-search-box">
        <i data-feather="search" width="18" height="18"></i>
        <input type="text" id="catalog-search" placeholder="Cari nama beans, asal daerah, atau catatan rasa...">
      </div>
    </div>

    <?php if (empty($products)): ?>
      <p style="text-align: center; color: var(--text-muted); margin-top: 3rem;">
        Belum ada biji kopi yang tersedia di katalog saat ini.
      </p>
    <?php else: ?>
      <div class="row" id="catalog-grid">
        <?php foreach ($products as $prod): ?>
          <?php
            $prodJson = htmlspecialchars(json_encode($prod), ENT_QUOTES, 'UTF-8');
            $searchBlob = strtolower($prod['name'] . ' ' . $prod['origin'] . ' ' . $prod['roast_level'] . ' ' . $prod['description']);
          ?>
          <article class="product-card"
                   data-roast="<?= htmlspecialchars(strtolower($prod['roast_level'])) ?>"
                   data-origin="<?= htmlspecialchars(strtolower($prod['origin'])) ?>"
                   data-search="<?= htmlspecialchars($searchBlob) ?>">
            <div>
              <div class="product-specs">
                <?= htmlspecialchars($prod['origin']) ?> &bull; <?= (int)$prod['weight_gram'] ?>g &bull; <?= htmlspecialchars($prod['roast_level']) ?>
              </div>
              <span class="product-stock-label">Stok: <?= (int)$prod['stock'] ?> pack</span>

              <div class="product-image">
                <img src="img/product/<?= htmlspecialchars($prod['img']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>">
              </div>

              <div class="product-content">
                <h3><?= htmlspecialchars($prod['name']) ?></h3>
                <p class="product-desc"><?= htmlspecialchars($prod['description'] ?: 'Biji kopi pilihan dengan profil rasa seimbang.') ?></p>
              </div>
            </div>

            <div>
              <div class="product-price">Rp <?= number_format($prod['price'], 0, ',', '.') ?></div>
              <div class="product-actions">
                <button type="button" class="btn-product-add" @click="$store.cart.add(<?= $prodJson ?>)">
                  <i data-feather="shopping-cart" width="16" height="16"></i>
                  <span>Tambah</span>
                </button>
                <button type="button" class="btn-product-detail" data-product="<?= $prodJson ?>" aria-label="Detail <?= htmlspecialchars($prod['name']) ?>">
                  <i data-feather="eye" width="16" height="16"></i>
                  <span>Detail</span>
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <p id="catalog-empty-filter" style="display: none; text-align: center; color: var(--text-muted); margin-top: 3rem;">
        Tidak ada biji kopi yang cocok dengan filter atau kata kunci pencarianmu.
      </p>
    <?php endif; ?>
  </section>

  <!-- Modal Detail Produk -->
  <div class="modal" id="product-detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-prod-title">
    <div class="modal-container">
      <button type="button" class="close-icon" id="close-detail-modal" aria-label="Tutup Detail">
        <i data-feather="x"></i>
      </button>
      <div class="modal-content">
        <img id="modal-prod-img" src="img/product/default.jpg" alt="Detail Produk">
        <div>
          <div class="product-specs" id="modal-prod-meta"></div>
          <h3 id="modal-prod-title"></h3>
          <p id="modal-prod-desc"></p>
          <p id="modal-prod-stock" style="color: var(--text-main); font-weight: 500;"></p>
          <div class="product-price" id="modal-prod-price"></div>
          <button type="button" class="btn-product-add" id="modal-prod-add" style="width: 100%;">
            <i data-feather="shopping-cart" width="16" height="16"></i>
            <span>Tambah ke Keranjang</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <?php require_once 'partials/footer.php'; ?>
</body>
</html>