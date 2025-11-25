<?php

/* @var $_SERVER type */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Email destination
    $to = "dinuarachchige14@gmail.com";
//    $subject = "New Contact Form Message";

    $body = "Name: $name\nEmail: $email\n\nMobile:\n$mobile\n\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Your message has been sent successfully!";
    } else {
        echo "Failed to send message. Please try again.";
    }
}
