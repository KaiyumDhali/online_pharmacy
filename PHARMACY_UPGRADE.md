# Pharmacy upgrade (performance for 40,000+ products + pharmacy features)

## After pulling this branch
```bash
php artisan migrate        # adds pharmacy columns, prescriptions table and indexes (safe to re-run)
php artisan optimize:clear
```
The index migration on the `stocks` / `products` tables can take a little while on a big database – run it outside business hours.

## Performance
- Product list, Product Stock report, and the new pharmacy reports use **server-side DataTables** (25-100 rows per request) instead of loading every row.
- Product pickers in Sales, Purchase, invoice edit pages and item-wise reports use **AJAX select2** (`products.search`, 30 results per page, matches name / generic / code / barcode) – the full catalogue is never rendered into the page.
- Stock summary is one aggregated query joined to products (no N+1 eager loading); the PDF uses plain rows.
- New indexes: `products` (code, name, generic, barcode, status+saleable, category, type, supplier), `stocks` (product+warehouse, product+batch+expiry, invoice, challan, date, type+date, expiry), `order_details`, `finance_transactions`.

## Pharmacy features
- Product: generic name, manufacturer, dosage form, strength, barcode, rack location, expiry alert days, **Rx required** and **controlled drug** flags.
- **FEFO selling**: sales (and sales invoice edit) take stock from the earliest-expiring, non-expired batch first and store batch/expiry on each stock-out row. POS shows the batches that will be used.
- **Expiry & Batch Stock** report (expired / 30 / 60 / 90 / 180 days / all batches, with stock value).
- **Low Stock / Reorder** list with suggested order quantity.
- **Prescription register**: selling an Rx / controlled product requires patient + doctor (and doctor reg. no. for controlled drugs); saved in `prescriptions`, with a controlled-drug filter.
- **Pharmacy dashboard** (expired, expiring, low stock, prescriptions today) and sidebar menu *Pharmacy*.
- Purchase invoice edit now keeps the batch / expiry of the lines.

Menu items use the existing `read stock report` permission.
