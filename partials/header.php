<?php
require_once __DIR__ . '/../config/auth.php';

$activePage = $activePage ?? '';
$showCartCheckout = $showCartCheckout ?? false;
$loggedInCustomer = currentCustomer();
$prefillName = htmlspecialchars($loggedInCustomer['name'] ?? '', ENT_QUOTES, 'UTF-8');
$prefillEmail = htmlspecialchars($loggedInCustomer['email'] ?? '', ENT_QUOTES, 'UTF-8');
$prefillPhone = htmlspecialchars($loggedInCustomer['phone'] ?? '', ENT_QUOTES, 'UTF-8');
$prefillAddress = htmlspecialchars($loggedInCustomer['address'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<header>
  <nav class="navbar" aria-label="Navigasi Utama">
    <a href="index.php" class="navbar-logo" aria-label="Kopi Kenangan Senja">
      <img src="img/logo.png" alt="Logo Kopi Kenangan Senja">
      <span class="brand-text">Kopi Kenangan Senja</span>
    </a>

    <div class="navbar-nav">
      <a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a>
      <a href="about.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">Tentang Kami</a>
      <a href="product.php" class="<?= $activePage === 'product' ? 'active' : '' ?>">Katalog Beans</a>
      <a href="promo.php" class="<?= $activePage === 'promo' ? 'active' : '' ?>">Promo</a>
      <a href="blog.php" class="<?= $activePage === 'blog' ? 'active' : '' ?>">Blog</a>
      <a href="faq.php" class="<?= $activePage === 'faq' ? 'active' : '' ?>">FAQ</a>
      <a href="contact.php" class="<?= $activePage === 'contact' ? 'active' : '' ?>">Kontak</a>
      <?php if ($loggedInCustomer): ?>
        <a href="orders.php" class="<?= $activePage === 'orders' ? 'active' : '' ?>">Cek Pesanan</a>
      <?php else: ?>
        <a href="login.php" class="<?= $activePage === 'login' ? 'active' : '' ?>">Masuk</a>
      <?php endif; ?>
    </div>

    <div class="navbar-extra">
      <a href="#" id="shopping-cart-button" aria-label="Keranjang Belanja">
        <i data-feather="shopping-cart"></i>
        <span class="quantity-badge" x-show="$store.cart.quantity > 0" x-text="$store.cart.quantity"></span>
      </a>
      <a href="#" id="hamburger-menu" aria-label="Buka Menu">
        <div></div>
        <div></div>
        <div></div>
      </a>
    </div>

    <!-- Shopping Cart Drawer -->
    <div class="shopping-cart" x-data="{
      name: '<?= $prefillName ?>',
      email: '<?= $prefillEmail ?>',
      phone: '<?= $prefillPhone ?>',
      address: '<?= $prefillAddress ?>',
      loading: false,
      message: '',
      lastOrderCode: '',
      lastTotal: 0,
      error: false,
      async submitCheckout() {
        this.loading = true;
        this.message = '';
        this.lastOrderCode = '';
        this.lastTotal = 0;
        this.error = false;

        try {
          const payloadItems = $store.cart.items.map(i => ({
            id: i.id,
            quantity: i.quantity
          }));

          const res = await fetch('api/checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              name: this.name,
              email: this.email,
              phone: this.phone,
              address: this.address,
              items: payloadItems
            })
          });

          const data = await res.json();
          if (!res.ok || !data.success) {
            throw new Error(data.message || 'Gagal memproses pesanan.');
          }

          this.error = false;
          this.lastOrderCode = data.order_code || '';
          this.lastTotal = Number(data.total_amount || 0);
          this.message = 'Pesanan berhasil dibuat!';

          $store.cart.clear();
          this.name = '<?= $prefillName ?>';
          this.email = '<?= $prefillEmail ?>';
          this.phone = '<?= $prefillPhone ?>';
          this.address = '<?= $prefillAddress ?>';
        } catch (err) {
          this.error = true;
          this.message = err.message || 'Terjadi kesalahan saat checkout.';
        } finally {
          this.loading = false;
        }
      }
    }">
      <h4>Keranjang Biji Kopi</h4>

      <template x-for="item in $store.cart.items" :key="item.id">
        <div class="cart-item">
          <img :src="`img/product/${item.img}`" :alt="item.name">
          <div class="item-detail">
            <h3 x-text="item.name"></h3>
            <div class="item-price">
              <span x-text="rupiah(item.price)"></span> &times;
              <button type="button" id="remove" @click="$store.cart.remove(item.id)">&minus;</button>
              <span x-text="item.quantity"></span>
              <button type="button" id="add" @click="$store.cart.add(item)">&plus;</button> &equals;
              <span x-text="rupiah(item.total)"></span>
            </div>
          </div>
        </div>
      </template>

      <h4 x-show="!$store.cart.items.length" style="margin-top: 1rem;">Keranjang Kosong</h4>
      <h4 x-show="$store.cart.items.length">Total : <span x-text="rupiah($store.cart.total)"></span></h4>

      <?php if ($showCartCheckout): ?>
        <div class="form-container" x-show="$store.cart.items.length">
          <h5>Data Pengiriman</h5>
          <form @submit.prevent="submitCheckout">
            <label>
              <span>Nama Lengkap *</span>
              <input type="text" x-model="name" required placeholder="Masukkan nama penerima">
            </label>
            <label>
              <span>Email (Opsional)</span>
              <input type="email" x-model="email" placeholder="nama@email.com">
            </label>
            <label>
              <span>No. WhatsApp / HP *</span>
              <input type="text" x-model="phone" required placeholder="08xxxxxxxxxx">
            </label>
            <label>
              <span>Alamat Pengiriman *</span>
              <input type="text" x-model="address" required placeholder="Jl. ... Kota/Kabupaten">
            </label>
            <button type="submit"
                    class="checkout-button"
                    :class="{ 'disabled': loading || !$store.cart.items.length }"
                    :disabled="loading || !$store.cart.items.length"
                    x-text="loading ? 'Memproses Pesanan...' : 'Checkout Sekarang'"></button>
          </form>
        </div>
      <?php else: ?>
        <div style="margin-top: 1.5rem;" x-show="$store.cart.items.length">
          <a href="product.php" class="checkout-button" style="display:block; text-align:center;">Lanjut ke Checkout</a>
        </div>
      <?php endif; ?>

      <div x-show="message"
           :style="`margin-top: 1.5rem; padding: 1.2rem; border-radius: 10px; background: var(--bg-card); border: 1px solid ${error ? '#ff6b81' : 'var(--border-color)'};`">
        <p x-text="message"
           :style="`margin: 0; font-size: 1.4rem; font-weight: 600; text-align: left; color: ${error ? '#ff6b81' : 'var(--primary)'};`"></p>
        <p x-show="!error && lastOrderCode"
           style="margin: 0.6rem 0 0; font-size: 1.3rem; text-align: left; color: var(--text-main);">
          Kode Order: <strong style="color: var(--primary);" x-text="lastOrderCode"></strong>
        </p>
        <p x-show="!error && lastTotal > 0"
           style="margin: 0.3rem 0 0; font-size: 1.3rem; text-align: left; color: var(--text-muted);">
          Total Bayar: <span x-text="rupiah(lastTotal)"></span>
        </p>
        <div x-show="!error && lastOrderCode" style="margin-top: 1rem;">
          <a href="orders.php" class="checkout-button" style="display:block; text-align:center; padding: 1rem; font-size: 1.35rem;">Lihat Riwayat Pesanan</a>
        </div>
      </div>
    </div>
  </nav>
</header>