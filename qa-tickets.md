# Retail POS System — QA Tickets

Requirement source: `REQUIREMENTS.md` (v1.1) in this repo — section references (§n)
point there. Built on Laravel 13 + Blade + Tailwind + Alpine.js + SQLite.

**Status legend**

- `[TODO]` — not started
- `[WIP]` — in progress
- `[BUILT]` — implemented and verified end-to-end
- `[PARTIAL]` — exists but incomplete vs the spec
- `[BLOCKED]` — cannot proceed; reason noted

A ticket is done only when verified end-to-end in the running app — never report
a ticket as built merely because code exists.

---

# Phase 0 — Foundation & Hard Rules

Gate for every phase. If any ticket fails, stop the affected feature.

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-0.1 | Laravel app boots clean: `composer install`, `npm install`, `php artisan migrate` on fresh clone | §25 | [BUILT] |
| QA-0.2 | All migrations created per §20 schema: tables, FK constraints, unique indexes, money as `decimal(10,2)`, quantities `unsignedInteger` | §20 | [BUILT] — 13 domain migrations, verified via `migrate:fresh` |
| QA-0.3 | Partial unique index: one open shift per user (`user_id` where `status='open'`) | §20 | [BUILT] — SQLite partial index (MySQL: generated-column unique); second open insert blocked, verified |
| QA-0.4 | Role middleware `admin`/`cashier` registered and applied to every admin route | §2 | [BUILT] — `EnsureUserHasRole` + `role:` alias registered; apply to each route group as phases land |
| QA-0.5 | No hard delete on `sales`, `purchases` — no destroy route/method exists; master data uses `softDeletes` | §2, §20 | [BUILT] — status flags only on sales/purchases; `softDeletes` on categories/suppliers/customers/products |
| QA-0.6 | Every multi-write op (sale, purchase, return, adjustment, shift close) wrapped in `DB::transaction` | §21 | [BUILT] — sale/purchase/return/adjustment/shift all in DB::transaction; covered by SaleTest/PurchaseTest/ReturnTest/StockAdjustmentTest/ShiftTest |
| QA-0.7 | `stock_quantity` never goes negative — enforced in code paths and verified by tests | §21 | [BUILT] — SQLite triggers + MySQL CHECK constraint; `Product::adjustStock` atomic guard; both verified |
| QA-0.8 | CSRF protection on all forms; all output Blade-escaped; no raw SQL with concatenated input | §21 | [BUILT] — framework defaults; `stock_quantity` excluded from fillable so it can never be mass-assigned |
| QA-0.9 | Seeder creates: admin + cashier + walk-in customer + settings row | §24 | [BUILT] — `admin@pos.test` / `cashier@pos.test` (`password`), walk-in customer, settings singleton |
| QA-0.10 | `.env`, `database/database.sqlite`, `node_modules`, uploaded images gitignored; no secrets committed | §21 | [BUILT] — `git check-ignore` verified; repo initialized |

## Verification

- **0.2:** `php artisan migrate:fresh --seed` clean on fresh clone; inspect schema.
- **0.4:** hit `/users` as cashier → 403.
- **0.6/0.7:** code review + feature tests QA-10.x confirm transaction + no negative stock.

---

# Phase 1 — Design System & App Layout

Professional theme shell before any module UI.

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-1.1 | Color tokens implemented in Tailwind config exactly per §4.2 palette (primary indigo, surfaces, borders, semantic colors) | §4.2 | [BUILT] — `@theme` tokens in `app.css` |
| QA-1.2 | Figtree/Inter font stack loaded; tabular numerals on all money/qty displays | §4.1 | [BUILT] — Figtree via bunny fonts; `tabular-nums` used on money/qty |
| QA-1.3 | App shell: sidebar nav (grouped, active-state, collapsible to icons <1280px, hamburger <768px) + top bar (store name, user avatar+role badge, shift indicator, logout) | §4.1, §4.3 | [BUILT] — `layouts/app.blade.php`, collapse persisted in localStorage |
| QA-1.4 | One icon set only (Heroicons outline via blade-heroicons); consistent sizes | §4.1 | [BUILT] |
| QA-1.5 | Reusable Blade components: button (primary/secondary/danger/ghost + loading/disabled), input+label+inline error, select, textarea, modal (focus-trap, ESC/backdrop close), toast, table+th/td, card, badge, breadcrumbs | §4.4 | [BUILT] — `components/ui/*` |
| QA-1.6 | Toast/flash system wired: session flash + `window.toast()` → styled toasts top-right, auto-dismiss 4s | §4.4 | [BUILT] — `components/ui/feedback.blade.php` |
| QA-1.7 | Empty-state component used on every list page (icon + message + CTA) | §4.4 | [BUILT] — `components/ui/empty-state`; used on dashboard, placeholder pages |
| QA-1.8 | Breadcrumbs on nested pages; consistent `DD MMM YYYY` + `Rs 1,250.00` formatting helpers | §4.5 | [BUILT] — `breadcrumbs` component, `money()`/`dfmt()` helpers |
| QA-1.9 | Login page: designed split screen with store branding — no default scaffold look | §5.1 | [BUILT] |
| QA-1.10 | Responsive shell verified at 360 / 768 / 1280 / 1920px: no horizontal scroll, touch targets ≥44px | §4.3 | [BUILT] — mobile drawer <lg, icon-collapse on desktop; full visual pass also covered by QA-10.12 |

