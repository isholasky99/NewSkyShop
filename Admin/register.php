<?php
require_once '../db.php';

$adminExists = false;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    $adminExists = intval($stmt->fetchColumn()) > 0;
} catch (PDOException $e) {
    $adminExists = false;
}

if (isAdminLoggedIn()) {
    redirect('../admin_products.php');
}

if ($adminExists) {
    redirect('login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email already registered.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $phone, $hashed_password]);

                $_SESSION['admin_id'] = $pdo->lastInsertId();
                $_SESSION['admin_name'] = $first_name . ' ' . $last_name;
                redirect('../admin_products.php');
            }
        } catch (PDOException $e) {
            $error = 'Admin registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Admin Account - SkyShop</title>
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
          <h2>Create Admin Account</h2>
          <p>Register the first admin account to manage products and site inventory.</p>
          <?php if ($error): ?>
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>
        </div>

        <form class="auth-form" method="POST" action="">
          <div class="form-row">
            <div class="form-group">
              <label>First Name</label>
              <input type="text" name="first_name" placeholder="First name" value="<?php echo htmlspecialchars($first_name ?? ''); ?>" required>
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" name="last_name" placeholder="Last name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="admin@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="+234 800 000 0000" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a strong password" required>
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>
          </div>
          <button type="submit" class="btn btn-primary">Create Admin Account</button>
        </form>

        <div class="auth-footer" style="margin-top: 20px;">
          Already have an admin account? <a href="login.php">Sign In</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
