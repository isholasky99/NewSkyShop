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
  <title>Contact Us - SkyShop</title>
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
        <a href="contact.php" class="active">Contact</a>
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
      <a href="contact.php" class="active">Contact</a>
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

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1>Contact Us</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Contact</span>
      </div>
    </div>
  </div>

  <!-- Contact Content -->
  <div class="container">
    <div class="contact-layout">
      <!-- Contact Info -->
      <div class="contact-info">
        <h2>Get In Touch With Us</h2>
        <p>Have a question about our products, your order, or anything else? We're here to help! Reach out to us through any of the channels below, and our friendly team will get back to you as soon as possible.</p>

        <div class="contact-details">
          <div class="contact-detail">
            <div class="icon">📍</div>
            <div>
              <h4>Our Office</h4>
              <p>42,Alafia Street, Sawmill Area, Ilorin<br>Kwara State, Nigeria</p>
            </div>
          </div>
          <div class="contact-detail">
            <div class="icon">📞</div>
            <div>
              <h4>Phone Number</h4>
              <p>+234 816 734 4975<br>+234 912 942 1919</p>
            </div>
          </div>
          <div class="contact-detail">
            <div class="icon">✉️</div>
            <div>
              <h4>Email Address</h4>
              <p>isholasky99@gmail.com<</p>
            </div>
          </div>
          <div class="contact-detail">
            <div class="icon">🕐</div>
            <div>
              <h4>Working Hours</h4>
              <p>Monday - Friday: 8AM - 8PM<br>Saturday: 9AM - 5PM</p>
            </div>
          </div>
        </div>

        <!-- Social Links -->
        <div style="margin-top: 30px;">
          <h4 style="margin-bottom: 12px; color: var(--gray-700);">Follow Us</h4>
          <div style="display: flex; gap: 10px;">
            <a href="#" style="width: 44px; height: 44px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem;">📘</a>
            <a href="#" style="width: 44px; height: 44px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem;">🐦</a>
            <a href="#" style="width: 44px; height: 44px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem;">📷</a>
            <a href="#" style="width: 44px; height: 44px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem;">💼</a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form-card">
        <h3>Send Us a Message</h3>
        <form onsubmit="event.preventDefault(); showToast('Message sent successfully! We\'ll get back to you soon.', 'success'); this.reset();">
          <div class="form-row">
            <div class="form-group">
              <label>First Name *</label>
              <input type="text" placeholder="Enter your first name" required>
            </div>
            <div class="form-group">
              <label>Last Name *</label>
              <input type="text" placeholder="Enter your last name" required>
            </div>
          </div>
          <div class="form-group">
            <label>Email Address *</label>
            <input type="email" placeholder="your@email.com" required>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" placeholder="+234 800 000 0000">
          </div>
          <div class="form-group">
            <label>Subject *</label>
            <select required>
              <option value="">Select a subject</option>
              <option>Order Inquiry</option>
              <option>Product Question</option>
              <option>Shipping & Delivery</option>
              <option>Returns & Refunds</option>
              <option>Complaint</option>
              <option>Partnership</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Message *</label>
            <textarea rows="5" placeholder="Write your message here..." required style="resize: vertical;"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Send Message →</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Map Section -->
  <section style="padding: 60px 0 0;">
    <div style="width: 100%; height: 400px; background: var(--gray-100); display: flex; align-items: center; justify-content: center;">
      <div style="text-align: center; color: var(--gray-400);">
        <p style="font-size: 3rem; margin-bottom: 12px;">🗺</p>
        <h3 style="font-size: 1.2rem; color: var(--gray-500);">Interactive Map</h3>
        <p style="font-size: 0.9rem;">123 Fashion Street, Ikeja, Lagos</p>
        <p style="font-size: 0.8rem; margin-top: 8px;">(Embed your Google Maps iframe here)</p>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section style="padding: 80px 0;">
    <div class="container">
      <div class="section-header">
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers to common questions</p>
      </div>
      <div style="max-width: 700px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: var(--gray-50); padding: 20px 24px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
          <h4 style="font-size: 1rem; color: var(--gray-800); margin-bottom: 8px;">How long does delivery take?</h4>
          <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.6;">Standard delivery takes 3-5 business days within Lagos and 5-7 business days to other states. Express delivery (1-2 business days) is available for select locations.</p>
        </div>
        <div style="background: var(--gray-50); padding: 20px 24px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
          <h4 style="font-size: 1rem; color: var(--gray-800); margin-bottom: 8px;">What is your return policy?</h4>
          <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.6;">We offer a 30-day hassle-free return policy. Items must be in their original condition with tags attached. Refunds are processed within 5-7 business days.</p>
        </div>
        <div style="background: var(--gray-50); padding: 20px 24px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
          <h4 style="font-size: 1rem; color: var(--gray-800); margin-bottom: 8px;">Do you offer cash on delivery?</h4>
          <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.6;">Yes! We offer cash on delivery for orders within Nigeria. You can also pay with your debit/credit card or via bank transfer.</p>
        </div>
        <div style="background: var(--gray-50); padding: 20px 24px; border-radius: var(--radius-md); border-left: 4px solid var(--primary);">
          <h4 style="font-size: 1rem; color: var(--gray-800); margin-bottom: 8px;">How can I track my order?</h4>
          <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.6;">Once your order is shipped, you'll receive a tracking number via email and SMS. You can also track your order from your account dashboard.</p>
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
        <div class="footer-col"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="shop.php">Shop</a></li><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li><li><a href="account.php">My Account</a></li></ul></div>
        <div class="footer-col"><h4>Customer Service</h4><ul><li><a href="#">FAQ</a></li><li><a href="#">Shipping & Delivery</a></li><li><a href="#">Returns & Exchanges</a></li><li><a href="#">Size Guide</a></li><li><a href="#">Privacy Policy</a></li></ul></div>
        <div class="footer-col"><h4>Contact Us</h4><ul class="footer-contact"><li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State Nigeria</span></li><li><span class="icon">📞</span><span>+234 816 734 4975</span></li><li><span class="icon">✉️</span><span>ishoalsky99@gmail.com</span></li><li><span class="icon">🕐</span><span>Mon - Sat: 8AM - 8PM</span></li></ul></div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Isholasky. All rights reserved.</p>
        <div class="footer-payments"><span>💳</span><span>VISA</span><span>MC</span><span>VERVE</span></div>
      </div>
    </div>
  </footer>

  <button class="scroll-top">↑</button>
  <script src="app.js"></script>
</body>
</html>
