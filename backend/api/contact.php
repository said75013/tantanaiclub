<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Méthode non autorisée', 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body) {
    json_error('Corps JSON invalide');
}

$name    = trim($body['name'] ?? '');
$email   = trim($body['email'] ?? '');
$subject = trim($body['subject'] ?? '');
$message = trim($body['message'] ?? '');

if (strlen($name) < 2) {
    json_error('Nom requis');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_error('Email invalide');
}
if (strlen($message) < 10) {
    json_error('Message trop court (min. 10 caractères)');
}

// Limiter la taille des champs
$name    = substr($name, 0, 150);
$email   = substr($email, 0, 191);
$subject = substr($subject, 0, 255);
$message = substr($message, 0, 5000);

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
$ip = explode(',', $ip)[0];
$ip = substr(trim($ip), 0, 45);

$db = getDB();
$stmt = $db->prepare(
    'INSERT INTO contact_messages (name, email, subject, message, ip_address)
     VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $email, $subject, $message, $ip]);

json_success(['message' => 'Message envoyé avec succès. Nous vous répondrons sous 24h.'], 201);
