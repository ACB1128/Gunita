<?php
session_start();
include "connection.php";

$showLoginModal = false;

if (isset($_POST['addcart'])) {
    if (!isset($_SESSION['user_id'])) {
        $showLoginModal = true;
    } else {
        $user_id = $_SESSION['user_id'];
        $product_id = intval($_POST['product_id']);
        $quantity = 1;
        $checkCart = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $checkCart->bind_param("ii", $user_id, $product_id);
        $checkCart->execute();
        $resultCart = $checkCart->get_result();

        if ($resultCart->num_rows > 0) {
            $updateCart = $conn->prepare("UPDATE cart SET quantity = quantity + 1, date_added = NOW() WHERE user_id = ? AND product_id = ?");
            $updateCart->bind_param("ii", $user_id, $product_id);
            $updateCart->execute();
            $updateCart->close();
        } else {
            $insertCart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, date_added) VALUES (?, ?, ?, NOW())");
            $insertCart->bind_param("iii", $user_id, $product_id, $quantity);
            $insertCart->execute();
            $insertCart->close();
        }
        header("Location: overview.php?id=$product_id&added=true");
        exit();
    }
}
$productFound = true;
$row = null;
$images = [];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $img_stmt = $conn->prepare("SELECT image FROM product_images WHERE product_id = ?");
        $img_stmt->bind_param("i", $product_id);
        $img_stmt->execute();
        $img_result = $img_stmt->get_result();
        while ($img = $img_result->fetch_assoc()) {
            $images[] = $img['image'];
        }
        $img_stmt->close();
    } else {
        $productFound = false;
    }
    $stmt->close();
} else {
    $productFound = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $productFound ? htmlspecialchars($row['productname']) : "Product Not Found"; ?></title>
<link rel="stylesheet" href="main_css/overview.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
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
                    <a class="nav-link" href="cart.php">
                        <img id="cartIcon" src="image/navbar/cart.png" width="28" height="28" alt="">
                        <span id="cartCount" class="badge" style="display:none;">0</span>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28" height="28" alt=""></a></li>
            </ul>
        </div>
  </div>
</nav>

<?php if ($productFound): ?>
<div class="containercontent">
  <div class="picvariety">
    <?php
      if (!empty($images)) {
        foreach ($images as $img) {
          echo "<img src='" . htmlspecialchars($img) . "' alt='" . htmlspecialchars($row['productname']) . "' onclick=\"document.getElementById('mainImage').src=this.src\">";
        }
      } else {
        echo "<img src='placeholder.png' alt='No image available'>";
      }
    ?>
  </div>

  <div class="product">
    <?php
      if (!empty($images)) {
        echo "<img id='mainImage' src='" . htmlspecialchars($images[0]) . "' alt='" . htmlspecialchars($row['productname']) . "'>";
      } else {
        echo "<img id='mainImage' src='placeholder.png' alt='No image available'>";
      }
    ?>
  </div>

  <div class="text-section">
    <h4 class="namecomp">Gunita</h4>
    <div class="prodname"><h1><?php echo htmlspecialchars($row['productname']); ?></h1></div>
    <img src="image/products (for vscode file)/stars.png" alt="stars" class="stars">
    <div class="price">₱<?php echo number_format($row['price'], 2); ?></div>

    <form method="POST" action="?id=<?php echo $product_id; ?>">
      <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
      <div class="addtocartbtn">
        <button type="submit" class="cartbtn" name="addcart" id="addToCartBtn">ADD TO CART</button>
      </div>
    </form>

    <div class="productdescrip">
      <p class="proddesc"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
    </div>
  </div>
</div>

<div class="cart-popup" id="cartPopup">🛒 Added to Cart!</div>

<div class="concon">
  <div id="accordion">
    <h3>CARE INSTRUCTIONS</h3>
    <div>
      <?php if (!empty($row['care_instructions'])): ?>
        <p><?= nl2br(htmlspecialchars($row['care_instructions'])) ?></p>
      <?php else: ?>
        <p>No specific care instructions available for this product.</p>
      <?php endif; ?>
    </div>
    <h3>SHIPPING</h3>
    <div>
      <p>FREE Shipping to the Philippines on orders over ₱4,500.<br><b>•</b> Ships from Manila<br><b>•</b> Delivery: 5-7 days</p>
    </div>
  </div>
</div>
<div class="col-12 py-3">
  <p class="text-center" id="ymal">YOU MAY ALSO LIKE</p>
</div>

<div class="text-center justify-content-center ymalpad" style="display: flex; flex-wrap: wrap;">
<?php
$relatedQuery = $conn->prepare("SELECT id, productname, price FROM products WHERE id != ? ORDER BY RAND() LIMIT 4");
$relatedQuery->bind_param("i", $product_id);
$relatedQuery->execute();
$relatedResult = $relatedQuery->get_result();
if ($relatedResult->num_rows > 0) {
  while ($related = $relatedResult->fetch_assoc()) {
    $imgQuery = $conn->prepare("SELECT image FROM product_images WHERE product_id = ? LIMIT 1");
    $imgQuery->bind_param("i", $related['id']);
    $imgQuery->execute();
    $imgResult = $imgQuery->get_result();
    $imgPath = "image/placeholder.png"; 
    if ($img = $imgResult->fetch_assoc()) {
      $imgPath = $img['image'];
    }
    echo '
      <div class="col-3 col-lg-3 col-md-6 col-sm-12 mb-4" id="ringsprod">
        <a href="overview.php?id=' . htmlspecialchars($related['id']) . '">
          <img src="' . htmlspecialchars($imgPath) . '" alt="' . htmlspecialchars($related['productname']) . '" class="img-fluid">
        </a>
        <div class="product-info">
          <p class="product-name">' . htmlspecialchars($related['productname']) . '</p>
          <p class="product-price">₱' . number_format($related['price'], 2) . '</p>
        </div>
      </div>
    ';
    $imgQuery->close();
  }
} else {
  echo "<p class='text-center'>No related products available.</p>";
}
$relatedQuery->close();
?>
</div>
<?php endif; ?>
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
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 15px;">
      <div class="modal-header" style="background-color:#012169; color:white;">
        <h5 class="modal-title" id="loginModalLabel">Login Required</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center" style="font-size:16px; color:#333;">
        Please log in before adding to your cart.
      </div>
      <div class="modal-footer justify-content-center">
        <a href="login.php" class="btn btn-warning text-dark font-weight-bold">Go to Login</a>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<script>
$(function() {
  $("#accordion").accordion({
    collapsible: true,
    active: false,
    heightStyle: "content"
  });
  const params = new URLSearchParams(window.location.search);
  if (params.has('added')) {
    $("#cartPopup").fadeIn(200).delay(800).fadeOut(400);
  }

  <?php if ($showLoginModal): ?>
    $('#loginModal').modal('show');
  <?php endif; ?>
});
</script>
</body>
</html>
