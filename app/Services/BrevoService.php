<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * BrevoService
 *
 * Sends transactional emails via the Brevo (Sendinblue) REST API v3.
 * Does not require any Composer package — uses PHP's built-in cURL extension.
 */
class BrevoService
{
    private ?string $apiKey;

    private string $apiUrl = 'https://api.brevo.com/v3/smtp/email';

    private string $fromEmail;

    private string $fromName;

    public function __construct()
    {
        $this->apiKey = config('services.brevo.api_key') ?: null;
        $this->fromEmail = config('services.brevo.from_email') ?: (config('mail.from.address') ?: 'hello@puyodabaw.ph');
        $this->fromName = config('services.brevo.from_name') ?: (config('mail.from.name') ?: 'Puyo Dabaw');
    }

    /**
     * Send a transactional email through the Brevo API.
     *
     * @param  string  $toEmail  Recipient email address
     * @param  string  $toName  Recipient display name
     * @param  string  $subject  Email subject line
     * @param  string  $htmlContent  Full HTML body of the email
     * @param  string|null  $textContent  Optional plain-text fallback
     * @return bool true on success, false on failure
     */
    public function sendEmail(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlContent,
        ?string $textContent = null
    ): bool {
        if (empty($this->apiKey)) {
            Log::warning('BrevoService: BREVO_API_KEY is not configured. Falling back to log mailer.');

            return false;
        }

        $payload = [
            'sender' => ['email' => $this->fromEmail, 'name' => $this->fromName],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => $subject,
            'htmlContent' => $htmlContent,
        ];

        if ($textContent) {
            $payload['textContent'] = $textContent;
        }

        $curlOptions = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'api-key: '.$this->apiKey,
                'content-type: application/json',
            ],
            CURLOPT_TIMEOUT => 15,
        ];

        // Ensure SSL CA certificate is explicitly configured on Windows
        $caPaths = [
            storage_path('cacert.pem'),
            'C:\\xampp\\php\\cacert.pem',
            ini_get('curl.cainfo'),
        ];
        foreach ($caPaths as $path) {
            if (! empty($path) && file_exists($path)) {
                $curlOptions[CURLOPT_CAINFO] = $path;
                break;
            }
        }

        // If local environment without valid system root certificates, allow SSL fallback
        if (app()->environment('local', 'testing') && ! isset($curlOptions[CURLOPT_CAINFO])) {
            $curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            $curlOptions[CURLOPT_SSL_VERIFYHOST] = 0;
        }

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, $curlOptions);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        // Fallback for Windows local development if OpenSSL certificate authority fails
        if ($curlError && str_contains($curlError, 'certificate') && app()->environment('local', 'testing')) {
            Log::warning("BrevoService: SSL verify failed ({$curlError}), retrying without strict peer verification for local environment.");
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
        }

        curl_close($ch);

        if ($curlError) {
            Log::error("BrevoService cURL error: {$curlError}");

            return false;
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            Log::info("BrevoService: Email sent to {$toEmail} (HTTP {$httpCode})");

            return true;
        }

        Log::error("BrevoService: Failed to send email to {$toEmail}. HTTP {$httpCode}. Response: {$response}");

        return false;
    }
}
