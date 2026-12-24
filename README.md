<div align="center">

# SEEF Ops

### Machinery Sales CRM built on Dolibarr 24.0.4

**Leads • Pipeline • Quotations • Machinery catalogue • HR & Payroll • Role-based access**

[![Licence: GPL-3.0-or-later](https://img.shields.io/badge/licence-GPL--3.0--or--later-2B7FFF.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://www.php.net/)
[![Dolibarr](https://img.shields.io/badge/Dolibarr-24.0.4-18181B.svg)](https://www.dolibarr.org/)
[![Status](https://img.shields.io/badge/status-active-success.svg)](#)

**🌐 Live product tour:** <https://sarfaraz-ahmad-sa.github.io/seefops-crm/>  
**📦 Repository:** <https://github.com/sarfaraz-ahmad-sa/seefops-crm>

</div>

![SEEF Ops dashboard](docs/screenshots/dashboard.png?v=3)

---

## Table of contents

- [What is SEEF Ops?](#what-is-seef-ops)
- [Demo](#demo)
- [Feature tour](#feature-tour)
- [Dolibarr modules included and enabled for the reference deployment](#dolibarr-modules-included-and-enabled-for-the-reference-deployment)
- [Tech stack](#tech-stack)
- [Quick start — local demo (macOS reference setup)](#quick-start--local-demo-macos-reference-setup)
- [Fresh installation on a new server](#fresh-installation-on-a-new-server)
- [Project structure](#project-structure)
- [Operations tooling](#operations-tooling)
- [Security and quality](#security-and-quality)
- [Licence and brand](#licence-and-brand)
- [Commercial use — buy / licence / customise](#commercial-use--buy--licence--customise)
- [Credits](#credits)

---

## What is SEEF Ops?

**SEEF Ops** is a complete, ready-to-use CRM for machinery sales and rental companies — cranes, construction equipment and similar high-value assets. It is built as a custom module on top of the mature **Dolibarr ERP & CRM 24.0.4** core and wraps it in a clean, consistent SEEF Ops interface.

The reference deployment is configured for **SEEF Systems** (Karachi, Pakistan), in **PKR**, **English (US)** and **Asia/Karachi** timezone.

### Why teams use it

| Problem | How SEEF Ops solves it |
|---|---|
| Leads arrive from Facebook, website, referrals, Instagram, LinkedIn, WhatsApp and walk-ins | One pipeline with lead source, campaign and project on every lead |
| Duplicate enquiries waste sales time | Automatic duplicate detection by phone/email with a duplicate review data bank |
| Unclear who owns which lead | Manual, round-robin or load-balanced distribution with routing rules and marketer roster |
| Follow-ups get forgotten | *Today's Work* worklist shows what is due, with stale-lead flags |
| No visibility on team performance | KPI dashboard, weighted pipeline, targets and cost-per-acquisition tracking |
| Quotes and equipment are in spreadsheets | Machinery catalogue, quotation flow and branded PDF letterhead for proposals, orders and invoices |
| Attendance and payroll are separate | Built-in attendance register, attendance import and payroll screens |
| Offices/yards need scoped access | Location-aware access control with per-team role profiles |
| Generic UI is hard to use | One icon language, clear page headers, consistent cards, tabs and status chips across every screen |

---

## Demo

### 1. Full demo video (59 seconds)

**▶ [Watch / download the demo video (MP4, 3.6 MB)](docs/media/seefops-full-demo.mp4)**

A real recording of the live application at `localhost:8081`: Dashboard KPIs → Pipeline → **creating a new lead from scratch** → saved lead detail → Today's Work → Lead Data Bank → Team Performance → Machinery Sales → HR & Payroll → Access Control.

It is embedded on the product tour page below. The video has no audio, is 1280×720 H.264 and is released under the same GPL-3.0-or-later licence as the project.

### 2. Visual product tour (public, no install needed)

**<https://sarfaraz-ahmad-sa.github.io/seefops-crm/>**

A polished static tour with the full demo video embedded, plus screenshots of every screen: dashboard, pipeline, lead detail, today's work, lead data bank, team performance, machinery sales, HR & payroll and access control.

### 3. Hands-on local demo

The full application is running on the reference machine at:

| | |
|---|---|
| URL | <http://localhost:8081> |
| Username | `admin` |
| Password | *set/reset with `Reset SEEF Ops Password.command` (not published in this repository)* |

1. Open <http://localhost:8081> (or double-click **`Open SEEF Ops.command`**).
2. Sign in as `admin`.
3. The reference database contains realistic sample records (crane enquiries, a won deal from Sany Cranes Karachi, a duplicate entry, a SANY STC500 50-ton mobile crane product) so all screens have something to show.

> **Demo credentials are intentionally not stored in the public repository.** On the reference machine, use the password shared privately, or run `Reset SEEF Ops Password.command` to set a new one. On a fresh install, the password is whatever you configure during Dolibarr setup.

### 4. Demo script for a sales walkthrough (10 minutes)

1. **Dashboard** — point out Total leads, Won deals, Revenue, Weighted pipeline and Open pipeline; change the period filter.
2. **Pipeline** — filter by stage/source; open the SANY STC500 won deal; show the duplicate-flagged lead.
3. **New lead** — create a lead and show source, campaign, project, location, revenue and next follow-up fields.
4. **Today's Work** — show follow-ups due today and stale-lead flags.
5. **Lead Data Bank / Duplicate Leads** — show all-lead search and the duplicate review screen.
6. **Lead Distribution / Routing rules** — assign a lead manually or switch routing mode between manual, round-robin and load-balance.
7. **Team Performance** — show the per-marketer matrix and conversion statistics.
8. **Sales** — open the machinery catalogue, the SANY STC500 equipment record and start a quotation.
9. **HR & Payroll** — mark attendance and view the payroll and HR dashboard tabs.
10. **Access control** — show location master, user locations and role profiles.
11. **PDF** — generate a quotation/invoice to show the SEEF Ops letterhead.

---

## Feature tour

### Dashboard
KPI cards (Total leads, Won deals, Revenue, Weighted pipeline, Open pipeline), configurable period, per-user or all-team scope, monthly targets and acquisition cost inputs.

![Dashboard](docs/screenshots/dashboard.png?v=3)

### Pipeline
Every lead with stage, source, owner, next follow-up and revenue. Filters, duplicate flag, bulk assignment hook, and an **Add new lead** flow.

![Pipeline](docs/screenshots/pipeline.png?v=3)

### Lead detail
Full lead card: stage, outcome, notes, follow-up history, response logging, duplicate links, edit and delete.

![Lead detail](docs/screenshots/lead-detail.png?v=3)

### Today's Work
The marketer's daily worklist: follow-ups due, overdue and stale leads.

![Today's Work](docs/screenshots/todays-work.png?v=3)

### Lead Data Bank
All leads searchable in one place, with duplicate review, owner filters and export-ready tables.

![Lead Data Bank](docs/screenshots/lead-databank.png?v=3)

### Team Performance
Per-marketer performance matrix — new leads, won deals, conversion, revenue, hours and activity in the selected period.

![Team performance](docs/screenshots/team-performance.png?v=3)

### Machinery Sales
Equipment catalogue, new quotation flow and sales pipeline, plus branded PDF models for proposals, sales orders and invoices.

![Machinery sales](docs/screenshots/machinery-sales.png?v=3)

### HR & Payroll
Attendance register, attendance import, payroll and HR dashboard tabs.

![HR & Payroll](docs/screenshots/hr-payroll.png?v=3)

### Access control
Location master (Karachi, Lahore, Islamabad yards), user-to-location assignment, role profiles, and optional strict location scoping.

![Access control](docs/screenshots/access-control.png?v=3)

### Login
Branded SEEF Ops login page with company logo and favicon.

![Login](docs/screenshots/login.png?v=3)

### Other screens
- **Lead Distribution** — manual or rule-based allocation with round-robin and load-balance modes.
- **Routing rules** — rules, marketer roster and a routing simulator.
- **SEEF Ops setup** — appearance (density and accent colour), company PDF details (NTN/STRN/terms) and module options.
- **Dictionaries** — editable lists for stages, sources, campaigns, outcomes, junk reasons, projects, attendance statuses and locations.

---

## Dolibarr modules included and enabled for the reference deployment

The custom **SEEF Ops** module (id `105401`, version `1.0.0`) sits alongside Dolibarr core modules. The reference deployment has these enabled:

**Core and commercial:** Third parties, Contacts, Proposals, Sales orders, Invoices, Products & Services, Stock, Projects, Tickets, Agenda, Contracts, Bank & Cash, Expenses, Suppliers, Shipments, HRM, Holidays, Resources, Mailing, Email, Export, Import, API, Knowledge Management, AI.

**Productivity / automation modules switched on:** Notification, Email Collector, Webhook, Zapier, Multi-Currency, Bookmark, Data Policy, Gravatar, Workflow, Margin, Subtotals, Scheduled jobs (Cron).

> A fresh install enables only what you activate under *Setup → Modules*. The list above reflects the reference deployment.

---

## Tech stack

| Layer | Technology |
|---|---|
| Core ERP/CRM | [Dolibarr](https://github.com/Dolibarr/dolibarr) **24.0.4** (GPL-3.0-or-later) |
| Custom module | `htdocs/custom/seefops/` — PHP 8.1+, Dolibarr module APIs |
| Database | MySQL / MariaDB (`utf8`, InnoDB) — 336 tables on the reference install |
| Frontend | Server-rendered PHP, modular CSS design tokens, inline SVG icon system (66 icons), CSS masks for menu/status chips, locally bundled Mermaid for diagrams — no CDN needed |
| PDF | Custom `pdf_seefops` models extending Dolibarr PDF engine for proposals, orders and invoices |
| Language | English (US) + translations in `htdocs/custom/seefops/langs/en_US/seefops.lang` |
| Reference OS | macOS + Homebrew PHP 8.4 + MySQL, PHP built-in server on `127.0.0.1:8081` |
| Automation | launchd agents (auto-start web server, nightly backup/maintenance), bash tooling |

---

## Quick start — local demo (macOS reference setup)

These are the exact steps for the reference machine (project at `/Users/imac/CRM_Eval`).

```bash
# 1. Check the stack
cd /Users/imac/CRM_Eval
bash tools/seefops-health.sh          # database, web server, code, backups, disk, logs

# 2. Start everything (MySQL + PHP web server) if it is not already running
bash tools/seefops-up.sh              # or double-click "Open SEEF Ops.command"

# 3. Open the CRM
open http://localhost:8081
```

**Convenience launchers (double-click in Finder):**

| File | Action |
|---|---|
| `Open SEEF Ops.command` | Start MySQL + web server and open the browser |
| `Stop SEEF Ops.command` | Stop the web server (auto-start unloaded for this session) |
| `Backup SEEF Ops Now.command` | Run database dump + documents archive immediately |
| `Check SEEF Ops Health.command` | Full health report |
| `Reset SEEF Ops Password.command` | Set a new password for `admin` (or pass another login) |
| `Install SEEF Ops Auto-Start.command` | Install launchd agents: start at login + nightly backup 02:15 |
| `Uninstall SEEF Ops Auto-Start.command` | Remove both agents |

**Requirements on macOS:** PHP 8.4 with `mysqli` extension, MySQL service (`brew services start mysql`), and the `dolibarr/htdocs/conf/conf.php` file pointing at your database.

---

## Fresh installation on a new server

The repository contains the full Dolibarr 24.0.4 core plus the SEEF Ops module and branding. Database dumps, `conf.php`, logs and customer data are **not** in the repository.

1. **Prerequisites** — PHP 8.1+ (8.4 recommended) with extensions required by Dolibarr (`mysqli`, `mbstring`, `gd`, `xml`, `zip`, `curl`, `intl`), MySQL 8+/MariaDB 10.6+, a web server or the PHP built-in server for evaluation.
2. **Clone the repository** to `/Users/imac/CRM_Eval` (or adapt paths in `tools/seefops-env.sh` and `launchd/*.plist`).

   ```bash
   git clone https://github.com/sarfaraz-ahmad-sa/seefops-crm.git /Users/imac/CRM_Eval
   ```

3. **Create the database** and a MySQL user with full privileges on it. Grant `RELOAD, LOCK TABLES, EVENT` for backups/dumps.
4. **Configure Dolibarr** — create `dolibarr/htdocs/conf/conf.php` from `conf.php.example` (or run the Dolibarr installer `/install/`) with your URL root, document root, data root and database credentials. For a URL-based install, use `/install/index.php` as documented by Dolibarr.
5. **Point the web server** at `dolibarr/htdocs`. For local evaluation, the bundled router gives the same behaviour as Apache/Nginx rewrite rules:

   ```bash
   php -S 127.0.0.1:8081 -t dolibarr/htdocs dolibarr-router.php
   ```

6. **Log in** to Dolibarr with your admin account, open **Setup → Modules → SEEF Ops** and enable the module. Confirm that the SEEF Ops menu appears (top menu **SEEF Ops**).
7. **Configure** *Setup → Company/Organization* (name, logo, address, NTN/STRN), *Setup → Emails* (sender + SMTP), language and timezone. Upload the SEEF Ops logos from `dolibarr/documents/` is not needed — they are generated from `htdocs/custom/seefops/img/` if you want PDF letterhead; the reference logos are in `dolibarr/documents/mycompany/logos/` (runtime data, recreate from the SVG source).
8. **Optional:** run `tools/seefops-agent.sh install` on macOS to enable auto-start and nightly maintenance.

> **Note:** the bash tooling and launchd plists use the reference path `/Users/imac/CRM_Eval` and macOS Homebrew paths. On Linux/Windows servers use standard Apache/Nginx + PHP-FPM + MySQL and schedule `tools/seefops-maintenance.sh` with cron/systemd timers instead.

---

## Project structure

```text
.
├── README.md                        ← this file (overview, demo, install, licence)
├── HOW-TO-USE.md                    ← day-to-day operator guide (screens, roles, backups)
├── LICENSE                          ← GPL-3.0 full text for the whole distribution
├── dolibarr/                        ← Dolibarr ERP & CRM 24.0.4 core (unmodified) + runtime dirs
│   ├── COPYING / COPYRIGHT          ← upstream GPLv3 licence and copyright notices
│   ├── htdocs/
│   │   ├── conf/                    ← local config (gitignored — contains DB credentials)
│   │   └── custom/seefops/          ← ★ SEEF Ops module (60 files, original work)
│   │       ├── dashboard.php        ← KPI dashboard
│   │       ├── sales.php            ← machinery sales / quotations
│   │       ├── hr.php               ← attendance + payroll
│   │       ├── acl.php              ← access control (locations, roles, permissions)
│   │       ├── leads/               ← pipeline, card, today's work, data bank, performance, distribution
│   │       ├── admin/               ← setup, routing rules
│   │       ├── class/               ← SeefopsLead, SeefopsAcl, SeefopsHr
│   │       ├── core/                ← module descriptor, helpers, PDF models
│   │       ├── css/                 ← brand layer + 66-icon design system
│   │       ├── js/vendor/           ← bundled Mermaid (MIT)
│   │       ├── sql/                 ← 27 install tables/dictionaries
│   │       ├── langs/en_US/         ← translations
│   │       ├── img/                 ← SEEF Ops logos, favicon, fonts
│   │       └── NOTICE.txt           ← module licence + third-party notice
│   └── scripts/                     ← Dolibarr CLI scripts (incl. cron runner)
├── dolibarr-router.php              ← dev router for PHP built-in server (404s, /conf block)
├── router.php                       ← earlier EspoCRM evaluation router (unused)
├── branding/                        ← licence/branding notices, third-party inventory, trademark checklist
├── tools/                           ← operations scripts (see below)
├── launchd/                         ← macOS LaunchAgent plists (web server + nightly maintenance)
├── docs/
│   ├── index.html                   ← static product tour (GitHub Pages): embedded demo video, lightbox gallery, FAQ, JSON-LD/OG meta
│   ├── favicon.svg                  ← SEEF Ops brand mark
│   ├── apple-touch-icon.png
│   ├── media/
│   │   ├── seefops-full-demo.mp4    ← 59-second full product demo (1280×720, H.264, 3.6 MB)
│   │   ├── seefops-full-demo-poster.jpg
│   │   └── og-card.png              ← 1200×630 social share card
│   └── screenshots/                 ← PNG screenshots used by README and tour
├── backups/                         ← runtime DB dumps + document archives (gitignored)
├── logs/                            ← runtime logs (gitignored)
├── espocrm/                         ← unused EspoCRM evaluation folder (gitignored)
├── downloads/                       ← downloaded packages (gitignored)
└── *.command                        ← double-click launchers for macOS (see Quick start)
```


### Inside the SEEF Ops module

| Path | Responsibility |
|---|---|
| `core/modules/modSeefops.class.php` | Module descriptor: menus, rights (`105402`–`105415`), dictionaries, PDF model registration |
| `core/lib/seefops.lib.php` | UI helpers: page header, tabs, KPI cards, badges, callouts, empty states, icon set (66 shapes) |
| `core/modules/{propale,commande,facture}/doc/pdf_seefops.modules.php` | Custom PDF letterhead for proposals, orders and invoices |
| `leads/list.php`, `leads/card.php` | Pipeline list + lead create/view/edit, duplicate detection, notes and responses |
| `leads/todayswork.php`, `leads/databank.php`, `leads/performance.php`, `leads/distribution.php` | Daily worklist, data bank, team matrix, assignment |
| `sales.php` | Equipment catalogue, quotation start, sales pipeline |
| `hr.php` | Attendance register, payroll, import, HR dashboard |
| `acl.php`, `admin/rules.php`, `admin/setup.php` | Access control, routing rules, module settings |
| `css/seefops.css`, `css/seefops-brand.css.php` | Design tokens, branded components, icon system, top-menu icon skins |
| `class/seefopslead.class.php`, `class/seefopsacl.class.php`, `class/seefopshr.class.php` | Domain logic |

---

## Operations tooling

All scripts live in `tools/` and are safe to run repeatedly.

| Script | Purpose |
|---|---|
| `seefops-env.sh` | Shared settings + credential-safe MySQL helper (uses a temporary mode-600 option file; never puts passwords on the command line) |
| `seefops-up.sh` | Bring MySQL + web server up and wait until the login page answers |
| `seefops-server.sh` | `start` / `stop` / `restart` / `status` of the PHP web server on `127.0.0.1:8081` |
| `seefops-mysql.sh` | `start` / `stop` / `restart` / `status` of Homebrew MySQL |
| `seefops-maintenance.sh [retention-days]` | Database dump (`--single-transaction --set-gtid-purged=OFF`), documents tar, retention cleanup (default 30 days), Dolibarr scheduled jobs, log rotation. Never leaves a truncated dump behind. |
| `seefops-health.sh [login]` | Health report: MySQL, web server, agents, login page branding, pages behind login, PHP lint of custom module, latest backup age, disk space, fatal errors in log |
| `seefops-reset-password.sh [login]` | Set a new password (bcrypt cost 12) for `admin` or another login; generates a strong one if left empty |
| `seefops-agent.sh` | `install` / `uninstall` / `restart-web` / `status` for the launchd agents |

**Backups on the reference machine:** nightly at 02:15 into `backups/` (`db_<name>_<stamp>.sql.gz` + `documents_<stamp>.tar.gz`), 30-day retention. A dump was test-restored into a clean database: 336 tables, users and leads came back.

---

## Security and quality

- **No core modifications** — every SEEF Ops change lives under `htdocs/custom/seefops/`, `branding/`, `tools/`, `launchd/` or the router. Upgrades of Dolibarr core remain possible without merge conflicts.
- **Production mode** enabled in `conf.php`; `/conf/` blocked by the router; unknown `.php` paths return real 404s (not a silent home page).
- **Passwords** hashed with bcrypt cost 12; `pass_temp` cleared; password reset tool never echoes or logs the password.
- **CSRF tokens** on custom forms and links (including the previously missing tokens on "New group" links).
- **Least privilege** — Sales Team group has only the rights a marketer needs.
- **Secrets never committed** — `conf.php`, database dumps, `.env`-style files, logs, backups and documents are gitignored; history was scanned before publication.
- **Verified** — PHP lint on all 50+ module files, file-geometry test for all 66 icons (20×20 grid), authenticated smoke tests across every module page and core page, end-to-end lead creation test as a non-admin Sales Team user, backup restore test, health check 11 OK / 0 failures.
- **Demo video is a real capture** — during recording a lead (*Quetta Cranes & Equipment*, WhatsApp source, PKR 3,500,000) was created through the real UI and saved to the database; the recording pauses on the resulting lead card with the "Saved" confirmation. The recording is available at [docs/media/seefops-full-demo.mp4](docs/media/seefops-full-demo.mp4).

---

## Licence and brand

| Part | Copyright | Licence |
|---|---|---|
| Dolibarr ERP & CRM 24.0.4 core | Dolibarr project and contributors | **GPL-3.0-or-later** — see `dolibarr/COPYING`, `dolibarr/COPYRIGHT` |
| SEEF Ops module + branding (`htdocs/custom/seefops/`, 56 source files) | **© 2026 SEEF Systems. All rights reserved.** | **GPL-3.0-or-later** — licence + copyright header in every file |
| Mermaid diagram renderer (bundled) | Knut Sveidqvist and contributors | MIT — notice in `dolibarr/htdocs/custom/seefops/NOTICE.txt` |
| Other Dolibarr-bundled libraries (TCPDF, jQuery, Chart.js, …) | respective authors | GPLv3-compatible; inventory in `branding/THIRD_PARTY_LICENSES.md` |

- The whole distribution is **free software under GPLv3**: you may use, study, modify and redistribute it.
- **SEEF Ops** and **SEEF Systems** are brand names of SEEF Systems (trademark filing pending — not registered). The **Dolibarr** name is a trademark of the Dolibarr foundation and is used only factually to state what the product is built on.
- Shipped notices: `branding/NOTICE.txt`, `branding/COPYRIGHT_NOTICE.txt`, `branding/THIRD_PARTY_LICENSES.md`, `dolibarr/htdocs/custom/seefops/NOTICE.txt`, `branding/TRADEMARK_AND_COPYRIGHT_CHECKLIST.md`.
- **When you redistribute a copy:** keep `LICENSE`, `dolibarr/COPYING` and copyright notices intact, hand over the corresponding source (including any changes you made), and ship the notices above.

---

## Commercial use — buy / licence / customise

GPLv3 does **not** stop anyone from making money. It guarantees that buyers receive the source code and the same freedoms you received. What customers pay for is the product experience, expertise and ongoing service:

| Offer | What the customer gets |
|---|---|
| **SEEF Ops — turnkey setup** | Installation on the customer's server or cloud, company branding, logo, PDF letterhead, users, roles, locations, dictionaries, SMTP, timezone, backups and health checks |
| **Managed hosting / support** | Managed instance, monitoring, updates, nightly backups, priority support |
| **Customisation** | New pipeline stages, custom fields, reports, extra modules, integrations (WhatsApp, SMS, payment gateways, FBR e-invoicing, etc.) |
| **Training & onboarding** | Team training on pipeline, follow-up discipline, distribution, performance review |
| **Source-code licensing** | Full source is always available under GPLv3; paid packages bundle installation and support |

**Interested in SEEF Ops?** Open an issue or contact the maintainer on GitHub: [@sarfaraz-ahmad-sa](https://github.com/sarfaraz-ahmad-sa) — or use the contact details on your SEEF Systems quotation.

> Selling the software is allowed; replacing the SEEF Systems brand or removing copyright/licence notices is not permitted. For trademark registration steps, see `branding/TRADEMARK_AND_COPYRIGHT_CHECKLIST.md`.

---

## Credits

- **Dolibarr ERP & CRM** — <https://github.com/Dolibarr/dolibarr> — GPL-3.0-or-later; thank you to the Dolibarr project and all contributors.
- **Mermaid** — MIT — for dashboard diagrams.
- **SEEF Systems** — product design, SEEF Ops module, branding, tooling and documentation.

---

<div align="center">
<sub>© 2026 SEEF Systems. SEEF Ops is free software under GPL-3.0-or-later. Built on Dolibarr ERP & CRM.</sub>
</div>
