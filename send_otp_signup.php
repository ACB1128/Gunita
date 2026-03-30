<?php
session_start();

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['email'])) {
    echo json_encode(["success" => false, "message" => "No email provided."]);
    exit;
}
$email = trim($_POST['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Invalid email address."]);
    exit;
}

$check = $conn->prepare("SELECT id, is_verified FROM users WHERE email = ?");
if (!$check) {
    error_log("Prepare failed (check user): " . $conn->error);
    echo json_encode(["success" => false, "message" => "Server error."]);
    exit;
}
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();
$user = $result->fetch_assoc();
$check->close();

if ($user && $user['is_verified'] == 1) {
    echo json_encode(["success" => false, "message" => "This email is already registered. Please log in instead."]);
    exit;
}

$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));
$_SESSION['otp'] = $otp;
$_SESSION['otp_email'] = $email;
$_SESSION['otp_expiry'] = time() + 300;

if ($user) {
    $update = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE email = ?");
    if (!$update) {
        error_log("Prepare failed (update OTP): " . $conn->error);
        echo json_encode(["success" => false, "message" => "Server error."]);
        exit;
    }
    $update->bind_param("sss", $otp, $expiry, $email);
    $update->execute();
    $update->close();
} else {
    $insert = $conn->prepare("INSERT INTO users (email, otp, otp_expiry, is_verified) VALUES (?, ?, ?, 0)");
    if (!$insert) {
        error_log("Prepare failed (insert OTP): " . $conn->error);
        echo json_encode(["success" => false, "message" => "Server error."]);
        exit;
    }
    $insert->bind_param("sss", $email, $otp, $expiry);
    $insert->execute();
    $insert->close();
}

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
    $mail->clearAddresses();
    $mail->addAddress($email);
    $mail->isHTML(true);

    $refId = uniqid("gunita_");
    $mail->Subject = "Your Gunita Signup OTP - $refId";

    $mail->Body = "
    <!DOCTYPE html>
    <html lang='en'>
    <head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <style>
      body { background-color: #f6f8fb; font-family: Arial, sans-serif; color: #333; }
      .container { background-color: #fff; max-width: 600px; margin: 40px auto;
                   border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                   border: 1px solid #e0e0e0; }
      .header { background: linear-gradient(90deg, #012169, #FFD700); color: white;
                text-align: center; padding: 20px 0; }
      .header img { width: 120px; margin-bottom: 10px; }
      .content { padding: 30px; text-align: center; }
      .otp-box { background-color: #f8f9fa; display: inline-block; padding: 15px 30px;
                 border: 2px dashed #012169; border-radius: 8px; font-size: 26px;
                 font-weight: bold; color: #012169; letter-spacing: 4px; }
      .footer { background-color: #f2f3f7; text-align: center; padding: 15px;
                font-size: 13px; color: #777; }
    </style></head>
    <body>
      <div class='container'>
        <div class='header'>
          <img src='https://i.ibb.co/2Mg6hWr/gunitalogo.png' alt='Gunita Logo'>
          <h1>Gunita Signup Verification</h1>
        </div>
        <div class='content'>
          <h2>Your One-Time Password (OTP)</h2>
          <p>Use the code below to verify your email and complete your signup for <strong>Gunita</strong>.</p>
          <div class='otp-box'>$otp</div>
          <p style='margin-top: 25px;'>This code will expire in <strong>5 minutes</strong>.</p>
        </div>
        <div class='footer'>
          <p>© 2025 Gunita. All Rights Reserved.</p>
          <p style='color:#999; font-size:11px;'>Ref ID: $refId</p>
        </div>
      </div>
    </body></html>";

    file_put_contents('mail_log.txt', "[$refId] OTP sent to $email at " . date('Y-m-d H:i:s') . " | OTP: $otp\n", FILE_APPEND);

    $mail->send();

    if (ob_get_length()) ob_clean();
    echo json_encode(["success" => true, "message" => "OTP sent successfully to your email."]);
    exit;

} catch (Exception $e) {
    file_put_contents('mail_log.txt', "[" . date('Y-m-d H:i:s') . "] Mailer Error: {$mail->ErrorInfo}\n", FILE_APPEND);
    if (ob_get_length()) ob_clean();
    echo json_encode(["success" => false, "message" => "Email sending failed. Please try again later."]);
    exit;
}
