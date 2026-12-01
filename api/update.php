<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    jsonResponse(['ok' => false, 'error' => 'Method not allowed. Use POST or PUT.'], 405);
}

$payload = getRequestPayload();
$id = trim((string) ($payload['id'] ?? $_GET['id'] ?? ''));

if ($id === '') {
    jsonResponse(['ok' => false, 'error' => 'Missing recipe ID.'], 400);
}

$validated = validateRecipePayload($payload);
if (isset($validated['errors'])) {
    jsonResponse([
        'ok' => false,
        'error' => implode(' ', $validated['errors']),
        'errors' => $validated['errors'],
    ], 400);
}

try {
    $db = getRecipeDb();
    $updated = $db->updateById($id, $validated['data']);
    if (!$updated) {
        jsonResponse(['ok' => false, 'error' => 'Recipe not found or invalid ID.'], 404);
    }

    $recipe = $db->findById($id);
    jsonResponse([
        'ok' => true,
        'message' => 'Recipe updated.',
        'recipe' => $recipe,
    ]);
} catch (\Throwable $e) {
    jsonResponse(['ok' => false, 'error' => $e->getMessage()], 500);
}
