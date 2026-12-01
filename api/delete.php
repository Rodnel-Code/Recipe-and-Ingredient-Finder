<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['POST', 'DELETE'], true)) {
    jsonResponse(['ok' => false, 'error' => 'Method not allowed. Use POST or DELETE.'], 405);
}

$payload = getRequestPayload();
$id = trim((string) ($payload['id'] ?? $_GET['id'] ?? ''));

if ($id === '') {
    jsonResponse(['ok' => false, 'error' => 'Missing recipe ID.'], 400);
}

try {
    $db = getRecipeDb();
    $deleted = $db->deleteById($id);
    if (!$deleted) {
        jsonResponse(['ok' => false, 'error' => 'Recipe not found or already deleted.'], 404);
    }

    jsonResponse([
        'ok' => true,
        'message' => 'Recipe removed from your library.',
        'id' => $id,
    ]);
} catch (\Throwable $e) {
    jsonResponse(['ok' => false, 'error' => $e->getMessage()], 500);
}
