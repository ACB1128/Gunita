<?php
session_start();
include "connection.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "You are not logged in."]);
    exit;
}

$user_id = $_SESSION['user_id'];
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$contact_number = trim($_POST['contact_number'] ?? '');
$shipping_address = trim($_POST['shipping_address'] ?? '');

$stmt = $conn->prepare("
    UPDATE users 
    SET first_name = ?, last_name = ?, contact_number = ?, shipping_address = ? 
    WHERE id = ?
");
$stmt->bind_param("ssssi", $first_name, $last_name, $contact_number, $shipping_address, $user_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
