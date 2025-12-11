<?php
header("Content-Type: application/json");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $mobile  = htmlspecialchars(trim($_POST['mobile']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!$name || !$email || !$mobile || !$subject || !$message) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';   
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dinuarachchige14@gmail.com';  // CHANGE
        $mail->Password   = 'evwnyxfqeymweuly';    // CHANGE (Google App Password)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Senders
        $mail->setFrom($email, $name);
        $mail->addAddress("dinuarachchige14@gmail.com");  // Your receiving email

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form: " . $subject;

        $mail->Body = "
            <h2>New Contact Form Message</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $mobile</p>
            <p><strong>Subject:</strong> $subject</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();

        echo json_encode(["status" => "success"]);

    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Email could not be sent."]);
    }
}
?>

