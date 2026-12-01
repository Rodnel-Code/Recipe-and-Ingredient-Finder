<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/seed.php';

$dbError = null;
$recipes = [];
$searchQuery = trim((string) ($_GET['q'] ?? ''));
$selectedCategory = trim((string) ($_GET['category'] ?? 'All'));
$pantryTerms = parseIngredientTerms($_GET['ingredients'] ?? '');

try {
    $db = getRecipeDb();
    seedRecipesIfEmpty($db);
    $allRecipes = $db->findAll([], ['sort' => ['createdAt' => -1]]);
    $recipes = filterAndScoreRecipes($allRecipes, $searchQuery, $selectedCategory, $pantryTerms);
} catch (\Throwable $e) {
    $dbError = $e->getMessage();
}

$quickPantryStaples = ['Garlic', 'Soy Sauce', 'Ginger', 'Coconut Milk', 'Saba Banana', 'Brown Sugar', 'Pork Belly', 'Calamansi'];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md sm:px-page-margin py-gutter-lg sm:py-gutter-xl flex flex-col gap-gutter-lg sm:gap-gutter-xl">

  <!-- Hero & Ingredient Finder Panel -->
  <section aria-labelledby="library-heading" class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs max-w-2xl">
      <h1 id="library-heading" class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-surface dark:text-dark-on-surface">
        Cook with what&rsquo;s already in your pantry
      </h1>
      <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
        Search your personal recipe library by dish name, browse by meal category, or add ingredients you have on hand to see matched and missing ingredients.
      </p>
    </div>

    <?php if ($dbError !== null): ?>
      <div
        role="alert"
        class="rounded-lg border border-light-error/40 bg-light-error-container dark:bg-dark-error-container text-light-on-error-container dark:text-dark-on-error-container p-gutter-md"
      >
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-[22px] shrink-0 mt-0.5" aria-hidden="true">error</span>
          <div class="space-y-1 text-body-sm">
            <p class="font-semibold">MongoDB Connection Required</p>
            <p><?= e($dbError) ?></p>
            <p class="opacity-90">
              Ensure MongoDB is running on <code class="font-mono">mongodb://127.0.0.1:27017</code> (or set <code class="font-mono">MONGODB_URI</code>) and the PHP <code class="font-mono">mongodb</code> extension is enabled. See <code class="font-mono">README.md</code> for setup steps.
            </p>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Prominent Search & Pantry Filter Card (Stitch Pattern) -->
    <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant rounded-lg p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
        <!-- Recipe Name Search -->
        <div class="lg:col-span-5">
          <label for="search-name-input" class="sr-only">Search recipes by name</label>
          <div class="flex items-center w-full h-full bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant rounded px-gutter-md py-2.5 focus-within:border-light-primary focus-within:ring-2 focus-within:ring-light-primary/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant dark:text-dark-on-surface-variant mr-gutter-sm shrink-0" aria-hidden="true">search</span>
            <input
              id="search-name-input"
              type="search"
              value="<?= e($searchQuery) ?>"
              aria-label="Search recipes by name"
              placeholder="Search recipes by name..."
              class="w-full min-w-0 border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-variant dark:placeholder:text-dark-on-surface-variant focus:ring-0"
            />
          </div>
        </div>

        <!-- Pantry Ingredient Input -->
        <div class="lg:col-span-5">
          <label for="pantry-ingredient-input" class="sr-only">Add an ingredient you have</label>
          <form
            id="pantry-add-form"
            role="search"
            class="flex items-center w-full h-full bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant rounded px-gutter-md py-2 focus-within:border-light-primary focus-within:ring-2 focus-within:ring-light-primary/20 transition-colors duration-state-change"
          >
            <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant dark:text-dark-on-surface-variant mr-gutter-sm shrink-0" aria-hidden="true">kitchen</span>
            <input
              id="pantry-ingredient-input"
              type="text"
              aria-label="Add an ingredient you have"
              placeholder="Add ingredient (e.g. garlic, tomatoes)..."
              class="w-full min-w-0 border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-on-surface-variant dark:placeholder:text-dark-on-surface-variant focus:ring-0"
            />
            <button
              type="submit"
              class="ml-gutter-sm px-3 py-1.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change shrink-0"
            >
              Add
            </button>
          </form>
        </div>

        <!-- Category Select -->
        <div class="lg:col-span-2">
          <label for="category-filter-select" class="sr-only">Filter by category</label>
          <select
            id="category-filter-select"
            aria-label="Filter recipes by category"
            class="w-full h-full bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant rounded px-gutter-md py-2.5 font-body text-body-md text-light-on-surface dark:text-dark-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 transition-colors duration-state-change"
          >
            <option value="All">All Categories</option>
            <?php foreach (RECIPE_CATEGORIES as $cat): ?>
              <option value="<?= e($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Pantry Staples & Active Ingredient Chips -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-surface-container dark:border-dark-surface-container">
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant mr-1">
            Available ingredients:
          </span>
          <div id="active-pantry-chips" class="flex flex-wrap items-center gap-gutter-sm hidden"></div>
          <div class="flex flex-wrap items-center gap-gutter-xs sm:gap-gutter-sm">
            <?php foreach ($quickPantryStaples as $staple): ?>
              <button
                type="button"
                data-quick-ingredient="<?= e($staple) ?>"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant font-label text-label-md transition-colors duration-state-change hover:border-light-primary hover:text-light-primary"
              >
                + <?= e($staple) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <button
          id="clear-all-filters-btn"
          type="button"
          class="self-start sm:self-auto shrink-0 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-md hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container transition-colors duration-state-change"
        >
          Clear Filters
        </button>
      </div>
    </div>
  </section>

  <!-- Category Pills & Recipe Grid Section -->
  <section aria-labelledby="saved-recipes-heading" class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
      <div class="flex flex-col sm:flex-row sm:items-baseline gap-2 sm:gap-gutter-md">
        <h2 id="saved-recipes-heading" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">
          Saved Recipes
        </h2>
        <p id="recipe-count-label" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
          Showing <?= count($recipes) ?> <?= count($recipes) === 1 ? 'recipe' : 'recipes' ?>
        </p>
      </div>

      <div id="category-tabs" class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Recipe categories">
        <button type="button" data-category="All" class="px-3.5 py-1.5 rounded-full">All</button>
        <?php foreach (RECIPE_CATEGORIES as $cat): ?>
          <button type="button" data-category="<?= e($cat) ?>" class="px-3.5 py-1.5 rounded-full">
            <?= e($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Responsive 3-column Recipe Grid -->
    <div id="recipe-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch"></div>

    <!-- Encouraging Empty State -->
    <div
      id="empty-state"
      class="hidden bg-light-surface-container-lowest dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant rounded-lg p-gutter-xl text-center flex-col items-center justify-center gap-gutter-md"
    >
      <span class="w-12 h-12 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container text-light-primary dark:text-dark-primary inline-flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">soup_kitchen</span>
      </span>
      <div class="flex flex-col gap-1 max-w-md">
        <h3 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">
          No matching recipes found
        </h3>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
          Try removing an ingredient chip, switching categories, or add a new dish to your kitchen library.
        </p>
      </div>
      <div class="flex flex-wrap items-center justify-center gap-gutter-sm">
        <button
          id="empty-clear-btn"
          type="button"
          class="px-gutter-lg py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change"
        >
          Show All Recipes
        </button>
        <button
          id="empty-add-btn"
          type="button"
          class="px-gutter-lg py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change"
        >
          Add Recipe
        </button>
      </div>
    </div>
  </section>

</main>

<script>
  window.__INITIAL_RECIPES__ = <?= json_encode($recipes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
  window.__INITIAL_FILTERS__ = <?= json_encode([
      'q' => $searchQuery,
      'category' => $selectedCategory ?: 'All',
      'ingredients' => $pantryTerms,
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
</script>

<?php
require __DIR__ . '/partials/modals.php';
require __DIR__ . '/partials/footer.php';
