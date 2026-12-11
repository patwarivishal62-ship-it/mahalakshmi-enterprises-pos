# cardio12 POS — Technical Specification

Faithful-recreation reference extracted from the imported source tree (1,761 files).
Every statement below is grounded in the code; file paths are relative to the repo root.

---

## 1. Overview & Stack

**cardio12** is a PHPRunner-generated PHP/MySQL point-of-sale application for Mahalakshmi
Enterprises (delivery challans, purchase invoices, tax invoices, stock, customers, units, VAT).

| Layer | Technology |
| --- | --- |
| Generator | PHPRunner 10.x (server-rendered pages, `$tdata*` settings arrays, `TLayout` templates) |
| Language | PHP (mixed PHP4-style `mysql_*` in custom pages, mysqli/mysqli in newer paths) |
| Database | MySQL, connection `cardio at localhost` (see §3) |
| Frontend | jQuery + jQuery UI (smoothness), Bootstrap 3 **Cerulean** theme, YUI libs, runnerJS |
| Layouts | `list_bootstrap`, `menu_bootstrap1`; themes `OfficeOffice` (desktop), `MobileOffice` (mobile) |
| Spreadsheets | PHPExcel (bundled twice: `plugins/PHPExcel` and `dc/plugins/PHPExcel`, 167 files each) |
| Email | PHPMailer (`libs/phpmailer`, `dc/libs/phpmailer`) |
| Number→words | PEAR `Numbers_Words` (`purchase_invoice/Numbers`, `tax_invoice/Numbers` incl. PEAR) |
| Custom screens | Hand-written Bootstrap pages under `tax_invoice/` and `purchase_invoice/` (CDN assets) |

---

## 2. Repository Layout

```
/ (root)                     PHPRunner app #1 — main POS screens
├── index.htm                Entry: meta-refresh → menu.php
├── menu.php + templates/    Navigation (81 templates incl. per-page layouts & print forms)
├── <table>_{list,add,edit,search,view}.php    Generated pages for 7 tables
├── stock_print, units_{print,export,import}, vat_{print,export,import}
├── dc_autocomplete.php      Autocomplete AJAX for DC form
├── buttonhandler.php        Button-event dispatcher (empty — no custom buttons wired)
├── checkduplicates.php      Unique-field duplicate check (AJAX)
├── autofillfields.php       Lookup autofill (AJAX)
├── lookupsuggest.php        Lookup suggestion query (AJAX)
├── searchsuggest.php        Search-as-you-type suggestion (AJAX)
├── combo.php, fulltext.php  Combo-box data / full-text search helpers
├── mfhandler.php            blueimp jQuery-File-Upload handler (file fields + PDF inline)
├── imager.php, pdfprogress.php, securitycode.php, ie8css.php   Utilities (image, PDF progress, captcha, IE8 CSS)
├── dc/                      PHPRunner app #2 — parallel sub-app (own menu, include/, templates/,
│                            styles/, PHPExcel, pagestyles) covering customers, dc, stock,
│                            tax_invoice, units, vat (NOT purchase_invoice)
├── tax_invoice/             ★ Custom tax-invoice POS form (hand-written)
├── purchase_invoice/        ★ Custom purchase-order POS form (hand-written)
├── include/                 Core runtime: dbcommon, appsettings, per-table *_settings/*_variables,
│   ├── dal/                 Data-access layer per table (cardio_at_localhost__<table>.php)
│   ├── lang/                14 languages (cs da de en es fi fr hu it nl no pl pt ru sv + en/uk, pt/br)
│   └── validate/, lang/     Validation helpers
├── classes/                 PHPRunner engine (runnerpage, listpage, search*, controls, charts, cipherer)
├── connections/             DB drivers (MySQL/MySQLi/PDO/Postgre/…), ConnectionManager, dbfunctions, dbinfo
├── plugins/PHPExcel/        Spreadsheet engine (167 files)
├── libs/phpmailer/          Email
├── styles/                  OfficeOffice theme (6 css + 49 sprites), Bootstrap Cerulean css, defaults
├── fonts/OpenSans/          Fonts + Apache License.txt
├── images/, templates/      Assets and page templates
├── runnerJS/events/         pageevents_tax_invoice.js (client events, tax invoice only)
├── purchase_invoice/Numbers/, tax_invoice/Numbers/   PEAR trees (words + math + PEAR packages)
└── include/yui/, include/jquery-ui/, include/runnerJS/   Bundled JS libs
```

