const ADMIN_WHATSAPP_NUMBER = "6285877669323";

/* ================= State & Storage Helpers ================= */
const getProducts = () => {
  const saved = localStorage.getItem(STORAGE_KEYS.PRODUCTS);
  if (saved) {
    try {
      return JSON.parse(saved);
    } catch (e) {
      console.error("Gagal membaca produk dari storage:", e);
    }
  }
  localStorage.setItem(STORAGE_KEYS.PRODUCTS, JSON.stringify(INITIAL_PRODUCTS));
  return [...INITIAL_PRODUCTS];
};

const saveProducts = (products) => {
  localStorage.setItem(STORAGE_KEYS.PRODUCTS, JSON.stringify(products));
};

const getCart = () => {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEYS.CART)) || [];
  } catch (e) {
    return [];
  }
};

const saveCart = (cart) => {
  localStorage.setItem(STORAGE_KEYS.CART, JSON.stringify(cart));
  updateCartBadge();
};

const getOrders = () => {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEYS.ORDERS)) || [];
  } catch (e) {
    return [];
  }
};

const saveOrders = (orders) => {
  localStorage.setItem(STORAGE_KEYS.ORDERS, JSON.stringify(orders));
};

const formatRupiah = (num) => {
  return "Rp " + Number(num || 0).toLocaleString("id-ID");
};

const showToast = (msg) => {
  const toast = document.getElementById("toast-notif");
  if (!toast) return;
  toast.textContent = msg;
  toast.classList.add("show");
  clearTimeout(window.__toastTimer);
  window.__toastTimer = setTimeout(() => {
    toast.classList.remove("show");
  }, 2600);
};

/* ================= Cart Logic (Dengan Varian Berat & Gilingan) ================= */
const updateCartBadge = () => {
  const badge = document.getElementById("cart-badge");
  if (!badge) return;
  const totalQty = getCart().reduce((sum, item) => sum + item.qty, 0);
  badge.textContent = totalQty;
  badge.classList.toggle("show", totalQty > 0);
};

const addToCart = (productId, options = null) => {
  const products = getProducts();
  const prod = products.find((p) => p.id === productId);
  if (!prod) return;

  if (prod.stock <= 0) {
    showToast(`Maaf, stok ${prod.name} sedang habis.`);
    return;
  }

  const sizeLabel = options?.size || (prod.is_bean ? "250g" : "Standar");
  const grindLabel =
    options?.grind || (prod.is_bean ? "Biji Utuh" : "Siap Pakai");
  const multiplier = options?.multiplier || 1;
  const unitPrice = Math.round(prod.price * multiplier);
  const cartKey = `${prod.id}__${sizeLabel}__${grindLabel}`;

  const cart = getCart();
  const existing = cart.find((c) => c.cartKey === cartKey);

  if (existing) {
    if (existing.qty >= prod.stock) {
      showToast(
        `Stok maksimal ${prod.name} (${prod.stock}) sudah di keranjang.`,
      );
      return;
    }
    existing.qty += 1;
  } else {
    cart.push({
      cartKey,
      id: prod.id,
      name: prod.name,
      variantText: prod.is_bean ? `${sizeLabel} • ${grindLabel}` : sizeLabel,
      price: unitPrice,
      img: prod.img,
      qty: 1,
    });
  }

  saveCart(cart);
  renderCartDrawer();
  showToast(`${prod.name} (${sizeLabel}) masuk ke keranjang!`);
};

const changeCartQty = (cartKey, delta) => {
  const products = getProducts();
  let cart = getCart();
  const idx = cart.findIndex((c) => c.cartKey === cartKey);
  if (idx === -1) return;

  const prod = products.find((p) => p.id === cart[idx].id);
  const newQty = cart[idx].qty + delta;

  if (newQty <= 0) {
    cart.splice(idx, 1);
  } else {
    if (prod && newQty > prod.stock) {
      showToast(`Stok tersisa hanya ${prod.stock}.`);
      return;
    }
    cart[idx].qty = newQty;
  }

  saveCart(cart);
  renderCartDrawer();
};

