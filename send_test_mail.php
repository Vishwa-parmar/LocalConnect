<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'localconnect.notify@gmail.com';       // ✅ your new Gmail ID
    $mail->Password   = 'snhsxyubnfstzlfe';          // ✅ 16-char app password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    //Recipients
    $mail->setFrom('localconnect.notify@gmail.com', 'LocalConnect Notifications');
    $mail->addAddress('parmarvishwa2006@gmail.com', 'Test User'); // ✅ test with your own Gmail ID first

    //Content
    $mail->isHTML(true);
    $mail->Subject = '🎉 Test Email from LocalConnect';
    $mail->Body    = '
        <h3>Welcome to LocalConnect!</h3>
        <p>This is a test email to confirm your email notification system is working properly.</p>
        <p><strong>Thank you for joining our community!</strong></p>
        <br>
        <small>-- LocalConnect Team</small>
    ';

    $mail->send();
    echo "✅ Test email sent successfully!";
} catch (Exception $e) {
    echo "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
