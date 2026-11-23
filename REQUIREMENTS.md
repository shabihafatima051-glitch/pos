# Point of Sale (POS) System — Requirements Document

**Project:** Normal-Level Retail POS System (Semester Project)
**Stack:** Laravel 13 + PHP 8.4, Blade + Tailwind CSS + Alpine.js, Vite, SQLite (dev) / MySQL (optional)
**Version:** 1.1

---

## 1. Project Overview

A web-based Point of Sale system for a small/medium retail shop. The system manages
products, stock, customers, expenses and day-to-day sales through a fast billing (POS)
screen, and gives the owner clear reports to track business performance.

The UI must look and feel like a **professional commercial product** — modern,
fully responsive, consistent design system — not a default Bootstrap/CRUD look.

### Objectives

- Fast, simple billing screen for cashiers (usable on desktop + tablet)
- Accurate stock tracking (auto-deduct on sale, auto-add on purchase)
- Role-based access (Admin vs Cashier)
- Printable receipts/invoices
- Sales, inventory & expense reports
- Modern, polished UI/UX throughout

### Out of Scope (kept simple for semester level)

- Multi-branch / multi-store
- Online payment gateway integration (record payment method only)
- Barcode hardware integration (barcode field exists for manual entry/search)
- Accounting / ledgers / tax filing
- Loyalty/coupon engine (only flat or % per-sale discount)

---

## 2. Actors & Roles

| Role    | Description          | Access |
|---------|----------------------|--------|
| Admin   | Shop owner / manager | Everything |
| Cashier | Counter staff        | POS billing, own sales, customers, own shift, view products/stock |

Authorization rules:
- Cashiers **cannot**: manage users, create/edit/delete products/categories/suppliers, record purchases or expenses, return sales, change settings, or see cost/profit figures.
- Cashiers **can**: make sales, apply sale-level discount, hold/recall sales, view own sales, reprint receipts, manage customers, open/close their shift, see product list with stock quantity (no purchase cost).
- All destructive actions are **Admin-only** and use soft deletes / status flags — no hard deletes of financial records.

---

## 3. Module Breakdown

1. Authentication & User Management
2. Dashboard
3. Category Management
4. Product & Stock Management
5. Supplier Management
6. Purchase (Stock-In) Management
7. Customer Management
8. POS / Sales (Billing) — core module
9. Held Sales (Park & Resume)
10. Sales History, Invoices & Returns
11. Expense Management
12. Cash Drawer / Shift Management
13. Reports
14. Settings
15. User Profile

---

## 4. UI/UX & Design System

### 4.1 Look & Feel

Professional admin-dashboard aesthetic — think Stripe/Shopify POS quality:

- **Clean, airy layout:** generous whitespace, consistent 4/8px spacing scale, cards with subtle borders and soft shadows (no heavy drop shadows)
- **Sidebar navigation** (dark or light rail) with grouped links, active-state indicator, collapsible to icons on small screens
- **Top bar:** global search, store name, current user avatar + role badge, shift status indicator, logout
- **Typography:** a modern UI font stack — `Inter` or `Figtree` (Figtree ships with Laravel); base 14px, weights 400/500/600/700; tabular numerals for all money/qty columns so digits align
- **Border radius:** consistent — `rounded-lg` (8px) on cards/inputs, `rounded-xl` on modals, `rounded-full` on badges
- **Iconography:** one consistent icon set — Lucide or Heroicons (outline style), 18–20px in nav, 16px inline; never mix icon families

### 4.2 Color Scheme

Professional, restrained palette — one primary accent + neutrals + semantic colors:

| Token | Value | Usage |
|-------|-------|-------|
| `primary` | Indigo `#4F46E5` (600) / hover 700 | Primary buttons, links, active nav, focus rings |
| `surface` | `#FFFFFF` | Cards, panels, inputs |
| `background` | `#F8FAFC` (slate-50) | App background |
| `border` | `#E2E8F0` (slate-200) | Dividers, card/input borders |
| `text-primary` | `#0F172A` (slate-900) | Headings, body on light |
| `text-secondary` | `#64748B` (slate-500) | Labels, muted text |
| `success` | Emerald `#059669` | Paid, in-stock, completed |
| `warning` | Amber `#D97706` | Low stock, partial payment |
| `danger` | Red `#DC2626` | Out of stock, delete, returned, due |

