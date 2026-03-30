<?php
session_start();
include "connection.php";

$items = [];
$total = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "
        SELECT c.id AS cart_id, p.id AS product_id, p.productname, p.price, c.quantity,
               (p.price * c.quantity) AS subtotal, p.Quantity AS stock,
               (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $total += $row['subtotal'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="main_css/cart.css">
    <title>Shopping Cart</title>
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
                <li class="nav-item"><a class="nav-link" href="#"><img src="image/navbar/search.png" width="28" height="28" alt=""></a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28" height="28" alt=""></a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28" height="28" alt=""></a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="cartheader">
    <h1>My Shopping Bag</h1>
</div>

<br>

<div class="cart-table">
    <div class="scrollable">
        <table class="ordtable">
            <thead>
                <tr>
                    <th>PRODUCT</th>
                    <th>PRICE</th>
                    <th>QUANTITY</th>
                    <th>SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                <tr data-cart-id="<?php echo $item['cart_id']; ?>" data-stock="<?php echo $item['stock']; ?>">
                    <td class="product-info">
                        <img src="<?php echo htmlspecialchars($item['image'] ?? 'image/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($item['productname']); ?>" />
                        <span><?php echo htmlspecialchars($item['productname']); ?></span>
                    </td>
                    <td>₱ <span class="price"><?php echo number_format($item['price'], 2); ?></span></td>
                    <td>
                        <div class="quantity-control">
                            <button class="qty-btn minus">−</button>
                            <input type="text" class="qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                            <button class="qty-btn plus">+</button>
                        </div>
                        <div class="stock-limit"></div>
                    </td>
                    <td>₱ <span class="subtotal"><?php echo number_format($item['subtotal'], 2); ?></span></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding:40px;">Your cart is empty.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="total-container">
  <a href="homepage.php"><button type="button">← Continue Shopping</button></a>

  <div class="total-box">
    <h4>Cart Total</h4>
    <p><span>Subtotal:</span><span id="subtotal-box">₱ <?php echo number_format($total, 2); ?></span></p>
    <p><span>Shipping fee:</span><span>Free</span></p>
    <hr>
    <p><strong>TOTAL:</strong><strong id="total-box">₱ <?php echo number_format($total, 2); ?></strong></p>

    <div class="proceed-btn">
     <button type="button" onclick="window.location.href='checkout.php'">
  Proceed to Checkout
</button>

    </div>
  </div>
</div>

<footer class="page-footer">
    <div class="containerfooter">
        <div class="row">
            <div class="col-lg-4 col-md-12" id="footerlinks">
                <h6><a href="#" class="white">Home and Kitchen Item</a></h6>
                <h6><a href="#" class="white">Filipino Handicrafts</a></h6>
                <h6><a href="#" class="white">Local Gifts & Snacks</a></h6>
            </div>

            <div class="col-lg-4 col-md-12 footermiddle">
                <h6>Be the first to know about new releases on Filipino Jewelry.</h6>
                <h6>Don't miss out!</h6>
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

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
  function updateTotals() {
    let total = 0;
    $('tr[data-cart-id]').each(function() {
      const price = parseFloat($(this).find('.price').text().replace(/,/g, ''));
      const qty = parseInt($(this).find('.qty-input').val());
      const subtotal = price * qty;
      $(this).find('.subtotal').text(subtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
      total += subtotal;
    });
    $('#subtotal-box, #total-box').text("₱ " + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
  }

  $('.plus').click(function() {
    const $row = $(this).closest('tr');
    const $input = $row.find('.qty-input');
    const stock = parseInt($row.data('stock'));
    let value = parseInt($input.val());
    const $msg = $row.find('.stock-limit');

    if (value < stock) {
      value++;
      $msg.text('');
    } else {
      $msg.text('Max stock reached (' + stock + ')');
      return;
    }

    $input.val(value);
    updateTotals();
    updateCart($row.data('cart-id'), value);
  });

  $('.minus').click(function() {
    const $row = $(this).closest('tr');
    const $input = $row.find('.qty-input');
    let value = parseInt($input.val());
    const $msg = $row.find('.stock-limit');

    if (value > 1) {
      value--;
      $msg.text('');
      $input.val(value);
      updateTotals();
      updateCart($row.data('cart-id'), value);
    }
  });

  function updateCart(cartId, quantity) {
    $.post('update_cart.php', { cart_id: cartId, quantity: quantity }, function(response) {
      console.log("Cart updated:", response);
    });
  }
});
</script>
</body>
</html>
