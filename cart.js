/* ===== CART PAGE SPECIFIC JAVASCRIPT ===== */

function renderCartPage() {
  const cartContainer = document.getElementById('cart-items');
  const cartEmpty = document.getElementById('cart-empty');
  const cartContent = document.getElementById('cart-content');

  if (!cartContainer) return;

  if (Cart.items.length === 0) {
    if (cartEmpty) cartEmpty.style.display = 'block';
    if (cartContent) cartContent.style.display = 'none';
    return;
  }

  if (cartEmpty) cartEmpty.style.display = 'none';
  if (cartContent) cartContent.style.display = 'grid';

  cartContainer.innerHTML = Cart.items.map(item => `
    <tr>
      <td data-label="Product">
        <div class="cart-product">
          <img src="${item.image}" alt="${item.name}">
          <div class="cart-product-info">
            <h4>${item.name}</h4>
            <p>Size: M</p>
          </div>
        </div>
      </td>
      <td data-label="Price" class="cart-price">${formatPrice(item.price)}</td>
      <td data-label="Quantity">
        <div class="qty-control">
          <button onclick="updateCartQty('${item.id}', -1)">−</button>
          <input type="number" value="${item.quantity}" min="1" id="cart-qty-${item.id}" onchange="setCartQty('${item.id}', this.value)">
          <button onclick="updateCartQty('${item.id}', 1)">+</button>
        </div>
      </td>
      <td data-label="Total" class="cart-total-price">${formatPrice(item.price * item.quantity)}</td>
      <td data-label="">
        <button class="cart-remove" onclick="removeCartItem('${item.id}')">✕</button>
      </td>
    </tr>
  `).join('');

  updateCartSummary();
}

function updateCartQty(id, delta) {
  const input = document.getElementById(`cart-qty-${id}`);
  if (input) {
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 99) val = 99;
    input.value = val;
    Cart.updateQuantity(id, val);
    renderCartPage();
  }
}

function setCartQty(id, val) {
  val = parseInt(val);
  if (isNaN(val) || val < 1) val = 1;
  Cart.updateQuantity(id, val);
  renderCartPage();
}

function removeCartItem(id) {
  Cart.removeItem(id);
  renderCartPage();
  showToast('Item removed from cart', 'error');
}

function updateCartSummary() {
  const subtotal = Cart.getTotal();
  const shipping = subtotal > 50000 ? 0 : 2500;
  const total = subtotal + shipping;

  const subtotalEl = document.getElementById('cart-subtotal');
  const shippingEl = document.getElementById('cart-shipping');
  const totalEl = document.getElementById('cart-total');

  if (subtotalEl) subtotalEl.textContent = formatPrice(subtotal);
  if (shippingEl) shippingEl.textContent = shipping === 0 ? 'Free' : formatPrice(shipping);
  if (totalEl) totalEl.textContent = formatPrice(total);
}

// Initialize cart page
document.addEventListener('DOMContentLoaded', () => {
  renderCartPage();
});
