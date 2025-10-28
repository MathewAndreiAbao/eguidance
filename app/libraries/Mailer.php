<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Simple Mailer wrapper. Will try to use PHPMailer if available via Composer.
 */
class Mailer {
    protected $config;

    public function __construct()
    {
        $this->config = include APP_DIR . 'config/mail.php';
    }

    public function send_otp_email($to, $code)
    {
        $subject = 'Your EGUIDANCE OTP Code';
        $body = "Your OTP is {$code}. It will expire in 5 minutes.";

        // Try to use PHPMailer if present
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = $this->config['smtp_host'];
                $mail->SMTPAuth = true;
                $mail->Username = $this->config['smtp_user'];
                $mail->Password = $this->config['smtp_pass'];
                $mail->SMTPSecure = $this->config['smtp_crypto'] ?? 'tls';
                $mail->Port = $this->config['smtp_port'] ?? 587;

                $mail->setFrom($this->config['smtp_user'], 'EGUIDANCE');
                $mail->addAddress($to);
                $mail->isHTML(false);
                $mail->Subject = $subject;
                $mail->Body = $body;

                return $mail->send();
            } catch (Exception $e) {
                error_log('Mailer error: ' . $e->getMessage());
                return false;
            }
        }

        // Fallback to PHP mail()
        $headers = "From: " . ($this->config['smtp_user'] ?? 'no-reply@example.com') . "\r\n" .
                   "Content-Type: text/plain; charset=UTF-8";

        return mail($to, $subject, $body, $headers);
    }
}

?>
