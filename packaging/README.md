# Packaging — turning the POS into installable software

The app is a PHP + MySQL web application. This folder turns it into a
**double-click-installable program** that runs entirely on one PC/laptop:

- **Double-click installer** → `MahalakshmiPOS-Setup-<version>.exe`
- After install: **Start Menu / Desktop icon** starts everything hidden and
  opens the POS in the default browser.
- Every installation owns its **own database** (`data\mysql`) — installs on
  different PCs are fully independent (no shared data, as chosen).
- Because the UI is a browser page, **phones/tablets on the same network can
  also open it later** (LAN mode, see below).

## Build (one command, on any Windows PC with internet)

```powershell
cd <repo>
powershell -ExecutionPolicy Bypass -File packaging\build.ps1
```

Output in `packaging\build\dist\`:

| File | What it is |
|---|---|
| `MahalakshmiPOS-Setup-1.0.0.exe` | the installer (double-click → done) |
| `MahalakshmiPOS-Portable-Win64-1.0.0.zip` | same thing, no install — unzip anywhere and run `bin\start.bat` |

Options: `-PortableOnly` (skip installer), `-Version 1.1.0`, `-SkipDownloads`
(reuse cached runtimes), `-PhpUrl / -MysqlUrl` (mirror overrides).

What the build downloads (official sources):

- **PHP 8.3 NTS x64** — windows.php.net (the app runs on PHP 8.x with the
  bundled `runtime\php85_compat.php` shim, verified in this repo)
- **MySQL 8.0 winx64** (auto-detected at build; 5.7 as last-resort fallback) — mysql.com; runs with a permissive `sql_mode=NO_ENGINE_SUBSTITUTION` for legacy-query fidelity
- **VC++ runtime installers** — bundled so the launcher can offer a one-click
  fix if Windows is missing them (they are the only typical Windows prerequisite)

## What the installed product looks like

```
%LOCALAPPDATA%\Mahalakshmi POS\
  bin\            start.bat / stop.bat / start-hidden.vbs / launcher.php
  runtime\php\    portable PHP
  runtime\mysql\  portable MySQL
  runtime\        php85_compat.php, router.php, schema.sql (app runtime pieces)
  include\, *.php the application itself (identical to the repo)
  data\           pos.ini (ports/config) + mysql\ (THE database)
  logs\           launcher.log, mysql.log, php-error.log
```

- **Start**: Start Menu icon (hidden console → browser opens automatically).
  Idempotent — clicking again just re-opens the browser.
- **Stop**: `bin\stop.bat` (clean DB shutdown — do this before shutting the PC
  down if possible; InnoDB also recovers automatically after power loss).
- **First run** picks free ports (web 8080+, database 3306+) and writes
  `data\\pos.ini`, then creates the **empty** tables for both databases
  (`cardio` for the POS, `maha` for the dc sub-app). **No sample data is
  loaded** — rows exist only once the user enters them (structure files:
  `runtime\\schema.sql`, `runtime\\schema_maha.sql`; optional manual seeds:
  `runtime\\seed*.sql`). Re-create missing tables any time with
  `php bin\\launcher.php initdb`.

## Ports, LAN, phones

- Default: everything bound to **127.0.0.1** (only this PC).
- **LAN mode** (other devices / phones open the POS in a browser):

  ```
  bin\start.bat --lan
  ```

  or set `LAN=1` in `data\pos.ini`. Windows will show a firewall prompt —
  click **Allow**. The start message prints the URL other devices use,
  e.g. `http://192.168.1.5:8080`.

- Port conflicts are avoided automatically on first run; to force specific
  ports edit `data\pos.ini` (`WEB_PORT`, `DB_PORT`).

## Data, backups, independence

- **Everything the user enters persists until the user deletes it** — the
  database is never re-seeded, never auto-reset, and survives restarts/power
  loss (InnoDB recovery). Fresh installs show empty lists by design.
- All data lives in `data\mysql` — **copy that folder = full backup** (stop
  the POS first).
- Uninstalling leaves `data\` behind on purpose (your books are not deleted);
  delete the folder manually for a clean removal / fresh start.
- Two installs on the same PC never share data; each has its own folder,
  ports, and database.

## Other operating systems

The staged runtime is Windows x64. The launcher itself is portable PHP: on
macOS/Linux install `php` + `mysql` (or `mariadb`), copy the repo, set in
`data/pos.ini`:

```ini
PHP_BIN=/usr/bin/php
MYSQL_BIN=/usr/sbin/mysqld
MYSQL_CLIENT=/usr/bin/mysql
MYSQL_ADMIN=/usr/bin/mysqladmin
```

then run `php bin/launcher.php start`.

## Troubleshooting

| Symptom | Fix |
|---|---|
| "Visual C++ runtime missing" popup | click Yes (one-time), start again |
| Browser opens but page is blank/error | see `logs\php-error.log` |
| DB won't start / port busy | see `logs\mysql.log`; or change `DB_PORT` in `data\pos.ini` |
| Everything dead after Windows update | re-run `bin\start.bat` from a console to see the message |
| Reset to factory data | stop POS, delete `data\mysql`, start again |

## Files in this folder

| File | Role |
|---|---|
| `build.ps1` | downloads runtimes, stages everything, builds Setup.exe/zip |
| `installer/MahalakshmiPOS.iss` | Inno Setup script (per-user install, no admin) |
| `runtime-scripts/launcher.php` | the brain: ports, first-run init, start/stop, browser |
| `runtime-scripts/start.bat`, `stop.bat`, `start-hidden.vbs` | thin wrappers |

The launcher honors the environment variable `POS_DB_PORT` (exported at
start) — this is how the app's original DB config (`root`/empty password/
`localhost`) follows the chosen port without editing generated code; see
`docs/TECHNICAL_SPEC.md` runtime notes.
