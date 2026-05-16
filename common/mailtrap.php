<?php
require_once __DIR__ . '/validation.php';

function sendMailtrapEmail(string $to, string $subject, string $message, array $options = []): array {
    $to = normalizeUnicode(trim($to));
    $subject = normalizeUnicode(trim($subject));
    $message = normalizeUnicode($message);

    $validation = validateEmail($to);
    if (!$validation['valid']) {
        return ['success' => false, 'message' => $validation['message'], 'validation' => $validation];
    }

    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'PHP cURL extension is not enabled.', 'validation' => $validation];
    }

    $fromEmail = trim((string) ($options['from_email'] ?? MAILTRAP_FROM_EMAIL));
    $fromName = trim((string) ($options['from_name'] ?? MAILTRAP_FROM_NAME));

    $payload = [
        'from' => ['email' => $fromEmail, 'name' => $fromName],
        'to' => [['email' => $to]],
        'subject' => $subject,
        'text' => $message,
        'category' => 'UAReady SMTPUTF8 Test',
    ];

    $ch = curl_init(MAILTRAP_ENDPOINT);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . MAILTRAP_API_TOKEN,
            'Api-Token: ' . MAILTRAP_API_TOKEN,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT => 30,
    ]);

    $raw = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($raw === false) {
        return ['success' => false, 'message' => 'Mailtrap API request failed: ' . $error, 'validation' => $validation];
    }

    $decoded = json_decode($raw, true);
    $success = $status >= 200 && $status < 300;

    $errors = is_array($decoded['errors'] ?? null) ? implode(' ', $decoded['errors']) : '';
    $messageText = $success ? 'Email sent through Mailtrap API.' : 'Mailtrap API rejected the email.';
    if (str_contains($errors, 'Demo domains can only be used')) {
        $messageText = 'Mailtrap demo domain cannot send to this recipient. Verify your own sending domain in Mailtrap and use that verified domain as From email.';
    }

    return [
        'success' => $success,
        'message' => $messageText,
        'status' => $status,
        'mailtrap_response' => $decoded ?: $raw,
        'from_email' => $fromEmail,
        'validation' => $validation,
        'punycode_domain' => $validation['punycode'] ?? '',
    ];
}