const renderCartDrawer = () => {
  const drawer = document.getElementById("shopping-cart");
  if (!drawer) return;

  const cart = getCart();
  const totalAmount = cart.reduce(
    (sum, item) => sum + item.price * item.qty,
    0,
  );

  let itemsHTML = "";
  if (cart.length === 0) {
    itemsHTML = `<p class="cart-empty-text">Keranjang belanja masih kosong.</p>`;
  } else {
    itemsHTML = cart
      .map(
        (item) => `
        <div class="cart-item">
          <img src="img/product/${item.img}" alt="${item.name}">
          <div style="flex:1;">
            <h3>${item.name}</h3>
            <div style="font-size:1.15rem; color:var(--text-muted); margin-bottom:0.3rem;">${item.variantText}</div>
            <div class="item-price">
              <span>${formatRupiah(item.price)}</span>
              <button type="button" class="qty-btn" onclick="changeCartQty('${item.cartKey}', -1)">&minus;</button>
              <span>${item.qty}</span>
              <button type="button" class="qty-btn" onclick="changeCartQty('${item.cartKey}', 1)">&plus;</button>
              <span>= ${formatRupiah(item.price * item.qty)}</span>
            </div>
          </div>
        </div>
      `,
      )
      .join("");
  }

  const checkoutSectionHTML =
    cart.length > 0
      ? `
      <div class="cart-total-bar">Total: ${formatRupiah(totalAmount)}</div>
      <form class="checkout-form-box" id="checkout-form">
        <h5>Detail Pengiriman</h5>
        <label>
          <span>Nama Pemesan</span>
          <input type="text" id="cust-name" required placeholder="Masukkan nama lengkap">
        </label>
        <label>
          <span>Email</span>
          <input type="email" id="cust-email" required placeholder="nama@email.com">
        </label>
        <label>
          <span>No. WhatsApp / HP</span>
          <input type="text" id="cust-phone" required placeholder="08xxxxxxxxxx">
        </label>
        <label>
          <span>Alamat Pengiriman</span>
          <input type="text" id="cust-address" required placeholder="Alamat lengkap tujuan pengiriman">
        </label>
        <button type="submit" class="checkout-button">Checkout dan Kirim ke WhatsApp</button>
      </form>
    `
      : "";

  drawer.innerHTML = `
    <div class="cart-header">
      <h4>Keranjang Belanja</h4>
      <button type="button" class="close-cart-btn" id="close-cart-drawer" aria-label="Tutup Keranjang">&times;</button>
    </div>
    ${itemsHTML}
    ${checkoutSectionHTML}
    <div id="checkout-feedback"></div>
  `;

  document
    .getElementById("close-cart-drawer")
    ?.addEventListener("click", () => {
      drawer.classList.remove("active");
    });

  document
    .getElementById("checkout-form")
    ?.addEventListener("submit", handleCheckoutSubmit);
};

