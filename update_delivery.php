<?php
include "connection.php";
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = $_POST['order_id'];
    $delivery_status = $_POST['delivery_status'];
    $result = $conn->query("SELECT payment_method, status FROM orders WHERE id = '$order_id'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $paymentMethod = strtolower($row['payment_method']);
        $status = strtolower($row['status']);
        $conn->query("UPDATE orders SET delivery_status = '$delivery_status' WHERE id = '$order_id'");
        if ($delivery_status === 'Delivered' && strpos($paymentMethod, 'cod') !== false) {
            $conn->query("UPDATE orders SET status = 'Paid' WHERE id = '$order_id'");
        }

        header("Location: Order_Manage.php?update=success");
        exit;
    } else {
        echo "Order not found.";
    }
}
$conn->close();
?>
