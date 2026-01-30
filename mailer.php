<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Define constants
define("RECIPIENT_NAME", "Shakthi");
define("RECIPIENT_EMAIL", "info@mrcodershub.com");

// var_dump($_POST);
// exit;

// Read form values
$name = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : "";
$senderEmail = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : "";
$phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : "";
$services = isset($_POST['services']) ? htmlspecialchars($_POST['services'], ENT_QUOTES, 'UTF-8') : "";
$course = isset($_POST['course']) ? htmlspecialchars($_POST['course'], ENT_QUOTES, 'UTF-8') : "";
$subject = isset($_POST['subject']) ? htmlspecialchars($_POST['subject'], ENT_QUOTES, 'UTF-8') : "";
$address = isset($_POST['address']) ? htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8') : "";
$website = isset($_POST['website']) ? filter_var($_POST['website'], FILTER_VALIDATE_URL) : "";
$message = isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : "";

$mail_subject = 'A contact request sent by ' . $name;
$senderEmail = 'enq@mrcodershub.com';

$body = "Name: $name\n";
$body .= "Email: $senderEmail\n";
if ($phone) $body .= "Phone: $phone\n";
if ($services) $body .= "Services: $services\n";
if ($course) $body .= "Course: $course\n";
if ($subject) $body .= "Subject: $subject\n";
if ($address) $body .= "Address: $address\n";
if ($website) $body .= "Website: $website\n";
$body .= "Message: \n$message";

if ($name && $senderEmail && $message) {
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'mail.mrcodershub.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'enq@mrcodershub.com'; // Replace with your SMTP username
        $mail->Password = 'Sucs@2025'; // Replace with your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($senderEmail, $name);
        $mail->addAddress(RECIPIENT_EMAIL, RECIPIENT_NAME);

        // Content
        $mail->isHTML(false);
        $mail->Subject = $mail_subject;
        $mail->Body = $body;

        $mail->send();
        echo "<div class='inner success'><p class='success'>Thanks for contacting us. We will contact you ASAP!</p></div>";
    } catch (Exception $e) {
        echo "<div class='inner error'><p class='error'>Something went wrong. Please try again.</p></div>";
    }
} else {
    echo "<div class='inner error'><p class='error'>Something went wrong. Please try again.</p></div>";
}