Two parallel PHPRunner trees exist: **root** (primary) and **`dc/`** (a second generated site with
its own menu/styles covering customers, dc, stock, tax_invoice, units, vat — no purchase_invoice
pages). Both point at the same MySQL schema.

---

## 3. Connection & Session Configuration

Hard-coded in `connections/ConnectionManager.php::_setConnectionsData()`:

```php
$data["connId"]        = "cardio_at_localhost";
$data["connName"]      = "cardio at localhost";
$data["connStringType"] = "mysql";
$data["connInfo"][0]   = "localhost";   // host
$data["connInfo"][1]   = "root";        // user
$data["connInfo"][2]   = "";            // password (empty)
$data["connInfo"][4]   = "cardio";      // database
$data["leftWrap"]      = "`";  $data["rightWrap"] = "`";
```

Table→connection map (`_setTablesConnectionIds`): all 7 tables → `cardio_at_localhost`.

- Session cookie name: `s1499683080` (`include/dbcommon.php`).
- **No authentication**: `nSecOptions = 0` on every table; no login/logout pages exist.
- Entry flow: `index.htm` → meta refresh → `menu.php` → table list pages.

---

## 4. Database Schema (MySQL, database `cardio`)

Field types are PHPRunner `FieldType` codes: **3** = Number (INT), **200** = Char (VARCHAR),
**400** = Memo (TEXT). `id` is `FieldType=3, AutoInc=true` on every table → `INT AUTO_INCREMENT PRIMARY KEY`.
Everything except `stock.qty` and `tax_invoice.shipping` is stored as text-typed columns —
a faithful recreation must keep this (calculations happen in PHP, not SQL).

### 4.1 `customers` (3 fields)
`id` (AI), `customer_name`, `customer_address`

### 4.2 `stock` (3 fields)
`id` (AI), `products`, `qty` (Number, **not** auto-inc)

### 4.3 `units` (2 fields)
`id` (AI), `units`

### 4.4 `vat` (2 fields)
`id` (AI), `vat`

### 4.5 `dc` — delivery challan (41 fields)
```
id(AI), dc_no, date, party_name, party_address, your_order_no, order_date, dcshiping,
prod_1..prod_10, prod_1_qty..prod_10_qty, prod_1_utp..prod_10_utp,
Site, gstin_no, transporter
```
(10 line items × name / qty / UTP = unit-price triple; all Char.)

### 4.6 `purchase_invoice` (59 fields)
```
id(AI), seller, po_date, po_no, shipping_address,
s1..s8,                                  ← legacy line-name slots, NOT used by current form (0 refs)
prod_1..prod_8,                          ← actual line-item names posted by the form
prod_1_qty..prod_8_qty,
prod_1_unit..prod_8_unit,                ← per-line unit
prod_1_rate..prod_8_rate,
prod_1_total..prod_8_total,
total, vat_value, vat_amt, shipping_chgs, grand_total, rupees_in_words
```

