<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Méthode non autorisée', 405);
}

$body = json_decode(file_get_contents('php://input'), true);

$page       = substr(trim($body['page'] ?? '/'), 0, 255);
$referer    = substr(trim($body['referer'] ?? ''), 0, 512);
$user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 512);

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
$ip = explode(',', $ip)[0];
$ip = substr(trim($ip), 0, 45);

// Ignorer les bots évidents
$bot_patterns = '/bot|crawl|spider|scraper|curl|wget|python-requests/i';
if (preg_match($bot_patterns, $user_agent)) {
    json_success(['logged' => false]);
}

// Limiter: max 5 logs par IP par heure
$db = getDB();
$count_stmt = $db->prepare(
    'SELECT COUNT(*) FROM ip_logs
     WHERE ip_address = ? AND visited_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)'
);
$count_stmt->execute([$ip]);
if ($count_stmt->fetchColumn() >= 5) {
    json_success(['logged' => false, 'reason' => 'rate_limited']);
}

$stmt = $db->prepare(
    'INSERT INTO ip_logs (ip_address, page, user_agent, referer) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$ip, $page, $user_agent, $referer]);

json_success(['logged' => true]);
