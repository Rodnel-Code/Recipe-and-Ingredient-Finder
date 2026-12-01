<?php
declare(strict_types=1);

/**
 * Seed data for Hearth & Pantry Recipe Finder.
 *
 * Automatically seeds when the collection is empty, or run via CLI:
 *   php includes/seed.php            (seeds only if collection is empty)
 *   php includes/seed.php --refresh  (removes replaced sample recipes and upserts current ones without duplicates)
 */

require_once __DIR__ . '/../config/db.php';

function getSampleRecipes(): array
{
    $now = time();
    return [
        [
            'name' => 'Pork Adobo',
            'category' => 'Dinner',
            'image_url' => 'assets/images/recipes/pork-adobo.jpg',
            'ingredients' => [
                'Pork belly (1 kg, cut into 2-inch cubes)',
                'Soy sauce (1/2 cup)',
                'Cane vinegar (1/3 cup)',
                'Garlic (1 whole head, cloves crushed)',
                'Brown sugar (2 tbsp)',
                'Dried bay leaves / laurel (4 leaves)',
                'Whole black peppercorns (1 tsp)',
                'Water (1 cup)',
                'Cooking oil (1 tbsp)',
            ],
            'instructions' => [
                'Combine pork belly, soy sauce, crushed garlic, bay leaves, and whole black peppercorns in a bowl. Marinate for at least 30 minutes.',
                'Heat oil in a heavy pot or Dutch oven over medium-high heat. Sear the marinated pork belly pieces until lightly browned, reserving the marinade.',
                'Pour in the reserved marinade and 1 cup of water. Bring to a boil, then lower heat, cover, and simmer for 35–40 minutes until the pork is tender.',
                'Pour in the cane vinegar without stirring and simmer uncovered for 5 minutes so the sharp acidity mellows.',
                'Stir in the brown sugar and continue simmering for 5–8 minutes until the sauce reduces into a rich, glossy glaze. Serve hot with steamed white rice.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 14) * 1000),
        ],
        [
            'name' => 'Kansi',
            'category' => 'Lunch',
            'image_url' => 'assets/images/recipes/kansi.jpg',
            'ingredients' => [
                'Beef shank with bone marrow / bulalo (1 kg)',
                'Batwan fruit (6–8 pieces, or 1/3 cup batwan puree)',
                'Unripe jackfruit / langka (2 cups, sliced)',
                'Lemongrass / tanglad (2 stalks, bruised & tied)',
                'Annatto oil / achuete oil (2 tbsp)',
                'Red onion (1 large, quartered)',
                'Garlic (5 cloves, crushed)',
                'Long green chili / siling haba (2 pieces)',
                'Fish sauce / patis (2 tbsp)',
                'Water (8 cups)',
            ],
            'instructions' => [
                'Heat annatto oil in a large stockpot over medium heat. Sauté garlic and quartered red onion for 2 minutes until fragrant.',
                'Add the beef shank and sear briefly, then pour in 8 cups of water and add the bruised lemongrass stalks. Bring to a boil and skim off any impurities.',
                'Lower heat, cover, and simmer gently for 1.5 to 2 hours (or 40 minutes in a pressure cooker) until the beef is fork-tender and the marrow is rich.',
                'Add the sliced unripe jackfruit and whole batwan fruit. Simmer for 15 minutes, then gently mash the softened batwan against the side of the pot to release its tart flavor.',
                'Season with fish sauce and add the long green chilies. Simmer 3 more minutes and serve piping hot.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 12) * 1000),
        ],
        [
            'name' => 'Classic Saba Turon',
            'category' => 'Snack',
            'image_url' => 'assets/images/recipes/classic-saba-turon.jpg',
            'ingredients' => [
                'Ripe saba bananas (6 pieces, peeled and halved lengthwise)',
                'Brown sugar (1/2 cup)',
                'Lumpia wrappers (12 sheets)',
                'Water (2 tbsp, for sealing wrappers)',
                'Cooking oil (for deep-frying)',
            ],
            'instructions' => [
                'Dredge each sliced saba banana in brown sugar until lightly coated.',
                'Lay a lumpia wrapper flat, place two banana halves near the bottom edge, fold in the sides, and roll tightly. Brush the top corner with water to seal.',
                'Heat cooking oil in a wide skillet over medium heat. Sprinkle 2 tablespoons of brown sugar directly into the hot oil so it begins to melt and caramelize.',
                'Place the wrapped turon seam-side down into the skillet and fry for 2–3 minutes per side, turning occasionally so the melted caramel coats the crisp wrappers evenly.',
                'Drain briefly on a wire rack so the caramel hardens into a crisp glaze, then serve warm.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 10) * 1000),
        ],
        [
            'name' => 'Turon with Langka (Jackfruit)',
            'category' => 'Snack',
            'image_url' => 'assets/images/recipes/turon-with-langka.jpg',
            'ingredients' => [
                'Ripe saba bananas (6 pieces, peeled and halved lengthwise)',
                'Ripe sweet jackfruit / langka (1 cup, cut into strips)',
                'Brown sugar (1/2 cup)',
                'Lumpia wrappers (12 sheets)',
                'Water (2 tbsp, for sealing)',
                'Cooking oil (for frying)',
            ],
            'instructions' => [
                'Roll the sliced saba bananas in brown sugar.',
                'Place a banana slice and 2–3 strips of sweet jackfruit (langka) onto each lumpia wrapper. Fold the sides inward, roll snugly, and seal the edge with a dab of water.',
                'Heat oil in a skillet over medium heat and scatter 2 tablespoons of brown sugar into the oil until it bubbles and turns amber.',
                'Fry the turon in batches for 3 minutes per side until golden brown and coated in glossy caramelized sugar.',
                'Rest on a cooling rack for 2 minutes before serving so the filling stays warm and the crust stays crisp.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 8) * 1000),
        ],
        [
            'name' => 'Maja Blanca',
            'category' => 'Dessert',
            'image_url' => 'assets/images/recipes/maja-blanca.jpg',
            'ingredients' => [
                'Coconut milk (4 cups / 2 cans)',
                'Cornstarch (1 cup)',
                'Condensed milk (1 can, 300 ml)',
                'Evaporated milk (1 cup)',
                'Sweet kernel corn (1 cup, drained)',
                'Granulated sugar (1/2 cup)',
                'Toasted latik or toasted coconut flakes (1/3 cup, for topping)',
            ],
            'instructions' => [
                'Lightly grease an 8x8-inch square pan with neutral oil or melted butter.',
                'In a large saucepan over medium heat, whisk together coconut milk, condensed milk, evaporated milk, and sugar until smooth and steaming.',
                'Dissolve the cornstarch in 1/2 cup of the coconut milk mixture (or water) until completely lump-free, then slowly pour it into the pot while whisking continuously.',
                'Fold in the sweet corn kernels and keep stirring over medium-low heat for 8–10 minutes until the pudding turns thick, glossy, and pulls away from the pan.',
                'Pour into the prepared pan, smooth the top, and chill for at least 2 hours. Slice into squares and garnish generously with toasted latik.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 6) * 1000),
        ],
        [
            'name' => 'Arroz Caldo',
            'category' => 'Soup & Salad',
            'image_url' => 'assets/images/recipes/arroz-caldo.jpg',
            'ingredients' => [
                'Bone-in chicken thighs or drumsticks (600g)',
                'Glutinous rice / malagkit (1/2 cup)',
                'Jasmine rice (1/2 cup)',
                'Fresh ginger (1 thumb-sized piece, julienned)',
                'Garlic (6 cloves, minced)',
                'Yellow onion (1 medium, diced)',
                'Fish sauce / patis (2 tbsp)',
                'Chicken broth (7 cups)',
                'Scallions, toasted garlic, boiled eggs & calamansi (for garnish)',
            ],
            'instructions' => [
                'Heat 2 tablespoons of oil in a pot and fry half the minced garlic until golden and crisp; set aside for garnish.',
                'In the same garlic-infused oil, sauté onion, remaining garlic, and julienned ginger for 2 minutes until fragrant.',
                'Add the chicken pieces and fish sauce, cooking for 4 minutes until the chicken is lightly browned.',
                'Stir in both the glutinous rice and jasmine rice, toasting for 1 minute, then pour in the chicken broth. Bring to a boil, lower to a gentle simmer, and cook uncovered for 30–35 minutes, stirring often so the rice doesn’t stick.',
                'Ladle into warm bowls and top with crispy toasted garlic, sliced scallions, halved boiled eggs, and fresh calamansi on the side.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 4) * 1000),
        ],
        [
            'name' => 'Cardamom Brioche French Toast',
            'category' => 'Breakfast',
            'image_url' => 'assets/images/recipes/cardamom-brioche.svg',
            'ingredients' => [
                'Brioche bread (6 thick slices)',
                'Eggs (3 large)',
                'Heavy cream (1/2 cup)',
                'Whole milk (1/2 cup)',
                'Ground cardamom (1 tsp)',
                'Honey (2 tbsp)',
                'Unsalted butter (2 tbsp)',
                'Vanilla extract (1 tsp)',
            ],
            'instructions' => [
                'Whisk together eggs, heavy cream, milk, ground cardamom, vanilla extract, and 1 tablespoon of honey in a shallow baking dish.',
                'Soak each brioche slice for 20 seconds per side so the custard absorbs without making the bread soggy.',
                'Melt butter in a cast-iron skillet over medium-low heat. Cook soaked slices for 3–4 minutes per side until deeply golden.',
                'Serve immediately drizzled with remaining honey and a pinch of flaky salt.',
            ],
            'createdAt' => new \MongoDB\BSON\UTCDateTime(($now - 3600 * 2) * 1000),
        ],
    ];
}

function getLegacyReplacedRecipeNames(): array
{
    return [
        'Roasted Tomato & Garlic Orzo',
        'White Bean & Rosemary Skillet',
        'Brown Butter Pear Galette',
        'Creamy Roasted Carrot & Ginger Soup',
        'Spiced Chickpea & Herb Flatbread',
    ];
}

function seedRecipesIfEmpty(RecipeDatabase $db): int
{
    if ($db->existsAnyByName(getLegacyReplacedRecipeNames())) {
        refreshSeedRecipes($db);
        return count(getSampleRecipes());
    }
    if ($db->count() > 0) {
        return 0;
    }
    return $db->insertMany(getSampleRecipes());
}

/**
 * Remove legacy replaced sample recipes and upsert all current sample recipes without duplicates.
 */
function refreshSeedRecipes(RecipeDatabase $db): array
{
    $removed = $db->deleteByNames(getLegacyReplacedRecipeNames());
    $samples = getSampleRecipes();
    foreach ($samples as $recipe) {
        $db->upsertByName($recipe);
    }
    return [
        'removedLegacy' => $removed,
        'upserted' => count($samples),
        'total' => $db->count(),
    ];
}

// Allow running directly from CLI: php includes/seed.php [--refresh]
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    try {
        $db = getRecipeDb();
        $isRefresh = in_array('--refresh', $argv ?? [], true);

        if ($isRefresh) {
            $summary = refreshSeedRecipes($db);
            echo "Refreshed {$summary['upserted']} recipes in {$db->getNamespace()} (removed {$summary['removedLegacy']} legacy samples; total: {$summary['total']}).\n";
        } else {
            $inserted = seedRecipesIfEmpty($db);
            if ($inserted > 0) {
                echo "Seeded {$inserted} recipes into {$db->getNamespace()}.\n";
            } else {
                echo "Collection {$db->getNamespace()} already contains {$db->count()} recipes. Run with --refresh to update sample recipes.\n";
            }
        }
    } catch (\Throwable $e) {
        fwrite(STDERR, "Seed failed: {$e->getMessage()}\n");
        exit(1);
    }
}
