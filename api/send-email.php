<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../common/smtp.php';
require_once __DIR__ . '/../common/mailtrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST method required.'], 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$to = trim($data['to'] ?? 'mailbox6@क्यान.संगठन');
$subject = trim($data['subject'] ?? 'UAReady SMTPUTF8 test');
$message = trim($data['message'] ?? 'Namaste from UAReady Nepal.');
$smtp = is_array($data['smtp'] ?? null) ? $data['smtp'] : [];
$mailtrap = is_array($data['mailtrap'] ?? null) ? $data['mailtrap'] : [];

$hasSmtpSettings = !empty($smtp['host'] ?? '') || SMTP_HOST !== '';
$result = $hasSmtpSettings
    ? sendSMTPUTF8Mail($to, $subject, $message, $smtp)
    : sendMailtrapEmail($to, $subject, $message, $mailtrap);

jsonResponse($result, $result['success'] ? 200 : 400);