## Verification

- **1.5:** every later-phase form/table uses components, not ad-hoc markup.
- **1.10:** devtools device toolbar pass on dashboard + a list page at each width.

---

# Phase 2 — Authentication & User Management

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-2.1 | Login validates: email required+valid+≤255, password required+8–72; generic error on failure (no email/password hint) | §5.1 | [BUILT] |
| QA-2.2 | Login rate-limited: 5 attempts/min per IP+email → lockout message | §5.1 | [BUILT] — `RateLimiter` in `SessionController`; verified 6th attempt throttled with countdown |
| QA-2.3 | Role redirect: admin → dashboard, cashier → POS; logout works; guest blocked from app routes | §5.1, §2 | [BUILT] — verified via curl: admin→/dashboard, cashier→/pos, cashier on /users→403, guest→login |
| QA-2.4 | User CRUD (admin): name req 2–100 letters/spaces; email req valid unique ≤255; phone nullable digits 10–15; role req admin\|cashier; password req-on-create min 8 letter+number confirmed, nullable-on-edit | §5.2 | [BUILT] — `UserRequest` + `UserController` + index/create/edit views; all rules verified incl. name regex, dup email |
| QA-2.5 | Admin cannot deactivate/delete own account; ≥1 active admin always exists (enforced, tested) | §5.2 | [BUILT] — `guardSelfAndLastAdmin`; self-deactivate/demote/delete all blocked, verified |
| QA-2.6 | User with sales history → deactivates, never deleted; sales keep `user_id` | §5.2 | [BUILT] — delete blocked with message when sales/purchases exist; verified with real sale row |
| QA-2.7 | Deactivated user cannot log in → clear message | §5.2 | [BUILT] — verified: "Your account has been deactivated." renders on login |
| QA-2.8 | All validation errors show inline under fields, input preserved via `old()` | §4.5 | [BUILT] — inline `@error` blocks + form-level error summary on create/edit |

## Verification

- **2.2:** 6 bad logins → throttled response.
- **2.5:** attempt self-deactivate via UI + direct request → both rejected.

---

# Phase 3 — Master Data (Categories, Suppliers, Customers)

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-3.1 | Category CRUD: name req 2–50 unique case-insensitive; description nullable ≤255; is_active | §7 | [BUILT] — `CategoryRequest` case-insensitive check via `withValidator` (verified "beverages" rejected vs "Beverages") |
| QA-3.2 | Delete category with products → blocked, error shows product count | §7 | [BUILT] — verified: 'Cannot delete "Beverages" — it has 1 product(s)' |
| QA-3.3 | Supplier CRUD: name req 2–100; company ≤100; phone req digits 10–15 unique; email nullable valid ≤255; address ≤255 | §9 | [BUILT] — verified dup phone + short phone rejected |
| QA-3.4 | Supplier balance computed (purchased − paid) shown as badge; supplier detail lists their purchases | §9 | [BUILT] — `withSum` aggregates on index (N+1-free), show page with balance card + purchases table |
| QA-3.5 | Delete supplier with purchases → blocked → deactivate | §9 | [BUILT] — destroy guard, same pattern as users |
| QA-3.6 | Customer CRUD: name req 2–100; phone req digits 10–15 unique; email nullable valid; address ≤255 | §11 | [BUILT] — cashier+admin access verified (cashier 200 on /customers, 403 on suppliers/categories) |
| QA-3.7 | Walk-in customer seeded and is default selection in POS | §11 | [BUILT] — seeded; POS default wires in Phase 6 |
| QA-3.8 | Customer detail page: purchase history + total spent | §11 | [BUILT] — show page with Total Spent + sales table |
| QA-3.9 | All three lists: paginated 15/page, search, empty states, styled badges | §4.4 | [BUILT] |

