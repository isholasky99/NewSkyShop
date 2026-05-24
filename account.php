<?php
require_once 'db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
if (!$user) {
    session_destroy();
    redirect('login.php');
}

$userFirstName = htmlspecialchars($user['first_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account - ShopCart</title>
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
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </div>
    </div>
  </div> -->

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>ShopCart</a>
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
        <span style="font-size: 0.9rem; color: var(--gray-600);">Hello, <strong style="color: var(--primary);"><?php echo htmlspecialchars($user['first_name']); ?></strong></span>
        <a href="login.php?action=logout" class="btn btn-outline btn-sm">Logout</a>
      </div>
      <button class="hamburger" onclick="toggleMobileNav()"><span></span><span></span><span></span></button>
    </div>
  </nav>

  <!-- Mobile Nav -->
  <div class="mobile-nav-overlay"></div>
  <div class="mobile-nav">
    <div class="mobile-nav-header">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>ShopCart</a>
      <button class="mobile-nav-close" onclick="toggleMobileNav()">✕</button>
    </div>
    <?php if ($userFirstName): ?>
      <div class="mobile-nav-user" style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--gray-500);">
        Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong>
      </div>
    <?php endif; ?>
    <div class="mobile-nav-links">
      <a href="index.php" class="active">Home</a>
      <a href="shop.php">Shop</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php">Cart</a>
      <a href="account.php" class="active">My Account</a>
      <a href="login.php?action=logout">Logout</a>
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
      <h1>My Account</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Account</span>
      </div>
    </div>
  </div>

  <!-- Account Content -->
  <div class="container">
    <div class="account-layout">
      <!-- Sidebar -->
      <aside class="account-sidebar">
        <div class="account-user">
          <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face" alt="User Avatar" class="account-avatar">
          <div class="account-user-info">
            <h4><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
          </div>
        </div>
        <nav class="account-nav">
          <a href="#" class="active"><span class="icon">📊</span> Dashboard</a>
          <a href="#"><span class="icon">📦</span> Orders</a>
          <a href="#"><span class="icon">⬇️</span> Downloads</a>
          <a href="#"><span class="icon">📍</span> Addresses</a>
          <a href="#"><span class="icon">💳</span> Payment Methods</a>
          <a href="#"><span class="icon">👤</span> Account Details</a>
          <a href="#"><span class="icon">♡</span> Wishlist</a>
          <?php if (!empty($user['role']) && $user['role'] === 'admin'): ?>
            <a href="admin_products.php"><span class="icon">🛍</span> Manage Products</a>
          <?php endif; ?>
          <a href="login.php?action=logout"><span class="icon">🚪</span> Logout</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <div class="account-content">
        <!-- Dashboard Stats -->
        <div class="account-card">
          <h3>Dashboard</h3>
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-icon">📦</div>
              <h4>12</h4>
              <p>Total Orders</p>
            </div>
            <div class="stat-card">
              <div class="stat-icon">⏳</div>
              <h4>2</h4>
              <p>Pending Orders</p>
            </div>
            <div class="stat-card">
              <div class="stat-icon">♡</div>
              <h4>5</h4>
              <p>Wishlist Items</p>
            </div>
          </div>
        </div>

        <!-- Recent Orders -->
        <div class="account-card">
          <h3>Recent Orders</h3>
          <div class="order-list">
            <div class="order-row">
              <div class="order-row-left">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop" alt="Order">
                <div class="order-row-info">
                  <h4>#SC-2025-0148 — Breathable Sneakers</h4>
                  <p>Placed on March 15, 2025 • ₦12,000.00</p>
                </div>
              </div>
              <span class="order-status delivered">Delivered</span>
            </div>
            <div class="order-row">
              <div class="order-row-left">
                <img src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=100&h=100&fit=crop" alt="Order">
                <div class="order-row-info">
                  <h4>#SC-2025-0147 — Vogue Quality Wear</h4>
                  <p>Placed on March 12, 2025 • ₦25,000.00</p>
                </div>
              </div>
              <span class="order-status shipped">Shipped</span>
            </div>
            <div class="order-row">
              <div class="order-row-left">
                <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=100&h=100&fit=crop" alt="Order">
                <div class="order-row-info">
                  <h4>#SC-2025-0146 — Classic Denim Jacket</h4>
                  <p>Placed on March 10, 2025 • ₦28,000.00</p>
                </div>
              </div>
              <span class="order-status processing">Processing</span>
            </div>
            <div class="order-row">
              <div class="order-row-left">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=100&h=100&fit=crop" alt="Order">
                <div class="order-row-info">
                  <h4>#SC-2025-0145 — Elegant Handbag</h4>
                  <p>Placed on March 5, 2025 • ₦15,000.00</p>
                </div>
              </div>
              <span class="order-status delivered">Delivered</span>
            </div>
          </div>
        </div>

        <!-- Account Details -->
        <div class="account-card">
          <h3>Account Details</h3>
          <div class="form-row">
            <div class="form-group">
              <label>First Name</label>
              <input type="text" value="<?php echo htmlspecialchars($user['first_name']); ?>">
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" value="<?php echo htmlspecialchars($user['last_name']); ?>">
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>">
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <button class="btn btn-primary" onclick="showToast('Profile updated successfully!', 'success')">Save Changes</button>
        </div>

        <!-- Default Address -->
        <div class="account-card">
          <h3>Default Address</h3>
          <p style="color: var(--gray-500); margin-bottom: 16px;">isholasky User<br>123 Main Street, Ikeja<br>Lagos State, Nigeria<br>Phone: +234 800 123 4567</p>
          <a href="#" class="btn btn-outline btn-sm" onclick="showToast('Address editor coming soon!', 'success')">Edit Address</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>ShopCart</a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories. Quality meets affordability in every piece we offer.</p>
          <div class="footer-social"><a href="#">📘</a><a href="#">🐦</a><a href="#">📷</a><a href="#">💼</a></div>
        </div>
        <div class="footer-col"><h4>Quick Links</h4><ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="account.php">My Account</a></li></ul></div>
        <div class="footer-col"><h4>Customer Service</h4><ul><li><a href="#">FAQ</a></li><li><a href="#">Shipping & Delivery</a></li><li><a href="#">Returns & Exchanges</a></li><li><a href="#">Size Guide</a></li><li><a href="#">Privacy Policy</a></li></ul></div>
        <div class="footer-col"><h4>Contact Us</h4><ul class="footer-contact"><li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State Nigeria</span></li><li><span class="icon">📞</span><span>+234 816 734 4975</span></li><li><span class="icon">✉️</span><span>isholasky99@gmail.com</span></li><li><span class="icon">🕐</span><span>Mon - Sat: 8AM - 8PM</span></li></ul></div>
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