const handleCheckoutSubmit = (e) => {
  e.preventDefault();
  const cart = getCart();
  if (cart.length === 0) return;

  const customerName = document.getElementById("cust-name").value.trim();
  const customerEmail = document.getElementById("cust-email").value.trim();
  const customerPhone = document.getElementById("cust-phone").value.trim();
  const customerAddress = document.getElementById("cust-address").value.trim();

  const products = getProducts();
  let totalAmount = 0;

  cart.forEach((item) => {
    totalAmount += item.price * item.qty;
    const prod = products.find((p) => p.id === item.id);
    if (prod) {
      prod.stock = Math.max(0, prod.stock - item.qty);
    }
  });

  saveProducts(products);

  const orderCode = "KKS-" + Date.now().toString().slice(-6);
  const newOrder = {
    orderCode,
    date: new Date().toLocaleString("id-ID", {
      dateStyle: "medium",
      timeStyle: "short",
    }),
    customerName,
    customerEmail,
    customerPhone,
    customerAddress,
    totalAmount,
    items: cart.map((c) => ({
      name: `${c.name} (${c.variantText})`,
      price: c.price,
      qty: c.qty,
      subtotal: c.price * c.qty,
    })),
  };

  const whatsappMessage = [
    "☕ *PESANAN BARU*",
    "*Kopi Kenangan Senja*",
    "━━━━━━━━━━━━━━━━━━",
    "Halo Admin, saya ingin memesan:",
    "",
    `*Kode pesanan:* ${orderCode}`,
    `*Tanggal:* ${newOrder.date}`,
    "",
    "👤 *DATA PEMESAN*",
    `• Nama: ${customerName}`,
    `• WhatsApp: ${customerPhone}`,
    `• Email: ${customerEmail}`,
    `• Alamat: ${customerAddress}`,
    "",
    "🛒 *RINCIAN PESANAN*",
    ...newOrder.items.flatMap((item, index) => [
      `${index + 1}. *${item.name}*`,
      `   ${item.qty} x ${formatRupiah(item.price)} = *${formatRupiah(item.subtotal)}*`,
    ]),
    "",
    `*TOTAL PRODUK: ${formatRupiah(totalAmount)}*`,
    "_Belum termasuk ongkos kirim._",
    "",
    "Mohon konfirmasi pesanan dan info ongkos kirimnya. Terima kasih 🙏",
  ].join("\n");
  const whatsappUrl = `https://wa.me/${ADMIN_WHATSAPP_NUMBER}?text=${encodeURIComponent(whatsappMessage)}`;

  const orders = getOrders();
  orders.unshift(newOrder);
  saveOrders(orders);

  window.open(whatsappUrl, "_blank", "noopener,noreferrer");
  saveCart([]);
  renderCartDrawer();
  refreshAllProductViews();

  const feedback = document.getElementById("checkout-feedback");
  if (feedback) {
    feedback.innerHTML = `
      <div class="checkout-result">
        <strong style="color:var(--primary);">Pesanan Berhasil Dibuat!</strong>
        <p style="margin-top:0.5rem;">Kode Order: <strong>${orderCode}</strong></p>
        <p style="color:var(--text-muted); margin-top:0.3rem;">Total: ${formatRupiah(totalAmount)}</p>
        <p style="color:var(--text-muted); margin-top:0.3rem;">Jika WhatsApp tidak terbuka, klik tombol di bawah untuk mengirim detail pesanan.</p>
        <a href="${whatsappUrl}" target="_blank" rel="noopener noreferrer" class="checkout-button" style="margin-top:1rem;">Kirim Pesanan ke WhatsApp Admin</a>
        <a href="orders.html" class="checkout-button" style="margin-top:1rem;">Lihat Riwayat Pesanan</a>
      </div>
    `;
  }
  showToast(`Order ${orderCode} berhasil diproses!`);
};

/* ================= Product Card & Interactive Detail Modal ================= */
const createProductCardHTML = (p, showDetailBtn = true) => {
  const isOut = p.stock <= 0;
  return `
    <article class="product-card">
      <div>
        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.6rem; margin-bottom:1rem;">
          <span class="badge-pill" style="margin:0;">${p.badge || p.category}</span>
          <span class="product-stock-label" style="margin:0;">Stok: ${p.stock}</span>
        </div>
        <img src="img/product/${p.img}" alt="${p.name}">
        <div class="product-specs">${p.category} &bull; ${p.roast_level}</div>
        <h3>${p.name}</h3>
        <p style="font-size:1.2rem; color:var(--primary); margin-bottom:0.6rem;">Notes: ${p.tasting_notes}</p>
        <p class="product-desc">${p.description}</p>
      </div>
      <div>
        <div class="product-price">${formatRupiah(p.price)} <span style="font-size:1.15rem; color:var(--text-muted); font-weight:400;">${p.is_bean ? "/ 250g" : ""}</span></div>
        <div class="product-actions">
          <button type="button" class="btn-product-add" ${isOut ? "disabled style='opacity:0.5;cursor:not-allowed;'" : ""} onclick="addToCart(${p.id})">
            <i data-feather="shopping-cart" width="16" height="16"></i>
            <span>${isOut ? "Habis" : "Keranjang"}</span>
          </button>
          ${
            showDetailBtn
              ? `<button type="button" class="btn-product-detail" onclick="openProductDetail(${p.id})">
                  <i data-feather="sliders" width="16" height="16"></i>
                  <span>Opsi &amp; Detail</span>
                </button>`
              : ""
          }
        </div>
      </div>
    </article>
  `;
};