Rules:
- Semantic colors only for meaning (status badges, alerts, stock levels) — never for decoration
- Dark sidebar optional; if used: `#0F172A` bg with slate-300 text, primary accent on active item
- **Dark mode toggle is optional stretch goal** — light mode must be complete and polished first

### 4.3 Responsive Design (fully responsive)

| Breakpoint | Target | Behavior |
|------------|--------|----------|
| ≥1280px | Desktop counter | Full sidebar + POS grid (products left, cart right) |
| 768–1279px | Tablet | Collapsed icon sidebar; POS cart may toggle as slide-over |
| <768px | Mobile | Bottom-nav or hamburger drawer; POS becomes list + full-screen cart sheet; tables become stacked cards or horizontally scrollable |

- POS screen must remain fully usable on a 10" tablet (768px) — realistic counter hardware
- Every page usable down to 360px; no horizontal page scroll, no clipped modals
- Touch targets ≥ 44px on mobile/tablet

### 4.4 Components & Patterns

Consistent reusable Blade components across the whole app:

- **Tables:** sticky header, zebra or hover rows, right-aligned numbers, status badge chips, empty-state illustrations/message ("No products yet — add your first"), pagination footer
- **Forms:** floating or top-aligned labels, inline validation errors (red, below field), required-field asterisk, focus ring in primary color, disabled states, client-side hints + server-side enforcement
- **Buttons:** hierarchy — primary (filled), secondary (outline), danger (red), ghost (text); loading spinner + disabled while submitting (prevents double-submit)
- **Modals:** centered overlay for quick-add customer, confirmations ("Delete category? This has 12 products"); focus-trapped, ESC/backdrop close
- **Toasts:** top-right slide-in for success/error, auto-dismiss 4s (Livewire/Blade flash)
- **Feedback:** skeleton loaders or spinners on async actions; confirm dialog on every destructive action; stock badges (green/amber/red); zero-value columns show `—`
- **Empty states:** every list/table has a designed empty state with icon + CTA, not a bare blank table

### 4.5 UX Requirements

- POS is optimized for speed: search-first workflow, Enter adds first result, keyboard shortcuts documented on screen (`F2` pay, `F3` customer, `Del` remove line)
- Every form shows validation errors inline and preserves input (`old()`)
- Destructive actions always confirm; success/failure always produces a toast or flash
- Breadcrumbs on nested pages (Products → Edit)
- Consistent date format `DD MMM YYYY` and money format `Rs 1,250.00` everywhere
- No dead ends: every error/empty page offers a next action

---

## 5. Module 1 — Authentication & User Management

### 5.1 Login / Logout

**Flow:** Login page → validate credentials → redirect to Dashboard (Admin) or POS screen (Cashier). Failed attempts show a generic error. "Remember me" optional.

**UI:** Split-screen or centered-card login — store logo/name, clean form, subtle background. No cluttered default Laravel auth page.

| Field    | Rules |
|----------|-------|
| email    | required, valid email format, max 255 |
| password | required, min 8, max 72 |

- Rate limit: 5 failed attempts/min per IP+email.

### 5.2 User Management (Admin only)

| Field     | Rules |
|-----------|-------|
| name      | required, min 2, max 100, letters/spaces only |
| email     | required, valid email, unique, max 255 |
| phone     | nullable, digits only, 10–15 |
| role      | required, `admin` or `cashier` |
| password  | required on create, min 8, at least one letter + one number, confirmed; nullable on edit |
| is_active | boolean, default true |

**Business rules:**
- Admin cannot deactivate/delete own account; ≥1 active admin must exist.
- User with sales history → deactivate only, never delete.

---

## 6. Module 2 — Dashboard

Modern stat-card + chart layout.

**Admin sees:** today's sales & invoice count, month sales, today's expenses, low-stock & out-of-stock counts, top 5 products (30d), recent 5 sales, 7-day sales line/bar chart, open shift status.

**Cashier sees:** own today's sales/invoices, own open shift summary, quick POS link, own recent sales.

