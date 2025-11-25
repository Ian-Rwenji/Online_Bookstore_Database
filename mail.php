<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/libs/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/libs/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/libs/PHPMailer-master/src/SMTP.php';

function send_order_email($to, $order_id, $total_kes) {
    $mail = new PHPMailer(true);
    try {
        // SMTP config (example: Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'omondidanish77@gmail.com';   // replace with your Gmail
        $mail->Password = 'ihkz sjfm btpf ngrc';      // replace with Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your-email@gmail.com', 'Bookstore');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = "Order Confirmation #$order_id";
        $mail->Body    = "
            <h3>Thank you for your order!</h3>
            <p>Your order <strong>#$order_id</strong> has been received.</p>
            <p><strong>Total:</strong> KES " . number_format($total_kes, 2) . "</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Email failed: {$mail->ErrorInfo}";
        return false;
    }
}
