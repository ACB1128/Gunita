<?php
session_start();
include "connection.php";

// Get category and subcategory from URL
$category = isset($_GET['category']) ? $_GET['category'] : '';
$subcategory = isset($_GET['subcategory']) ? $_GET['subcategory'] : '';

// Check if a search query is submitted
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$groupedProducts = [];

if (!empty($search)) {
    // Search products by name or category
    $searchTerm = "%$search%";
    $stmt = $conn->prepare("
        SELECT p.*, 
               (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image_path
        FROM products p
        WHERE p.productname LIKE ? OR p.Category LIKE ?
        ORDER BY p.Category, p.subcategory
    ");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT p.*, 
                   (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image_path
            FROM products p
            WHERE p.Category = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $groupedProducts[$row['subcategory']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= htmlspecialchars($category ?: 'Search Results') ?> - Products</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="main_css/products_fhc.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="whole-nav container-fluid d-flex justify-content-between align-items-center">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <a class="navbar-brand d-none d-lg-block mx-auto" href="homepage.php">
      <img src="image/gunitalogo.png" alt="Logo" style="height: 80px;">
    </a>
    <a class="navbar-brand d-lg-none mx-auto" href="homepage.php">
      <img src="image/gunitalogo.png" alt="Logo" style="height: 70px;">
    </a>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav d-flex flex-lg-row align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="Collections.html">Collections</a></li>
        <li class="nav-item"><a class="nav-link" href="aboutus.html">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="varieties.php">Varieties</a></li>

        <li class="nav-item position-relative">
          <a class="nav-link" href="#" id="searchBtn">
            <img src="image/navbar/search.png" width="28" height="28" alt="Search">
          </a>
          <form id="searchForm" class="position-absolute d-none"
                style="top: 40px; right: 0; background: white; padding: 6px 10px; border-radius: 8px; 
                       box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 999;"
                action="subcategory.php" method="GET">
            <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="width: 200px;">
          </form>
        </li>

        <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28" height="28" alt=""></a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28" height="28" alt=""></a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="sectionimg"></section>

<section class="section-bg">
  <div class="container text-center">
    <h1 class="main-title"><?= htmlspecialchars($category ?: 'Search Results') ?></h1>
    <p class="subtitle">
      <?php 
      if ($category === 'Local Gifts & Snacks') echo 'Taste the joy. Share the love. Celebrate Filipino goodness.';
      elseif ($category === 'Filipino Handicrafts') echo 'From skilled hands to beautiful homes — proudly handcrafted in the Philippines.';
      else echo 'Shop our collection of curated items for every Filipino home.'; 
      ?>
    </p>
    <div class="divider"></div>

    <a href="varieties.php" class="btn btn-outline-secondary mb-4">Show All Products</a>

    <?php if (!empty($groupedProducts)): ?>
      <?php foreach ($groupedProducts as $subcat => $products): ?>
        <section id="<?= strtolower(str_replace(' ', '', $subcat)) ?>">
          <h2 class="category-title"><?= htmlspecialchars($subcat) ?></h2>
          <div class="row justify-content-center">
            <?php foreach ($products as $row): ?>
              <div class="col-md-4 col-sm-6 mb-4">
                <div class="card fixed-card <?= ($row['Quantity'] <= 0) ? 'out-of-stock' : '' ?>"
                     <?= ($row['Quantity'] > 0) ? "onclick=\"window.location.href='overview.php?id={$row['id']}'\"" : '' ?>>
                  <img src="<?= !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'image/no-image.png' ?>" 
                       alt="<?= htmlspecialchars($row['productname']) ?>">
                  <?php if ($row['Quantity'] <= 0): ?>
                    <div class="out-of-stock-overlay"><span>OUT OF STOCK</span></div>
                  <?php endif; ?>
                  <div class="card-body">
                    <h5><?= htmlspecialchars($row['productname']) ?></h5>
                    <p>₱<?= number_format($row['price'], 2) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-muted mt-4">No products found<?= $search ? " for '$search'" : "" ?>.</p>
    <?php endif; ?>

  </div>
</section>

<footer class="page-footer">
  <div class="containerfooter">
    <div class="row">
      <div class="col-lg-4 col-md-12" id="footerlinks">
        <h6><a href="products_homekitchenitems.html" class="white">Home & Kitchen Items</a></h6>
        <h6><a href="#" class="white">Filipino Handicrafts</a></h6>
        <h6><a href="products_localgiftsandsnacks.html" class="white">Local Gifts & Snacks</a></h6>
      </div>

      <div class="col-lg-4 col-md-12 footermiddle">
        <h6>Be the first to know about new releases on Filipino Jewelry. Don't miss out!</h6>
        <div class="email-container">
          <input type="text" name="email" id="email" placeholder="Enter your Email">
          <img src="image/footer/gmail.png" alt="envelope" class="email-icon">
        </div>
      </div>

      <div class="col-lg-4 col-md-12 contactus">
        <h6>CONTACT US</h6><br>
        <h6>Cubao Aurora Blvd.</h6>
        <h6>Quezon City, 1105 Philippines</h6>
        <div class="socials">
          <img src="image/footer/facebook.png" alt="Facebook" class="socials-icon">
          <img src="image/footer/instagram.png" alt="Instagram" class="socials-icon">
          <img src="image/footer/twitter.png" alt="Twitter" class="socials-icon">
          <img src="image/footer/tiktok.png" alt="TikTok" class="socials-icon">
        </div>
      </div>
    </div>
  </div>
  <div class="footer-copyright text-center">© 2025 Copyright: Gunita</div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('searchBtn').addEventListener('click', function(e) {
  e.preventDefault();
  const form = document.getElementById('searchForm');
  form.classList.toggle('d-none');
});

document.addEventListener('click', function(e) {
  const form = document.getElementById('searchForm');
  const btn = document.getElementById('searchBtn');
  if (!form.contains(e.target) && !btn.contains(e.target)) {
    form.classList.add('d-none');
  }
});
</script>

</body>
</html>