- Cards with icon + label + big tabular-numeral value; chart via lightweight lib (e.g., Chart.js or ApexCharts)
- No input forms — display only, aggregate queries

---

## 7. Module 3 — Category Management (Admin only)

| Field       | Rules |
|-------------|-------|
| name        | required, min 2, max 50, unique (case-insensitive) |
| description | nullable, max 255 |
| is_active   | boolean, default true |

- Cannot delete category with products → error shows product count.
- CRUD: paginated searchable list, create/edit via modal or page, delete with confirm.

---

## 8. Module 4 — Product & Stock Management (Admin only)

### 8.1 Fields & Validation

| Field          | Rules |
|----------------|-------|
| name           | required, min 2, max 150 |
| sku            | required, 3–30, alphanumeric + dashes, **unique** |
| barcode        | nullable, 8–20 digits, unique if present |
| category_id    | required, exists |
| purchase_price | required, numeric, 0–999999.99, 2 dp |
| sale_price     | required, numeric, 0–999999.99, **≥ purchase_price** |
| stock_quantity | required on create, integer, 0–999999 (read-only after) |
| reorder_level  | required, integer, 0–99999 |
| unit           | required, one of `piece, kg, liter, box, dozen` |
| image          | nullable, jpg/jpeg/png/webp, max 2 MB, shown as thumbnail |
| description    | nullable, max 500 |
| is_active      | boolean, default true |

**Business rules:**
- Stock only changes via Purchases (+), Sales (−), Adjustments (±), Returns (+) — never via product form.
- Can't delete product in any sale/purchase → deactivate.
- Low stock = `stock ≤ reorder_level`; out of stock = `0` → blocked in POS.
- Image uploaded with preview; fallback placeholder icon in lists/POS grid.

### 8.2 Stock Adjustment (Admin only)

| Field      | Rules |
|------------|-------|
| product_id | required, exists |
| type       | required, `add` or `subtract` |
| quantity   | required, integer ≥ 1 |
| reason     | required, min 3, max 255 |

- Atomic update; subtract can't make stock negative.

### 8.3 Product List UI

Card-grid or table toggle; search (name/SKU/barcode) with debounce; category + stock-status filters; stock badges; pagination 15/page.

---

## 9. Module 5 — Supplier Management (Admin only)

| Field   | Rules |
|---------|-------|
| name    | required, min 2, max 100 |
| company | nullable, max 100 |
| phone   | required, digits 10–15, unique |
| email   | nullable, valid email, max 255 |
| address | nullable, max 255 |

- Balance = purchased − paid (computed, shown as badge: green 0 / amber partial / red due).
- Can't delete supplier with purchases → deactivate. View page lists their purchases.

---

## 10. Module 6 — Purchase / Stock-In (Admin only)

**Flow:** pick supplier → add rows (product + qty + unit cost) → live totals → optional paid amount → submit in one transaction (purchase + items + stock increment + supplier balance).

| Field                | Rules |
|----------------------|-------|
| supplier_id          | required, exists, active |
| purchase_date        | required, valid date, not future |
| items                | required array, ≥ 1 row |
| items[].product_id   | required, exists, active, no duplicates in same purchase |
| items[].quantity     | required, integer, 1–99999 |
| items[].unit_cost    | required, numeric, 0–999999.99 |
| paid_amount          | required, numeric, ≥ 0, ≤ grand total |
| reference_no         | nullable, max 50 |
| note                 | nullable, max 255 |

- Grand total recomputed server-side; `due = total − paid` → supplier balance.
- Cancel purchase (Admin): reverses stock + balance, only if stocks stay ≥ 0; sets status `cancelled`.
- UI: dynamic row add/remove, autocomplete product picker, per-row subtotal, sticky total footer.

---

## 11. Module 7 — Customer Management

| Field   | Rules |
|---------|-------|
| name    | required, min 2, max 100 |
| phone   | required, digits 10–15, unique (lookup key) |
| email   | nullable, valid email, max 255 |
| address | nullable, max 255 |

- Seeded "Walk-in Customer" default for cash sales.
- POS quick-add modal: name + phone only, without leaving billing screen.
- Profile page: purchase history + total spent.

