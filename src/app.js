const rupiah = (number) => {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(Number(number || 0));
};

document.addEventListener("alpine:init", () => {
  const STORAGE_KEY = "ks_coffee_cart_v1";

  const loadSavedCart = () => {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return [];
      const parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  };

  Alpine.store("cart", {
    items: loadSavedCart(),
    quantity: 0,
    total: 0,

    recalculate() {
      let totalQty = 0;
      let totalPrice = 0;

      this.items = this.items
        .map((item) => {
          const price = Number(item.price || 0);
          const qty = Math.max(0, parseInt(item.quantity || 0, 10));
          const maxStock = Number(item.stock || 999999);
          const clampedQty = maxStock > 0 ? Math.min(qty, maxStock) : qty;
          const lineTotal = price * clampedQty;

          totalQty += clampedQty;
          totalPrice += lineTotal;

          return {
            ...item,
            id: Number(item.id),
            price,
            quantity: clampedQty,
            total: lineTotal,
          };
        })
        .filter((item) => item.quantity > 0);

      this.quantity = totalQty;
      this.total = totalPrice;

      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(this.items));
      } catch (e) {
        // Abaikan jika storage penuh atau diblokir
      }
    },

    add(newItem) {
      if (!newItem || !newItem.id) return;

      const prodId = Number(newItem.id);
      const maxStock = Number(newItem.stock ?? 999999);
      const existing = this.items.find((item) => Number(item.id) === prodId);

      if (existing) {
        if (maxStock > 0 && existing.quantity >= maxStock) {
          alert(`Stok '${existing.name}' maksimal ${maxStock} pack.`);
          return;
        }
        existing.quantity += 1;
        existing.total = existing.price * existing.quantity;
      } else {
        if (maxStock <= 0) {
          alert(`Stok '${newItem.name}' sedang habis.`);
          return;
        }
        this.items.push({
          id: prodId,
          name: newItem.name,
          price: Number(newItem.price || 0),
          stock: maxStock,
          img: newItem.img || "default.jpg",
          quantity: 1,
          total: Number(newItem.price || 0),
        });
      }

      this.recalculate();
    },

    remove(id) {
      const prodId = Number(id);
      const existing = this.items.find((item) => Number(item.id) === prodId);
      if (!existing) return;

      if (existing.quantity > 1) {
        existing.quantity -= 1;
        existing.total = existing.price * existing.quantity;
      } else {
        this.items = this.items.filter((item) => Number(item.id) !== prodId);
      }

      this.recalculate();
    },

    clear() {
      this.items = [];
      this.quantity = 0;
      this.total = 0;
      try {
        localStorage.removeItem(STORAGE_KEY);
      } catch (e) {
        // Abaikan
      }
    },
  });

  Alpine.store("cart").recalculate();
});
