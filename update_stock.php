<?php
include "connection.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $stock = intval($_POST['stock']);
    $stmt = $conn->prepare("UPDATE products SET Quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $stock, $id);
    $success = $stmt->execute();
    echo json_encode(["success" => $success]);
}
?>