### 4.7 `tax_invoice` (129 fields) — the core GST invoice
```
id(AI), party_name, party_address, invoice_no, invoice_date,
dc_no, dc_date, order_no, order_date, shipping(Memo 400), tin_no,
prod_1..prod_8,
prod_1_qty..prod_8_qty,
prod_1_unit..prod_8_unit,
prod_1_rate..prod_8_rate,
prod_1_total..prod_8_total,
total, vat, vat_amt, grand_total, rupees_in_words, invoice_type,
prod_1_cgst..prod_8_cgst,   prod_1_sgst..prod_8_sgst,   prod_1_igst..prod_8_igst,   (GST % per line)
prod_1_hsn..prod_8_hsn,                                             (HSN code per line)
prod_1_cgst_amt..prod_8_cgst_amt, prod_1_sgst_amt..prod_8_sgst_amt, prod_1_igst_amt..prod_8_igst_amt,
cgst_total, sgst_total, igst_total,                                 (column sums)
prod_1_gtotal..prod_8_gtotal,                                       (line grand incl. GST)
grand_grand_total, total_gst, transporter, vehicle_no, state_code
```

Per-table metadata lives in `include/<table>_settings.php` (labels, list/view/add/edit/search field
sets, `.sqlHead` SELECT list, search config) and `include/<table>_variables.php` (query objects).
DAL wrappers: `include/dal/cardio_at_localhost__<table>.php`.

**Page field sets** (from settings): each table exposes list/view/add/edit/search field arrays;
`customers` has `listFields = customer_name, id, customer_address`; update-in-list enabled
(`bUpdateSelected`) on all tables.

---

## 5. Page Inventory & Routing

### Root app (per table)

| Table | list | add | edit | search | view | print | export | import | extra |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| customers | ✓ | ✓ | ✓ | ✓ | ✓ | – | – | – | |
| dc | ✓ | ✓ | ✓ | ✓ | ✓ | – | – | – | `dc_autocomplete.php` |
| stock | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | – | – | |
| tax_invoice | ✓ | ✓ | ✓ | ✓ | ✓ | – | – | – | custom folder (§6) |
| purchase_invoice | ✓ | ✓ | ✓ | ✓ | ✓ | – | – | – | custom folder (§6) |
| units | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | |
| vat | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | |

Templates: `templates/<page>.htm` for every page above (incl. `tax_invoice_view - Copy.htm`, a
stray duplicate kept for fidelity).

### `dc/` sub-app
Own copies of `menu.php`, `index.htm`, handlers, and generated pages for **customers, dc, stock,
tax_invoice, units, vat** (list/add/edit/search/view + units/vat print/export/import), plus its own `include/`, `lang/`,
`templates/`, `styles/` (BoldOrange theme), `pagestyles/` (18 css incl. 6 touch/IE variants),
`plugins/PHPExcel`, `libs/phpmailer`, `images/`, `fonts/`.

### Utility/AJAX endpoints (root and dc/)
| Endpoint | Purpose |
| --- | --- |
| `checkduplicates.php` | `SELECT count(*)` duplicate check for unique fields |
| `autofillfields.php` | Fills sibling fields from a lookup row (lookupF/lookupTable/where) |
| `lookupsuggest.php` | Type-ahead values for lookup controls |
| `searchsuggest.php` | Distinct-value suggestions for search fields (LIMIT n) |
| `combo.php` | Combo-box option data |
| `fulltext.php` | Full-text search helper |
| `buttonhandler.php` | Button event dispatch — **no handlers registered** (empty) |
| `mfhandler.php` | File upload/download (blueimp), PDF inline rendering |
| `imager.php` / `pdfprogress.php` | Image scaling / PDF progress polling |
| `securitycode.php` | CAPTCHA image |
| `dc_autocomplete.php` | DC form autocomplete |

---

## 6. Custom POS Screens (hand-written, non-PHPRunner)

Two parallel folders implement the actual data-entry forms with Bootstrap CDN + typeahead:

