<?php
session_start();

/*
 * verify_otp.php
 * - Expects POST: email, otp, optional: password, username
 * - Verifies OTP, updates user (sets is_verified, sets password if provided),
 *   clears OTP/session, sets session user data and returns JSON.
 */

/* Clean output buffers (prevent stray whitespace) */
if (ob_get_length()) {
    ob_clean();
}

/* Force JSON output and disable display of PHP errors in responses */
header('Content-Type: application/json; charset=UTF-8');
error_reporting(0);
ini_set('display_errors', 0);

/* Include DB connection (must not echo anything) */
include "connection.php";

/* Validate request method */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
    exit;
}

/* Read inputs safely */
$email    = trim($_POST['email'] ?? '');
$otp      = trim($_POST['otp'] ?? '');
$password = trim($_POST['password'] ?? '');
$username = trim($_POST['username'] ?? '');

/* Required fields */
if ($email === '' || $otp === '') {
    echo json_encode(["success" => false, "message" => "Missing required fields."]);
    exit;
}

/* Fetch user record */
$stmt = $conn->prepare("SELECT id, username, email, otp, otp_expiry, is_verified FROM users WHERE email = ? LIMIT 1");
if ($stmt === false) {
    error_log("DB prepare failed: " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error."]);
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo json_encode(["success" => false, "message" => "Email not found. Please request a new OTP."]);
    exit;
}

/* Validate OTP */
if (!isset($user['otp']) || $user['otp'] !== $otp) {
    echo json_encode(["success" => false, "message" => "Invalid OTP."]);
    exit;
}

/* Check expiry */
if (!isset($user['otp_expiry']) || strtotime($user['otp_expiry']) < time()) {
    echo json_encode(["success" => false, "message" => "OTP has expired. Please request a new one."]);
    exit;
}

/* Determine update query: if password provided, hash and include it.
   Special-case for the system email may be kept but here we just update normally. */
$hashedPassword = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
$isReturning = ($user['is_verified'] == 1);

if ($hashedPassword) {
    $update = $conn->prepare("
        UPDATE users
        SET username = ?, password = ?, is_verified = 1, otp = NULL, otp_expiry = NULL
        WHERE email = ?
    ");
    if ($update === false) {
        error_log("DB prepare failed (update with password): " . $conn->error);
        echo json_encode(["success" => false, "message" => "Server error."]);
        exit;
    }
    $update->bind_param("sss", $username, $hashedPassword, $email);
} else {
    $update = $conn->prepare("
        UPDATE users
        SET username = ?, is_verified = 1, otp = NULL, otp_expiry = NULL
        WHERE email = ?
    ");
    if ($update === false) {
        error_log("DB prepare failed (update no password): " . $conn->error);
        echo json_encode(["success" => false, "message" => "Server error."]);
        exit;
    }
    $update->bind_param("ss", $username, $email);
}

/* Execute update */
if (! $update->execute()) {
    error_log("DB update failed: " . $update->error);
    $update->close();
    echo json_encode(["success" => false, "message" => "Database update failed."]);
    exit;
}
$update->close();

/* Clear OTP session values if present */
unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_expiry']);

/* Set session user data */
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = !empty($username) ? $username : $user['username'];
$_SESSION['email']    = $email;

/* Clean any leftover output and return JSON success */
if (ob_get_length()) {
    ob_clean();
}

echo json_encode([
    "success" => true,
    "message" => $isReturning
        ? "Welcome back! Login successful. Redirecting..."
        : "Account verified successfully! Redirecting..."
]);
exit;
