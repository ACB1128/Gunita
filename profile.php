<?php
session_start();
include "connection.php";
$user = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $query->bind_param("i", $user_id);
    $query->execute();
    $result = $query->get_result();
    $user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gunita - My Account</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="main_css/profile.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
@media (max-width: 992px) {
  .account-content {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
}

@media (max-width: 768px) {
  .orders table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }
}
    </style>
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
                    <li class="nav-item"><a class="nav-link" href="#"><img src="image/navbar/search.png" width="28"
                                height="28" alt=""></a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28"
                                height="28" alt=""></a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="Login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="profileheader">
        <h1>My Account</h1>
    </div>

    <main class="account-section">
        <h3>
            Welcome, 
            <?php echo $user ? htmlspecialchars($user['username']) : 'Guest'; ?>!
        </h3>
        <div class="account-content">
            <div class="store-credit">
                <p>Store Credit:</p>
                <h2>₱<?php echo $user ? '10,000.00' : '0.00'; ?></h2>
            </div>

<div class="orders">
    <h4>ORDERS:</h4>
    <?php if ($user): ?>
        <?php
$order_result = $conn->query("
    SELECT o.id, o.total_amount, o.payment_method, o.status, o.delivery_status,
           (SELECT image FROM product_images 
            WHERE product_id = (
                SELECT product_id 
                FROM order_items 
                WHERE order_id = o.id LIMIT 1
            ) LIMIT 1
           ) AS order_image
    FROM orders o
    WHERE o.user_id = {$user['id']} 
      AND o.delivery_status != 'Cancelled'  -- Hide cancelled orders
    ORDER BY o.date_created DESC
");

        ?>

        <?php if ($order_result->num_rows > 0): ?>
            <div class="table-responsive mt-3">
                <table class="table table-bordered text-center">
                    <thead style="background-color: #012169; color: #f0ba22;">
                        <tr>
                            <th>Order</th>
                            <th>Total Amount</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Delivery Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $order_result->fetch_assoc()): ?>
                        <tr>
                            <td style="width:120px;">
                                <?php if (!empty($row['order_image'])): ?>
                                    <img src="<?= htmlspecialchars($row['order_image']); ?>" 
                                         alt="Order Image" 
                                         style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                                <?php else: ?>
                                    <img src="image/no-image.png" 
                                         alt="No Image" 
                                         style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                                <?php endif; ?>
                                <br>
                                <small style="color:#012169; font-weight:bold;">#<?= $row['id']; ?></small>
                            </td>
                            <td>₱<?= number_format($row['total_amount'], 2); ?></td>
                            <td><?= htmlspecialchars($row['payment_method']); ?></td>
                            <td>
                                <?php if ($row['status'] == 'Paid'): ?>
                                    <span class="badge badge-success">Paid</span>
                                <?php elseif ($row['status'] == 'Pending'): ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><?= htmlspecialchars($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['delivery_status'] == 'Pending'): ?>
                                    <span class="badge badge-secondary">Pending</span>
                                <?php elseif ($row['delivery_status'] == 'Shipped'): ?>
                                    <span class="badge badge-info">Shipped</span>
                                <?php elseif ($row['delivery_status'] == 'Delivered'): ?>
                                    <span class="badge badge-success">Delivered</span>
                                <?php elseif ($row['delivery_status'] == 'Cancelled'): ?>
                                    <span class="badge badge-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge badge-light"><?= htmlspecialchars($row['delivery_status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] != 'Cancelled'): ?>
                                    <button class="btn btn-danger btn-sm cancel-order-btn" 
                                            data-order-id="<?= $row['id']; ?>"
                                            style="border-radius:8px;">Cancel Order</button>
                                <?php else: ?>
                                    <span class="text-muted">Cancelled</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No orders yet.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Sign in to view your orders.</p>
    <?php endif; ?>
</div>
            <div class="personal-info">
                <h4>Personal Information:</h4>
                <?php if ($user): ?>
                <form id="updateProfileForm">
                    <label>First Name:</label><input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                    <label>Last Name:</label><input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                    <label>Contact Number:</label><input type="text" name="contact_number" value="<?php echo htmlspecialchars($user['contact_number'] ?? ''); ?>">
                    <label>Shipping Address:</label><input type="text" name="shipping_address" value="<?php echo htmlspecialchars($user['shipping_address'] ?? ''); ?>">
                    <button type="submit" class="btn btn-warning mt-3" style="border-radius: 25px;">Save Changes</button>
                    <p id="updateStatus" class="mt-3"></p>
                </form>
                <?php else: ?>
                <form>
                    <label>First Name:</label><input type="text" placeholder="Not available" readonly>
                    <label>Last Name:</label><input type="text" placeholder="Not available" readonly>
                    <label>Contact Number:</label><input type="text" placeholder="Not available" readonly>
                    <label>Shipping Address:</label><input type="text" placeholder="Not available" readonly>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <div class="modal fade" id="cancelOrderModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:15px;">
          <div class="modal-header" style="background-color:#012169; color:#F0BA22;">
            <h5 class="modal-title"><i class="ri-close-circle-line"></i> Cancel Order</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p>Please select a reason for cancellation:</p>
            <form id="cancelOrderForm">
              <input type="hidden" name="order_id" id="cancelOrderId">
              <?php
              $reasons = [
                "Need to change delivery address",
                "Found cheaper elsewhere",
                "Don't want to buy anymore",
                "Others"
              ];
              foreach ($reasons as $r): ?>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="reason" value="<?= $r ?>" required>
                <label class="form-check-label"><?= $r ?></label>
              </div>
              <?php endforeach; ?>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Not Now</button>
            <button type="submit" form="cancelOrderForm" class="btn btn-danger">Cancel Order</button>
          </div>
        </div>
      </div>
    </div>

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
                    <h6>CONTACT US</h6>
                    <br>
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

<script>
$(document).ready(function() {
    $("#updateProfileForm").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            url: "update_profile.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $("#updateStatus").html("<span style='color:green; font-weight:600;'>Profile updated successfully!</span>");
                } else {
                    $("#updateStatus").html("<span style='color:red; font-weight:600;'>Error: " + response.message + "</span>");
                }
            },
            error: function() {
                $("#updateStatus").html("<span style='color:red; font-weight:600;'>Something went wrong. Try again.</span>");
            }
        });
    });
    $(".cancel-order-btn").click(function() {
        const id = $(this).data("order-id");
        $("#cancelOrderId").val(id);
        $("#cancelOrderModal").modal("show");
    });
    $("#cancelOrderForm").submit(function(e) {
        e.preventDefault();
        const orderId = $("#cancelOrderId").val();
        const reason = $("input[name='reason']:checked").val();

        $.ajax({
            url: "cancel_order.php",
            type: "POST",
            data: { order_id: orderId, reason: reason },
            success: function(response) {
                if (response.trim() === "success") {
                    alert("Order has been successfully cancelled.");
                    location.reload();
                } else {
                    alert("Failed to cancel order. Try again.");
                }
            },
            error: function() {
                alert("Something went wrong.");
            }
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
