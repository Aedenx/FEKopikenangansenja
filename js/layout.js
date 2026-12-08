const PRIMARY_NAV = [
  { href: "index.html", label: "Home" },
  { href: "product.html", label: "Katalog Beans" },
  { href: "brew-guide.html", label: "Simulator Seduh" },
  { href: "promo.html", label: "Promo" },
  { href: "orders.html", label: "Pesanan" },
];

const INFO_NAV = [
  { href: "about.html", label: "Tentang Kami" },
  { href: "blog.html", label: "Blog Kopi" },
  { href: "faq.html", label: "FAQ" },
  { href: "contact.html", label: "Kontak" },
];

const THEME_STORAGE_KEY = "kks_theme_mode";

// Terapkan tema tersimpan secepat mungkin sebelum render agar tidak berkedip
const applySavedTheme = () => {
  const savedTheme = localStorage.getItem(THEME_STORAGE_KEY) || "dark";
  document.documentElement.setAttribute("data-theme", savedTheme);
  return savedTheme;
};

const renderGlobalLayout = () => {
  const currentTheme = applySavedTheme();
  const currentFile = window.location.pathname.split("/").pop() || "index.html";
  const isInfoActive = INFO_NAV.some((item) => item.href === currentFile);

  const primaryLinksHTML = PRIMARY_NAV.map((item) => {
    const isActive = currentFile === item.href ? "active" : "";
    return `<a href="${item.href}" class="${isActive}">${item.label}</a>`;
  }).join("");

  const dropdownLinksHTML = INFO_NAV.map((item) => {
    const isActive = currentFile === item.href ? "active" : "";
    return `<a href="${item.href}" class="${isActive}">${item.label}</a>`;
  }).join("");

  const allFooterLinksHTML = [...PRIMARY_NAV, ...INFO_NAV]
    .map((item) => {
      const isActive = currentFile === item.href ? "active" : "";
      return `<a href="${item.href}" class="${isActive}">${item.label}</a>`;
    })
    .join("");

  // 1. Render Header & Navbar Compact + Tombol Mode Siang/Malam
  const headerSlot = document.getElementById("global-header");
  if (headerSlot) {
    headerSlot.innerHTML = `
      <header>
        <nav class="navbar" aria-label="Navigasi Utama">
          <a href="index.html" class="navbar-logo">
            <img src="img/logo.png" alt="Logo Kopi Kenangan Senja">
            <span class="brand-text">Kopi Kenangan Senja</span>
          </a>

          <div class="navbar-nav" id="navbar-nav">
            ${primaryLinksHTML}
            <div class="nav-dropdown" id="nav-dropdown">
              <button type="button" class="nav-dropdown-toggle ${isInfoActive ? "active" : ""}" id="nav-dropdown-btn">
                <span>Informasi</span>
                <i data-feather="chevron-down" width="15" height="15"></i>
              </button>
              <div class="nav-dropdown-menu">
                ${dropdownLinksHTML}
              </div>
            </div>
          </div>

          <div class="navbar-extra">
            <button type="button" id="theme-toggle-btn" title="Ganti Mode Siang / Malam" aria-label="Ganti Tema Warna">
              <i data-feather="${currentTheme === "light" ? "moon" : "sun"}" width="20" height="20"></i>
            </button>
            <button type="button" id="shopping-cart-button" aria-label="Keranjang Belanja">
              <i data-feather="shopping-cart" width="20" height="20"></i>
              <span class="quantity-badge" id="cart-badge">0</span>
            </button>
            <button type="button" id="hamburger-menu" aria-label="Buka Menu">
              <div></div>
              <div></div>
              <div></div>
            </button>
          </div>
        </nav>
      </header>
      <aside class="shopping-cart" id="shopping-cart" aria-label="Keranjang Belanja"></aside>
    `;
  }

  // 2. Render Footer
  const footerSlot = document.getElementById("global-footer");
  if (footerSlot) {
    footerSlot.innerHTML = `
      <footer>
        <div class="socials">
          <a href="https://www.instagram.com/muhm_ikhwan/" target="_blank" rel="noopener noreferrer" aria-label="Instagram @muhm_ikhwan" title="Instagram @muhm_ikhwan">
            <i data-feather="instagram"></i>
          </a>
        </div>
        <div class="links">
          ${allFooterLinksHTML}
        </div>
        <div class="credit">
          <p>Kopi Kenangan Senja | &copy; 2026.</p>
        </div>
      </footer>
      <div class="toast-notif" id="toast-notif"></div>
    `;
  }
  // Event Toggle Mode Siang / Malam
  const themeBtn = document.getElementById("theme-toggle-btn");
  if (themeBtn) {
    themeBtn.addEventListener("click", () => {
      const activeTheme =
        document.documentElement.getAttribute("data-theme") || "dark";
      const nextTheme = activeTheme === "dark" ? "light" : "dark";
      document.documentElement.setAttribute("data-theme", nextTheme);
      localStorage.setItem(THEME_STORAGE_KEY, nextTheme);

      themeBtn.innerHTML = `<i data-feather="${nextTheme === "light" ? "moon" : "sun"}" width="20" height="20"></i>`;
      if (typeof feather !== "undefined") feather.replace();
      if (typeof showToast === "function") {
        showToast(
          nextTheme === "light"
            ? "Mode Siang (Light Mode) aktif"
            : "Mode Malam (Dark Mode) aktif",
        );
      }
    });
  }

  // Toggle Dropdown di Desktop & Mobile
  const dropdown = document.getElementById("nav-dropdown");
  const dropdownBtn = document.getElementById("nav-dropdown-btn");
  if (dropdown && dropdownBtn) {
    dropdownBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdown.classList.toggle("open");
    });
    document.addEventListener("click", () => {
      dropdown.classList.remove("open");
    });
  }
};

renderGlobalLayout();
