<?php
namespace App\Core;

use Mailtrap\Helper\ResponseHelper;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;

final class Mailer
{
    public static function send(string $to, string $name, string $subject, string $body): bool
    {
        // 1. Check for required environment variables
        $apiKey = $_ENV['MAILTRAP_API_TOKEN'] ?? '';
        $sandboxId = $_ENV['MAILTRAP_SANDBOX_ID'] ?? '';
        $useSandbox = filter_var($_ENV['MAILTRAP_USE_SANDBOX'] ?? false, FILTER_VALIDATE_BOOL);

        if (empty($apiKey) || ($useSandbox && empty($sandboxId))) {
            error_log('SBFMS email skipped: Mailtrap API token or Sandbox ID is missing.');
            return false;
        }

        try {
            // 2. Initialize the Mailtrap client
            $mailtrap = MailtrapClient::initSendingEmails(
                apiKey: $apiKey,
                isSandbox: $useSandbox,
                sandboxId: $useSandbox ? (int)$sandboxId : null
            );

            // 3. Build the email
            $email = (new MailtrapEmail())
                ->from(new Address($_ENV['SMTP_FROM_EMAIL'] ?? 'test@example.com', $_ENV['SMTP_FROM_NAME'] ?? 'SBFMS'))
                ->to(new Address($to, $name))
                ->subject($subject)
                ->text($body);

            // 4. Send
            $response = $mailtrap->send($email);

            // Log the response for debugging (optional)
            // error_log('Mailtrap SDK response: ' . json_encode(ResponseHelper::toArray($response)));

            return true;
        } catch (\Throwable $error) {
            error_log('SBFMS email SDK error: ' . $error->getMessage());
            return false;
        }
    }
}