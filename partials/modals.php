<?php
declare(strict_types=1);
?>

<!-- Recipe Detail Modal (Hero Image + 12-column Asymmetric Split) -->
<dialog
  id="recipe-detail-modal"
  aria-labelledby="detail-modal-title"
  class="w-[95vw] max-w-4xl rounded-xl bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant p-0 shadow-xl"
>
  <header class="px-gutter-md sm:px-gutter-xl pt-gutter-lg pb-gutter-md border-b border-light-surface-container dark:border-dark-surface-container flex items-start justify-between gap-gutter-md">
    <div class="flex flex-col gap-1.5 min-w-0">
      <div class="flex flex-wrap items-center gap-2">
        <span
          id="detail-modal-category"
          class="inline-flex px-3 py-0.5 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container text-light-secondary dark:text-dark-secondary font-label text-label-sm"
        ></span>
        <span
          id="detail-modal-match-badge"
          class="hidden inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-success/15 text-success dark:text-emerald-300 font-label text-label-sm"
        ></span>
      </div>
      <h2
        id="detail-modal-title"
        class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface dark:text-dark-on-surface"
      ></h2>
      <p
        id="detail-modal-meta"
        class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant"
      ></p>
    </div>

    <div class="flex items-center gap-1 shrink-0">
      <button
        id="detail-edit-btn"
        type="button"
        aria-label="Edit recipe"
        class="w-9 h-9 rounded inline-flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
      </button>
      <button
        id="detail-delete-btn"
        type="button"
        aria-label="Delete recipe"
        class="w-9 h-9 rounded inline-flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-error-container hover:text-light-error dark:hover:bg-dark-error-container dark:hover:text-dark-error transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
      </button>
      <button
        type="button"
        data-close-dialog="recipe-detail-modal"
        aria-label="Close recipe detail"
        class="w-9 h-9 rounded inline-flex items-center justify-center text-light-outline dark:text-dark-outline hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container hover:text-light-on-surface transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </div>
  </header>

  <div class="px-gutter-md sm:px-gutter-xl py-gutter-lg max-h-[75vh] overflow-y-auto space-y-gutter-lg">
    <!-- Fixed Aspect Ratio Recipe Detail Image Holder -->
    <div class="aspect-[16/10] max-h-72 w-full rounded-md overflow-hidden bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant/60 dark:border-dark-outline-variant">
      <img
        id="detail-modal-image"
        src="assets/images/recipes/placeholder.svg"
        alt="Recipe preview"
        class="w-full h-full object-cover"
        onerror="this.onerror=null;this.src='assets/images/recipes/placeholder.svg';"
      />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-start">
      <!-- Left 4 columns: Ingredient Checklist -->
      <section class="md:col-span-4 bg-light-surface-container-low dark:bg-dark-surface-container rounded-lg p-gutter-md border border-light-outline-variant/60 dark:border-dark-outline-variant">
        <h3 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface mb-3">
          Ingredients
        </h3>
        <ul id="detail-modal-ingredients" class="space-y-2.5 text-body-md"></ul>
      </section>

      <!-- Right 8 columns: Numbered Cooking Steps -->
      <section class="md:col-span-8">
        <h3 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface mb-3">
          Cooking Instructions
        </h3>
        <ol id="detail-modal-instructions" class="space-y-4"></ol>
      </section>
    </div>
  </div>
</dialog>

<!-- Add / Edit Recipe Modal -->
<dialog
  id="recipe-form-modal"
  aria-labelledby="form-modal-title"
  class="w-[95vw] max-w-2xl rounded-xl bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant p-0 shadow-xl"
