<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    json_error('Méthode non autorisée', 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body) {
    json_error('Corps JSON invalide');
}

$name     = trim($body['full_name'] ?? '');
$email    = trim($body['email'] ?? '');
$password = $body['password'] ?? '';
$phone    = trim($body['phone'] ?? '');
$city     = trim($body['city'] ?? 'Tan-Tan');
$level    = $body['level'] ?? 'debutant';
$interests = is_array($body['interests'] ?? null)
    ? implode(',', array_map('trim', $body['interests']))
    : trim($body['interests'] ?? '');

// Validations
if (strlen($name) < 3) {
    json_error('Nom complet requis (min. 3 caractères)');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_error('Email invalide');
}
if (strlen($password) < 8) {
    json_error('Mot de passe trop court (min. 8 caractères)');
}
$valid_levels = ['debutant', 'intermediaire', 'avance', 'expert'];
if (!in_array($level, $valid_levels, true)) {
    $level = 'debutant';
}

$db = getDB();

// Vérifier email unique
$check = $db->prepare('SELECT id FROM members WHERE email = ? LIMIT 1');
$check->execute([$email]);
if ($check->fetch()) {
    json_error('Cet email est déjà enregistré', 409);
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$stmt = $db->prepare(
    'INSERT INTO members (full_name, email, password_hash, phone, city, level, interests)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $email, $hash, $phone, $city, $level, $interests]);

$newId = $db->lastInsertId();

json_success([
    'id'      => (int)$newId,
    'message' => 'Inscription réussie ! Bienvenue dans le Tan-Tan AI Club.',
], 201);
