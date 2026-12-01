<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    jsonResponse(['ok' => false, 'error' => 'Method not allowed. Use POST.'], 405);
}

$payload = getRequestPayload();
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
    $data = $validated['data'];
    $data['createdAt'] = new \MongoDB\BSON\UTCDateTime();

    $insertedId = $db->insertOne($data);
    $created = $db->findById($insertedId);

    jsonResponse([
        'ok' => true,
        'message' => 'Recipe saved to your library.',
        'id' => $insertedId,
        'recipe' => $created,
    ], 201);
} catch (\Throwable $e) {
    jsonResponse(['ok' => false, 'error' => $e->getMessage()], 500);
}
