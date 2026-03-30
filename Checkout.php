<?php
session_start();
include "connection.php";

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

$user = $conn->query("SELECT first_name, last_name, contact_number, shipping_address FROM users WHERE id = $user_id")->fetch_assoc();
$debt_query = $conn->query("SELECT SUM(total_amount) AS unpaid FROM orders WHERE user_id = $user_id AND status != 'Paid'");
$debt_data = $debt_query->fetch_assoc();
$unpaid_balance = $debt_data['unpaid'] ?? 0;
$cod_restricted = $unpaid_balance >= 10000;
$sql = "
    SELECT p.id AS product_id, p.productname, p.price, c.quantity, (p.price * c.quantity) AS subtotal,
           (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id
";
$items = $conn->query($sql);

$total = 0;
$cart_data = [];
while ($row = $items->fetch_assoc()) {
    $cart_data[] = $row;
    $total += $row['subtotal'];
}
$shipping_fee = 0;
$discount = 0;
$grand_total = $total + $shipping_fee - $discount;
$shipping_incomplete = (
    empty($user['first_name']) ||
    empty($user['last_name']) ||
    empty($user['contact_number']) ||
    empty($user['shipping_address'])
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Gunita</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="main_css/checkout.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="whole-nav container-fluid d-flex justify-content-between align-items-center">
      <a class="navbar-brand mx-auto" href="homepage.php">
          <img src="image/gunitalogo.png" alt="Logo" style="height: 80px;">
      </a>
  </div>
</nav>

<div class="checkout-container">
  <div class="checkout-header">Checkout</div>
  <div class="checkout-section-title">Shipping Information</div>

<?php if ($shipping_incomplete): ?>
  <div class="warning-box">
    Your shipping information is incomplete.<br>
    Please <a href="profile.php" style="color:#270949;font-weight:bold;">update your profile</a> before placing an order.
  </div>
<?php else: ?>
  <p>
    <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong><br>
    <?= htmlspecialchars($user['shipping_address']) ?><br>
    <?= htmlspecialchars($user['contact_number']) ?>
  </p>
<?php endif; ?>

  <div class="checkout-section-title">Order Summary</div>
  <?php foreach ($cart_data as $item): ?>
      <div class="checkout-item">
          <img src="<?= htmlspecialchars($item['image'] ?? 'image/placeholder.png') ?>" alt="">
          <div>
              <strong><?= htmlspecialchars($item['productname']) ?></strong><br>
              ₱<?= number_format($item['price'], 2) ?> × <?= $item['quantity'] ?><br>
              <small>Subtotal: ₱<?= number_format($item['subtotal'], 2) ?></small>
          </div>
      </div>
  <?php endforeach; ?>

  <form method="POST" action="checkout_process.php" id="checkoutForm">
      <div class="checkout-section-title">Payment Method</div>

      <?php if ($cod_restricted): ?>
          <div class="warning-box">
              You have an unpaid balance of ₱<?= number_format($unpaid_balance, 2) ?>.<br>
              Cash on Delivery is temporarily <strong>disabled</strong> until payment is cleared.
          </div>
      <?php endif; ?>

      <div class="form-check">
          <input class="form-check-input" type="radio" name="payment_method" value="COD" id="cod"
            <?= $cod_restricted ? 'disabled' : 'checked' ?>>
          <label for="cod" class="form-check-label">Cash on Delivery <?= $cod_restricted ? '(Disabled)' : '' ?></label>
      </div>

      <div class="form-check">
          <input class="form-check-input" type="radio" name="payment_method" value="GCash / Credit Card/ maya" id="gcash"
            <?= $cod_restricted ? 'checked' : '' ?>>
          <label for="gcash" class="form-check-label">(GCash / Credit Card/ maya)</label>
      </div>

      <div class="checkout-summary">
          <p><span>Subtotal:</span><span>₱<?= number_format($total, 2) ?></span></p>
          <p><span>Shipping Fee:</span><span>₱<?= number_format($shipping_fee, 2) ?></span></p>
          <p><span>Discount:</span><span>₱<?= number_format($discount, 2) ?></span></p>
          <hr>
          <p class="checkout-total"><span>Total:</span><span>₱<?= number_format($grand_total, 2) ?></span></p>
      </div>

      <div class="checkout-buttons">
          <a href="cart.php" class="cancel-btn">← Cancel</a>
          <button type="submit" id="placeOrderBtn" class="checkout-btn" <?= $shipping_incomplete ? 'disabled' : '' ?>>Place Order</button>
      </div>
  </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const btn = document.getElementById('placeOrderBtn');
    const shippingIncomplete = <?= $shipping_incomplete ? 'true' : 'false' ?>;
    
    if (shippingIncomplete) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm("Your shipping information is incomplete.\nWould you like to update your profile now?")) {
                window.location.href = 'profile.php';
            }
        });
    }
});
</script>

</body>
</html>
