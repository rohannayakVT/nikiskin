<?php
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Enable SMTP
    $mail->isSMTP();

    // Gmail SMTP server
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // Your Gmail address
    $mail->Username   = 'priyankabehera724@gmail.com';

    // Gmail App Password (16 characters, no spaces)
    $mail->Password   = 'elqaarorfthscxkf';

    // Encryption and port for Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Optional: fix some shared hosting SSL issues
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];

    // Uncomment this line if you want to see detailed SMTP errors
    // $mail->SMTPDebug = 2;

    // Sender
    $mail->setFrom('priyankabehera724@gmail.com', 'Priyanka');

    // Recipient (change to real email to receive test)
    $mail->addAddress('namitabbsr1@gmail.com');

    // Email content
    $mail->Subject = 'Test Mail';
    $mail->Body    = 'Hello World';

    // Send mail
    if ($mail->send()) {
        echo 'Mail sent successfully!';
    } else {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }

} catch (Exception $e) {
    echo 'Message could not be sent. Error: ', $mail->ErrorInfo;
}
