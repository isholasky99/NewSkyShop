<?php
require_once 'db.php';
$userFirstName = '';
if (isLoggedIn()) {
    $currentUser = getCurrentUser();
    if ($currentUser) {
        $userFirstName = htmlspecialchars($currentUser['first_name']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart - SkyShop</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
<script src="https://sites.super.myninja.ai/_assets/ninja-daytona-script.js"></script>
</head>
<body>

  <!-- Top Bar -->
  <!-- <div class="top-bar">
    <div class="container">
      <div class="top-bar-left">
        <span>📞 +234 800 123 4567</span>
        <span>✉️ support@shopcart.com</span>
        <span>🚚 Free shipping on orders over ₦50,000</span>
      </div>
      <div class="top-bar-right">
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
        <a href="account.html">Track Order</a>
      </div>
    </div>
  </div> -->

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </div>
      <div class="nav-actions">
        <button class="nav-search-btn" onclick="toggleSearch()">🔍</button>
        <a href="account.php" class="nav-wishlist">♡</a>
        <a href="cart.php" class="nav-cart">🛒<span class="cart-count">0</span></a>
        <?php if ($userFirstName): ?>
          <span style="font-size: 0.9rem; color: var(--gray-600); margin-right: 0.75rem;">Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong></span>
          <a href="login.php?action=logout" class="btn btn-outline btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-sm">Sign In</a>
        <?php endif; ?>
      </div>
      <button class="hamburger" onclick="toggleMobileNav()"><span></span><span></span><span></span></button>
    </div>
  </nav>

  <!-- Mobile Nav -->
  <div class="mobile-nav-overlay"></div>
  <div class="mobile-nav">
    <div class="mobile-nav-header">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <button class="mobile-nav-close" onclick="toggleMobileNav()">✕</button>
    </div>
    <?php if ($userFirstName): ?>
      <div class="mobile-nav-user" style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--gray-500);">
        Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong>
      </div>
    <?php endif; ?>
    <div class="mobile-nav-links">
      <a href="index.php">Home</a>
      <a href="shop.php">Shop</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php" class="active">Cart</a>
      <a href="account.php">My Account</a>
      <?php if ($userFirstName): ?>
        <a href="login.php?action=logout">Logout</a>
      <?php else: ?>
        <a href="login.php">Sign In</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Search Overlay -->
  <div class="search-overlay">
    <div class="search-box">
      <button class="search-close" onclick="toggleSearch()">✕</button>
      <input type="text" placeholder="Search products (name or description)...">
      <button>🔍</button>
    </div>
  </div>

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1>Shopping Cart</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Cart</span>
      </div>
    </div>
  </div>

  <!-- Cart Content -->
  <div class="container">
    <div class="cart-page">
      <!-- Empty Cart State -->
      <div id="cart-empty" class="empty-state" style="display: none;">
        <div class="icon">🛒</div>
        <h3>Your cart is empty</h3>
        <p>Looks like you haven't added any items to your cart yet.</p>
        <a href="shop.php" class="btn btn-primary">Start Shopping →</a>
      </div>

      <!-- Cart with Items -->
      <div id="cart-content" class="cart-layout">
        <div>
          <table class="cart-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="cart-items">
              <!-- Cart items will be rendered by JavaScript -->
            </tbody>
          </table>
          <div style="display: flex; justify-content: space-between; margin-top: 20px;">
            <a href="shop.php" class="btn btn-outline btn-sm">← Continue Shopping</a>
            <button class="btn btn-danger btn-sm" onclick="Cart.clear(); renderCartPage(); showToast('Cart cleared', 'error');">Clear Cart</button>
          </div>
        </div>

        <!-- Cart Summary -->
        <div class="cart-summary">
          <h3>Order Summary</h3>
          <div class="cart-summary-row">
            <span class="label">Subtotal</span>
            <span class="value" id="cart-subtotal">₦0.00</span>
          </div>
          <div class="cart-summary-row">
            <span class="label">Shipping</span>
            <span class="value" id="cart-shipping">Free</span>
          </div>
          <div class="cart-summary-row">
            <span class="label">Tax</span>
            <span class="value">₦0.00</span>
          </div>
          <div class="cart-summary-row total">
            <span class="label">Total</span>
            <span class="value" id="cart-total">₦0.00</span>
          </div>

          <div class="coupon-form">
            <input type="text" placeholder="Coupon code">
            <button>Apply</button>
          </div>

          <a href="checkout.php" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 20px;">Proceed to Checkout →</a>
          <p style="text-align: center; font-size: 0.8rem; color: var(--gray-400); margin-top: 12px;">🔒 Secure checkout with SSL encryption</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories.</p>
          <div class="footer-social"><a href="#">📘</a><a href="#">🐦</a><a href="#">📷</a><a href="#">💼</a></div>
        </div>
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul><li><a href="index.php">Home</a></li><li><a href="shop.php">Shop</a></li><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li><li><a href="account.php">My Account</a></li></ul>
        </div>
        <div class="footer-col">
          <h4>Customer Service</h4>
          <ul><li><a href="#">FAQ</a></li><li><a href="#">Shipping & Delivery</a></li><li><a href="#">Returns & Exchanges</a></li><li><a href="#">Size Guide</a></li><li><a href="#">Privacy Policy</a></li></ul>
        </div>
        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul class="footer-contact">
            <li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State Nigeria</span></li>
            <li><span class="icon">📞</span><span>+234 816 734 4975</span></li>
            <li><span class="icon">✉️</span><span>isholasky99@gmail.com</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Isholasky. All rights reserved.</p>
        <!-- <div class="footer-payments"><span>💳</span>
          <span>VISA</span>
          <span>MC</span>
          <span>VERVE</span>
        </div> -->
      </div>
    </div>
  </footer>

  <button class="scroll-top">↑</button>
  <script src="app.js"></script>
  <script src="cart.js"></script>
</body>
</html>
