<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../common/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'POST method required.'], 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$type = trim($data['type'] ?? 'email');
$value = trim($data['value'] ?? '');

$result = $type === 'domain' ? validateDomain($value) : validateEmail($value);
jsonResponse(['success' => true, 'type' => $type] + $result);
