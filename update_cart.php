<?php
session_start();
header('Content-Type: application/json');
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

if (isset($_POST['cart_id'], $_POST['quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    $user_id = $_SESSION['user_id'];
    if ($quantity < 1) {
        echo json_encode(["success" => false, "message" => "Invalid quantity"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE cart SET quantity = ?, date_added = NOW() WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Cart updated", "quantity" => $quantity]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update cart"]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Missing parameters"]);
}

$conn->close();
?>
