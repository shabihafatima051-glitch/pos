# Retail POS System

Complete point-of-sale app for a retail store — Laravel 13 + Blade + Tailwind +
Alpine.js + SQLite. No payment gateway, no external APIs, runs fully offline.

**Login:** `admin@pos.test` / `password` (admin) · `cashier@pos.test` / `password` (cashier)

---

## Run on another laptop — from a zip (keeping existing data)

**Prerequisites on the new laptop:**

- PHP 8.3+ with `sqlite3`, `pdo_sqlite`, `mbstring`, `xml`, `curl`,
  `openssl`, `fileinfo`, `gd` extensions
- Composer 2
- Node.js 22+ and npm
- Check versions first: `php -v` · `composer -V` · `node -v`

### Step 1 — Zip on this laptop

Zip the **whole** `laravel-app/` folder. Two things decide what the zip carries:

- `database/database.sqlite` — **include it to keep all your data** (products,
  sales, users, settings). Delete it only if the other laptop should start empty.
- `.env` — include it so the APP_KEY and settings travel too.
- You may delete `vendor/` and `node_modules/` to shrink the zip — step 3
  rebuilds them.

### Step 2 — Unzip on the other laptop

Extract anywhere, open a terminal inside `laravel-app/`.

### Step 3 — Install dependencies

```bash
composer install
npm install
```

### Step 4 — Environment

```bash
cp .env.example .env          # only if .env was NOT in the zip
php artisan key:generate      # only if you created a fresh .env
```

If `.env` came inside the zip, skip both commands — your key and config
already work as-is.

### Step 5 — Database

```bash
# If database.sqlite came in the zip — run ONLY this:
php artisan migrate           # applies any newer migrations, keeps your data

# If the zip had NO database file — build a fresh one instead:
touch database/database.sqlite      # Windows: create the empty file manually
php artisan migrate:fresh --seed
php artisan db:seed --class=DemoSeeder   # optional demo data
```

### Step 6 — Build & launch

```bash
npm run build
php artisan storage:link
php artisan serve               # → http://127.0.0.1:8000
```

Done — log in and everything (products, sales, shifts, settings) is exactly
as it was on the original laptop.

**Verify it's healthy:** `php artisan about` shows the app/env, and
`php artisan test --compact` should pass all 42 tests (tests use an
in-memory database, so they never touch your data).

### If uploads reject files over 2MB

PHP's default upload limit is 2M while the app allows 10MB. Either set
`upload_max_filesize=10M` and `post_max_size=12M` in `php.ini`, or serve with:

```bash
php -d upload_max_filesize=10M -d post_max_size=12M artisan serve
```

---

## Features

POS screen (barcode/SKU search, discounts, cash/card/mobile, change calc,
Enter/F2/Delete shortcuts) · held sales · sales history + printable receipts
(80mm/A4) + admin returns · products/categories/suppliers/customers ·
purchases with supplier balances · stock adjustments · expenses · shifts with
cash reconciliation · 10 reports · admin/cashier roles · live + server-side
validation.

## Other docs

- `PLATFORM-GUIDE.md` — how every module works, in plain language
- `REQUIREMENTS.md` — full functional spec
- `qa-tickets.md` — QA checklist (all phases verified)

## Common commands

```bash
php artisan test --compact     # 42 feature tests
vendor/bin/pint --dirty        # format PHP files
php artisan serve              # dev server
```