---

## 12. Module 8 — POS / Sales Screen (Core Module)

### 12.1 Layout

- **Left:** sticky search bar (name/SKU/barcode), horizontal category chips, scrollable product grid — image cards with name, price, stock badge
- **Right:** fixed cart panel — customer selector, line items (qty steppers), subtotal/discount/tax/total, discount input, payment method, tendered + change, big "Charge" button
- On tablet (<1280px): cart becomes a slide-over toggled by a floating "Cart (n)" button

### 12.2 Flow

1. Search/click product → added (qty 1), repeat adds increment; out-of-stock card is visually disabled.
2. Adjust qty per line, remove lines, clear cart (confirm).
3. Pick customer (default Walk-in) or quick-add.
4. Optional discount: flat or % (toggle).
5. Payment method: `cash | card | mobile`; for cash enter tendered → change shown live.
6. Submit → **server re-validates everything**, then one DB transaction: stock re-check → insert sale + items → decrement stock → assign sequential invoice `INV-YYYY-NNNNNN` → reduce held-sales flag if resumed.
7. Receipt view → print (80mm thermal-style + A4 option).

### 12.3 Validation (server-side)

| Field                  | Rules |
|------------------------|-------|
| customer_id            | required, exists |
| items                  | required array, 1–100 rows |
| items[].product_id     | required, exists, active, in-stock, no duplicates |
| items[].quantity       | required, integer, 1–9999, ≤ current stock |
| items[].unit_price     | server-side from product — client value ignored |
| discount_type          | nullable, `flat` or `percent` |
| discount_value         | nullable, ≥ 0; percent ≤ 100; flat ≤ subtotal |
| payment_method         | required, `cash`, `card`, `mobile` |
| amount_tendered        | required if cash, ≥ grand_total |
| note                   | nullable, max 255 |

### 12.4 Totals (server-computed)

```
subtotal    = Σ(qty × unit_price)
discount    = flat ? value : subtotal × pct/100
tax         = (subtotal − discount) × tax_rate/100
grand_total = round(subtotal − discount + tax, 2)
change_due  = amount_tendered − grand_total   (cash)
```

### 12.5 Edge Cases

- Stock changed since add-to-cart → reject naming the product.
- Duplicate lines rejected; zero/negative totals rejected.
- Double-submit → button disables + invoice_no unique constraint.
- Cash sale to drawer: sale amount feeds current shift's expected cash (§14).

---

## 13. Module 9 — Held Sales (Park & Resume)

Cashier parks an in-progress cart (customer stepped away), resumes later.

| Field          | Rules |
|----------------|-------|
| reference/note | nullable, max 100 (e.g., "customer at ATM") |
| cart snapshot  | server-side JSON: customer_id + items + discount |

- "Hold" saves cart to `held_sales` with `user_id`, timestamp; cart clears.
- Held list shows note/time/item count; "Resume" restores cart and deletes the hold record; "Discard" deletes.
- Held sales hold **no stock** — stock validated again at real checkout.
- Auto-expire: holds older than 24h shown flagged; cashier sees only own holds, admin sees all.

---

## 14. Module 10 — Sales History, Invoices & Returns

### 14.1 List & Filters

Paginated: invoice no, date/time, customer, cashier, items count, total, payment badge, status badge. Filters: date range, payment method, status, cashier (admin only); search by invoice no / customer phone. Cashier sees own sales only.

### 14.2 Receipt / Invoice

Store header from Settings, invoice no, datetime, cashier, customer, itemized lines, subtotal/discount/tax/total, tendered/change, footer message. Print stylesheet: thermal 80mm layout (compact, mono-friendly) + A4 invoice variant.

### 14.3 Return (Admin only)

Full-sale return: confirm + reason (required, 3–255) → transaction marks `status=returned`, restores stock, records `returned_at/returned_by`. Excluded from revenue reports, visible with badge; cannot return twice.

---

## 15. Module 11 — Expense Management (Admin only)

Daily shop expenses (rent, utilities, supplies) so reports show true net.

| Field        | Rules |
|--------------|-------|
| title        | required, min 3, max 150 |
| category     | required, one of `rent, utilities, supplies, salary, maintenance, other` |
| amount       | required, numeric, 0.01–999999.99 |
| expense_date | required, valid date, not future |
| note         | nullable, max 255 |

