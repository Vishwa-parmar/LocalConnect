<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function sendBroadcastEmail($emails, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'localconnect.notify@gmail.com';  // ✅ Your Gmail
        $mail->Password   = 'snhsxyubnfstzlfe';               // ✅ App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // From
        $mail->setFrom('localconnect.notify@gmail.com', 'LocalConnect');


        // ✅ Corrected this block
        if (is_array($emails)) {
            foreach ($emails as $email) {
                $mail->addAddress($email);
            }
        } else {
            $mail->addAddress($emails);
        }

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>

