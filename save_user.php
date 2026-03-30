<?php
session_start();

/*
 * save_user.php
 * Handles Google Sign-In user creation or update.
 * Ensures JSON-only output and no PHP warnings leak to frontend.
 */

if (ob_get_length()) ob_clean();
header('Content-Type: application/json; charset=UTF-8');
error_reporting(0);
ini_set('display_errors', 0);

include "connection.php";

/* 1️⃣ Sanitize incoming data */
$username        = trim($_POST['username'] ?? '');
$email           = strtolower(trim($_POST['email'] ?? ''));
$google_uid      = trim($_POST['google_uid'] ?? '');
$profile_picture = trim($_POST['profile_picture'] ?? '');

/* 2️⃣ Validate input */
if ($email === '') {
    echo json_encode(["success" => false, "message" => "Email address is required."]);
    exit;
}

/* 3️⃣ Check if user already exists */
$check = $conn->prepare("SELECT id, username, email FROM users WHERE LOWER(email) = ?");
if (!$check) {
    error_log("Prepare failed (check user): " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error."]);
    exit;
}
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

/* 4️⃣ If user exists, update info and log in */
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $update = $conn->prepare("
        UPDATE users 
        SET username = ?, google_uid = ?, profile_picture = ? 
        WHERE LOWER(email) = ?
    ");
    if (!$update) {
        error_log("Prepare failed (update user): " . $conn->error);
        echo json_encode(["success" => false, "message" => "Server error while updating user."]);
        exit;
    }

    $update->bind_param("ssss", $username, $google_uid, $profile_picture, $email);
    $update->execute();
    $update->close();

    /* Update session */
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];

    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success" => true,
        "message" => "Welcome back, " . htmlspecialchars($user['username']) . "!"
    ]);
    $check->close();
    $conn->close();
    exit;
}

/* 5️⃣ If new user, insert record */
$stmt = $conn->prepare("
    INSERT INTO users (username, email, google_uid, profile_picture, is_verified)
    VALUES (?, ?, ?, ?, 1)
");
if (!$stmt) {
    error_log("Prepare failed (insert user): " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error while creating account."]);
    exit;
}

$stmt->bind_param("ssss", $username, $email, $google_uid, $profile_picture);

if ($stmt->execute()) {
    $_SESSION['user_id']  = $stmt->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['email']    = $email;

    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success" => true,
        "message" => "Welcome, " . htmlspecialchars($username) . "! Account created successfully."
    ]);
} else {
    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Database error while saving user."
    ]);
}

/* 6️⃣ Cleanup */
$stmt->close();
$check->close();
$conn->close();
exit;