### `tax_invoice/` — GST tax-invoice form
| File | Role |
| --- | --- |
| `index.php` (34 KB) | "CMS-TAX-INVOICE FORM" — full invoice UI; loads Bootstrap 3/4 + Font Awesome + jQuery 1.11 + `typeahead.min.js` from CDNs; product typeahead → `search.php`; posts to `echo.php` |
| `search.php` | AJAX: `SELECT * FROM stock WHERE products LIKE '%key%'` (db `cardio`, legacy `mysql_*`) → JSON |
| `party_name.php` | AJAX: customer-name suggest — **connects to db `rasamalla`, not `cardio`** (defect, §9) |
| `rupees.php` | Standalone `NumbersToWords` class (karlrixon algorithm) |
| `echo.php` (16 KB) | POST handler: recomputes all line totals server-side, `INSERT INTO tax_invoice (…129-col list…)`, then **decrements stock** for prod_1..8 (`UPDATE stock SET qty=qty-N WHERE products='…'`), redirects to `http://localhost/cardio12/tax_invoice_list.php` (hard-coded, §9) |

### `purchase_invoice/` — purchase-order form
Same file set; `index.php` posts to `echo.php` which:
1. Recomputes line totals / vat / grand total,
2. `INSERT INTO purchase_invoice (…59-col list…)`,
3. **Increments stock** (`qty=qty+N`) for prod_1..8,
4. Redirect (commented out in current code) to `purchase_invoice_list.php`.

---

## 7. Business Rules & Calculations

### 7.1 Line & document math (both invoice types)
```
line_total[i]   = prod_i_qty × prod_i_rate            (empty qty → empty total)
total           = Σ line_total[i]                     (i = 1..8)
vat_amt         = total × vat / 100
grand_total     = total + vat_amt
rupees_in_words = Numbers_Words::toWords(grand_total)
```
Purchase server-side recompute (`purchase_invoice/echo.php`): `vat_amt = total × vat_value / 100`,
`grand_total = total + vat_amt`. `shipping_chgs` is accepted from POST and stored but **not** added
into the server-side grand_total (client may include it — server value wins on insert).

### 7.2 GST breakdown (tax_invoice only)
Per line: `prod_i_cgst/sgst/igst` = GST rates (%), `prod_i_*_amt = line_total × rate/100`,
`prod_i_gtotal = line_total + cgst_amt + sgst_amt + igst_amt`;
column sums `cgst_total/sgst_total/igst_total`, document `total_gst`, `grand_grand_total`.
HSN codes per line (`prod_i_hsn`). `invoice_type` distinguishes intra/inter-state handling.
Computed in the custom form (`index.php` JS) and persisted through `echo.php`.

### 7.3 Server-side event (PHPRunner path)
Only **tax_invoice** has a custom event class — `include/tax_invoice_events.php`
(`eventclass_tax_invoice extends eventsBase`), registered in `include/tax_invoice_settings.php`:
- `BeforeAdd`: line totals, `total`, `vat_amt`, `grand_total`, `rupees_in_words` (PEAR Numbers_Words).
  ⚠ Known defect: the prod_8 total is gated by `prod_1_qty` (copy-paste bug) — preserve or flag.
- `ProcessValuesView`: empty stub.
- `ProcessValuesAdd`: stock-decrement code **commented out** (stock movement lives in `echo.php` instead).
- All other tables use bare `eventsBase` (no handlers).
- `buttonhandler.php` has no registered button events.

### 7.4 Stock movement (the only inventory logic)
| Flow | Effect |
| --- | --- |
| Save tax invoice (`tax_invoice/echo.php`) | `stock.qty -= prod_i_qty` for i=1..8 |
| Save purchase (`purchase_invoice/echo.php`) | `stock.qty += prod_i_qty` for i=1..8 |
| PHPRunner add/edit pages | **no** stock movement |

Executed even when product name is empty (matches `products=''`); raw string interpolation
(no escaping) — faithful behavior includes these quirks.

### 7.5 Delivery challan (`dc`)
No calculated fields in events; stores 10 product lines with qty + UTP (unit transfer price),
shipping note (`dcshiping`), site, GSTIN, transporter. No stock movement.

---

## 8. UI, Themes & Assets

