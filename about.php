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
  <title>About Us - SkyShop</title>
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
        <a href="account.php">Track Order</a>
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
        <a href="about.php" class="active">About</a>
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
      <a href="about.php" class="active">About</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php">Cart</a>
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

  <!-- About Hero -->
  <section class="about-hero">
    <div class="container">
      <div class="about-hero-content">
        <h1>We're More Than Just an Online Store</h1>
        <p>At SkyShop, we believe that everyone deserves access to premium fashion without breaking the bank. Founded in 2020, we've grown from a small startup to one of Nigeria's most trusted online fashion destinations, serving over 10,000 happy customers across the country.</p>
        <p>Our mission is simple: to curate the finest collection of clothing, footwear, and accessories that combine quality, style, and affordability. Every product in our store is handpicked and quality-tested to ensure it meets our high standards before reaching your doorstep.</p>
        <div style="display: flex; gap: 16px;">
          <a href="shop.php" class="btn btn-primary">Shop Now →</a>
          <a href="contact.php" class="btn btn-outline">Contact Us</a>
        </div>
      </div>
      <div class="about-hero-image">
        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&h=600&fit=crop" alt="About SkyShop">
      </div>
    </div>
  </section>

  <!-- Stats -->
  <section style="background: var(--primary); padding: 60px 0; color: white;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; text-align: center;">
        <div>
          <h2 style="font-size: 2.5rem; font-weight: 800;">10K+</h2>
          <p style="opacity: 0.8;">Happy Customers</p>
        </div>
        <div>
          <h2 style="font-size: 2.5rem; font-weight: 800;">500+</h2>
          <p style="opacity: 0.8;">Quality Products</p>
        </div>
        <div>
          <h2 style="font-size: 2.5rem; font-weight: 800;">50+</h2>
          <p style="opacity: 0.8;">Brand Partners</p>
        </div>
        <div>
          <h2 style="font-size: 2.5rem; font-weight: 800;">5+</h2>
          <p style="opacity: 0.8;">Years Experience</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Values -->
  <section class="about-values">
    <div class="container">
      <div class="section-header">
        <h2>Our Core Values</h2>
        <p>The principles that guide everything we do</p>
      </div>
      <div class="values-grid">
        <div class="value-card">
          <div class="icon">⭐</div>
          <h3>Quality First</h3>
          <p>We never compromise on quality. Every product is carefully inspected and tested before it reaches you. We partner only with trusted manufacturers and suppliers who share our commitment to excellence.</p>
        </div>
        <div class="value-card">
          <div class="icon">🤝</div>
          <h3>Customer Obsessed</h3>
          <p>Your satisfaction is our top priority. From easy navigation to fast delivery and hassle-free returns, every aspect of our service is designed with you in mind. We're always here to help.</p>
        </div>
        <div class="value-card">
          <div class="icon">💰</div>
          <h3>Fair Pricing</h3>
          <p>Premium quality doesn't have to mean premium prices. By cutting out middlemen and working directly with manufacturers, we bring you the best products at the most competitive prices.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Team -->
  <section class="team-section">
    <div class="container">
      <div class="section-header">
        <h2>Meet Our Team</h2>
        <p>The passionate people behind SkyShop who make it all happen</p>
      </div>
      <div class="team-grid">
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face" alt="Team Member">
          <h4>Adewale Johnson</h4>
          <p>Founder & CEO</p>
          <div class="team-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">💼</a>
          </div>
        </div>
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop&crop=face" alt="Team Member">
          <h4>Chioma Eze</h4>
          <p>Head of Operations</p>
          <div class="team-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">💼</a>
          </div>
        </div>
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop&crop=face" alt="Team Member">
          <h4>Obinna Nwankwo</h4>
          <p>Lead Developer</p>
          <div class="team-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">💼</a>
          </div>
        </div>
        <div class="team-card">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop&crop=face" alt="Team Member">
          <h4>Amara Obi</h4>
          <p>Customer Success Lead</p>
          <div class="team-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">💼</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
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
        <div class="footer-col"><h4>Contact Us</h4><ul class="footer-contact"><li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State. Nigeria</span></li><li><span class="icon">📞</span><span>+234 816 734 4975</span></li><li><span class="icon">✉️</span><span>isholasky99gmail.com</span></li><li><span class="icon">🕐</span><span>Mon - Sat: 8AM - 8PM</span></li></ul></div>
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