const renderMeterDots = (score) => {
  let html = "";
  for (let i = 1; i <= 5; i++) {
    html += `<span style="display:inline-block; width:1.8rem; height:0.6rem; border-radius:4px; margin-right:3px; background:${i <= score ? "var(--primary)" : "rgba(255,255,255,0.12)"};"></span>`;
  }
  return html;
};

const openProductDetail = (id) => {
  const modal = document.getElementById("product-detail-modal");
  if (!modal) return;
  const prod = getProducts().find((p) => p.id === id);
  if (!prod) return;

  document.getElementById("modal-prod-img").src = `img/product/${prod.img}`;
  document.getElementById("modal-prod-meta").textContent =
    `${prod.category} • ${prod.roast_level} • ${prod.origin}`;
  document.getElementById("modal-prod-title").textContent = prod.name;
  document.getElementById("modal-prod-desc").textContent = prod.description;

  const stockEl = document.getElementById("modal-prod-stock");
  stockEl.innerHTML = `
    <div style="margin-bottom:0.8rem; color:var(--primary); font-size:1.3rem;">Tasting Notes: <strong>${prod.tasting_notes}</strong></div>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:0.8rem; background:var(--bg-card); padding:1rem; border-radius:10px; border:1px solid var(--border-color); margin-bottom:1.2rem; font-size:1.15rem;">
      <div><span style="display:block; color:var(--text-muted);">Acidity</span>${renderMeterDots(prod.acidity || 3)}</div>
      <div><span style="display:block; color:var(--text-muted);">Body</span>${renderMeterDots(prod.body || 4)}</div>
      <div><span style="display:block; color:var(--text-muted);">Sweetness</span>${renderMeterDots(prod.sweetness || 4)}</div>
    </div>
    ${
      prod.is_bean
        ? `
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
          <div>
            <label style="display:block; font-size:1.2rem; color:var(--text-muted); margin-bottom:0.4rem;">Ukuran Berat</label>
            <select id="modal-size-select" style="width:100%; padding:0.9rem; border-radius:8px; background:var(--bg-card); color:#fff; border:1px solid var(--border-color); font-size:1.3rem;">
              <option value="250g" data-mult="1">250 gram (Standar)</option>
              <option value="500g" data-mult="1.9">500 gram (Hemat 5%)</option>
              <option value="1kg" data-mult="3.6">1 Kilogram (Hemat 10%)</option>
            </select>
          </div>
          <div>
            <label style="display:block; font-size:1.2rem; color:var(--text-muted); margin-bottom:0.4rem;">Bentuk Gilingan</label>
            <select id="modal-grind-select" style="width:100%; padding:0.9rem; border-radius:8px; background:var(--bg-card); color:#fff; border:1px solid var(--border-color); font-size:1.3rem;">
              <option value="Biji Utuh">Biji Utuh (Whole Bean)</option>
              <option value="Giling Kasar">Giling Kasar (French Press)</option>
              <option value="Giling Sedang">Giling Sedang (V60 / Drip)</option>
              <option value="Giling Halus">Giling Halus (Espresso / Tubruk)</option>
            </select>
          </div>
        </div>
      `
        : `<p style="font-size:1.3rem; color:var(--text-muted); margin-bottom:0.8rem;">Stok tersedia: <strong>${prod.stock} unit</strong></p>`
    }
  `;

  const priceEl = document.getElementById("modal-prod-price");
  priceEl.textContent = formatRupiah(prod.price);

  const sizeSelect = document.getElementById("modal-size-select");
  if (sizeSelect) {
    sizeSelect.addEventListener("change", () => {
      const selectedOpt = sizeSelect.options[sizeSelect.selectedIndex];
      const mult = Number(selectedOpt.dataset.mult || 1);
      priceEl.textContent = formatRupiah(Math.round(prod.price * mult));
    });
  }

  const addBtn = document.getElementById("modal-prod-add");
  addBtn.disabled = prod.stock <= 0;
  addBtn.onclick = () => {
    if (prod.is_bean) {
      const sSelect = document.getElementById("modal-size-select");
      const gSelect = document.getElementById("modal-grind-select");
      const selectedOpt = sSelect.options[sSelect.selectedIndex];
      addToCart(prod.id, {
        size: sSelect.value,
        grind: gSelect.value,
        multiplier: Number(selectedOpt.dataset.mult || 1),
      });
    } else {
      addToCart(prod.id);
    }
    modal.classList.remove("active");
  };

  modal.classList.add("active");
  if (typeof feather !== "undefined") feather.replace();
};

