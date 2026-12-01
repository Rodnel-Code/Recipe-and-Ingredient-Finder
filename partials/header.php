<?php
declare(strict_types=1);
?>
<header class="sticky top-0 z-30 bg-light-surface dark:bg-dark-surface border-b border-light-outline-variant dark:border-dark-outline-variant">
  <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin h-20 flex items-center justify-between gap-gutter-sm sm:gap-gutter-md">
    <a href="/" class="flex items-center gap-gutter-sm min-w-0 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
      <span class="w-10 h-10 shrink-0 rounded-md bg-light-surface-container dark:bg-dark-surface-container flex items-center justify-center text-light-primary dark:text-dark-primary">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">skillet</span>
      </span>
      <div class="flex flex-col min-w-0">
        <span class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface leading-none truncate">
          Hearth &amp; Pantry
        </span>
        <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate">
          Recipe &amp; Ingredient Finder
        </span>
      </div>
    </a>

    <div class="flex items-center gap-gutter-sm shrink-0">
      <button
        id="theme-toggle-btn"
        type="button"
        aria-label="Toggle dark mode"
        class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container transition-colors duration-state-change"
      >
        <span class="material-symbols-outlined text-[18px]" id="theme-toggle-icon" aria-hidden="true">dark_mode</span>
      </button>

      <button
        id="open-add-modal-btn"
        type="button"
        class="inline-flex items-center justify-center gap-gutter-sm px-3.5 sm:px-gutter-lg py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
      >
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span class="whitespace-nowrap">Add Recipe</span>
      </button>
    </div>
  </div>
</header>
