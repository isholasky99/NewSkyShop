<?php
require_once 'db.php';
$userFirstName = '';
if (isLoggedIn()) {
    $currentUser = getCurrentUser();
    if ($currentUser) {
        $userFirstName = htmlspecialchars($currentUser['first_name']);
    }
}

// Get search parameters
$listingType = isset($_GET['listing_type']) ? trim($_GET['listing_type']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$propertyType = isset($_GET['property_type']) ? trim($_GET['property_type']) : '';
$budget = isset($_GET['budget']) ? trim($_GET['budget']) : '';

// Validate listing type
if (!in_array($listingType, ['buy', 'sell', 'rent'])) {
    $listingType = 'buy';
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Build query
$where = ["listing_type = :listing_type", "status = 'available'"];
$params = [':listing_type' => $listingType];

if ($location !== '') {
    $where[] = "location = :location";
    $params[':location'] = $location;
}

if ($propertyType !== '') {
    $where[] = "property_type = :property_type";
    $params[':property_type'] = $propertyType;
}

if ($budget !== '') {
    $budgetParts = explode('-', $budget);
    if (count($budgetParts) === 2) {
        $minBudget = (float)$budgetParts[0];
        $maxBudget = (float)$budgetParts[1];
        $where[] = "price >= :min_budget AND price <= :max_budget";
        $params[':min_budget'] = $minBudget;
        $params[':max_budget'] = $maxBudget;
    }
}

$whereClause = implode(' AND ', $where);

// Count total results
try {
    $countSql = "SELECT COUNT(*) FROM properties WHERE $whereClause";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();
} catch (PDOException $e) {
    $total = 0;
}

$totalPages = ($total > 0) ? (int)ceil($total / $perPage) : 1;

// Fetch properties
try {
    $sql = "SELECT * FROM properties WHERE $whereClause ORDER BY featured DESC, created_at DESC LIMIT $perPage OFFSET $offset";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $properties = $stmt->fetchAll();
} catch (PDOException $e) {
    $properties = [];
}

// Get available locations for the selected listing type
try {
    $locStmt = $pdo->prepare("SELECT DISTINCT location FROM properties WHERE listing_type = :lt AND status = 'available' ORDER BY location");
    $locStmt->execute([':lt' => $listingType]);
    $locations = $locStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $locations = [];
}

// Get available property types for the selected listing type
try {
    $typeStmt = $pdo->prepare("SELECT DISTINCT property_type FROM properties WHERE listing_type = :lt AND status = 'available' ORDER BY property_type");
    $typeStmt->execute([':lt' => $listingType]);
    $propertyTypes = $typeStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $propertyTypes = [];
}

// Labels
$tabLabels = ['buy' => 'Buy', 'sell' => 'Sell', 'rent' => 'Rent'];
$tabIcons = ['buy' => '🏠', 'sell' => '💰', 'rent' => '🔑'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $tabLabels[$listingType]; ?> Properties - SkyShop</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="properties.php?listing_type=buy" class="active">Properties</a>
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
    <div class="mobile-nav-links">
      <a href="index.php">Home</a>
      <a href="shop.php">Shop</a>
      <a href="properties.php?listing_type=buy" class="active">Properties</a>
      <a href="about.php">About</a>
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

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1><?php echo $tabLabels[$listingType]; ?> Properties</h1>
      <p>Browse our curated selection of properties available to <?php echo strtolower($tabLabels[$listingType]); ?></p>
    </div>
  </div>

  <!-- Properties Content -->
  <section class="properties-page">
    <div class="container">

      <!-- Listing Type Tabs -->
      <div class="properties-tabs-bar">
        <?php foreach ($tabLabels as $key => $label): ?>
          <a href="properties.php?listing_type=<?php echo $key; ?>" class="properties-tab-link <?php echo $listingType === $key ? 'active' : ''; ?>">
            <span><?php echo $tabIcons[$key]; ?></span> <?php echo $label; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Search/Filter Bar -->
      <div class="properties-filter-bar">
        <form class="properties-filter-form" action="properties.php" method="GET">
          <input type="hidden" name="listing_type" value="<?php echo htmlspecialchars($listingType); ?>">
          <div class="filter-fields">
            <div class="filter-field">
              <label>📍 Location</label>
              <select name="location">
                <option value="">All Locations</option>
                <?php foreach ($locations as $loc): ?>
                  <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo $location === $loc ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($loc); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="filter-field">
              <label>🏗 Property Type</label>
              <select name="property_type">
                <option value="">All Types</option>
                <?php foreach ($propertyTypes as $pt): ?>
                  <option value="<?php echo htmlspecialchars($pt); ?>" <?php echo $propertyType === $pt ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($pt); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="filter-field">
              <label>💵 Budget Range</label>
              <select name="budget">
                <option value="">Any Budget</option>
                <option value="0-5000000" <?php echo $budget === '0-5000000' ? 'selected' : ''; ?>>Under ₦5M</option>
                <option value="5000000-20000000" <?php echo $budget === '5000000-20000000' ? 'selected' : ''; ?>>₦5M - ₦20M</option>
                <option value="20000000-50000000" <?php echo $budget === '20000000-50000000' ? 'selected' : ''; ?>>₦20M - ₦50M</option>
                <option value="50000000-100000000" <?php echo $budget === '50000000-100000000' ? 'selected' : ''; ?>>₦50M - ₦100M</option>
                <option value="100000000-999999999" <?php echo $budget === '100000000-999999999' ? 'selected' : ''; ?>>Above ₦100M</option>
              </select>
            </div>
            <div class="filter-field filter-field-btn">
              <button type="submit" class="btn-property-search">🔍 Search</button>
            </div>
          </div>
        </form>
      </div>

      <!-- Results Summary -->
      <div class="properties-results-summary">
        <p>
          Showing <strong><?php echo count($properties); ?></strong> of <strong><?php echo $total; ?></strong>
          <?php echo strtolower($tabLabels[$listingType]); ?> properties
          <?php if ($location): ?> in <strong><?php echo htmlspecialchars($location); ?></strong><?php endif; ?>
          <?php if ($propertyType): ?> of type <strong><?php echo htmlspecialchars($propertyType); ?></strong><?php endif; ?>
          <?php if ($budget): ?>
            <?php
              $bp = explode('-', $budget);
              echo ' within budget <strong>₦' . number_format((float)$bp[0], 0) . ' - ₦' . number_format((float)$bp[1], 0) . '</strong>';
            ?>
          <?php endif; ?>
        </p>
        <?php if ($location || $propertyType || $budget): ?>
          <a href="properties.php?listing_type=<?php echo htmlspecialchars($listingType); ?>" class="clear-filters">Clear Filters ✕</a>
        <?php endif; ?>
      </div>

      <!-- Properties Grid -->
      <?php if (empty($properties)): ?>
        <div class="no-properties-found">
          <div class="no-results-icon">🏠</div>
          <h3>No Properties Found</h3>
          <p>We couldn't find any properties matching your search criteria. Try adjusting your filters.</p>
          <a href="properties.php?listing_type=<?php echo htmlspecialchars($listingType); ?>" class="btn btn-primary">View All <?php echo $tabLabels[$listingType]; ?> Properties</a>
        </div>
      <?php else: ?>
        <div class="properties-grid">
          <?php foreach ($properties as $prop): ?>
          <div class="property-card property-card-full">
            <div class="property-card-image">
              <img src="<?php echo htmlspecialchars($prop['image_url']); ?>" alt="<?php echo htmlspecialchars($prop['title']); ?>">
              <span class="property-listing-badge badge-<?php echo $listingType; ?>"><?php echo ucfirst($listingType); ?></span>
              <?php if ($prop['featured']): ?>
                <span class="property-featured-badge">Featured</span>
              <?php endif; ?>
            </div>
            <div class="property-card-body">
              <h3 class="property-title"><?php echo htmlspecialchars($prop['title']); ?></h3>
              <p class="property-location">📍 <?php echo htmlspecialchars($prop['location']); ?></p>
              <p class="property-description"><?php echo htmlspecialchars(substr($prop['description'], 0, 120)); ?>...</p>
              <div class="property-meta">
                <?php if ($prop['bedrooms'] > 0): ?>
                  <span>🛏 <?php echo $prop['bedrooms']; ?> Beds</span>
                <?php endif; ?>
                <?php if ($prop['bathrooms'] > 0): ?>
                  <span>🚿 <?php echo $prop['bathrooms']; ?> Baths</span>
                <?php endif; ?>
                <?php if ($prop['area_sqft'] > 0): ?>
                  <span>📐 <?php echo number_format($prop['area_sqft']); ?> sqft</span>
                <?php endif; ?>
              </div>
              <div class="property-card-footer">
                <div class="property-price">
                  ₦<?php echo number_format($prop['price'], 0); ?>
                  <?php if ($listingType === 'rent'): ?><span class="price-period">/year</span><?php endif; ?>
                </div>
                <span class="property-type-badge"><?php echo htmlspecialchars($prop['property_type']); ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <div class="properties-pagination">
        <?php
        $queryParams = $_GET;
        unset($queryParams['page']);
        $baseUrl = 'properties.php?' . http_build_query($queryParams);
        ?>
        <?php if ($page > 1): ?>
          <a href="<?php echo $baseUrl . '&page=' . ($page - 1); ?>" class="page-link">← Previous</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="<?php echo $baseUrl . '&page=' . $i; ?>" class="page-link <?php echo $i === $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?php echo $baseUrl . '&page=' . ($page + 1); ?>" class="page-link">Next →</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand">
            <span class="brand-icon">🛍</span>
            SkyShop
          </a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories. Quality meets affordability in every piece we offer.</p>
          <div class="footer-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">📷</a>
            <a href="#">💼</a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="properties.php?listing_type=buy">Properties</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Property Categories</h4>
          <ul>
            <li><a href="properties.php?listing_type=buy">Buy Properties</a></li>
            <li><a href="properties.php?listing_type=sell">Sell Properties</a></li>
            <li><a href="properties.php?listing_type=rent">Rent Properties</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul class="footer-contact">
            <li>
              <span class="icon">📍</span>
              <span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State</span>
            </li>
            <li>
              <span class="icon">📞</span>
              <span>+234 816 734 4975</span>
            </li>
            <li>
              <span class="icon">✉️</span>
              <span>isholasky99@gmail.com</span>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Isholasky. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Scroll to Top -->
  <button class="scroll-top">↑</button>

  <script src="app.js"></script>
</body>
</html>
