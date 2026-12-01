# Hearth & Pantry — Recipe & Ingredient Finder

A calm, responsive Recipe & Ingredient Finder built with **PHP 8.x**, **MongoDB**, semantic **HTML5**, and **Tailwind CSS** using the **Hearth & Pantry** design system documented in [`DESIGN.md`](DESIGN.md).

## Project Structure

```text
recipe/
├── DESIGN.md              # Stitch design tokens (colors, typography, spacing, components)
├── README.md              # Setup and run instructions
├── composer.json          # Optional mongodb/mongodb library dependency
├── config/
│   └── db.php             # MongoDB connection (MongoDB\Client or native MongoDB\Driver\Manager)
├── includes/
│   ├── helpers.php        # Validation, sanitization, ingredient matching, JSON responses
│   └── seed.php           # Sample 6-recipe seed script (auto-runs when collection is empty)
├── api/
│   ├── read.php           # GET  - List/filter recipes or fetch a single recipe by id
│   ├── create.php         # POST - Create a new recipe
│   ├── update.php         # POST/PUT - Update an existing recipe
│   └── delete.php         # POST/DELETE - Delete a recipe
├── partials/
│   ├── head.php           # Semantic HTML5 <head>, Google Fonts, Tailwind theme config
│   ├── header.php         # Top navigation bar, theme toggle, Add Recipe button
│   ├── modals.php         # Recipe Detail modal, Add/Edit form modal, Delete confirmation
│   └── footer.php         # Footer and interactive client-side CRUD/filter JS
└── index.php              # Main Recipe Library & Ingredient Finder page
```

## Prerequisites & Windows Setup

1. **Install PHP 8.2+ (Thread-Safe or Non-Thread-Safe) and enable `ext-mongodb`:**
   - Download PHP 8.x for Windows from [windows.php.net](https://windows.php.net/download/) (or install via `winget install PHP.PHP.8.3`).
   - Download the matching `php_mongodb.dll` from [PECL mongodb](https://pecl.php.net/package/mongodb), place it in your PHP `ext/` folder, and enable it in `php.ini`:
     ```ini
     extension=mongodb
     ```
   - Verify with:
     ```powershell
     php -v
     php -m | Select-String mongodb
     ```

2. **Install & Start MongoDB:**
   - Install MongoDB Community Server via [mongodb.com](https://www.mongodb.com/try/download/community) or `winget install MongoDB.Server`.
   - Ensure the MongoDB service is running on `mongodb://127.0.0.1:27017` (or set `MONGODB_URI` and `MONGODB_DB` environment variables).

3. **(Optional) Install Composer dependencies:**
   - `config/db.php` works natively with `ext-mongodb` (`MongoDB\Driver\Manager`) out of the box, and also automatically uses `MongoDB\Client` if you install `mongodb/mongodb`:
     ```powershell
     composer install
     ```

## Running the Application

1. **(Optional) Pre-seed sample recipes:**
   The app automatically seeds 6 realistic recipes into `recipe_finder.recipes` on first load if the collection is empty, or you can run the seed script manually:
   ```powershell
   php includes/seed.php
   ```

2. **Start the PHP development server:**
   ```powershell
   php -S localhost:8000
   ```

3. **Open in your browser:**
   Visit `http://localhost:8000`

## Environment Variables (Optional)

| Variable | Default | Description |
| :--- | :--- | :--- |
| `MONGODB_URI` | `mongodb://127.0.0.1:27017` | MongoDB connection string |
| `MONGODB_DB` | `recipe_finder` | Target MongoDB database name |
