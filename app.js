/* ===== SHOPCART - Main Application JavaScript ===== */

// ===== CART STATE =====
const Cart = {
  items: JSON.parse(localStorage.getItem('shopcart_items')) || [],

  save() {
    localStorage.setItem('shopcart_items', JSON.stringify(this.items));
    this.updateBadge();
  },

  addItem(product) {
    const existing = this.items.find(item => item.id === product.id);
    if (existing) {
      existing.quantity += product.quantity || 1;
    } else {
      this.items.push({ ...product, quantity: product.quantity || 1 });
    }
    this.save();
    showToast('Item added to cart!', 'success');
  },

  removeItem(id) {
    this.items = this.items.filter(item => item.id !== id);
    this.save();
  },

  updateQuantity(id, qty) {
    const item = this.items.find(item => item.id === id);
    if (item) {
      item.quantity = Math.max(1, qty);
      this.save();
    }
  },

  getTotal() {
    return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
  },

  getCount() {
    return this.items.reduce((count, item) => count + item.quantity, 0);
  },

  clear() {
    this.items = [];
    this.save();
  },

  updateBadge() {
    const badges = document.querySelectorAll('.cart-count');
    const count = this.getCount();
    badges.forEach(badge => {
      badge.textContent = count;
      badge.style.display = count > 0 ? 'flex' : 'none';
    });
  }
};

// ===== WISHLIST STATE =====
const Wishlist = {
  items: JSON.parse(localStorage.getItem('shopcart_wishlist')) || [],

  save() {
    localStorage.setItem('shopcart_wishlist', JSON.stringify(this.items));
  },

  addItem(product) {
    if (!this.items.find(item => item.id === product.id)) {
      this.items.push(product);
      this.save();
      showToast('Added to wishlist!', 'success');
    }
  },

  removeItem(id) {
    this.items = this.items.filter(item => item.id !== id);
    this.save();
  },

  hasItem(id) {
    return this.items.some(item => item.id === id);
  }
};

// ===== TOAST NOTIFICATION =====
function showToast(message, type = 'success') {
  const existing = document.querySelector('.toast');
  if (existing) existing.remove();

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `
    <span>${type === 'success' ? '✓' : '✕'}</span>
    <span>${message}</span>
  `;
  document.body.appendChild(toast);

  setTimeout(() => toast.classList.add('show'), 10);
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

// ===== SEARCH OVERLAY =====
function toggleSearch() {
  const overlay = document.querySelector('.search-overlay');
  overlay.classList.toggle('active');
  if (overlay.classList.contains('active')) {
    overlay.querySelector('input').focus();
  }
}

// ===== MOBILE NAVIGATION =====
function toggleMobileNav() {
  const nav = document.querySelector('.mobile-nav');
  const overlay = document.querySelector('.mobile-nav-overlay');
  nav.classList.toggle('active');
  overlay.classList.toggle('active');
  document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
}

// ===== QUANTITY CONTROL =====
function changeQty(inputId, delta) {
  const input = document.getElementById(inputId);
  if (input) {
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 99) val = 99;
    input.value = val;
  }
}

// ===== SCROLL TO TOP =====
function initScrollTop() {
  const btn = document.querySelector('.scroll-top');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
      btn.classList.add('visible');
    } else {
      btn.classList.remove('visible');
    }
  });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// ===== ADD TO CART FROM PRODUCT CARD =====
function addToCart(id, name, price, image, qtyInputId) {
  const qtyInput = qtyInputId ? document.getElementById(qtyInputId) : null;
  const quantity = qtyInput ? parseInt(qtyInput.value) : 1;

  Cart.addItem({
    id: id,
    name: name,
    price: parseFloat(price),
    image: image,
    quantity: quantity
  });
}

// ===== ADD TO WISHLIST =====
function toggleWishlist(btn, id, name, price, image) {
  if (Wishlist.hasItem(id)) {
    Wishlist.removeItem(id);
    btn.classList.remove('active');
    showToast('Removed from wishlist', 'error');
  } else {
    Wishlist.addItem({ id, name, price: parseFloat(price), image });
    btn.classList.add('active');
  }
}

