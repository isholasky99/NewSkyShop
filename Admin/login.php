<?php
require_once '../db.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    session_start();
    redirect('login.php');
}

if (isAdminLoggedIn()) {
    redirect('../admin_products.php');
}

$error = '';
$adminExists = false;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    $adminExists = intval($stmt->fetchColumn()) > 0;
} catch (PDOException $e) {
    $adminExists = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, password FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['first_name'] . ' ' . $admin['last_name'];
                redirect('../admin_products.php');
            } else {
                $error = 'Invalid admin credentials. Please check your email and password.';
            }
        } catch (PDOException $e) {
            $error = 'Admin login failed. Please try again.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Sign In - SkyShop</title>
  <link rel="stylesheet" href="../styles.css">
  <link rel="stylesheet" href="../responsive.css">
</head>
<body>
  <nav class="navbar">
    <div class="container">
      <a href="../index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="../shop.php">Shop</a>
        <a href="../about.php">About</a>
        <a href="../contact.php">Contact</a>
      </div>
      <div class="nav-actions">
        <a href="login.php" class="btn btn-primary btn-sm">Admin Sign In</a>
      </div>
    </div>
  </nav>

  <div class="auth-page">
    <div class="auth-container">
      <div class="auth-card">
        <div class="auth-header">
          <div class="logo">🛍 SkyShop Admin</div>
          <h2>Admin Sign In</h2>
          <p>Access the admin dashboard and manage products securely.</p>
          <?php if ($error): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>
          <?php if (!$adminExists): ?>
            <div style="background: #fef3c7; color: #92400e; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
              No admin account found yet. <a href="register.php" style="font-weight: 700; color: #b45309;">Create the first admin account</a> to manage products.
            </div>
          <?php endif; ?>
        </div>

        <form class="auth-form" method="POST" action="">
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="admin@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
          </div>
          <button type="submit" class="btn btn-primary">Sign In as Admin</button>
        </form>

        <div class="auth-footer" style="margin-top: 20px;">
          <?php if ($adminExists): ?>
            Need a normal account? <a href="../register.php">Sign Up</a> or <a href="../login.php">Sign In</a>.
          <?php else: ?>
            <a href="register.php" class="btn btn-secondary" style="display: inline-block; margin-top: 10px;">Create Admin Account</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
