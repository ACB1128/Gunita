<?php
$conn = new mysqli("localhost", "root", "", "admin");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database Connection failed: " . $conn->connect_error]));
}
?>
