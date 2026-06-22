<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($method !== 'GET') {
    json_error('Méthode non autorisée', 405);
}

if ($id) {
    // Article individuel
    $stmt = $db->prepare(
        'SELECT id, title, slug, content, excerpt, author, category, icon, read_time, created_at
         FROM articles WHERE id = ? AND published = 1 LIMIT 1'
    );
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) {
        json_error('Article non trouvé', 404);
    }

    json_success($article);
}

// Liste des articles
$category = $_GET['category'] ?? null;
$featured = isset($_GET['featured']) ? 1 : null;
$limit = min((int)($_GET['limit'] ?? 20), 50);
$offset = max((int)($_GET['offset'] ?? 0), 0);

$where = ['published = 1'];
$params = [];

if ($category) {
    $where[] = 'category = ?';
    $params[] = $category;
}
if ($featured !== null) {
    $where[] = 'featured = 1';
}

$sql = 'SELECT id, title, slug, excerpt, author, category, icon, read_time, featured, created_at
        FROM articles WHERE ' . implode(' AND ', $where) .
       ' ORDER BY featured DESC, created_at DESC LIMIT ? OFFSET ?';

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

$count = $db->query('SELECT COUNT(*) FROM articles WHERE published = 1')->fetchColumn();

json_success([
    'articles' => $articles,
    'total'    => (int)$count,
    'limit'    => $limit,
    'offset'   => $offset,
]);