- CRUD + monthly total on list header; expenses feed Reports (§17) and dashboard.

---

## 16. Module 12 — Cash Drawer / Shift Management

Cashier opens a shift with starting cash; system tracks expected vs counted cash at close.

**Open shift:** `opening_cash` required, numeric, 0–999999. Only one open shift per cashier. Opening a shift is required before cashier's first sale of the day (or auto-prompt).

**During:** all the cashier's cash sales + held/returned events attach to `shift_id`.

**Close shift:** enter `counted_cash` (required, numeric ≥ 0) → system shows `expected = opening + Σ cash sales − Σ cash returns` and `difference = counted − expected` (over/short badge). Optional `closing_note` ≤ 255.

| Field          | Rules |
|----------------|-------|
| opening_cash   | required, numeric, 0–999999.99 |
| counted_cash   | required on close, numeric, ≥ 0 |
| closing_note   | nullable, max 255 |

- Cashier views own shift history; admin views all + any cashier's shift detail.
- Sales listable per shift (for reconciliation).

---

## 17. Module 13 — Reports (Admin only)

All reports: date-range filter (default today), printable, generated-at stamp, clean stat-summary header + table.

| Report | Content |
|--------|---------|
| Daily Sales | Per day: invoices, gross, discount, tax, net |
| Sales by Product | Qty sold + revenue per product, sortable |
| Sales by Cashier | Invoices + total per user |
| Profit (simple) | Revenue − (qty × purchase_price) per product/day |
| Stock Report | Stock on hand, value at cost & at sale price |
| Low Stock | stock ≤ reorder_level |
| Purchase Report | Per supplier: totals, paid vs due |
| Expense Report | Per category + total in range |
| Shift Report | Shifts: opening, expected, counted, difference |
| Net Summary | Sales net − expenses = net cash for range |

Filter validation: `start_date` required, ≤ `end_date`; `end_date` required, not future.

---

## 18. Module 14 — Settings (Admin only)

Singleton settings, seeded defaults.

| Field           | Rules |
|-----------------|-------|
| store_name      | required, min 2, max 100 |
| store_address   | nullable, max 255 |
| store_phone     | nullable, digits 10–15 |
| store_logo      | nullable, image jpg/png/webp, ≤ 1 MB (shown on sidebar + receipt) |
| currency_symbol | required, 1–5 chars (default `Rs`) |
| tax_rate        | required, numeric, 0–100 (default 0) |
| receipt_footer  | nullable, max 150 |

---

## 19. Module 15 — User Profile

Every user can edit own profile: name (2–100), phone (10–15 digits), password change (current password required + new min 8 w/ letter+number + confirmed). Avatar optional (image ≤ 1 MB). Email not editable (login identity).

---

## 20. Database Design

```
users             id, name, email*, phone, avatar, password, role, is_active, timestamps
categories        id, name*, description, is_active, timestamps, deleted_at
suppliers         id, name, company, phone*, email, address, is_active, timestamps, deleted_at
customers         id, name, phone*, email, address, timestamps, deleted_at
products          id, name, sku*, barcode*, category_id→, purchase_price,
                  sale_price, stock_quantity, reorder_level, unit, image,
                  description, is_active, timestamps, deleted_at
purchases         id, supplier_id→, reference_no, purchase_date, total,
                  paid_amount, note, status(paid|partial|due|cancelled),
                  user_id→, timestamps
purchase_items    id, purchase_id→, product_id→, quantity, unit_cost, subtotal
sales             id, invoice_no*, customer_id→, user_id→, shift_id→, subtotal,
                  discount_type, discount_value, discount_amount, tax_amount,
                  grand_total, payment_method, amount_tendered, change_due,
                  status(completed|returned), return_reason, returned_at,
                  returned_by→, note, timestamps
sale_items        id, sale_id→, product_id→, quantity, unit_price, subtotal
held_sales        id, user_id→, reference, payload(json), timestamps
stock_adjustments id, product_id→, type(add|subtract), quantity, reason,
                  user_id→, timestamps
expenses          id, title, category, amount, expense_date, note,
                  user_id→, timestamps
shifts            id, user_id→, opening_cash, expected_cash, counted_cash,
                  difference, closing_note, opened_at, closed_at,
                  status(open|closed), timestamps
settings          id, store_name, store_address, store_phone, store_logo,
                  currency_symbol, tax_rate, receipt_footer, timestamps
```