- **Layouts**: `TLayout("list_bootstrap" | "menu_bootstrap1", "OfficeOffice", "MobileOffice")`,
  `bootstrapTheme = "cerulean"`; per-page custom CSS hooks (`customCssPageName`).
- **Themes**: `styles/OfficeOffice/` (6 css + 12 sprite folders, 49 png) for root pages;
  `dc/styles/BoldOrange/` (6 css + 12 sprite folders, 48 files) for dc pages;
  `styles/bootstrap/cerulean/` (4 css overrides).
- **JS libs**: `include/yui/` (yui-min.js, yui.lib, yuicss.lib), `include/jquery-ui/smoothness/`
  (5 css + 11 images), `include/runnerJS/`, `include/jquery-ui/` (2 js), `runnerJS/events/pageevents_tax_invoice.js`
  (the only runnerJS event file — client-side hooks for the tax-invoice list page).
- **Fonts**: `fonts/OpenSans/` (+ Apache License.txt).
- **Print forms**: `stock_print`, `units_print`, `vat_print` pages with dedicated templates;
  tax/purchase printable view via the custom form (browser print).
- **Import/Export**: `units_*` and `vat_*` only.
- **Multi-language**: 14+ locales under `include/lang/` and `plugins/PHPExcel/locale/`.

---

## 9. Defects & Quirks (must be known for a faithful recreation)

| # | Where | Issue |
| --- | --- | --- |
| 1 | `tax_invoice/party_name.php` | Connects to database **`rasamalla`** (not `cardio`), uses removed `mysql_*` API, references `$key1` from `$_GET['key1']` inconsistently |
| 2 | `tax_invoice/echo.php`, `purchase_invoice/echo.php` | Redirect hard-codes `http://localhost/cardio12/…` |
| 3 | `include/tax_invoice_events.php` `BeforeAdd` | `prod_8_total` computed only when `prod_1_qty` is non-empty |
| 4 | `echo.php` stock updates | Run for empty product names; unescaped SQL (injection-prone) |
| 5 | Custom pages | Load CDNs over mixed http/https; require internet at runtime |
| 6 | Root + `dc/` duplication | Two complete generated apps over one schema — menu/styles diverge (OfficeOffice vs BoldOrange) |
| 7 | No authentication | `nSecOptions=0`, no login — open to anyone who can reach the server |
| 8 | `templates/tax_invoice_view - Copy.htm` | Stray editor copy committed as a template |
| 9 | `buttonhandler.php` | Empty dispatcher (vestigial) |
| 10 | PHPRunner `BeforeAdd` vs `echo.php` | Duplicate calculation paths for the same invoice math (event path used only when saving via generated add page) |

**Runtime notes on defect #2 (decision: keep original behaviour):** the redirects
are intentionally left pointing at `http://localhost/cardio12/…` — they reproduce
the original app exactly and were *not* patched for the preview environment.
Navigation consequences:

- **Purchase Invoice → "Add new"** lands on the broken `localhost` URL in any
  environment other than the original developer's XAMPP. Use the working entry
  point directly: **`/purchase_invoice/index.php`** (the custom purchase form;
  saves via `echo.php` and increments stock — verified).
- **Tax Invoice → "Add new"** is unaffected: that button's HTML carries two
  `href` attributes (first = `tax_invoice/index.php`, second =
  `tax_invoice_add.php`); browsers honour the first, so it opens the custom POS
  form directly. (`tax_invoice_add.php` itself still performs the hardcoded
  redirect if reached by URL.)

---

## 10. Recreation Acceptance Checklist

A faithful, working recreation must:

1. **Schema** — 7 tables exactly as §4 (incl. everything-as-CHAR columns, auto-inc ids,
   129-column tax_invoice).
2. **Connection** — MySQL `cardio` @ localhost, root/no-password, backtick wrapping,
   session name `s1499683080` (or documented equivalent).
3. **Pages** — every row of §5 present with same names/routing (`index.htm` → `menu.php`).
4. **Custom forms** — `tax_invoice/` and `purchase_invoice/` folders working: typeahead against
   `stock`/`customers`, server-side recalculation, INSERT with full column lists, stock
   −/+ movement, rupees-in-words.
