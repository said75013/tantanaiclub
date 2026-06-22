<?php
// CORS + JSON headers — inclure en premier dans chaque API endpoint

// Remplacer par le domaine de production (ex: https://tantanaiclub.ma)
$allowed = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowed_origins = [
    'http://localhost:4200',
    'https://tantanaiclub.ma',
    'https://www.tantanaiclub.ma',
];

if (in_array($allowed, $allowed_origins, true)) {
    header('Access-Control-Allow-Origin: ' . $allowed);
} else {
    header('Access-Control-Allow-Origin: https://tantanaiclub.ma');
}

header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Max-Age: 86400');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function json_success(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function json_error(string $message, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
