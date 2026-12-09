<?php
declare(strict_types=1);
?>
<footer class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low mt-gutter-xl">
  <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin py-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
    <p>Hearth &amp; Pantry &mdash; Warm, uncluttered kitchen recipe library.</p>
    <p class="font-mono text-label-sm text-light-outline dark:text-dark-outline">Group 6</p>
  </div>
</footer>
</div>

<script>
  (function () {
    const FALLBACK_IMAGE = 'assets/images/recipes/placeholder.svg';
    const state = {
      allRecipes: window.__INITIAL_RECIPES__ || [],
      recipes: window.__INITIAL_RECIPES__ || [],
      search: window.__INITIAL_FILTERS__?.q || '',
      category: window.__INITIAL_FILTERS__?.category || 'All',
      pantryTerms: window.__INITIAL_FILTERS__?.ingredients || [],
      liveIngredient: '',
      newlyAddedId: null,
      pendingDeleteId: null,
      activeDetailId: null,
    };

    const gridEl = document.getElementById('recipe-grid');
    const emptyStateEl = document.getElementById('empty-state');
    const countLabelEl = document.getElementById('recipe-count-label');
    const searchInputEl = document.getElementById('search-name-input');
    const ingredientInputEl = document.getElementById('pantry-ingredient-input');
    const ingredientAddForm = document.getElementById('pantry-add-form');
    const activeChipsEl = document.getElementById('active-pantry-chips');
    const categoryTabsEl = document.getElementById('category-tabs');
    const categorySelectEl = document.getElementById('category-filter-select');
    const clearAllFiltersBtn = document.getElementById('clear-all-filters-btn');
    const emptyClearBtn = document.getElementById('empty-clear-btn');

    const detailModal = document.getElementById('recipe-detail-modal');
    const formModal = document.getElementById('recipe-form-modal');
    const deleteModal = document.getElementById('delete-confirm-modal');
    const recipeForm = document.getElementById('recipe-form');
    const toastBanner = document.getElementById('toast-banner');

    function showToast(message, isError = false) {
      if (!toastBanner) return;
      toastBanner.textContent = message;
      toastBanner.classList.remove('hidden', 'bg-light-error', 'text-light-on-error');
      if (isError) {
        toastBanner.classList.add('bg-light-error', 'text-light-on-error');
      }
      setTimeout(() => {
        toastBanner.classList.add('hidden');
      }, 3200);
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    // Theme Toggle
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const themeToggleIcon = document.getElementById('theme-toggle-icon');
    function syncThemeIcon() {
      const isDark = document.documentElement.classList.contains('dark');
      if (themeToggleIcon) {
        themeToggleIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
      }
    }
    syncThemeIcon();
    themeToggleBtn?.addEventListener('click', () => {
      document.documentElement.classList.toggle('dark');
      const isDark = document.documentElement.classList.contains('dark');
      localStorage.setItem('hp-theme', isDark ? 'dark' : 'light');
      syncThemeIcon();
    });

    // Dialog close buttons
    document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-close-dialog');
        document.getElementById(id)?.close();
      });
    });

    function getEffectivePantryTerms() {
      const liveTerms = (state.liveIngredient || '')
        .split(',')
        .map((t) => t.trim().toLowerCase())
        .filter(Boolean);
      const combined = [...state.pantryTerms];
      for (const t of liveTerms) {
        if (!combined.includes(t)) combined.push(t);
      }
      return combined;
    }

    function filterRecipesLocally() {
      const q = state.search.trim().toLowerCase();
      const cat = (state.category || 'All').trim().toLowerCase();
      const terms = getEffectivePantryTerms();
      const hasPantry = terms.length > 0;

      const filtered = [];
      for (const recipe of state.allRecipes) {
        const name = String(recipe.name || '');
        const recCat = String(recipe.category || '').toLowerCase();
        const ingredients = Array.isArray(recipe.ingredients) ? recipe.ingredients : [];

        if (cat !== '' && cat !== 'all' && recCat !== cat) continue;

        if (q !== '') {
          const inName = name.toLowerCase().includes(q);
          const inIng = ingredients.some((ing) => String(ing).toLowerCase().includes(q));
          if (!inName && !inIng) continue;
        }

        const matched = [];
        const missing = [];
        for (const ing of ingredients) {
          const ingStr = String(ing);
          const isMatch = hasPantry && terms.some((t) => ingStr.toLowerCase().includes(t));
          if (isMatch) matched.push(ingStr);
          else missing.push(ingStr);
        }

        if (hasPantry && matched.length === 0) continue;

        const total = ingredients.length;
        filtered.push({
          ...recipe,
          matchedIngredients: matched,
          missingIngredients: missing,
          matchedCount: matched.length,
          missingCount: missing.length,
          matchPercent: total > 0 ? Math.round((matched.length / total) * 100) : 0,
        });
      }

      if (hasPantry) {
        filtered.sort((a, b) => (b.matchPercent - a.matchPercent) || (b.matchedCount - a.matchedCount));
      }
      return filtered;
    }

    // Filter immediately on client, then sync with PHP/MongoDB API
    async function refreshRecipes(reloadAll = false) {
      if (!reloadAll && state.allRecipes.length > 0) {
        state.recipes = filterRecipesLocally();
        renderActiveChips();
        renderCategoryControls();
        renderRecipes();
      }

      const params = new URLSearchParams();
      const effectiveTerms = getEffectivePantryTerms();
      if (state.search.trim()) params.set('q', state.search.trim());
      if (state.category && state.category !== 'All') params.set('category', state.category);
      if (effectiveTerms.length > 0) params.set('ingredients', effectiveTerms.join(','));

      const url = '/api/read.php' + (params.toString() ? '?' + params.toString() : '');
      try {
        const res = await fetch(url);
        const data = await res.json();
        if (!res.ok || !data.ok) {
          if (state.allRecipes.length === 0) {
            showToast(data.error || 'Failed to load recipes.', true);
          }
          return;
        }
        state.recipes = data.recipes || [];
        if (!state.search.trim() && (!state.category || state.category === 'All') && effectiveTerms.length === 0) {
          state.allRecipes = state.recipes;
        }
        renderActiveChips();
        renderCategoryControls();
        renderRecipes();
      } catch (err) {
        if (state.allRecipes.length === 0) {
          showToast('Network error while loading recipes.', true);
        }
      }
    }

    function renderActiveChips() {
      if (!activeChipsEl) return;
      if (state.pantryTerms.length === 0) {
        activeChipsEl.innerHTML = '';
        activeChipsEl.classList.add('hidden');
        return;
      }
      activeChipsEl.classList.remove('hidden');
      activeChipsEl.innerHTML = state.pantryTerms
        .map(
          (term) => `
          <span class="inline-flex items-center gap-1.5 pl-3 pr-2 py-1.5 rounded-full bg-light-surface-variant dark:bg-dark-surface-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-md border border-light-primary/30 dark:border-dark-primary/30">
            <span>${escapeHtml(term)}</span>
            <button
              type="button"
              data-remove-term="${escapeHtml(term)}"
              aria-label="Remove ${escapeHtml(term)}"
              class="w-5 h-5 rounded-full inline-flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change"
            >
              <span class="material-symbols-outlined text-[14px]" aria-hidden="true">close</span>
            </button>
          </span>
        `
        )
        .join('');

      activeChipsEl.querySelectorAll('[data-remove-term]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const term = btn.getAttribute('data-remove-term');
          state.pantryTerms = state.pantryTerms.filter((t) => t !== term);
          refreshRecipes();
        });
      });
    }

    function renderCategoryControls() {
      if (categorySelectEl) {
        categorySelectEl.value = state.category || 'All';
      }
      if (!categoryTabsEl) return;
      categoryTabsEl.querySelectorAll('[data-category]').forEach((btn) => {
        const cat = btn.getAttribute('data-category');
        const active = cat === state.category;
        btn.className = active
          ? 'px-3.5 py-1.5 rounded-full bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-md transition-colors duration-state-change'
          : 'px-3.5 py-1.5 rounded-full border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-lowest dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant hover:border-light-primary hover:text-light-primary font-label text-label-md transition-colors duration-state-change';
      });
    }

    function renderRecipes() {
      if (!gridEl || !emptyStateEl) return;
      const hasPantry = getEffectivePantryTerms().length > 0;
      const count = state.recipes.length;

      if (countLabelEl) {
        countLabelEl.textContent = `Showing ${count} ${count === 1 ? 'recipe' : 'recipes'}`;
      }

      if (count === 0) {
        gridEl.innerHTML = '';
        gridEl.classList.add('hidden');
        emptyStateEl.classList.remove('hidden');
        emptyStateEl.classList.add('flex');
        return;
      }

      emptyStateEl.classList.add('hidden');
      emptyStateEl.classList.remove('flex');
      gridEl.classList.remove('hidden');

      gridEl.innerHTML = state.recipes
        .map((recipe, idx) => {
          const id = escapeHtml(recipe._id);
          const name = escapeHtml(recipe.name);
          const category = escapeHtml(recipe.category);
          const imageUrl = escapeHtml((recipe.image_url || recipe.image || '').trim() || FALLBACK_IMAGE);
          const ingredients = Array.isArray(recipe.ingredients) ? recipe.ingredients : [];
          const instructions = Array.isArray(recipe.instructions) ? recipe.instructions : [];
          const matched = Array.isArray(recipe.matchedIngredients) ? recipe.matchedIngredients : [];
          const missing = Array.isArray(recipe.missingIngredients) ? recipe.missingIngredients : [];
          const isNew = state.newlyAddedId && state.newlyAddedId === recipe._id;
          const isSearchActive = state.search.trim() !== '' || hasPantry;

          const matchHtml = hasPantry
            ? `
              <div class="mt-2 pt-2.5 border-t border-light-surface-container dark:border-dark-surface-container space-y-1.5">
                <div class="flex items-center justify-between text-label-sm font-label">
                  <span class="text-success dark:text-emerald-300">
                    ${matched.length} of ${ingredients.length} ingredients matched
                  </span>
                  <span class="font-mono text-light-outline dark:text-dark-outline">${recipe.matchPercent ?? 0}%</span>
                </div>
                <div class="w-full h-1.5 rounded-full bg-light-surface-container dark:bg-dark-surface-container overflow-hidden">
                  <div class="h-full rounded-full bg-success dark:bg-emerald-400 transition-all duration-300 ease-out" style="width: ${recipe.matchPercent ?? 0}%"></div>
                </div>
                ${
                  matched.length > 0
                    ? `<p class="text-body-sm text-success dark:text-emerald-300 truncate"><strong>Have:</strong> ${matched.map(escapeHtml).join(', ')}</p>`
                    : ''
                }
                ${
                  missing.length > 0
                    ? `<p class="text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate"><strong>Missing:</strong> ${missing.map(escapeHtml).join(', ')}</p>`
                    : `<p class="text-body-sm text-success dark:text-emerald-300 font-medium">All ingredients on hand!</p>`
                }
              </div>
            `
            : `<p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant line-clamp-2">${ingredients.map(escapeHtml).join(', ')}</p>`;

          const cardAnimClass = isNew ? 'card-new border-light-primary dark:border-dark-primary' : 'card-enter';
          const searchHighlightClass = !isNew && isSearchActive ? 'ring-1 ring-light-primary/20 dark:ring-dark-primary/20' : '';

          return `
            <article
              data-recipe-id="${id}"
              style="--card-index: ${idx}"
              class="group/card h-full bg-light-surface-container-lowest dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant rounded-lg overflow-hidden flex flex-col recipe-card-hover hover:border-light-primary dark:hover:border-dark-primary ${cardAnimClass} ${searchHighlightClass}"
            >
              <!-- Fixed Aspect Ratio Card Image Holder -->
              <button
                type="button"
                data-action="view"
                data-id="${id}"
                aria-label="View ${name}"
                class="block aspect-[16/10] w-full bg-light-surface-container dark:bg-dark-surface-container overflow-hidden shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
              >
                <img
                  src="${imageUrl}"
                  alt="${name}"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover/card:scale-[1.03]"
                  onerror="this.onerror=null;this.src='${FALLBACK_IMAGE}';"
                />
              </button>

              <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                <header class="flex items-start justify-between gap-gutter-sm">
                  <span class="inline-flex px-2.5 py-0.5 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container text-light-secondary dark:text-dark-secondary font-label text-label-sm">
                    ${category}
                  </span>
                  <div class="flex items-center gap-1 shrink-0">
                    <button
                      type="button"
                      data-action="edit"
                      data-id="${id}"
                      aria-label="Edit ${name}"
                      class="w-8 h-8 rounded inline-flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container hover:text-light-on-surface transition-colors duration-state-change"
                    >
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                    </button>
                    <button
                      type="button"
                      data-action="delete"
                      data-id="${id}"
                      aria-label="Delete ${name}"
                      class="w-8 h-8 rounded inline-flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-error-container hover:text-light-error dark:hover:bg-dark-error-container dark:hover:text-dark-error transition-colors duration-state-change"
                    >
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                  </div>
                </header>

                <h3 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">
                  <button type="button" data-action="view" data-id="${id}" class="text-left hover:text-light-primary dark:hover:text-dark-primary transition-colors duration-state-change">
                    ${name}
                  </button>
                </h3>

                ${matchHtml}
              </div>

              <footer class="px-gutter-lg pb-gutter-lg pt-3 flex items-center justify-between border-t border-light-surface-container dark:border-dark-surface-container">
                <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                  ${ingredients.length} ingredients &middot; ${instructions.length} steps
                </span>
                <button
                  type="button"
                  data-action="view"
                  data-id="${id}"
                  class="font-label text-label-md text-light-primary dark:text-dark-primary hover:underline"
                >
                  View recipe &rarr;
                </button>
              </footer>
            </article>
          `;
        })
        .join('');

      gridEl.querySelectorAll('[data-action="view"]').forEach((el) => {
        el.addEventListener('click', () => openDetailModal(el.getAttribute('data-id')));
      });
      gridEl.querySelectorAll('[data-action="edit"]').forEach((el) => {
        el.addEventListener('click', () => openEditModal(el.getAttribute('data-id')));
      });
      gridEl.querySelectorAll('[data-action="delete"]').forEach((el) => {
        el.addEventListener('click', () => openDeleteModal(el.getAttribute('data-id')));
      });
    }

    function openDetailModal(id) {
      const recipe = state.recipes.find((r) => r._id === id);
      if (!recipe || !detailModal) return;
      state.activeDetailId = id;

      document.getElementById('detail-modal-category').textContent = recipe.category;
      document.getElementById('detail-modal-title').textContent = recipe.name;

      const detailImg = document.getElementById('detail-modal-image');
      if (detailImg) {
        detailImg.src = (recipe.image_url || recipe.image || '').trim() || FALLBACK_IMAGE;
        detailImg.alt = recipe.name;
      }

      const createdStr = recipe.createdAt ? new Date(recipe.createdAt).toLocaleDateString() : '';
      document.getElementById('detail-modal-meta').textContent =
        `${recipe.ingredients.length} ingredients · ${recipe.instructions.length} steps` +
        (createdStr ? ` · Added ${createdStr}` : '');

      const matchBadge = document.getElementById('detail-modal-match-badge');
      if (state.pantryTerms.length > 0) {
        matchBadge.textContent = `${recipe.matchedCount ?? 0}/${recipe.ingredients.length} pantry match (${recipe.matchPercent ?? 0}%)`;
        matchBadge.classList.remove('hidden');
      } else {
        matchBadge.classList.add('hidden');
      }

      const matchedSet = new Set(recipe.matchedIngredients || []);
      const ingredientsUl = document.getElementById('detail-modal-ingredients');
      ingredientsUl.innerHTML = (recipe.ingredients || [])
        .map((ing, idx) => {
          const isMatched = state.pantryTerms.length > 0 && matchedSet.has(ing);
          const isMissing = state.pantryTerms.length > 0 && !matchedSet.has(ing);
          const statusBadge = isMatched
            ? '<span class="ml-1.5 text-label-sm font-label text-success dark:text-emerald-300">(Have)</span>'
            : isMissing
              ? '<span class="ml-1.5 text-label-sm font-label text-light-outline dark:text-dark-outline">(Need)</span>'
              : '';
          return `
            <li class="flex items-start gap-2.5">
              <input
                type="checkbox"
                id="ing-check-${idx}"
                class="mt-1 h-4 w-4 rounded border-light-outline text-light-primary focus:ring-light-primary"
              />
              <label for="ing-check-${idx}" class="cursor-pointer text-light-on-surface dark:text-dark-on-surface">
                ${escapeHtml(ing)}${statusBadge}
              </label>
            </li>
          `;
        })
        .join('');

      const stepsOl = document.getElementById('detail-modal-instructions');
      stepsOl.innerHTML = (recipe.instructions || [])
        .map(
          (step, idx) => `
          <li class="flex items-start gap-3">
            <span class="font-mono text-mono-sm w-7 h-7 shrink-0 rounded-full bg-light-surface-container dark:bg-dark-surface-container text-light-primary dark:text-dark-primary inline-flex items-center justify-center">
              ${String(idx + 1).padStart(2, '0')}
            </span>
            <p class="text-body-lg text-light-on-surface dark:text-dark-on-surface">
              ${escapeHtml(step)}
            </p>
          </li>
        `
        )
        .join('');

      detailModal.showModal();
    }

    document.getElementById('detail-edit-btn')?.addEventListener('click', () => {
      if (!state.activeDetailId) return;
      detailModal.close();
      openEditModal(state.activeDetailId);
    });

    document.getElementById('detail-delete-btn')?.addEventListener('click', () => {
      if (!state.activeDetailId) return;
      detailModal.close();
      openDeleteModal(state.activeDetailId);
    });

    function openAddModal() {
      if (!formModal || !recipeForm) return;
      recipeForm.reset();
      document.getElementById('form-recipe-id').value = '';
      document.getElementById('form-recipe-image').value = '';
      document.getElementById('form-modal-title').textContent = 'Add New Recipe';
      document.getElementById('form-submit-btn').textContent = 'Save Recipe';
      document.getElementById('form-error-banner').classList.add('hidden');
      formModal.showModal();
    }

    function openEditModal(id) {
      const recipe = state.recipes.find((r) => r._id === id);
      if (!recipe || !formModal || !recipeForm) return;
      document.getElementById('form-recipe-id').value = recipe._id;
      document.getElementById('form-recipe-name').value = recipe.name;
      document.getElementById('form-recipe-category').value = recipe.category;
      document.getElementById('form-recipe-image').value = recipe.image_url || recipe.image || '';
      document.getElementById('form-recipe-ingredients').value = (recipe.ingredients || []).join('\n');
      document.getElementById('form-recipe-instructions').value = (recipe.instructions || []).join('\n');
      document.getElementById('form-modal-title').textContent = 'Edit Recipe';
      document.getElementById('form-submit-btn').textContent = 'Update Recipe';
      document.getElementById('form-error-banner').classList.add('hidden');
      formModal.showModal();
    }

    function openDeleteModal(id) {
      const recipe = state.recipes.find((r) => r._id === id);
      if (!recipe || !deleteModal) return;
      state.pendingDeleteId = id;
      document.getElementById('delete-recipe-name').textContent = recipe.name;
      deleteModal.showModal();
    }

    document.getElementById('open-add-modal-btn')?.addEventListener('click', openAddModal);
    document.getElementById('empty-add-btn')?.addEventListener('click', openAddModal);

    // Save (Create / Update)
    recipeForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const errorBanner = document.getElementById('form-error-banner');
      errorBanner.classList.add('hidden');

      const id = document.getElementById('form-recipe-id').value.trim();
      const payload = {
        id,
        name: document.getElementById('form-recipe-name').value.trim(),
        category: document.getElementById('form-recipe-category').value.trim(),
        image_url: document.getElementById('form-recipe-image').value.trim(),
        ingredients: document.getElementById('form-recipe-ingredients').value,
        instructions: document.getElementById('form-recipe-instructions').value,
      };

      const endpoint = id ? '/api/update.php' : '/api/create.php';
      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          errorBanner.textContent = data.error || 'Could not save recipe.';
          errorBanner.classList.remove('hidden');
          return;
        }
        formModal.close();
        state.newlyAddedId = !id && data.id ? data.id : null;
        showToast(data.message || (id ? 'Recipe updated.' : 'Recipe saved.'));
        try {
          const allRes = await fetch('/api/read.php');
          const allData = await allRes.json();
          if (allRes.ok && allData.ok) state.allRecipes = allData.recipes || [];
        } catch (_) {}
        await refreshRecipes(true);
        if (state.newlyAddedId) {
          setTimeout(() => { state.newlyAddedId = null; }, 1400);
        }
      } catch (err) {
        errorBanner.textContent = 'Network error while saving recipe.';
        errorBanner.classList.remove('hidden');
      }
    });

    // Confirm Delete (with smooth card exit animation)
    document.getElementById('confirm-delete-btn')?.addEventListener('click', async () => {
      if (!state.pendingDeleteId) return;
      const targetId = state.pendingDeleteId;
      try {
        const res = await fetch('/api/delete.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: targetId }),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          showToast(data.error || 'Could not delete recipe.', true);
          return;
        }
        deleteModal.close();
        state.pendingDeleteId = null;
        showToast(data.message || 'Recipe deleted.');

        const cardEl = gridEl?.querySelector(`[data-recipe-id="${CSS.escape(targetId)}"]`);
        if (cardEl) {
          cardEl.classList.remove('card-enter', 'card-new');
          cardEl.classList.add('card-exit');
          await new Promise((resolve) => setTimeout(resolve, 180));
        }

        state.allRecipes = state.allRecipes.filter((r) => r._id !== targetId);
        state.recipes = state.recipes.filter((r) => r._id !== targetId);
        renderRecipes();

        try {
          const allRes = await fetch('/api/read.php');
          const allData = await allRes.json();
          if (allRes.ok && allData.ok) state.allRecipes = allData.recipes || [];
        } catch (_) {}
      } catch (err) {
        showToast('Network error while deleting recipe.', true);
      }
    });

    // Search by Name (instant local filter + debounced API sync)
    let searchTimer = null;
    function handleSearchChange() {
      state.search = searchInputEl?.value || '';
      clearTimeout(searchTimer);
      state.recipes = filterRecipesLocally();
      renderRecipes();
      searchTimer = setTimeout(() => {
        refreshRecipes();
      }, 220);
    }
    searchInputEl?.addEventListener('input', handleSearchChange);
    searchInputEl?.addEventListener('search', handleSearchChange);
    searchInputEl?.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        clearTimeout(searchTimer);
        state.search = searchInputEl.value;
        refreshRecipes();
      }
    });

    function addPantryTerm(raw) {
      const parts = String(raw || '')
        .split(',')
        .map((s) => s.trim().toLowerCase())
        .filter(Boolean);
      if (parts.length === 0) return;

      let added = false;
      for (const clean of parts) {
        if (!state.pantryTerms.includes(clean)) {
          state.pantryTerms.push(clean);
          added = true;
        }
      }
      state.liveIngredient = '';
      if (added) {
        refreshRecipes();
      }
    }

    let ingredientTimer = null;
    ingredientInputEl?.addEventListener('input', () => {
      state.liveIngredient = ingredientInputEl.value;
      clearTimeout(ingredientTimer);
      state.recipes = filterRecipesLocally();
      renderRecipes();
      ingredientTimer = setTimeout(() => {
        refreshRecipes();
      }, 220);
    });

    ingredientAddForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!ingredientInputEl) return;
      clearTimeout(ingredientTimer);
      addPantryTerm(ingredientInputEl.value);
      ingredientInputEl.value = '';
    });

    document.querySelectorAll('[data-quick-ingredient]').forEach((btn) => {
      btn.addEventListener('click', () => {
        addPantryTerm(btn.getAttribute('data-quick-ingredient') || '');
      });
    });

    categoryTabsEl?.querySelectorAll('[data-category]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.category = btn.getAttribute('data-category') || 'All';
        refreshRecipes();
      });
    });

    categorySelectEl?.addEventListener('change', () => {
      state.category = categorySelectEl.value || 'All';
      refreshRecipes();
    });

    function clearAllFilters() {
      state.search = '';
      state.category = 'All';
      state.pantryTerms = [];
      state.liveIngredient = '';
      if (searchInputEl) searchInputEl.value = '';
      if (ingredientInputEl) ingredientInputEl.value = '';
      refreshRecipes();
    }

    clearAllFiltersBtn?.addEventListener('click', clearAllFilters);
    emptyClearBtn?.addEventListener('click', clearAllFilters);

    // Initial render
    renderActiveChips();
    renderCategoryControls();
    renderRecipes();
  })();
</script>
</body>
</html>