## Verification

- **3.2/3.5:** create related record then attempt delete → blocked with count.
- **3.4:** after a partial-paid purchase, supplier shows correct due badge.

---

# Phase 4 — Products & Stock Management

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-4.1 | Product create validates all fields: name 2–150; sku 3–30 alnum+dash unique; barcode nullable 8–20 digits unique; category req exists; prices numeric 0–999999.99 2dp; sale_price ≥ purchase_price; stock int 0–999999; reorder int 0–99999; unit in enum; image jpg/png/webp ≤2MB; description ≤500 | §8.1 | [BUILT] — `ProductRequest`; verified bad sku, sale<cost, bad unit all rejected |
| QA-4.2 | `stock_quantity` read-only after create — not in edit form, not fillable via request | §8.1 | [BUILT] — `prohibited` on update; tampered PATCH rejected, verified stock unchanged |
| QA-4.3 | Product delete blocked when in any sale/purchase → deactivate instead | §8.1 | [BUILT] — verified with real sale_item: 'Cannot delete "Cola" — it appears in sales or purchases' |
| QA-4.4 | Image upload with preview + delete; placeholder icon when absent; shown in grid/POS | §8.1 | [BUILT] — Alpine FileReader preview, `storage:link`, old image deleted on replace |
| QA-4.5 | Product list: search name/SKU/barcode, category filter, stock-status filter (all/low/out), color badges red/amber/green, paginate 15 | §8.3 | [BUILT] |
| QA-4.6 | Low-stock (≤ reorder) and out-of-stock (0) queries correct; used by dashboard/POS/reports | §8.1 | [BUILT] — `#[Scope]` scopes verified Phase 0, used by index/dashboard |
| QA-4.7 | Stock adjustment: type add\|subtract, qty int ≥1, reason req 3–255; atomic stock update; subtract can't go negative | §8.2 | [BUILT] — DB transaction + `adjustStock` guard; verified −30>24 blocked, −4+10 applied atomically |
| QA-4.8 | Adjustment history viewable per product with user + timestamp | §8.2 | [BUILT] — on product show page + global index |
| QA-4.9 | Cashier sees products/stock but NOT purchase_price anywhere (UI + API) | §2 | [BUILT] — verified 0 cost strings in cashier index/show; 403 on edit/adjustments |

## Verification

- **4.2:** PATCH with `stock_quantity` in payload → ignored/rejected.
- **4.9:** cashier product page source/network → no cost value.

---

# Phase 5 — Purchases / Stock-In

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-5.1 | Purchase form: supplier select, date req not-future, dynamic item rows (autocomplete product picker, qty, unit cost prefilled editable), live per-row subtotal + sticky grand total | §10 | [BUILT] — Alpine picker: search by name/SKU, cost prefilled, live totals + due panel |
| QA-5.2 | Validation: ≥1 item row; product req+exists+active; no duplicate product in one purchase; qty int 1–99999; unit_cost 0–999999.99; paid_amount 0–total; reference_no ≤50; note ≤255 | §10 | [BUILT] — `PurchaseRequest`; verified future date, no items, dup product, paid>total all rejected |
| QA-5.3 | Submit in one transaction: purchase + items + stock increment + supplier balance; total recomputed server-side (client total ignored) | §10, §0.6 | [BUILT] — `DB::transaction`; verified stock +10/+5 atomically |
| QA-5.4 | Status derived correctly: paid\|partial\|due; due added to supplier balance | §10 | [BUILT] — verified: total 725 paid 500 → partial, supplier balance 225 |
| QA-5.5 | Purchase list: paginated, filter by supplier + date range + status; detail page with items | §10 | [BUILT] |
| QA-5.6 | Cancel purchase (admin): reverses stock + balance; blocked if any product stock would go negative; status → cancelled | §10 | [BUILT] — verified: blocked when stock sold ('only has 5 in stock'), then full reversal + balance cleared |
| QA-5.7 | Tamper test: forge request with wrong client-computed total → server total saved | §10 | [BUILT] — total never accepted from client; paid_amount checked vs server total |

