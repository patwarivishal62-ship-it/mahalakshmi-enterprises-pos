# mahalakshmi-enterprises-pos

A faithful import of the **cardio12** point-of-sale web application (PHPRunner-generated PHP app) for Mahalakshmi Enterprises.

## Stack

- **Backend:** PHP (PHPRunner framework) with MySQL/PostgreSQL-capable connections
- **Frontend:** jQuery + jQuery UI, Twitter Bootstrap (Cerulean theme), YUI, runnerJS
- **Spreadsheets:** PHPExcel (bundled full library, both root `plugins/PHPExcel` and `dc/plugins/PHPExcel`)
- **Email:** PHPMailer (`libs/phpmailer`, `dc/libs/phpmailer`)
- **PEAR:** bundled PEAR trees under `purchase_invoice/Numbers` and `tax_invoice/Numbers`

## Main modules

| Module | Pages |
| --- | --- |
| `dc` | daily collection — list/add/edit/search/view |
| `purchase_invoice` | purchase invoices — list/add/edit/search/view |
| `tax_invoice` | tax invoices — list/add/edit/search/view |
| `customers` | list/add/edit/search/view |
| `stock` | list/add/edit/search/print |
| `units` | list/add/edit/search/print/import/export |
| `vat` | list/add/edit/search/print/import/export |

Shared infrastructure: `classes/`, `connections/` (incl. `dbfunctions`, `dbinfo`), `include/` (runnerJS, jQuery UI, YUI), `plugins/`, `styles/` (OfficeOffice theme, Bootstrap Cerulean), `templates/`, `images/`, `fonts/`, `libs/`, `runnerJS/`.

## Themes

- `styles/OfficeOffice/` — CSS + sprite images (root pages)
- `dc/styles/BoldOrange/` — CSS + sprite images (dc pages)
- `styles/bootstrap/cerulean/` — Bootstrap theme overrides

## Excluded from this import

XAMPP server installs, `cardio12.zip` (duplicate archive), log files, `*.bak` backups, and `templates_c` compilation cache.

## Setup

Place the repository under a PHP-capable web server document root (e.g. XAMPP `htdocs/`), configure database credentials in `connections/dbinfo/`, and open `index.htm`.
