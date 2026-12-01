document.addEventListener("DOMContentLoaded", () => {
  const navbarNav = document.querySelector(".navbar-nav");
  const hamburgerMenu = document.querySelector("#hamburger-menu");
  const searchForm = document.querySelector(".search-form");
  const searchBox = document.querySelector("#search-box");
  const searchButton = document.querySelector("#search-button");
  const shoppingCart = document.querySelector(".shopping-cart");
  const shoppingCartButton = document.querySelector("#shopping-cart-button");

  if (hamburgerMenu && navbarNav) {
    hamburgerMenu.addEventListener("click", (e) => {
      e.preventDefault();
      navbarNav.classList.toggle("active");
      hamburgerMenu.classList.toggle("active");
    });
  }

  if (searchButton && searchForm) {
    searchButton.addEventListener("click", (e) => {
      e.preventDefault();
      searchForm.classList.toggle("active");
      if (searchBox && searchForm.classList.contains("active")) {
        searchBox.focus();
      }
    });
  }

  if (shoppingCartButton && shoppingCart) {
    shoppingCartButton.addEventListener("click", (e) => {
      e.preventDefault();
      shoppingCart.classList.toggle("active");
    });
  }

  document.addEventListener("click", (e) => {
    if (
      hamburgerMenu &&
      navbarNav &&
      !hamburgerMenu.contains(e.target) &&
      !navbarNav.contains(e.target)
    ) {
      navbarNav.classList.remove("active");
      hamburgerMenu.classList.remove("active");
    }

    if (
      searchButton &&
      searchForm &&
      !searchButton.contains(e.target) &&
      !searchForm.contains(e.target)
    ) {
      searchForm.classList.remove("active");
    }

    if (
      shoppingCartButton &&
      shoppingCart &&
      !shoppingCartButton.contains(e.target) &&
      !shoppingCart.contains(e.target)
    ) {
      shoppingCart.classList.remove("active");
    }
  });

  // Banner Slideshow dengan tombol prev/next, dot, dan auto-slide
  const bannerSlider = document.querySelector("#banner-slider");
  if (bannerSlider) {
    const track = bannerSlider.querySelector(".banner-slides-track");
    const slides = bannerSlider.querySelectorAll(".banner-slide");
    const prevBtn = bannerSlider.querySelector("#banner-prev");
    const nextBtn = bannerSlider.querySelector("#banner-next");
    const dots = bannerSlider.querySelectorAll(".banner-dot");
    const totalSlides = slides.length;
    let currentIndex = 0;
    let autoSlideTimer = null;

    const updateSlide = (index) => {
      if (totalSlides === 0) return;
      currentIndex = ((index % totalSlides) + totalSlides) % totalSlides;
      if (track) {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
      }
      dots.forEach((dot, idx) => {
        dot.classList.toggle("active", idx === currentIndex);
        dot.setAttribute(
          "aria-selected",
          idx === currentIndex ? "true" : "false",
        );
      });
    };

    const startAutoSlide = () => {
      stopAutoSlide();
      if (totalSlides > 1) {
        autoSlideTimer = setInterval(() => {
          updateSlide(currentIndex + 1);
        }, 5000);
      }
    };

    const stopAutoSlide = () => {
      if (autoSlideTimer) {
        clearInterval(autoSlideTimer);
        autoSlideTimer = null;
      }
    };

    if (prevBtn) {
      prevBtn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        updateSlide(currentIndex - 1);
        startAutoSlide();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        updateSlide(currentIndex + 1);
        startAutoSlide();
      });
    }

    dots.forEach((dot, idx) => {
      dot.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        updateSlide(idx);
        startAutoSlide();
      });
    });

    bannerSlider.addEventListener("mouseenter", stopAutoSlide);
    bannerSlider.addEventListener("mouseleave", startAutoSlide);

    updateSlide(0);
    startAutoSlide();
  }

  // Filter & Pencarian Katalog Beans (product.php)
  const catalogGrid = document.querySelector("#catalog-grid");
  if (catalogGrid) {
    const filterButtons = document.querySelectorAll(".filter-btn");
    const catalogSearchInput = document.querySelector("#catalog-search");
    const productCards = catalogGrid.querySelectorAll(".product-card");
    const emptyFilterMsg = document.querySelector("#catalog-empty-filter");
    let activeFilter = "all";

    const applyCatalogFilter = () => {
      const keyword = (catalogSearchInput ? catalogSearchInput.value : "")
        .trim()
        .toLowerCase();
      let visibleCount = 0;

      productCards.forEach((card) => {
        const roast = (card.dataset.roast || "").toLowerCase();
        const origin = (card.dataset.origin || "").toLowerCase();
        const searchText = (card.dataset.search || "").toLowerCase();

        const matchesFilter =
          activeFilter === "all" ||
          roast === activeFilter ||
          origin.includes(activeFilter);

        const matchesKeyword = keyword === "" || searchText.includes(keyword);
        const isMatch = matchesFilter && matchesKeyword;

        card.style.display = isMatch ? "flex" : "none";
        if (isMatch) visibleCount++;
      });

      if (emptyFilterMsg) {
        emptyFilterMsg.style.display = visibleCount === 0 ? "block" : "none";
      }
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        filterButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        activeFilter = (btn.dataset.filter || "all").toLowerCase();
        applyCatalogFilter();
      });
    });

    if (catalogSearchInput) {
      catalogSearchInput.addEventListener("input", applyCatalogFilter);
    }
  }

  // Modal Detail Produk (product.php)
  const detailModal = document.querySelector("#product-detail-modal");
  const closeDetailBtn = document.querySelector("#close-detail-modal");
  const detailTriggers = document.querySelectorAll(".btn-product-detail");

  if (detailModal && detailTriggers.length > 0) {
    const modalImg = detailModal.querySelector("#modal-prod-img");
    const modalMeta = detailModal.querySelector("#modal-prod-meta");
    const modalTitle = detailModal.querySelector("#modal-prod-title");
    const modalDesc = detailModal.querySelector("#modal-prod-desc");
    const modalStock = detailModal.querySelector("#modal-prod-stock");
    const modalPrice = detailModal.querySelector("#modal-prod-price");
    const modalAddBtn = detailModal.querySelector("#modal-prod-add");

    const formatRupiah = (num) =>
      "Rp " + Number(num || 0).toLocaleString("id-ID");

    detailTriggers.forEach((btn) => {
      btn.addEventListener("click", () => {
        const rawData = btn.getAttribute("data-product");
        if (!rawData) return;
        try {
          const prod = JSON.parse(rawData);
          if (modalImg) {
            modalImg.src = `img/product/${prod.img}`;
            modalImg.alt = prod.name;
          }
          if (modalMeta) {
            modalMeta.textContent = `${prod.origin} • ${prod.weight_gram}g • ${prod.roast_level}`;
          }
          if (modalTitle) modalTitle.textContent = prod.name;
          if (modalDesc) {
            modalDesc.textContent =
              prod.description || "Biji kopi pilihan hasil sangrai segar.";
          }
          if (modalStock)
            modalStock.textContent = `Stok tersedia: ${prod.stock} pack`;
          if (modalPrice) modalPrice.textContent = formatRupiah(prod.price);

          if (modalAddBtn) {
            modalAddBtn.onclick = () => {
              if (window.Alpine && Alpine.store("cart")) {
                Alpine.store("cart").add(prod);
              }
              detailModal.classList.remove("active");
            };
          }

          detailModal.classList.add("active");
        } catch (err) {
          console.error("Gagal membaca detail produk:", err);
        }
      });
    });

    if (closeDetailBtn) {
      closeDetailBtn.addEventListener("click", () => {
        detailModal.classList.remove("active");
      });
    }

    detailModal.addEventListener("click", (e) => {
      if (e.target === detailModal) {
        detailModal.classList.remove("active");
      }
    });
  }

  // Scroll Reveal Animation menggunakan IntersectionObserver
  const revealElements = document.querySelectorAll(".reveal-on-scroll");
  if (revealElements.length > 0) {
    const prefersReducedMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    ).matches;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      revealElements.forEach((el) => el.classList.add("is-visible"));
    } else {
      const observer = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              obs.unobserve(entry.target);
            }
          });
        },
        {
          threshold: 0.14,
          rootMargin: "0px 0px -40px 0px",
        },
      );

      revealElements.forEach((el) => observer.observe(el));
    }
  }
});
