<?php
session_start();
include "connection.php";

if ($conn->connect_error) {
    die("<p class='text-danger text-center mt-3'>Database connection failed: " . $conn->connect_error . "</p>");
}
$query = "
  SELECT Category, subcategory, 
         (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image_path,
         MIN(p.id) AS sample_id
  FROM products p
  GROUP BY Category, subcategory
  ORDER BY Category, subcategory
";
$result = $conn->query($query);

$categories = [];
while ($row = $result->fetch_assoc()) {
  $categories[$row['Category']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gunita - Varieties</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="varieties.css">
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
        <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28"
              height="28" alt="Cart"></a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28"
              height="28" alt="User"></a></li>
      </ul>
    </div>

  </div>
</nav>
  <?php foreach ($categories as $categoryName => $subList): ?>
    <section class="section-bg" id="<?= strtolower(str_replace([' ', '&'], '', $categoryName)) ?>">
      <div class="container text-center">
        <h2 class="section-title"><?= strtoupper($categoryName) ?></h2>
        <div class="row justify-content-center">

          <?php foreach ($subList as $sub): ?>
            <div class="col-md-4 col-sm-6 mb-5 px-3">
              <div class="card product-card">
                <img src="<?= !empty($sub['image_path']) ? $sub['image_path'] : 'image/varietiespage/default.jpg' ?>" alt="">
                <div class="card-body">
                  <h5><?= strtoupper($sub['subcategory']) ?></h5>
                  <button class="shop-btn"
                    onclick="window.location.href='subcategory.php?category=<?= urlencode($categoryName) ?>&subcategory=<?= urlencode($sub['subcategory']) ?>'">
                    SHOP NOW
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </section>
  <?php endforeach; ?>

  <footer class="page-footer">
    <div class="containerfooter">
      <div class="row">
        <div class="col-lg-4 col-md-12" id="footerlinks">
          <h6><a href="#" class="white">Home & Kitchen Items</a></h6>
          <h6><a href="#" class="white">Filipino Handicrafts</a></h6>
          <h6><a href="#" class="white">Local Gifts & Snacks</a></h6>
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
  window.addEventListener('load', function() {
    const params = new URLSearchParams(window.location.search);
    const sectionId = params.get('scroll'); 
    if (!sectionId) return;
    const target = document.getElementById(sectionId);
    if (!target) return;
    window.scrollTo(0, 0);
    setTimeout(() => {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 400);
  });
  </script>

</body>
</html>