5. **Calculations** — §7 formulas identical (including the prod_8 gating quirk, or explicitly
   flagged as fixed).
6. **GST fields** — full per-line cgst/sgst/igst/hsn/gtotal and column totals persisted.
7. **AJAX endpoints** — § table present and returning the same JSON/behavior.
8. **Themes** — OfficeOffice (root), BoldOrange (dc), Cerulean bootstrap overrides, sprites intact.
9. **Libraries** — PHPExcel ×2, PHPMailer ×2, PEAR Numbers trees bundled as imported.
10. **Language packs** — 14 locales loadable.
11. **Import/Export/Print** — units & vat CSV flows; stock/units/vat print pages.
12. **Known defects** — reproduced or consciously documented (§9), never silently "fixed"
    without a note — the goal is the *same* system.

## 11. Packaging & Distribution (runtime notes)

Decision (user): the POS must become **double-click-installable software**,
**one independent installation per PC/laptop** (own database, no sync), with a
browser-based UI so **any device with a browser (incl. phones via LAN)** can
open it later. Implemented in `packaging/`:

| File | Role |
|---|---|
| `packaging/build.ps1` | Windows build: downloads portable PHP 8.3 NTS + MySQL 5.7 winx64 + VC++ runtimes, stages the app, compiles `MahalakshmiPOS-Setup-<ver>.exe` (Inno Setup) and a portable zip |
| `packaging/installer/MahalakshmiPOS.iss` | per-user installer (no admin), Start Menu/Desktop/Startup shortcuts, stops services on uninstall, keeps `data\` |
| `packaging/runtime-scripts/launcher.php` | `start/stop/status/open/selftest`: free-port selection (web 8080+, db 3306+), first-run `mysqld --initialize-insecure` + `runtime/schema.sql` load, hidden service launch, browser open; `--lan` binds `0.0.0.0` |
| `packaging/runtime-scripts/start.bat`, `stop.bat`, `start-hidden.vbs` | thin wrappers |

**Documented runtime adaptations** (allowed by §9/§10 — visible, not silent):

1. **`POS_DB_PORT` environment variable** — the launcher exports it before
   starting the web server; `connections/ConnectionManager.php`
   (`connInfo[3]`, the port PHPRunner already supports) and the `mysql_connect`
   shim in `runtime/php85_compat.php` honor it so a non-default DB port works
   without editing generated connection code. **When unset, behavior is
   identical to the original (port 3306).** Verified live: pages load with the
   env var set and unset.
2. **Bundled `php.ini`** written by the build: `mysqli`/`pdo_mysql` enabled,
   `E_DEPRECATED` masked, `output_buffering=4096` — the same tuning the
   original XAMPP install provided (see §9 runtime notes).
3. **Layout** keeps app files at the install root (as in the repo), with
   `runtime\php\`, `runtime\mysql\`, `bin\`, `data\`, `logs\` added; the
   existing `runtime/router.php` serves `/` → `index.htm` → `menu.php`.

**Data model:** everything mutable lives in `data\mysql` (plus `data\pos.ini`);
backup = copy that folder while stopped; uninstall deliberately leaves it.
Installs never share data — matches the chosen "independent per PC" model.

**Empty start, persistent data (user requirement):** first run creates
structure only — `runtime/schema.sql` (cardio, 7 tables) and
`runtime/schema_maha.sql` (maha, 6 tables) carry **no rows**; `runtime/seed.sql`
and `runtime/seed_maha.sql` exist but are never loaded automatically. Entered
data persists until the user deletes it (reset = delete `data\` while stopped);
the launcher selftest asserts the schema files stay row-free.

---

*Generated from source analysis of branch `arena/67ae2402-mahalakshmi-enterprises-pos`
(import commit `25aaa9e`, 1,761 tracked files).*