/* ================= Page-Specific Renderers ================= */
const renderCatalogPage = () => {
  const catalogGrid = document.getElementById("catalog-grid");
  if (!catalogGrid) return;

  const activeFilterBtn = document.querySelector(".filter-btn.active");
  const filterVal = activeFilterBtn ? activeFilterBtn.dataset.filter : "all";
  const searchInput = document.getElementById("catalog-search");
  const keyword = searchInput ? searchInput.value.trim().toLowerCase() : "";

  const products = getProducts();
  const filtered = products.filter((p) => {
    const matchCat =
      filterVal === "all" ||
      p.category.toLowerCase() === filterVal.toLowerCase() ||
      p.roast_level.toLowerCase() === filterVal.toLowerCase();
    const matchKeyword =
      !keyword ||
      p.name.toLowerCase().includes(keyword) ||
      p.origin.toLowerCase().includes(keyword) ||
      p.tasting_notes.toLowerCase().includes(keyword) ||
      p.description.toLowerCase().includes(keyword);
    return matchCat && matchKeyword;
  });

  const emptyMsg = document.getElementById("catalog-empty-filter");
  if (filtered.length === 0) {
    catalogGrid.innerHTML = "";
    if (emptyMsg) emptyMsg.style.display = "block";
  } else {
    if (emptyMsg) emptyMsg.style.display = "none";
    catalogGrid.innerHTML = filtered
      .map((p) => createProductCardHTML(p, true))
      .join("");
  }

  if (typeof feather !== "undefined") feather.replace();
};

const renderPromoPage = () => {
  const grid = document.getElementById("promo-grid");
  if (!grid) return;
  grid.innerHTML = PROMOS_DATA.map(
    (item) => `
      <article class="info-card">
        <img src="${item.img}" alt="${item.title}">
        <span class="badge-pill">${item.badge}</span>
        <h3>${item.title}</h3>
        <p>${item.desc}</p>
        <p style="font-size:1.25rem; color:var(--primary); font-weight:600;">${item.validUntil}</p>
        <a href="product.html" class="checkout-button">Belanja Sekarang</a>
      </article>
    `,
  ).join("");
};