// ===== INIT COMMON ELEMENTS =====
document.addEventListener('DOMContentLoaded', () => {
  Cart.updateBadge();
  initScrollTop();

  // Close search overlay on escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const searchOverlay = document.querySelector('.search-overlay');
      if (searchOverlay && searchOverlay.classList.contains('active')) {
        toggleSearch();
      }
    }
  });

  // Close search overlay on click outside
  document.querySelector('.search-overlay')?.addEventListener('click', (e) => {
    if (e.target.classList.contains('search-overlay')) {
      toggleSearch();
    }
  });

  // Mobile nav overlay close
  document.querySelector('.mobile-nav-overlay')?.addEventListener('click', toggleMobileNav);

  // Wishlist button states
  document.querySelectorAll('.product-wishlist').forEach(btn => {
    const id = btn.dataset.id;
    if (id && Wishlist.hasItem(id)) {
      btn.classList.add('active');
    }
  });
});

// ===== PRODUCT DATA (Demo) =====
const PRODUCTS = [
  {
    id: 1,
    name: 'Vogue Quality Wear',
    price: 25000,
    originalPrice: 35000,
    category: 'Women',
    image: 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=600&h=600&fit=crop',
    badge: 'sale',
    rating: 4.5,
    reviews: 128
  },
  {
    id: 2,
    name: 'Ladies Palm Slippers',
    price: 12000,
    originalPrice: null,
    category: 'Footwear',
    image: 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600&h=600&fit=crop',
    badge: null,
    rating: 4.0,
    reviews: 85
  },
  {
    id: 3,
    name: 'Breathable Sneakers',
    price: 12000,
    originalPrice: 18000,
    category: 'Footwear',
    image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop',
    badge: 'hot',
    rating: 4.8,
    reviews: 256
  },
  {
    id: 4,
    name: 'Armless Casual Shirt',
    price: 12000,
    originalPrice: null,
    category: 'Men',
    image: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop',
    badge: 'new',
    rating: 4.2,
    reviews: 64
  },
  {
    id: 5,
    name: 'Classic Denim Jacket',
    price: 28000,
    originalPrice: 38000,
    category: 'Men',
    image: 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop',
    badge: 'sale',
    rating: 4.7,
    reviews: 192
  },
  {
    id: 6,
    name: 'Elegant Handbag',
    price: 15000,
    originalPrice: null,
    category: 'Accessories',
    image: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop',
    badge: 'new',
    rating: 4.3,
    reviews: 74
  },
  {
    id: 7,
    name: 'Running Sport Shoes',
    price: 22000,
    originalPrice: 30000,
    category: 'Footwear',
    image: 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&h=600&fit=crop',
    badge: 'hot',
    rating: 4.6,
    reviews: 310
  },
  {
    id: 8,
    name: 'Summer Floral Dress',
    price: 18000,
    originalPrice: null,
    category: 'Women',
    image: 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop',
    badge: null,
    rating: 4.4,
    reviews: 98
  }
];

function formatPrice(price) {
  return '₦' + price.toLocaleString('en-NG', { minimumFractionDigits: 2 });
}

// ===== PROPERTY SEARCH TAB SWITCHING =====
function switchPropertyTab(tab) {
  // Update active tab
  document.querySelectorAll('.property-tab').forEach(t => t.classList.remove('active'));
  document.querySelector(`.property-tab[data-tab="${tab}"]`)?.classList.add('active');

  // Update hidden input
  const listingInput = document.getElementById('listingTypeInput');
  if (listingInput) listingInput.value = tab;

  // Show/hide property preview grids
  document.querySelectorAll('.property-preview-grid').forEach(grid => {
    grid.style.display = 'none';
  });
  const activeGrid = document.getElementById(`propertyPreview-${tab}`);
  if (activeGrid) activeGrid.style.display = 'grid';

  // Update "View All" button
  const viewAllBtn = document.getElementById('viewAllPropertiesBtn');
  if (viewAllBtn) {
    const labels = { buy: 'Buy', sell: 'Sell', rent: 'Rent' };
    viewAllBtn.href = `properties.php?listing_type=${tab}`;
    viewAllBtn.textContent = `View All ${labels[tab]} Properties →`;
  }
}

function generateStars(rating) {
  let stars = '';
  for (let i = 1; i <= 5; i++) {
    if (i <= Math.floor(rating)) {
      stars += '★';
    } else if (i - 0.5 <= rating) {
      stars += '★';
    } else {
      stars += '☆';
    }
  }
  return stars;
}