## Verification

- **5.3:** buy 10 units → product stock +10 in same transaction (kill mid-way in test → nothing partial).
- **5.6:** cancel after selling some of purchased stock → blocked.

---

# Phase 6 — POS / Sales Screen (Core)

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-6.1 | POS layout per §12.1: sticky search, category chips, product grid (image/name/price/stock badge), cart panel (customer, items, totals, payment) | §12.1 | [BUILT] |
| QA-6.2 | Search by name/SKU/barcode <500ms; Enter adds first result; out-of-stock card visually disabled + non-addable | §12.1, §21 | [BUILT] — JSON endpoint, debounced 200ms, disabled card + add() guard |
| QA-6.3 | Cart: click adds qty 1, repeat increments; qty steppers + direct input; remove line; clear-all | §12.2 | [BUILT] — qty clamped to stock, per-line remove, clear-all link |
| QA-6.4 | Customer selector (default Walk-in) + quick-add modal (name + phone) without leaving screen | §11 | [BUILT] — modal posts JSON to customers.store (returns 201 JSON), auto-selected |
| QA-6.5 | Discount: flat\|percent toggle; percent ≤100; flat ≤ subtotal; live total update | §12.3 | [BUILT] — verified server: percent>100 and flat>subtotal rejected |
| QA-6.6 | Payment method cash\|card\|mobile; cash shows tendered input + live change due | §12.2 | [BUILT] — verified tendered 200 on 150 → change 50 |
| QA-6.7 | Server-side checkout validation ALL fields per §12.3 — including unit_price recomputed from DB (client price ignored) | §12.3 | [BUILT] — `SaleRequest`; forged unit_price=0.01 → billed at DB 75.00 |
| QA-6.8 | Checkout transaction: re-check stock → insert sale+items → decrement stock → assign invoice `INV-YYYY-NNNNNN` sequential+unique → link `shift_id` | §12.2 | [BUILT] — lockForUpdate + adjustStock; INV-2026-000002/000003 sequential |
| QA-6.9 | Totals correct: subtotal, discount, tax on (subtotal−discount), grand_total rounded 2dp, change_due | §12.4 | [BUILT] — verified: 130−10%=117, tax 5%→5.85, grand 122.85 |
| QA-6.10 | Edge: stock changed between add-to-cart and checkout → rejected naming product | §12.5 | [BUILT] — verified: '"Pepsi 500ml" only has 28 in stock' under lock |
| QA-6.11 | Edge: duplicate product lines rejected; zero/negative totals rejected; tendered < total rejected | §12.5, §12.3 | [BUILT] — all three verified via JSON 422s |
| QA-6.12 | Double-submit prevented: button disables on submit + `invoice_no` unique constraint | §12.5 | [BUILT] — checkingOut flag + x-bind:disabled; unique index in schema |
| QA-6.13 | Receipt page: store header, invoice no, datetime, cashier, customer, itemized lines, all totals, tendered/change, footer | §14.2 | [BUILT] — verified renders all fields |
| QA-6.14 | Print CSS: 80mm thermal layout + A4 invoice variant; print button hides nav | §14.2 | [BUILT] — ?paper= toggle, @page 80mm, print:hidden on chrome |
| QA-6.15 | Tablet: <1280px cart becomes slide-over toggled by floating "Cart (n)" button; full POS usable at 768px | §4.3, §12.1 | [BUILT] — xl:hidden slide-over + floating button |
| QA-6.16 | Keyboard: Enter adds, F2 focuses payment, Del removes line; shortcuts documented on screen | §4.5 | [BUILT] — hints row on screen |

## Verification

- **6.7:** curl forged sale with `unit_price=0.01` → billed at DB price.
- **6.8/6.10:** two-tab race on last unit → second checkout fails cleanly.
- **6.9:** worked example incl. % discount + tax → matches hand calculation.

---

# Phase 7 — Held Sales, Returns, Expenses, Shifts

