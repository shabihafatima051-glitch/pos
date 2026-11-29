# Platform Guide — Retail POS

A short, plain guide to how the system works and who can do what.

## The two roles

| | Admin | Cashier |
|---|---|---|
| POS, sales, held sales, customers | ✔ | ✔ |
| Products (view only) | ✔ | ✔ |
| Products, categories, suppliers, purchases, stock adjustments | ✔ | — |
| Returns, expenses, reports, users, settings | ✔ | — |
| Shifts | all | own only |

Cashiers never see purchase/cost prices anywhere.

## How a normal day flows

1. **Cashier opens a shift** — enters opening cash in the drawer
   (the POS shows a banner until one is open).
2. **Make sales on the POS screen** — search/scan a product, adjust qty,
   pick a customer (Walk-in is the default), choose payment method,
   enter *Cash received* to see change, press Charge.
3. **Receipt** — shown immediately; print as 80mm thermal or A4.
4. **Close the shift** — enter counted cash; the app shows expected
   vs counted and flags over/short.

## Module by module

**POS** — the selling screen. Search by name/SKU/barcode (Enter adds the
first result), filter by category, cart on the right (slide-over on smaller
screens). Out-of-stock items can't be added. Qty can't exceed stock.

**Held Sales** — "Hold" parks the current cart with an optional reference.
Resume later from the Held Sales list — it restores the cart with *fresh*
prices/stock. Holds take no stock; stale (>24h) holds are flagged.

**Sales** — full invoice history. Admins see all; cashiers see their own.
From a sale an admin can process a **return** — stock goes back and the
sale is marked returned (can't be returned twice).

**Products** — name, SKU, barcode, category, purchase/sale price, stock,
reorder level, unit, image. Stock is **read-only** on the edit form — it
only changes through purchases, sales, returns, or stock adjustments.
Sale price must be ≥ purchase price.

**Categories / Suppliers / Customers** — master data. Suppliers show a
live balance (bought − paid). Customers show total spent + history.
The seeded "Walk-in Customer" can't be deleted.

**Purchases** — add items with unit costs; the server recomputes totals.
Paid status derives automatically: full / partial / due. Cancelling a
purchase reverses stock and balance — blocked if that stock was already
sold (would go negative).

**Stock Adjustments** — manual add/subtract with a required reason —
the audit trail for damages, corrections, etc.

**Expenses** — shop costs (rent, utilities, salary, etc.). Admin only;
they feed the Net Summary report.

**Shifts** — one open shift per cashier (enforced by UI + database).
Expected cash = opening + cash sales − cash returns. Closing shows the
difference as over/short.

**Reports** — 10 reports under Reports hub (admin): daily sales, by
product, by cashier, profit, stock value, low stock, purchases, expenses,
shifts, net summary. Returned sales and cancelled purchases are excluded.

**Settings** — store name/logo, currency symbol, tax rate %, receipt
footer. The tax rate applies at checkout automatically.

**Profile** — every user edits their own name, phone, avatar, password.
Email is the login identity and can't be changed.

## Rules the system guarantees

- Stock can never go below zero — checked in code *and* by the database.
- Prices and totals come from the database, never from what the browser sends.
- Sales, purchases, returns, adjustments, shift-close each run in one
  transaction — they either complete fully or not at all.
- Invoice numbers are sequential: `INV-2026-000001`, `INV-2026-000002`, …
- Nothing financial is ever deleted — sales/purchases keep status flags;
  master data uses soft deletes.
- Forms validate live in the browser *and* again on the server.
