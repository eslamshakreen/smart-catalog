# Smart Catalog – Laravel × AI (Day 1) Pack (MySQL)

This pack contains **drop-in files** to add AI-powered text generation (Arabic product descriptions + quick summarize) to a fresh Laravel app using **MySQL**.

> Target: Laravel 10/11, PHP 8.2+, MySQL 8.x (or MariaDB 10.5+), Composer.

---

## 1) Create a fresh Laravel project
```bash
composer create-project laravel/laravel smart-catalog
cd smart-catalog
```

## 2) Configure MySQL in `.env`
Update these keys to match your local DB:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_catalog
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database (MySQL shell or GUI):
```sql
CREATE DATABASE smart_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 3) Copy the pack files
Unzip the provided `smart-catalog-pack.zip` and copy its contents into your project root **overwriting when needed**:

- `app/Services/AiClientService.php`
- `app/Http/Controllers/ProductAiController.php`
- `app/Models/Product.php`
- `resources/views/products/index.blade.php`
- `database/migrations/2025_09_10_000000_create_products_table.php`
- `routes/web.php` (if you already have routes, merge the 3 lines from this file or the snippet below)
- `.env.mysql.example` (reference only)

If you prefer to **merge routes** instead of replacing, add these lines to your existing `routes/web.php`:
```php
use App\Http\Controllers\ProductAiController;
Route::get('/products', [ProductAiController::class, 'index']);
Route::post('/products/{product}/generate-description', [ProductAiController::class, 'generate'])->name('products.generate');
```

## 4) Install dependencies & run migrations
```bash
composer install
php artisan key:generate
php artisan migrate
```

Seed a couple of products (optional):
```bash
php artisan tinker
>>> \App\Models\Product::create(['name' => 'Laptop XYZ']);
>>> \App\Models\Product::create(['name' => 'Phone ABC']);
>>> exit
```

## 5) Add your AI API key
In `.env` set:
```
AI_API_KEY=your_ai_key_here
AI_BASE_URL=https://api.openai.com/v1
```
> Works with OpenAI-style chat completions. If using a different provider with OpenAI-compatible API, keep the same base URL format.

## 6) Serve and test
```bash
php artisan serve
# Open http://127.0.0.1:8000/products
```
Click **"توليد وصف تلقائي"** to generate Arabic descriptions via AI.

---

## Files Overview

### app/Services/AiClientService.php
A small HTTP client that calls a Chat Completions endpoint and returns the generated text.

### app/Http/Controllers/ProductAiController.php
- `index()` displays products and their descriptions.
- `generate()` calls the AI client to generate a short Arabic description and saves it to DB.

### resources/views/products/index.blade.php
Minimal Blade page (RTL) to list products and trigger generation.

### database/migrations/2025_09_10_000000_create_products_table.php
Migration for a basic `products` table (id, name, description).

### routes/web.php
Registers two routes:
- `GET /products`
- `POST /products/{product}/generate-description`

---

## Troubleshooting

- **401 Unauthorized**: invalid `AI_API_KEY`. Re-check key and provider.
- **cURL error / timeout**: verify internet/connectivity; try increasing `Http::timeout(30)`.
- **500 errors**: check `storage/logs/laravel.log`.
- **Language not Arabic**: the service forces Arabic in system prompt; you can make it stricter by adding “Always answer in Arabic” to the prompt.

---

## Optional: Summarize Text
To add a quick “summarize textarea” under each product as a mini-exercise, duplicate the form and post to a new route invoking `AiClientService::generateText()` with a summarization prompt.
