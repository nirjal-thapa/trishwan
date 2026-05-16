<?php
define('SITE_NAME', 'UAReady Nepal');
define('SITE_TAGLINE', 'SMTPUTF8, EAI, and IDN validation for every script.');

define('SMTP_HOST', getenv('SMTP_HOST') ?: '');
define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');
define('SMTP_FROM_EMAIL', getenv('SMTP_FROM_EMAIL') ?: 'uaready@example.com');
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'UAReady Nepal');
define('SMTP_USE_TLS', filter_var(getenv('SMTP_USE_TLS') ?: 'true', FILTER_VALIDATE_BOOLEAN));

define('MAILTRAP_API_TOKEN', getenv('MAILTRAP_API_TOKEN') ?: '1b42159cc048244405d472eb4888ea97');
define('MAILTRAP_FROM_EMAIL', getenv('MAILTRAP_FROM_EMAIL') ?: 'hello@demomailtrap.co');
define('MAILTRAP_FROM_NAME', getenv('MAILTRAP_FROM_NAME') ?: 'Mailtrap Test');
define('MAILTRAP_ENDPOINT', getenv('MAILTRAP_ENDPOINT') ?: 'https://send.api.mailtrap.io/api/send');

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
