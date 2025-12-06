<?php

namespace ClubVital\Infrastructure\Mail;

use ClubVital\Domain\Notifications\EmailSenderInterface;

class BrevoEmailSender implements EmailSenderInterface
{
    public function __construct(
        private ?string $apiKey,
        private string $senderEmail,
        private string $senderName
    ) {
    }

    public function send(string $to, string $subject, string $htmlBody, ?string $textBody = null): bool
    {
        if (!$this->apiKey) {
            error_log('BREVO_API_KEY no configurada, email registrado en log.');
            return $this->logEmail($to, $subject, $htmlBody);
        }

        $payload = [
            'sender' => [
                'email' => $this->senderEmail,
                'name' => $this->senderName,
            ],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $htmlBody,
            'textContent' => $textBody,
        ];

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'api-key: ' . $this->apiKey,
                'accept: application/json',
                'content-type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($error) {
            error_log('Error enviando correo Brevo: ' . $error);
            return false;
        }

        return $status >= 200 && $status < 300;
    }

    private function logEmail(string $to, string $subject, string $htmlBody): bool
    {
        $message = sprintf("[%s] To:%s Subject:%s Body:%s\n", date('c'), $to, $subject, strip_tags($htmlBody));
        $logPath = dirname(__DIR__, 3) . '/storage/email.log';
        file_put_contents($logPath, $message, FILE_APPEND);
        return true;
    }
}
