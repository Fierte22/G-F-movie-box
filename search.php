<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$query = trim($_GET['q'] ?? '');

try {
    if ($query === '') {
        $stmt = db()->query('SELECT id, title, poster, genre, release_year FROM movies ORDER BY id');
    } else {
        $stmt = db()->prepare('SELECT id, title, poster, genre, release_year FROM movies WHERE title LIKE :query OR genre LIKE :query ORDER BY title LIMIT 60');
        $stmt->execute(['query' => '%' . $query . '%']);
    }

    echo json_encode([
        'ok' => true,
        'movies' => $stmt->fetchAll(),
    ]);
} catch (Throwable $exception) {
    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'message' => 'Database is unavailable.',
    ]);
}
