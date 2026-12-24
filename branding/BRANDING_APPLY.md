# Applying SEEF Ops branding without touching Dolibarr core code

Rule: **never edit a file under `htdocs/` that shipped with Dolibarr.**
Everything below uses Dolibarr’s own configuration, theme and custom-code layers.

## 1. Company / product identity — Admin UI (no code at all)

`Setup → Company/Organization` (`/admin/company.php`):

| Field | Value to set |
|---|---|
| Company/Organisation name | `SEEF Ops` (or `SEEF Systems`) |
| Country | your country (affects tax, VAT rules, currency defaults) |
| Company logo | upload the SEEF Ops logo — it becomes the PDF/email header logo |
| Email / URL | support address + product URL |
| Currency | PKR / USD / both via the Multi-currency module |

This single screen changes the name shown in the browser title, emails, invoices, PDFs and the login page.

## 2. PDF and invoice look — Admin UI

`Setup → PDF` (`/admin/pdf.php`): logo position, paper size, invoice numbering prefixes
(e.g. `SO-INV-`), terms/footer text including `© 2026 SEEF Systems. All rights reserved.`

## 3. Theme / colours — custom CSS (custom layer, not core)

Dolibarr reads look-and-feel overrides from its **custom** area, not from `htdocs/theme/`.

- Put custom CSS in: `htdocs/custom/<yourmodule>/css/*.css` and register it from a small custom module,
  **or** use `Setup → Display` (`/admin/ihm.php`) for supported display options.
- Directory to create: `/Users/imac/CRM_Eval/dolibarr/htdocs/custom/seefops/css/seefops.css`
  (`htdocs/custom/` is Dolibarr’s sanctioned place for anything of yours — it survives upgrades.)

## 4. Menus and module selection — Admin UI

`Setup → Menus` (`/admin/menus.php`) to choose the menu manager, and
`Setup → Modules/Applications` (`/admin/modules.php`) to switch off modules you do not resell.
Switching a module off keeps its data intact.

## 5. Extra fields for machinery sales — Admin UI, no code

`Setup → Dictionaries` and each module’s own *Complementary attributes* tab let you add fields such as:
crane model, capacity (ton), serial number, hourly/daily rental rate, site location, warranty end.
These are stored in `llx_*_extrafields` tables and survive core upgrades.

## 6. Your own copyright notice on your own code

Any PHP/JS/CSS file **you** write (under `htdocs/custom/`) starts with the block in
`COPYRIGHT_NOTICE.txt`. Do not paste that block onto Dolibarr core files.

## 7. What must stay in place (GPLv3)

- The full GPLv3 licence text (`COPYING`) must remain in the distribution.
- Original copyright notices in Dolibarr’s source files must not be removed or altered.
- You must give every customer who receives a copy the **corresponding source** (Dolibarr + your changes)
  and this `NOTICE.txt`.
- A customer-facing credit such as "Based on Dolibarr ERP & CRM (GPLv3)" is the clean way to satisfy
  the attribution expectation. It costs you nothing and avoids a support-hostile surprise later.

## 8. Do-not-touch list

`htdocs/*` except `htdocs/conf/conf.php` and `htdocs/custom/` · `scripts/` · `install/` ·
anything under `htdocs/includes/` (third-party libraries) · `COPYING` · `COPYRIGHT`.
