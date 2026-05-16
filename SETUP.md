# Product Inventory Manager — Setup Guide

## Requirements
- PHP 8.1 or higher
- Composer (https://getcomposer.org)
- Internet access (Bootstrap loads from CDN)

---

## Setup in 4 commands

```bash
# 1. Extract this zip, then enter the folder
cd product-inventory

# 2. Install Laravel dependencies
composer install

# 3. Generate the application key
php artisan key:generate

# 4. Start the development server
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser. That's it!

---

## No database configuration needed

This app stores all data in `storage/app/products.json` (a JSON flat file).
No database, no `.env` DB credentials, no migrations to run.

---

## Optional: Load demo data

```bash
php artisan db:seed --class=ProductSeeder
```

This adds 5 sample products to the JSON file so you can see the table populated immediately.

---

## Features

| Requirement | Status |
|---|---|
| Form: Product Name, Quantity in Stock, Price per Item | ✅ |
| Data saved to JSON file (`storage/app/products.json`) | ✅ |
| Table ordered by datetime submitted | ✅ |
| Columns: Name, Qty, Price, Datetime, Total Value | ✅ |
| Total Value = Quantity × Price per row | ✅ |
| Last row = Grand Total of all Total Values | ✅ |
| AJAX form submit (no page reload) | ✅ |
| Bootstrap 5 styling | ✅ |
| **Extra credit: Inline edit each row** | ✅ |
| **Extra credit: Delete each row** | ✅ |

---

## API Endpoints

| Method | URL | Description |
|---|---|---|
| GET | `/products` | Main page |
| GET | `/products/table` | Table partial (AJAX reload) |
| POST | `/products` | Add product |
| PUT | `/products/{id}` | Update product |
| DELETE | `/products/{id}` | Delete product |

---

## Project structure (custom files)

```
app/Http/Controllers/ProductController.php   ← All CRUD logic
routes/web.php                               ← Route definitions
resources/views/products/index.blade.php     ← Main page (form + layout)
resources/views/products/table.blade.php     ← Table partial (AJAX-reloaded)
storage/app/products.json                    ← JSON data store
database/migrations/...create_products.php  ← Reference schema (not required)
database/seeders/ProductSeeder.php           ← Optional demo data seeder
```
