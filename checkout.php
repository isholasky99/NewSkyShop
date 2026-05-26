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
  <title>Checkout - SkyShop</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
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
      <a href="cart.php">Cart</a>
      <?php if ($userFirstName): ?>
        <a href="login.php?action=logout">Logout</a>
      <?php else: ?>
        <a href="login.php">Sign In</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1>Checkout</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <a href="cart.php">Cart</a>
        <span>/</span>
        <span>Checkout</span>
      </div>
    </div>
  </div>

  <!-- Checkout Content -->
  <div class="container">
    <div class="checkout-layout">
      <div class="checkout-form">
        <!-- Billing Details -->
        <h2>Billing Details</h2>
        <div class="form-row">
          <div class="form-group">
            <label>First Name *</label>
            <input type="text" placeholder="Enter first name">
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" placeholder="Enter last name">
          </div>
        </div>
        <div class="form-group">
          <label>Company Name (optional)</label>
          <input type="text" placeholder="Company name">
        </div>
        <div class="form-group">
          <label>Country / Region *</label>
          <select>
            <option>Nigeria</option>
            <option>Ghana</option>
            <option>South Africa</option>
            <option>Kenya</option>
          </select>
        </div>
        <div class="form-group">
          <label>Street Address *</label>
          <input type="text" placeholder="House number and street name">
        </div>
        <div class="form-group">
          <input type="text" placeholder="Apartment, suite, unit, etc. (optional)">
        </div>
        <div class="form-group">
          <label>City *</label>
          <input type="text" placeholder="City / Town">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>State *</label>
            <select>
              <option>Lagos</option>
              <option>Abuja</option>
              <option>Rivers</option>
              <option>Oyo</option>
              <option>Kano</option>
            </select>
          </div>
          <div class="form-group">
            <label>Postal Code *</label>
            <input type="text" placeholder="Postal code">
          </div>
        </div>
        <div class="form-group">
          <label>Phone *</label>
          <input type="tel" placeholder="+234 800 000 0000">
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" placeholder="your@email.com">
        </div>

        <!-- Shipping Method -->
        <h2 style="margin-top: 32px;">Shipping Method</h2>
        <div class="payment-methods">
          <label class="payment-method active">
            <input type="radio" name="shipping" checked>
            <div class="method-info">
              <h4>Standard Delivery (3-5 business days)</h4>
              <p>₦2,500.00</p>
            </div>
          </label>
          <label class="payment-method">
            <input type="radio" name="shipping">
            <div class="method-info">
              <h4>Express Delivery (1-2 business days)</h4>
              <p>₦5,000.00</p>
            </div>
          </label>
          <label class="payment-method">
            <input type="radio" name="shipping">
            <div class="method-info">
              <h4>Free Shipping (5-7 business days)</h4>
              <p>Free on orders over ₦50,000</p>
            </div>
          </label>
        </div>

        <!-- Payment Method -->
        <h2>Payment Method</h2>
        <div class="payment-methods">
          <label class="payment-method active">
            <input type="radio" name="payment" checked>
            <div class="method-info">
              <h4>💳 Pay with Card</h4>
              <p>Visa, Mastercard, Verve</p>
            </div>
          </label>
          <label class="payment-method">
            <input type="radio" name="payment">
            <div class="method-info">
              <h4>🏦 Bank Transfer</h4>
              <p>Direct bank transfer</p>
            </div>
          </label>
          <label class="payment-method">
            <input type="radio" name="payment">
            <div class="method-info">
              <h4>💵 Cash on Delivery</h4>
              <p>Pay when you receive</p>
            </div>
          </label>
        </div>

        <div class="form-group">
          <label>Order Notes (optional)</label>
          <textarea rows="4" placeholder="Notes about your order, e.g. special notes for delivery." style="resize: vertical;"></textarea>
        </div>

        <button class="btn btn-primary btn-lg" style="width: 100%; margin-top: 16px;" onclick="showToast('Order placed successfully!', 'success'); setTimeout(()=>window.location.href='account.php', 2000);">Place Order →</button>
      </div>

      <!-- Order Summary -->
      <div>
        <div class="order-summary-box">
          <h3>Your Order</h3>
          <div class="order-item">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&h=200&fit=crop" alt="Product">
            <div class="order-item-info">
              <h4>Breathable Sneakers</h4>
              <p>Size: 40 | Color: Blue × 1</p>
            </div>
            <span class="order-item-price">₦12,000</span>
          </div>
          <div class="order-item">
            <img src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=200&h=200&fit=crop" alt="Product">
            <div class="order-item-info">
              <h4>Vogue Quality Wear</h4>
              <p>Size: M | Color: Striped × 2</p>
            </div>
            <span class="order-item-price">₦50,000</span>
          </div>

          <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--gray-200);">
            <div class="cart-summary-row">
              <span class="label">Subtotal</span>
              <span class="value">₦62,000.00</span>
            </div>
            <div class="cart-summary-row">
              <span class="label">Shipping</span>
              <span class="value">₦2,500.00</span>
            </div>
            <div class="cart-summary-row total">
              <span class="label">Total</span>
              <span class="value">₦64,500.00</span>
            </div>
          </div>
        </div>

        <!-- Coupon -->
        <div style="background: var(--gray-50); border-radius: var(--radius-md); padding: 20px; margin-top: 16px;">
          <h4 style="font-size: 0.95rem; margin-bottom: 10px;">Have a coupon?</h4>
          <div class="coupon-form">
            <input type="text" placeholder="Enter coupon code">
            <button>Apply</button>
          </div>
        </div>

        <!-- Security Badges -->
        <div style="background: var(--gray-50); border-radius: var(--radius-md); padding: 20px; margin-top: 16px; text-align: center;">
          <p style="font-size: 1.5rem; margin-bottom: 8px;">🔒</p>
          <h4 style="font-size: 0.95rem; margin-bottom: 6px;">Secure Checkout</h4>
          <p style="font-size: 0.8rem; color: var(--gray-400);">Your payment information is encrypted and secure. We never store your card details.</p>
          <div style="margin-top: 10px; display: flex; justify-content: center; gap: 12px; font-size: 0.8rem; color: var(--gray-500);">
            <span>💳 VISA</span>
            <span>💳 MC</span>
            <span>💳 VERVE</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer" style="margin-top: 60px;">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories.</p>
          <div class="footer-social"><a href="#">📘</a><a href="#">🐦</a><a href="#">📷</a><a href="#">💼</a></div>
        </div>
        <div class="footer-col"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="shop.php">Shop</a></li><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li></ul></div>
        <div class="footer-col"><h4>Customer Service</h4><ul><li><a href="#">FAQ</a></li><li><a href="#">Shipping & Delivery</a></li><li><a href="#">Returns & Exchanges</a></li><li><a href="#">Privacy Policy</a></li></ul></div>
        <div class="footer-col"><h4>Contact Us</h4><ul class="footer-contact"><li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State Nigeria</span></li><li><span class="icon">📞</span><span>+234 816 734 4975</span></li><li><span class="icon">✉️</span><span>isholasky99@gmail.com</span></li></ul></div>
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
</body>
</html>