const renderBlogPage = () => {
  const grid = document.getElementById("blog-grid");
  if (!grid) return;
  grid.innerHTML = BLOG_ARTICLES.map(
    (post) => `
      <article class="info-card">
        <img src="${post.img}" alt="${post.title}">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.8rem;">
          <span class="badge-pill" style="margin:0;">${post.tag}</span>
          <span style="font-size:1.2rem; color:var(--text-muted);">${post.readTime}</span>
        </div>
        <h3>${post.title}</h3>
        <p>${post.excerpt}</p>
        <button type="button" class="btn-product-detail" onclick="openBlogModal('${post.id}')">
          <span>Baca Artikel</span>
          <i data-feather="arrow-right" width="16" height="16"></i>
        </button>
      </article>
    `,
  ).join("");
  if (typeof feather !== "undefined") feather.replace();
};

const openBlogModal = (postId) => {
  const modal = document.getElementById("blog-detail-modal");
  const post = BLOG_ARTICLES.find((b) => b.id === postId);
  if (!modal || !post) return;

  document.getElementById("blog-modal-tag").textContent =
    `${post.tag} • ${post.readTime}`;
  document.getElementById("blog-modal-title").textContent = post.title;
  document.getElementById("blog-modal-img").src = post.img;
  document.getElementById("blog-modal-body").innerHTML = post.content
    .map(
      (p) =>
        `<p style="font-size:1.5rem; color:var(--text-muted); margin-bottom:1.4rem; line-height:1.8;">${p}</p>`,
    )
    .join("");

  modal.classList.add("active");
};

const renderFaqPage = () => {
  const list = document.getElementById("faq-list");
  if (!list) return;
  list.innerHTML = FAQ_LIST.map(
    (item, index) => `
      <div class="faq-item">
        <button type="button" class="faq-question" data-faq="${index}">
          <span>${item.q}</span>
          <i data-feather="chevron-down" width="18" height="18"></i>
        </button>
        <div class="faq-answer" style="display:${index === 0 ? "block" : "none"};">${item.a}</div>
      </div>
    `,
  ).join("");

  list.querySelectorAll(".faq-question").forEach((btn) => {
    btn.addEventListener("click", () => {
      const answer = btn.nextElementSibling;
      const isOpen = answer.style.display === "block";
      answer.style.display = isOpen ? "none" : "block";
    });
  });

  if (typeof feather !== "undefined") feather.replace();
};

const renderOrdersPage = () => {
  const container = document.getElementById("orders-container");
  if (!container) return;

  const orders = getOrders();
  if (orders.length === 0) {
    container.innerHTML = `
      <div class="order-card" style="text-align:center; padding:4rem 2rem;">
        <p style="font-size:1.6rem; color:var(--text-muted); margin-bottom:1.8rem;">Belum ada riwayat transaksi yang tersimpan.</p>
        <a href="product.html" class="cta">Mulai Belanja Sekarang</a>
      </div>
    `;
    return;
  }

  container.innerHTML = orders
    .map(
      (ord) => `
      <div class="order-card">
        <div class="order-top">
          <div>
            <strong style="font-size:1.8rem; color:var(--primary);">${ord.orderCode}</strong>
            <span style="display:block; font-size:1.3rem; color:var(--text-muted);">${ord.date} &bull; ${ord.customerName} (${ord.customerPhone})</span>
          </div>
          <span class="badge-pill">Diproses / Lunas</span>
        </div>
        <p style="font-size:1.35rem; color:var(--text-muted); margin-bottom:1.2rem;">Alamat: ${ord.customerAddress}</p>
        <table class="order-items-table">
          <thead>
            <tr>
              <th>Produk &amp; Varian</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            ${ord.items
              .map(
                (it) => `
                <tr>
                  <td>${it.name}</td>
                  <td>${formatRupiah(it.price)}</td>
                  <td>${it.qty}</td>
                  <td>${formatRupiah(it.subtotal)}</td>
                </tr>
              `,
              )
              .join("")}
          </tbody>
        </table>
        <div style="text-align:right; font-size:1.7rem; font-weight:700; color:var(--primary);">
          Total Bayar: ${formatRupiah(ord.totalAmount)}
        </div>
      </div>
    `,
    )
    .join("");
};

const refreshAllProductViews = () => {
  renderCatalogPage();
};

