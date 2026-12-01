<?php
$activePage = $activePage ?? '';
$footerRevealClass = $footerRevealClass ?? '';
?>
<footer class="<?= htmlspecialchars($footerRevealClass) ?>">
  <div class="socials">
    <a href="#" aria-label="Instagram"><i data-feather="instagram"></i></a>
    <a href="#" aria-label="Twitter"><i data-feather="twitter"></i></a>
    <a href="#" aria-label="Facebook"><i data-feather="facebook"></i></a>
  </div>
  <div class="links">
    <a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a>
    <a href="about.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">Tentang Kami</a>
    <a href="product.php" class="<?= $activePage === 'product' ? 'active' : '' ?>">Katalog Beans</a>
    <a href="promo.php" class="<?= $activePage === 'promo' ? 'active' : '' ?>">Promo</a>
    <a href="blog.php" class="<?= $activePage === 'blog' ? 'active' : '' ?>">Blog</a>
    <a href="faq.php" class="<?= $activePage === 'faq' ? 'active' : '' ?>">FAQ</a>
    <a href="contact.php" class="<?= $activePage === 'contact' ? 'active' : '' ?>">Kontak</a>
    <a href="admin/login.php">Admin</a>
  </div>
  <div class="credit">
    <p>Kopi Kenangan Senja | &copy; 2026.</p>
  </div>
</footer>

<script src="js/script.js"></script>
<script>
  if (typeof feather !== "undefined") {
    feather.replace();
  }
</script>