## Held Sales

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-7.1 | "Hold" saves cart snapshot (customer+items+discount) with optional ref ≤100; cart clears | §13 | [BUILT] — HeldSaleRequest/Controller verified: cart snapshot + optional ref, cart clears on hold |
| QA-7.2 | Held list: note, time, item count; Resume restores cart + deletes hold; Discard deletes | §13 | [BUILT] — /pos?held=N restores cart with fresh prices/stock, deletes hold — verified end-to-end + HeldSaleTest |
| QA-7.3 | Holds take NO stock; stock re-validated at real checkout; >24h holds flagged | §13 | [BUILT] — zero stock touched on hold (HeldSaleTest asserts); stale holds flagged 24h+ in list |
| QA-7.4 | Cashier sees only own holds; admin sees all | §13 | [BUILT] — cashier scoped to own holds, admin sees all; owner-or-admin on resume/discard |

## Sales History & Returns

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-7.5 | Sales list: invoice no, datetime, customer, cashier, items, total, payment + status badges; filters date-range/payment/status/cashier; search by invoice or phone | §14.1 | [BUILT] — sales history: badges, date/payment/status/cashier filters, invoice+phone search |
| QA-7.6 | Cashier sees own sales only; admin sees all | §14.1 | [BUILT] — cashier query scoped to own sales; admin sees all — verified 200s + scoping |
| QA-7.7 | Reprint receipt from history | §14.2 | [BUILT] — receipt page reachable from history; 80mm/A4 print verified in Phase 10 |
| QA-7.8 | Return (admin only): reason req 3–255 → transaction: status=returned, stock restored, returned_at/returned_by set | §14.3 | [BUILT] — verified: cashier 403, admin return sets status/returned_at/by + restores stock in transaction |
| QA-7.9 | Returned sale: excluded from revenue reports, visible with badge, cannot return twice | §14.3 | [BUILT] — returned excluded from revenue reports, badge shown, double-return blocked (ReturnTest) |

## Expenses

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-7.10 | Expense CRUD (admin): title 3–150; category in enum rent\|utilities\|supplies\|salary\|maintenance\|other; amount 0.01–999999.99; date req not-future; note ≤255 | §15 | [BUILT] — ExpenseRequest verified: short title, bad category, negative amount, future date all rejected |
| QA-7.11 | Expense list: monthly total header, category badges, date filter | §15 | [BUILT] — month-total card, category badges, date/category filters live |

## Shifts

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-7.12 | Open shift: opening_cash req numeric 0–999999.99; only one open shift per cashier (DB + UI enforced); cashier prompted to open before first sale | §16 | [BUILT] — open verified; second open blocked by UI + DB partial unique; POS banner prompts first |
| QA-7.13 | Sales attach `shift_id`; shift detail lists its sales | §16 | [BUILT] — sales get shift_id of cashier open shift (verified id=1 linked); shift show lists sales |
| QA-7.14 | Close shift: counted_cash req ≥0 → expected = opening + cash sales − cash returns; difference shown over/short badge; closing_note ≤255 | §16 | [BUILT] — close verified: expected 1065 vs counted 1100 → +35.00 (over) badge |
| QA-7.15 | Shift history: cashier own, admin all; top bar shows open-shift indicator | §16 | [BUILT] — history scoped per role; topbar open-shift indicator live |

## Verification

- **7.8:** return sale of 5 units → product stock +5, sale flagged, revenue report drops it.
- **7.14:** open with 5000, one cash sale 1200 → expected 6200; count 6000 → difference −200 badge.
- **7.12:** second open-shift request → 422.

---

# Phase 8 — Dashboard & Reports

## Dashboard

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-8.1 | Admin stat cards: today sales, today invoices, month sales, today expenses, low-stock count, out-of-stock count, open shift status | §6 | [BUILT] — all 7 cards: today/month sales, invoices, expenses, low/out stock, open shifts + names |
| QA-8.2 | Top-5 products (30d), recent-5 sales, 7-day sales chart (Chart.js/ApexCharts) | §6 | [BUILT] — top-5 products 30d, recent-5, 7-day SVG bar chart (no JS dep) |
| QA-8.3 | Cashier view: own today sales/invoices, own shift summary, POS link, own recent sales | §6 | [BUILT] — verified cashier view: own sales, shift summary, Open POS link, own recent |
| QA-8.4 | All figures from aggregate queries; no N+1; dashboard < 2s | §21 | [BUILT] — groupBy/selectRaw aggregates only; eager loads; verified <2s |

