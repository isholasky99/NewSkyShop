<?php
require_once 'db.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    session_start();
    redirect('login.php');
}

if (isLoggedIn()) {
    redirect('account.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                redirect('account.php');
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}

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
  <title>Sign In - SkyShop</title>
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
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php">Cart</a>
      <?php if ($userFirstName): ?>
        <a href="login.php?action=logout">Logout</a>
      <?php else: ?>
        <a href="login.php" class="active">Sign In</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Auth Page -->
  <div class="auth-page">
    <div class="auth-container">
      <div class="auth-card">
        <div class="auth-header">
          <div class="logo">🛍 SkyShop</div>
          <h2>Welcome Back!</h2>
          <p>Sign in to your account to continue shopping</p>
          <?php if ($error): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>
        </div>

        <form class="auth-form" method="POST" action="">
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
          </div>
          <div class="form-group remember">
            <label>
              <input type="checkbox"> Remember me
            </label>
            <a href="#">Forgot Password?</a>
          </div>
          <button type="submit" class="btn btn-primary">Sign In</button>
        </form>

        <div class="auth-divider">or continue with</div>

        <div class="social-login">
          <button class="social-btn" onclick="showToast('Google sign-in coming soon!', 'success')">
            🔵 Continue with Google
          </button>
          <button class="social-btn" onclick="showToast('Facebook sign-in coming soon!', 'success')">
            🔵 Continue with Facebook
          </button>
        </div>

        <div class="auth-footer">
          Don't have an account? <a href="register.php">Sign Up</a>
        </div>
      </div>
    </div>
  </div>

  <script src="app.js"></script>
</body>
</html>
