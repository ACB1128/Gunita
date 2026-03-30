<?php
session_start();

/*
 * login_send_otp.php
 * - Validates email & password
 * - Sends OTP via email for login verification
 * - Returns pure JSON responses (no whitespace or warnings)
 */

if (ob_get_length()) ob_clean();
header('Content-Type: application/json; charset=UTF-8');
error_reporting(0);
ini_set('display_errors', 0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';
include "connection.php";

/* 1️⃣ Validate request method */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit;
}

/* 2️⃣ Collect and sanitize inputs */
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    echo json_encode(["success" => false, "message" => "Please fill in both email and password."]);
    exit;
}

/* 3️⃣ Look up user */
$stmt = $conn->prepare("SELECT id, password, google_uid, role FROM users WHERE email = ?");
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error."]);
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Account not found. Please sign up first."]);
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

/* 4️⃣ Handle Google-only accounts */
if (!empty($user['google_uid']) && empty($user['password'])) {
    echo json_encode(["success" => false, "message" => "This account was created with Google. Please sign in with Google instead."]);
    exit;
}

/* 5️⃣ Verify password */
if (!password_verify($password, $user['password'])) {
    echo json_encode(["success" => false, "message" => "Incorrect password."]);
    exit;
}

/* 6️⃣ Admin shortcut (no OTP) */
if ($user['role'] === 'admin') {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $email;
    $_SESSION['role'] = 'admin';

    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success"  => true,
        "message"  => "Welcome back, Admin! Redirecting to dashboard...",
        "role"     => "admin",
        "redirect" => "Dashboard.php"
    ]);
    exit;
}

/* 7️⃣ Generate OTP for regular users */
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

$_SESSION['otp'] = $otp;
$_SESSION['otp_email'] = $email;
$_SESSION['otp_expiry'] = time() + 300;

$update = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE email = ?");
if (!$update) {
    error_log("Prepare failed (update OTP): " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error."]);
    exit;
}
$update->bind_param("sss", $otp, $expiry, $email);
$update->execute();
$update->close();

/* 8️⃣ Configure and send OTP email */
$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 0;
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'beep5gunita@gmail.com';
    $mail->Password = 'fbohzypcmwvrpdmj';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('beep5gunita@gmail.com', 'Gunita Verification');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your Gunita Login OTP';
    $refId = uniqid("gunita_");

    $mail->Body = "
    <!DOCTYPE html>
    <html lang='en'>
    <head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <style>
      body { background-color: #f6f8fb; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333; }
      .container { background-color: #ffffff; max-width: 600px; margin: 40px auto; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
      .header { background: linear-gradient(90deg, #012169, #FFD700); color: white; text-align: center; padding: 20px 0; }
      .content { padding: 30px; text-align: center; }
      .otp-box { background-color: #f8f9fa; display: inline-block; padding: 15px 30px; border: 2px dashed #012169; border-radius: 8px; font-size: 26px; font-weight: bold; color: #012169; letter-spacing: 4px; }
      .footer { text-align: center; padding: 10px; font-size: 13px; color: #777; }
    </style></head>
    <body>
      <div class='container'>
        <div class='header'><h1>Gunita Login Verification</h1></div>
        <div class='content'>
          <p>Hello! Use the code below to log in to your Gunita account.</p>
          <div class='otp-box'>$otp</div>
          <p>This code will expire in <strong>5 minutes</strong>.</p>
        </div>
        <div class='footer'>Ref ID: $refId</div>
      </div>
    </body></html>";

    $mail->send();

    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success" => true,
        "message" => "OTP sent successfully to your email.",
        "role"    => $user['role']
    ]);
    exit;

} catch (Exception $e) {
    file_put_contents('mail_log.txt', "[" . date('Y-m-d H:i:s') . "] [ERROR] {$mail->ErrorInfo}\n", FILE_APPEND);
    if (ob_get_length()) ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Email sending failed. Please try again later."
    ]);
    exit;
}