**Conventions:** `*` = unique index; all FKs constrained; money = `decimal(10,2)`; quantities = `unsignedInteger`; master data uses `softDeletes`; `sales`/`purchases` never deleted (status flags); one open shift per user → partial unique index on `(user_id)` where `status='open'`.

**Indexes:** `products(name, category_id)`, `sales(created_at, user_id, shift_id)`, `sale_items(product_id)`, `customers(phone)`, `expenses(expense_date)`, `held_sales(user_id)`.

---

## 21. Non-Functional Requirements

| Category | Requirement |
|----------|-------------|
| UI/UX | Fully responsive 360px→4K; consistent design system (§4); professional theme; empty states, toasts, loading states everywhere; print-ready receipts |
| Performance | POS < 2s load; product search < 500ms; checkout < 2s; N+1-free lists (eager loading); pagination everywhere |
| Security | bcrypt passwords; CSRF on all forms; role middleware per route; Eloquent/bound params; Blade-escaped output; rate-limited login |
| Reliability | Every multi-write op (sale, purchase, return, adjustment, shift close) in a DB transaction; stock never negative |
| Audit | `user_id` + timestamps on all financial records; financial records never hard-deleted |
| Compatibility | Latest Chrome/Firefox/Edge; usable on 10" tablets |

---

## 22. Development Plan (7 Weeks)

| Week | Milestone |
|------|-----------|
| 1 | Setup, design system (layout, sidebar, components, theme tokens), auth, roles, seeders |
| 2 | Master data: Categories, Suppliers, Customers CRUD + UI polish |
| 3 | Products CRUD + images, Purchases + stock increment, supplier balances |
| 4 | POS screen: search/grid, cart state, checkout transaction, invoice + print |
| 5 | Held sales, returns, stock adjustments, expenses, shifts |
| 6 | Dashboard + all reports |
| 7 | Settings, profile, feature tests, responsive QA pass, bug fixes, demo data, docs |

---

## 23. Testing Requirements

**Feature tests (PHPUnit):**

- Auth: login ok/fail, role redirects, cashier blocked from admin routes (403)
- Validation: duplicate SKU, sale_price < purchase_price, bad emails/phones rejected
- Purchase: stock +, balance updates, paid > total rejected
- Sale: stock −, totals correct, oversell rejected, invoice unique/sequential, discount math, tendered < total rejected
- Held sale: save/resume/discard, no stock movement on hold
- Return: stock restored, status flag, double-return rejected
- Adjustment: can't go negative
- Shift: one open per cashier, expected cash math, close computes difference
- Expense: amount/date validation
- Race: two checkouts on last item → second fails

**Manual/UI checklist:** responsive at 360/768/1280, print receipt (80mm + A4), quick-add customer, hold/resume, low-stock badges, keyboard shortcuts, toasts, empty states, dark-sidebar variant if used.

---

## 24. Seed Data (for demo)

- Admin `admin@pos.test/password`, Cashier `cashier@pos.test/password`
- 6 categories, ~24 products (3 low-stock, 1 out-of-stock, images), 3 suppliers, 5 customers + Walk-in
- 2–3 purchases, ~20 sales across last 7 days, 2 expenses, 1 closed + 1 open shift — so dashboard/reports/charts aren't empty

---

## 25. Acceptance Criteria

1. Cashier completes a cash sale end-to-end in < 1 minute and prints a clean receipt.
2. UI passes a responsive check at 360px, 768px, 1280px with a consistent professional theme — no default-scaffold look.
3. Stock invariant holds: `opening + purchases + adjustments − sales + returns` — verified by tests.
4. Every admin route rejects cashier (403); no 500s on invalid input — all forms show inline errors.
5. Reports match underlying records exactly; shift close reconciles cash.
6. Fresh-clone setup works via documented commands.
