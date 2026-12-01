<?php
declare(strict_types=1);

/**
 * Shared validation, sanitization, ingredient matching, and JSON response helpers.
 */

const DEFAULT_RECIPE_IMAGE = 'assets/images/recipes/placeholder.svg';

const RECIPE_CATEGORIES = [
    'Breakfast',
    'Lunch',
    'Dinner',
    'Dessert',
    'Snack',
    'Soup & Salad',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function safeStrlen(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
}

function safeStrtolower(string $value): string
{
    return function_exists('mb_strtolower') ? mb_strtolower($value) : strtolower($value);
}

function safeStripos(string $haystack, string $needle): int|false
{
    return function_exists('mb_stripos') ? mb_stripos($haystack, $needle) : stripos($haystack, $needle);
}

function jsonResponse(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Parse JSON request body or fallback to $_POST.
 *
 * @return array<string, mixed>
 */
function getRequestPayload(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        if ($raw !== false && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
    }
    return $_POST;
}

/**
 * Normalize a multi-line string or array into a clean, non-empty list of strings.
 *
 * @return array<int, string>
 */
function normalizeListInput(mixed $input): array
{
    if (is_string($input)) {
        $items = preg_split('/\r\n|\r|\n/', $input) ?: [];
    } elseif (is_array($input)) {
        $items = $input;
    } else {
        return [];
    }

    $cleaned = [];
    foreach ($items as $item) {
        $text = trim((string) $item);
        if ($text !== '') {
            $cleaned[] = $text;
        }
    }
    return array_values($cleaned);
}

/**
 * Validate and sanitize recipe input payload.
 *
 * @param array<string, mixed> $payload
 * @return array{data?: array<string, mixed>, errors?: array<int, string>}
 */
function validateRecipePayload(array $payload): array
{
    $name = trim((string) ($payload['name'] ?? ''));
    $category = trim((string) ($payload['category'] ?? ''));
    $rawImage = trim((string) ($payload['image_url'] ?? ($payload['image'] ?? '')));
    $ingredients = normalizeListInput($payload['ingredients'] ?? []);
    $instructions = normalizeListInput($payload['instructions'] ?? []);

    $errors = [];
    if ($name === '' || safeStrlen($name) < 2) {
        $errors[] = 'Recipe name must be at least 2 characters.';
    }
    if ($category === '') {
        $errors[] = 'Please select a category.';
    }
    if (count($ingredients) === 0) {
        $errors[] = 'Please provide at least one ingredient.';
    }
    if (count($instructions) === 0) {
        $errors[] = 'Please provide at least one cooking instruction step.';
    }

    $imageUrl = DEFAULT_RECIPE_IMAGE;
    if ($rawImage !== '') {
        $isHttp = (bool) preg_match('#^https?://#i', $rawImage);
        $isSafeLocal = (bool) preg_match('#^[a-zA-Z0-9_\-./]+$#', $rawImage) && !str_contains($rawImage, '..');
        if ($isHttp || $isSafeLocal) {
            $imageUrl = $rawImage;
        } else {
            $errors[] = 'Image URL must be a valid http(s) URL or relative asset path.';
        }
    }

    if (!empty($errors)) {
        return ['errors' => $errors];
    }

    return [
        'data' => [
            'name' => $name,
            'category' => $category,
            'image_url' => $imageUrl,
            'ingredients' => $ingredients,
            'instructions' => $instructions,
        ],
    ];
}

/**
 * Parse comma-separated or array ingredient query into normalized lowercase terms.
 *
 * @return array<int, string>
 */
function parseIngredientTerms(mixed $raw): array
{
    if (is_array($raw)) {
        $parts = $raw;
    } elseif (is_string($raw)) {
        $parts = explode(',', $raw);
    } else {
        return [];
    }

    $terms = [];
    foreach ($parts as $part) {
        $clean = safeStrtolower(trim((string) $part));
        if ($clean !== '' && !in_array($clean, $terms, true)) {
            $terms[] = $clean;
        }
    }
    return $terms;
}

/**
 * Filter recipes by search query (name), category, and pantry ingredients.
 * Computes matched vs. missing ingredients for each recipe.
 *
 * @param array<int, array<string, mixed>> $recipes
 * @param array<int, string> $pantryTerms
 * @return array<int, array<string, mixed>>
 */
function filterAndScoreRecipes(
    array $recipes,
    string $searchQuery = '',
    string $category = '',
    array $pantryTerms = []
): array {
    $searchLower = safeStrtolower(trim($searchQuery));
    $categoryLower = safeStrtolower(trim($category));
    $hasPantryFilter = count($pantryTerms) > 0;

    $results = [];
    foreach ($recipes as $recipe) {
        $name = (string) ($recipe['name'] ?? '');
        $recCategory = (string) ($recipe['category'] ?? '');
        $ingredients = (array) ($recipe['ingredients'] ?? []);

        if ($categoryLower !== '' && $categoryLower !== 'all' && safeStrtolower($recCategory) !== $categoryLower) {
            continue;
        }

        if ($searchLower !== '') {
            $inName = safeStripos($name, $searchLower) !== false;
            $inIngredients = false;
            foreach ($ingredients as $ing) {
                if (safeStripos((string) $ing, $searchLower) !== false) {
                    $inIngredients = true;
                    break;
                }
            }
            if (!$inName && !$inIngredients) {
                continue;
            }
        }

        $matchedIngredients = [];
        $missingIngredients = [];

        foreach ($ingredients as $ing) {
            $ingStr = (string) $ing;
            $isMatched = false;
            if ($hasPantryFilter) {
                foreach ($pantryTerms as $term) {
                    if ($term !== '' && safeStripos($ingStr, $term) !== false) {
                        $isMatched = true;
                        break;
                    }
                }
            }
            if ($isMatched) {
                $matchedIngredients[] = $ingStr;
            } else {
                $missingIngredients[] = $ingStr;
            }
        }

        if ($hasPantryFilter && count($matchedIngredients) === 0) {
            continue;
        }

        $total = count($ingredients);
        $matchedCount = count($matchedIngredients);
        $matchRatio = $total > 0 ? ($matchedCount / $total) : 0.0;

        $recipe['matchedIngredients'] = $matchedIngredients;
        $recipe['missingIngredients'] = $missingIngredients;
        $recipe['matchedCount'] = $matchedCount;
        $recipe['missingCount'] = count($missingIngredients);
        $recipe['matchPercent'] = (int) round($matchRatio * 100);

        $results[] = $recipe;
    }

    if ($hasPantryFilter) {
        usort($results, static function (array $a, array $b): int {
            $cmp = ($b['matchPercent'] <=> $a['matchPercent']);
            if ($cmp !== 0) {
                return $cmp;
            }
            return ($b['matchedCount'] <=> $a['matchedCount']);
        });
    }

    return $results;
}