>
  <form id="recipe-form" novalidate>
    <input type="hidden" id="form-recipe-id" name="id" value="" />

    <header class="px-gutter-md sm:px-gutter-xl pt-gutter-lg pb-gutter-md border-b border-light-surface-container dark:border-dark-surface-container flex items-start justify-between gap-gutter-md">
      <div>
        <h2
          id="form-modal-title"
          class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface"
        >
          Add New Recipe
        </h2>
        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">
          Save a favorite dish to your Hearth &amp; Pantry library.
        </p>
      </div>
      <button
        type="button"
        data-close-dialog="recipe-form-modal"
        aria-label="Close dialog"
        class="w-9 h-9 rounded inline-flex items-center justify-center text-light-outline dark:text-dark-outline hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container"
      >
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>

    <div class="px-gutter-md sm:px-gutter-xl py-gutter-lg space-y-4 max-h-[68vh] overflow-y-auto">
      <div
        id="form-error-banner"
        class="hidden rounded p-3 bg-light-error-container dark:bg-dark-error-container text-light-on-error-container dark:text-dark-on-error-container text-body-sm font-medium"
        role="alert"
      ></div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <div class="sm:col-span-2">
          <label for="form-recipe-name" class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface mb-1.5">
            Recipe Name
          </label>
          <input
            id="form-recipe-name"
            name="name"
            type="text"
            required
            placeholder="e.g., Roasted Tomato & Garlic Orzo"
            class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface px-3 py-2 text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
          />
        </div>

        <div>
          <label for="form-recipe-category" class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface mb-1.5">
            Category
          </label>
          <select
            id="form-recipe-category"
            name="category"
            required
            class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface px-3 py-2 text-body-md text-light-on-surface dark:text-dark-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
          >
            <?php foreach (RECIPE_CATEGORIES as $cat): ?>
              <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div>
        <label for="form-recipe-image" class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface mb-1.5">
          Image URL or Local Path <span class="text-light-outline dark:text-dark-outline font-normal">(optional)</span>
        </label>
        <input
          id="form-recipe-image"
          name="image_url"
          type="text"
          placeholder="assets/images/recipes/placeholder.svg or https://..."
          class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface px-3 py-2 text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
        />
        <p class="mt-1 font-body text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
          Leave blank to use <code class="font-mono">assets/images/recipes/placeholder.svg</code>.
        </p>
      </div>

      <div>
        <label for="form-recipe-ingredients" class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface mb-1.5">
          Ingredients <span class="text-light-outline dark:text-dark-outline font-normal">(one per line)</span>
        </label>
        <textarea
          id="form-recipe-ingredients"
          name="ingredients"
          rows="4"
          required
          placeholder="Cherry tomatoes (2 cups)&#10;Garlic (4 cloves, smashed)&#10;Orzo pasta (1.5 cups)&#10;Fresh basil (1/2 cup)"
          class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface px-3 py-2 text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
        ></textarea>
      </div>

      <div>
        <label for="form-recipe-instructions" class="block font-label text-label-md text-light-on-surface dark:text-dark-on-surface mb-1.5">
          Cooking Instructions <span class="text-light-outline dark:text-dark-outline font-normal">(one step per line)</span>
        </label>
        <textarea
          id="form-recipe-instructions"
          name="instructions"
          rows="4"
          required
          placeholder="Preheat the oven to 400°F (205°C).&#10;Toss cherry tomatoes and garlic with olive oil and roast for 20 minutes.&#10;Simmer orzo in vegetable broth until al dente, then fold in roasted tomatoes."
          class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface px-3 py-2 text-body-md text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20"
        ></textarea>
      </div>
    </div>

    <footer class="px-gutter-md sm:px-gutter-xl py-gutter-md bg-light-surface-container-low dark:bg-dark-surface-container border-t border-light-surface-container dark:border-dark-surface-container flex items-center justify-end gap-gutter-sm">
      <button
        type="button"
        data-close-dialog="recipe-form-modal"
        class="px-gutter-lg py-2.5 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change"
      >
        Cancel
      </button>
      <button
        id="form-submit-btn"
        type="submit"
        class="px-gutter-lg py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:bg-light-primary-container dark:hover:bg-dark-primary-container transition-colors duration-state-change"
      >
        Save Recipe
      </button>
    </footer>
  </form>
</dialog>

<!-- Delete Confirmation Alert Dialog -->
<dialog
  id="delete-confirm-modal"
  role="alertdialog"
  aria-labelledby="delete-modal-title"
  aria-describedby="delete-modal-body"
  class="w-[92vw] max-w-md rounded-xl bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant p-0 shadow-xl"
>
  <header class="px-gutter-lg pt-gutter-lg pb-gutter-sm">
    <h2 id="delete-modal-title" class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">
      Delete recipe?
    </h2>
  </header>

  <div id="delete-modal-body" class="px-gutter-lg pb-gutter-lg">
    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
      <strong id="delete-recipe-name" class="text-light-on-surface dark:text-dark-on-surface"></strong> will be permanently removed from your saved library.
    </p>
  </div>

  <footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low dark:bg-dark-surface-container border-t border-light-surface-container dark:border-dark-surface-container flex items-center justify-end gap-gutter-sm">
    <button
      type="button"
      data-close-dialog="delete-confirm-modal"
      class="px-gutter-md py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change"
    >
      Keep Recipe
    </button>
    <button
      id="confirm-delete-btn"
      type="button"
      class="px-gutter-md py-2 rounded bg-light-error dark:bg-dark-error text-light-on-error dark:text-dark-on-error font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change"
    >
      Delete
    </button>
  </footer>
</dialog>

<!-- Toast Notification -->
<div
  id="toast-banner"
  role="status"
  aria-live="polite"
  class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-lg px-4 py-3 bg-light-inverse-surface dark:bg-dark-inverse-surface text-light-inverse-on-surface dark:text-dark-inverse-on-surface font-label text-label-md font-medium shadow-lg"
></div>