/* ================= Banner Slider & Global Navigation ================= */
const initBannerSlider = () => {
  const slider = document.getElementById("banner-slider");
  if (!slider) return;

  const track = slider.querySelector(".banner-slides-track");
  const slides = slider.querySelectorAll(".banner-slide");
  const dots = slider.querySelectorAll(".banner-dot");
  const prevBtn = document.getElementById("banner-prev");
  const nextBtn = document.getElementById("banner-next");
  if (!track || slides.length === 0) return;

  let current = 0;
  let timer = null;

  const goTo = (idx) => {
    current = (idx + slides.length) % slides.length;
    track.style.transform = `translateX(-${current * 100}%)`;
    dots.forEach((d, i) => d.classList.toggle("active", i === current));
  };

  const startAuto = () => {
    clearInterval(timer);
    timer = setInterval(() => goTo(current + 1), 4500);
  };

  prevBtn?.addEventListener("click", () => {
    goTo(current - 1);
    startAuto();
  });

  nextBtn?.addEventListener("click", () => {
    goTo(current + 1);
    startAuto();
  });

  dots.forEach((dot, idx) => {
    dot.addEventListener("click", () => {
      goTo(idx);
      startAuto();
    });
  });

  startAuto();
};

document.addEventListener("DOMContentLoaded", () => {
  getProducts();
  updateCartBadge();
  renderCartDrawer();
  renderCatalogPage();
  renderPromoPage();
  renderBlogPage();
  renderFaqPage();
  renderOrdersPage();
  initBannerSlider();

  const navbarNav = document.getElementById("navbar-nav");
  const hamburger = document.getElementById("hamburger-menu");
  const cartDrawer = document.getElementById("shopping-cart");
  const cartBtn = document.getElementById("shopping-cart-button");

  hamburger?.addEventListener("click", (e) => {
    e.stopPropagation();
    navbarNav?.classList.toggle("active");
    hamburger.classList.toggle("active");
    cartDrawer?.classList.remove("active");
  });

  cartBtn?.addEventListener("click", (e) => {
    e.stopPropagation();
    renderCartDrawer();
    cartDrawer?.classList.toggle("active");
    navbarNav?.classList.remove("active");
    hamburger?.classList.remove("active");
  });

  document.addEventListener("click", (e) => {
    if (
      navbarNav &&
      hamburger &&
      !navbarNav.contains(e.target) &&
      !hamburger.contains(e.target)
    ) {
      navbarNav.classList.remove("active");
      hamburger.classList.remove("active");
    }
    if (
      cartDrawer &&
      cartBtn &&
      !cartDrawer.contains(e.target) &&
      !cartBtn.contains(e.target)
    ) {
      cartDrawer.classList.remove("active");
    }
  });

  document.querySelectorAll(".filter-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      document
        .querySelectorAll(".filter-btn")
        .forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      renderCatalogPage();
    });
  });

  document
    .getElementById("catalog-search")
    ?.addEventListener("input", renderCatalogPage);

  document
    .getElementById("close-detail-modal")
    ?.addEventListener("click", () => {
      document
        .getElementById("product-detail-modal")
        ?.classList.remove("active");
    });

  document.getElementById("close-blog-modal")?.addEventListener("click", () => {
    document.getElementById("blog-detail-modal")?.classList.remove("active");
  });

  window.addEventListener("click", (e) => {
    const prodModal = document.getElementById("product-detail-modal");
    const blogModal = document.getElementById("blog-detail-modal");
    if (e.target === prodModal) prodModal.classList.remove("active");
    if (e.target === blogModal) blogModal.classList.remove("active");
  });

  document.getElementById("contact-form")?.addEventListener("submit", (e) => {
    e.preventDefault();
    e.target.reset();
    showToast(
      "Terima kasih! Pesanmu telah terkirim ke tim Kopi Kenangan Senja.",
    );
  });

  if (typeof feather !== "undefined") {
    feather.replace();
  }
});
