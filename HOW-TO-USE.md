# SEEF Ops CRM — how to use it

Local CRM for SEEF Systems. Dolibarr 24.0.4 core (GPLv3) + the SEEF Ops custom module.
Short Roman-Urdu summary: is folder mein double-click wali `.command` files hain —
`Open SEEF Ops.command` se CRM khul jata hai, aur `Check SEEF Ops Health.command` se poori health report.

## 1. Open the CRM

- Double-click **`Open SEEF Ops.command`** → starts everything and opens the browser.
- Or simply open <http://localhost:8081> (it stays running in the background).
- Sign in with the **admin** login. Lost the password? Double-click
  **`Reset SEEF Ops Password.command`** (type the new password when asked).

The CRM now starts automatically with your Mac and keeps running (`Install SEEF Ops Auto-Start.command`
installs that; run it once). The server listens on `127.0.0.1` only, so it is not visible on the network.

## 2. The daily screens

Top menu **SEEF Ops**:

| Screen | For |
|---|---|
| Dashboard | Sales KPIs, targets, cost per acquisition |
| Pipeline | Lead list, filters, new lead, duplicate flagging |
| Today's Work | Follow-ups due today per marketer |
| Lead Data Bank | All leads, duplicate review |
| Distribution | Assign / reassign leads, routing rules |
| Sales | Machinery quotations and equipment |
| HR & Payroll | Attendance, payroll items |
| Access control | Locations, role profiles, groups |

Standard Dolibarr menus (Third parties, Contacts, Proposals, Orders, Invoices, Products,
Projects, Tickets, Agenda) work as usual.

## 3. Who can see what

- **admin** — everything.
- **sara.marketer** — member of the *Sales Team* group: sees her leads, can create/edit leads,
  third parties, proposals, orders, invoices (read), agenda, projects, tickets.
- New user? Create it under *Users & Groups → Users*, then add it to the **Sales Team** group.
  A user without rights sees "Access denied" on every page — that is normal Dolibarr behaviour
  (an admin account does **not** get rights automatically; rights come from the group or the
  user's own permission checkboxes).

## 4. Backups

- Every night at **02:15** the whole database and the uploaded documents are saved into `backups/`
  (kept 30 days), and Dolibarr's scheduled jobs run.
- Backup by hand: double-click **`Backup SEEF Ops Now.command`**.
- A dump has been test-restored — the archive imports back into a clean database (336 tables).

## 5. Maintenance scripts (`tools/`)

| Script | Purpose |
|---|---|
| `seefops-up.sh` | ensure MySQL + web server are up, wait until the login page answers |
| `seefops-server.sh` | `start` / `stop` / `restart` / `status` of the web server |
| `seefops-mysql.sh` | `start` / `stop` / `status` of the MySQL service |
| `seefops-maintenance.sh` | backup + retention + Dolibarr cron + log rotation |
| `seefops-health.sh [login]` | full health report (optionally tests pages behind the login) |
| `seefops-reset-password.sh [login]` | set a new password for a login (default `admin`) |
| `seefops-agent.sh` | `install` / `uninstall` / `status` / `restart-web` of the auto-start agents |

Logs are in `logs/` (`web.log`, `maintenance.log`).

## 6. Stop it

- **`Stop SEEF Ops.command`** stops the web server (MySQL keeps running). Because auto-start is
  installed, launchd would restart it immediately, so the command also unloads auto-start for the
  current session — it comes back the next time you log in. Run `Open SEEF Ops.command` to bring it
  back straight away.
- **`Uninstall SEEF Ops Auto-Start.command`** removes auto-start and the nightly backup for good.

## 7. Look and icons

The interface uses one icon language everywhere (the same idea as the Shopify admin):
a 20x20 grid, one stroke weight, no fills, no colour of their own — they take the colour of
their context. Nothing is downloaded, every shape is inline SVG or a CSS mask.

- Icon set + helpers: `core/lib/seefops.lib.php` (`seefops_icon_paths()`, `seefops_icon()`,
  `seefops_tone_icon()`, `seefops_icon_for_label()` — 65 shapes).
- In the screens: page header icon, KPI card chips, tab strip, badges, callouts, empty states.
- In the menus: the SEEF Ops top tab and all its left menu entries.
  `llx_menu.prefix` is a varchar(255) so the menu entries carry a short class
  (`sf-mi sf-mi-<name>`) and the shape is drawn with a CSS mask instead of inline SVG.
- Top menu bar: the core entries (Home, Third parties, Products, ...) are drawn by Dolibarr with
  Font Awesome glyphs; the module CSS hides those glyphs and draws the matching shape from the same
  set — purely visual, no core file is touched.
- All of it lives in `css/seefops.css` (sections "SEEF Ops icon system" and "Top menu bar").

## 8. Licence and brand

| Part | Owner | Licence |
|---|---|---|
| Dolibarr ERP & CRM 24.0.4 core (menus, invoices, PDF engine, database) | Dolibarr project and contributors | **GPL-3.0-or-later** — `COPYING` at the root of `dolibarr/` |
| SEEF Ops module + branding (`htdocs/custom/seefops/`, 56 files) | **© 2026 SEEF Systems** | **GPL-3.0-or-later** — every file carries the copyright + licence header |

Shipped notices: `branding/NOTICE.txt` (product notice), `branding/COPYRIGHT_NOTICE.txt`
(header block for new files), `branding/THIRD_PARTY_LICENSES.md` (bundled libraries),
`htdocs/custom/seefops/NOTICE.txt` (Mermaid, MIT).

- **Brand:** "SEEF Ops" and "SEEF Systems" are SEEF Systems brand names (not registered yet —
  filing checklist in `branding/TRADEMARK_AND_COPYRIGHT_CHECKLIST.md`). The name "Dolibarr" belongs
  to the Dolibarr foundation and appears only in the licence notices and file headers, never as a
  product name. The interface shows only SEEF branding: no wiki/help links, footer shows
  "SEEF Ops — machinery sales CRM by SEEF Systems".
- **Obligations when shipping to a customer:** keep `COPYING` and the copyright notices, hand over the
  corresponding source (including our changes), and ship `NOTICE.txt` + the third-party inventory.
- No core file has been modified: all of our code lives in `htdocs/custom/`.

## 9. Notes

- Core Dolibarr files are never edited. All customisation lives in
  `dolibarr/htdocs/custom/seefops/` and in the database (theme, logo, modules, dictionaries).
- The database user `doli_preview` was additionally granted `RELOAD, LOCK TABLES, EVENT` so that
  backups (this one and Dolibarr's own *Setup → Backup*) can run.
- `espocrm/` (the other CRM candidate) is unused — its installation is incomplete and does not run.
