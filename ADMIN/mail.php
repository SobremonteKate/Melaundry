<?php
ini_set('session.cookie_lifetime', 3600); // 1 hour
ini_set('session.gc_maxlifetime', 3600); // 1 hour
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

// Include the database connection file
include "../database/dbconnect.php";

if (isset($_POST["send"])) {
    $email = $_POST["email"];

    // Validate if email exists in the database (melaundrydb, admintbl)
    $check = mysqli_query($conn, "SELECT * FROM admintbl WHERE email='$email'");

    // If email is not found in the database
    if (mysqli_num_rows($check) == 0) {
        echo "<script>alert('Email not found.'); window.location.href='sendcode.php';</script>";
        exit();
    }

    $code = rand(100000, 999999); // Generate 6-digit code

    $_SESSION["reset_code"] = $code;
    $_SESSION["reset_email"] = $email; // Store email in session

    $mail = new PHPMailer(true);

    try {
        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'kvsobremonte@kld.edu.ph'; // Your email
        $mail->Password = 'rcnzarflfiucubds'; // Your email password
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Sender and recipient configuration
        $mail->setFrom('kvsobremonte@kld.edu.ph', 'Melaundry'); // Sender's email
        $mail->addAddress($email); // Recipient's email from the form input
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Melaundry Password Reset Code';
        $mail->Body = "<h3>Your password reset code is:</h3><p style='font-size: 22px; font-weight: bold;'>$code</p>";

        // Send the email
        $mail->send();

        // Redirect to verify.php for code input
        header("Location: verify.php");
        exit();

    } catch (Exception $e) {
        echo "<script>alert('Failed to send email: {$mail->ErrorInfo}'); window.location.href='sendcode.php';</script>";
    }
}
?>
