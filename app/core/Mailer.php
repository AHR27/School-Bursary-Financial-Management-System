<?php
namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;

/** Sends email through authenticated SMTP. Missing SMTP settings are handled safely. */
final class Mailer
{
    public static function send(string $to, string $name, string $subject, string $body): bool
    {
        if (empty($_ENV['SMTP_HOST']) || empty($_ENV['SMTP_USER']) || empty($_ENV['SMTP_PASS'])) {
            error_log('SBFMS email skipped: SMTP settings are not configured.');
            return false;
        }

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $_ENV['SMTP_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['SMTP_USER'];
            $mail->Password = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = $_ENV['SMTP_ENCRYPTION'] ?? PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int)($_ENV['SMTP_PORT'] ?? 587);
            $mail->setFrom($_ENV['SMTP_FROM_EMAIL'] ?? $_ENV['SMTP_USER'], $_ENV['SMTP_FROM_NAME'] ?? 'SBFMS');
            $mail->addAddress($to, $name);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false);
            $mail->send();
            return true;
        } catch (\Throwable $error) {
            // Log technical details privately; never show SMTP credentials to users.
            error_log('SBFMS email error: ' . $error->getMessage());
            return false;
        }
    }
}
