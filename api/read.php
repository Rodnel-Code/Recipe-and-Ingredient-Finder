<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/seed.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonResponse(['ok' => false, 'error' => 'Method not allowed. Use GET.'], 405);
}

try {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    $db = getRecipeDb();
    seedRecipesIfEmpty($db);

    $id = trim((string) ($_GET['id'] ?? ''));
    if ($id !== '') {
        $recipe = $db->findById($id);
        if ($recipe === null) {
            jsonResponse(['ok' => false, 'error' => 'Recipe not found.'], 404);
        }
        jsonResponse(['ok' => true, 'recipe' => $recipe]);
    }

    $search = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? ''));
    $pantryTerms = parseIngredientTerms($_GET['ingredients'] ?? '');

    $allRecipes = $db->findAll([], ['sort' => ['createdAt' => -1]]);
    $filtered = filterAndScoreRecipes($allRecipes, $search, $category, $pantryTerms);

    jsonResponse([
        'ok' => true,
        'total' => count($filtered),
        'pantryTerms' => $pantryTerms,
        'recipes' => $filtered,
    ]);
} catch (\Throwable $e) {
    jsonResponse(['ok' => false, 'error' => $e->getMessage()], 500);
}