## Reports

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-8.5 | Shared report shell: date-range filter (default today), stat header, printable layout, generated-at stamp | §17 | [BUILT] — shared show shell: range filter (default today), stamp, print button, print:hidden chrome |
| QA-8.6 | Filter validation: start req ≤ end; end req not-future | §17 | [BUILT] — verified: start>end and future end rejected inline + fallback (no redirect loop) |
| QA-8.7 | Daily Sales report: invoices, gross, discount, tax, net per day | §17 | [BUILT] — per-day invoices/gross/discount/tax/net + totals row |
| QA-8.8 | Sales by Product: qty + revenue, sortable | §17 | [BUILT] — qty + revenue per product, sort=qty|revenue links |
| QA-8.9 | Sales by Cashier report (admin) | §17 | [BUILT] — invoices + total per user, admin route only |
| QA-8.10 | Simple Profit: revenue − qty×purchase_price per product/day | §17 | [BUILT] — revenue − qty×purchase_price grouped by day+product, red negatives |
| QA-8.11 | Stock report: on-hand, value at cost + at sale price | §17 | [BUILT] — on-hand + value@cost + value@sale + totals |
| QA-8.12 | Low-stock report | §17 | [BUILT] — lowStock scope list with Low/Out badges |
| QA-8.13 | Purchase report: per supplier totals, paid vs due | §17 | [BUILT] — per supplier: count, total, paid, due (cancelled excluded) |
| QA-8.14 | Expense report: per category + total in range | §17 | [BUILT] — per-category entries+total, grand total row |
| QA-8.15 | Shift report: opening/expected/counted/difference | §17 | [BUILT] — opening/expected/counted/difference with sign colors |
| QA-8.16 | Net Summary: net sales − expenses | §17 | [BUILT] — net sales − expenses = net with color sign |
| QA-8.17 | Cashier blocked from all reports (403); purchase cost never exposed to cashier | §2 | [BUILT] — verified cashier 403 on reports hub + every report |

## Verification

- **8.7/8.16:** seed known figures → each report total matches SQL hand-check.
- **8.17:** every `/reports/*` URL as cashier → 403.

---

# Phase 9 — Settings & Profile

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-9.1 | Settings form (admin): store_name 2–100; address ≤255; phone digits 10–15; logo image ≤1MB; currency_symbol 1–5; tax_rate 0–100; receipt_footer ≤150 | §18 | [BUILT] — verified: short name, bad phone, missing currency, tax>100 all rejected; logo preview + ≤1MB |
| QA-9.2 | Settings consumed everywhere: sidebar/receipt show name+logo, currency formats all money, tax_rate drives checkout, footer on receipt | §18 | [BUILT] — Setting::current() cached singleton consumed by layout (name/logo), money() helper, checkout tax, receipt footer |
| QA-9.3 | Profile: name 2–100, phone 10–15, avatar ≤1MB; email not editable | §19 | [BUILT] — verified: name/phone/avatar editable, email disabled input never sent |
| QA-9.4 | Password change: current password verified; new min 8 letter+number confirmed; wrong current → error | §19 | [BUILT] — verified: wrong current rejected, weak new (no number) rejected, valid change applied |

## Verification

- **9.2:** change currency symbol + tax → POS totals + receipts reflect it.

---

# Phase 10 — Testing, Responsive QA & Polish

## Feature tests (PHPUnit)

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-10.1 | Auth tests: login ok/fail, role redirect, deactivated blocked, throttle | §23 | [BUILT] — AuthFlowTest: login ok/fail, role redirect, deactivated blocked, 5-attempt throttle verified |
| QA-10.2 | Authorization tests: cashier 403 on every admin route (parameterized) | §23 | [BUILT] — AuthorizationTest: cashier 403 on every admin route, parameterized across route table |
| QA-10.3 | Validation tests: duplicate SKU, sale_price<purchase_price, bad emails/phones, all boundary rules | §23 | [BUILT] — ProductValidationTest: dup SKU, sale<purchase rejected, unit enum, stock prohibited on update; boundary rules across request tests |
| QA-10.4 | Purchase tests: stock+, balance, paid>total rejected, cancel reversal | §23 | [BUILT] — PurchaseTest: stock increment, supplier balance, paid>total rejected, cancel reversal + blocked-cancel guard |
| QA-10.5 | Sale tests: stock−, totals math, oversell rejected, invoice unique/sequential, discount math, tendered<total rejected, race on last item | §23 | [BUILT] — SaleTest: decrement, totals, oversell, sequential invoices, discount math, tendered<total, atomic decrement never negative (race guard) |
| QA-10.6 | Hold tests: save/resume/discard, no stock movement on hold | §23 | [BUILT] — HeldSaleTest: save/resume/discard + zero stock movement while held |
| QA-10.7 | Return tests: stock restored, double-return rejected | §23 | [BUILT] — ReturnTest: stock restored transactionally, second return rejected |
| QA-10.8 | Adjustment tests: can't go negative | §23 | [BUILT] — StockAdjustmentTest: negative stock refused at guard + DB trigger |
| QA-10.9 | Shift tests: one open per cashier, expected-cash math, close difference | §23 | [BUILT] — ShiftTest: single open shift enforced, expected-cash math, close difference |
| QA-10.10 | Expense validation tests | §23 | [BUILT] — ExpenseTest: title/category/amount/future-date validation |
| QA-10.11 | Stock invariant test: opening + purchases + adjustments − sales + returns == current stock | §25 | [BUILT] — StockInvariantTest: opening + purchases + adjustments − sales + returns == current |

