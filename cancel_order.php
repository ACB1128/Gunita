<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit;
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['email'] ?? 'unknown';
$order_id = intval($_POST['order_id']);
$reason = trim($_POST['reason']);
$check = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
$check->bind_param("ii", $order_id, $user_id);
$check->execute();
$result = $check->get_result();
if ($result->num_rows === 0) {
    echo "not_found";
    exit;
}
$update = $conn->prepare("UPDATE orders SET delivery_status = 'Cancelled', status = 'Cancelled' WHERE id = ?");
$update->bind_param("i", $order_id);
$update->execute();
$return_items = $conn->query("SELECT product_id, quantity FROM order_items WHERE order_id = $order_id");
while ($item = $return_items->fetch_assoc()) {
    $pid = $item['product_id'];
    $qty = $item['quantity'];
    $conn->query("UPDATE products SET Quantity = Quantity + $qty WHERE id = $pid");
}
$action = "Cancel Order";
$details = "Order #$order_id cancelled by $user_email — Reason: $reason. Items returned to inventory.";

$audit = $conn->prepare("INSERT INTO audit_log (user_email, action, details) VALUES (?, ?, ?)");
$audit->bind_param("sss", $user_email, $action, $details);
$audit->execute();

echo "success";
?>