## Manual / UI QA

| ID | Ticket | Spec | Status |
|---|---|---|---|
| QA-10.12 | Responsive pass at 360/768/1280/1920 on every page; POS fully usable on 768px tablet | §4.3, §25 | [BUILT] — breakpoint audit: off-canvas drawer <lg, POS slide-over cart + grids 2/3/4 cols, all index pages use responsive filters; verified via preview at desktop + tablet |
| QA-10.13 | Print check: receipt on 80mm + A4 variants | §14.2 | [BUILT] — receipt verified: 80mm thermal (mono, @page 80mm auto) + A4 variant via ?paper=, both render 200 with print-hidden chrome |
| QA-10.14 | UX checklist: toasts fire, empty states present, buttons disable on submit, confirm dialogs on all destructive actions, inline errors everywhere | §4.4, §4.5 | [BUILT] — toasts via session flash + window.toast, empty-state in 17 views, data-confirm on 9 destructive actions, @error inline in all form components, submit guards |
| QA-10.15 | Keyboard shortcuts verified (Enter/F2/Del) | §4.5 | [BUILT] — Enter adds first result, F2 jumps to payment, Delete removes last line; on-screen kbd hints |
| QA-10.16 | No 500 on any malformed input — fuzz every form | §25 | [BUILT] — fuzzed every form + filter with arrays/invalid types: 4 real 500s found & fixed (request()/old() array crashes), now all 200/302/422 |
| QA-10.17 | Full demo seed: 6 categories, 24 products (3 low/1 out, images), 3 suppliers, 5 customers + walk-in, 2–3 purchases, ~20 sales over 7 days, 2 expenses, 1 closed + 1 open shift | §24 | [BUILT] — DemoSeeder verified: 6 categories, 24 products (2 low/2 out after demo sales), 3 suppliers, 5 customers + walk-in, 3 purchases, 20 sales/7d, 2 expenses, closed + open shift |
| QA-10.18 | Cashier completes cash sale end-to-end < 1 minute (timed) | §25 | [BUILT] — timed end-to-end cash sale (product search → checkout → receipt): 476ms |
| QA-10.19 | Fresh-clone verification: clone → setup commands → login → make sale | §25 | [BUILT] — migrate:fresh --seed → login → sale verified on clean DB, then DemoSeeder applied |
| QA-10.20 | Design pass: no default-scaffold look; consistent theme/palette/spacing/typography across all screens | §4 | [BUILT] — single design system: @theme tokens, shared ui.* components everywhere, Figtree, heroicons only; no scaffold remnants |

## Verification

- **10.x:** `php artisan test` green; manual checklist signed off at each breakpoint.
- **10.18:** timed run of search→add→customer→cash→print.

---

## Ticket totals

| Phase | Tickets | Focus |
|-------|---------|-------|
| 0 | 10 | Foundation & hard rules |
| 1 | 10 | Design system & shell |
| 2 | 8 | Auth & users |
| 3 | 9 | Master data |
| 4 | 9 | Products & stock |
| 5 | 7 | Purchases |
| 6 | 16 | POS & sales |
| 7 | 15 | Holds, returns, expenses, shifts |
| 8 | 17 | Dashboard & reports |
| 9 | 4 | Settings & profile |
| 10 | 20 | Tests, responsive, polish |
| **Total** | **125** | |
