# Mahalakshmi POS — How Everything Connects (Hierarchy)

This document traces every link from the **desktop shortcut** to the **working
application**, so each file's role — and what a failure at that link looks like —
is explicit.

---

## 1. The launch chain (what happens when you double-click the icon)

```
Desktop / Start-Menu / Startup shortcut  "Mahalakshmi POS"
        │  (created by the installer → points at bin\start-hidden.vbs)
        ▼
bin\start-hidden.vbs                     ← silent gatekeeper (Windows Script Host)
        │  1. checks runtime\php\php.exe exists            → else "not installed correctly"
        │  2. checks VC++2015-2022 DLLs (System32 OR app-local runtime\php)
        │        → if missing: popup → runs runtime\redist\vc_redist.x64.exe → re-check
        │  3. runs:  php.exe  bin\launcher.php  start   (hidden, waits for exit)
        │  4. if launcher exits non-zero → popup showing the REAL error
        │     (last lines of logs\launcher.log)
        ▼
bin\launcher.php start                    ← the brain (runs inside php.exe)
        │  A. first run only: pick free ports
        │        DB  3306-3346   → saved in data\pos.ini
        │        WEB 8080-8120   → saved in data\pos.ini
        │  B. probe php -v (runtime health)
        │  C. DATABASE:
        │        if data\mysql is empty → mysqld --initialize-insecure  (one-time, ~30 s)
        │        spawn  runtime\mysql\bin\mysqld.exe   (hidden)
        │              • via PHP COM, or cscript fallback (same hidden behaviour)
        │              • loads app-local DLLs from runtime\mysql\bin
        │        wait until 127.0.0.1:DB_PORT accepts connections (≤90 s)
        │  D. SCHEMA (only creates what is missing — data stays EMPTY):
        │        runtime\schema.sql       → database `cardio`  (7 tables, main app)
        │        runtime\schema_maha.sql   → database `maha`    (6 tables, DC sub-app)
        │  E. WEB SERVER:
        │        spawn  php.exe -S 127.0.0.1:WEB_PORT -t <install root> runtime\router.php
        │        (auto_prepend = runtime\php85_compat.php)
        │        wait until the web port answers
        │  F. opens your browser at  http://127.0.0.1:WEB_PORT/
        ▼
Browser → runtime\router.php → index.htm → menu.php → the POS screens
        │
        ▼
each page  →  include/dbcommon.php  →  connections/ConnectionManager.php
        │           (mysqli, root@127.0.0.1:DB_PORT, database cardio | maha)
        ▼
runtime\mysql\bin\mysqld.exe  ←→  data\mysql\   (the actual data files)
```

**Rule of thumb:** *console/popup message = that link broke.* The gate (vbs) and
the brain (launcher) both surface errors instead of failing silently.

---

## 2. Installed folder tree (roles)

```
{install root}                          = web root (app at root, per spec)
│
├── index.htm, menu.php, *.php …        Main application (cardio12 + POS screens)
├── include\, connections\, images\     Shared code: dbcommon, ConnectionManager, logos
├── dc\, tax_invoice\, purchase_invoice\  Sub-apps (they reuse the same chain)
│
├── bin\                                LAUNCH LAYER
│   ├── start-hidden.vbs                shortcut target (silent, popup on failure)
│   ├── start.bat                       visible console version (same brain)
│   ├── launcher.php                    start|stop|status|open|initdb|selftest
│   ├── stop.bat, status, open …        helpers
│
├── runtime\                            ENGINE LAYER (shipped inside the installer)
│   ├── php\                            php.exe + php.ini + ext\ + php85-compat DLLs
│   │     (vcruntime140.dll, vcruntime140_1.dll staged HERE — app-local)
│   ├── mysql\bin\                      mysqld.exe + share\
│   │     (vcruntime140.dll, vcruntime140_1.dll, msvcp140.dll staged HERE —
│   │      each exe only loads DLLs from its own folder, hence both copies)
│   ├── redist\vc_redist.x64.exe        official VC++2015-2022 repair (self-heal)
│   ├── router.php                      makes php -S serve index.htm at /
│   ├── php85_compat.php                legacy → PHP 8 compatibility layer
│   ├── schema.sql, schema_maha.sql     table definitions (NO sample rows)
│
├── data\                               STATE LAYER  (yours; survives uninstall)
│   ├── pos.ini                         chosen ports (DB + WEB)
│   ├── mysql\                          InnoDB data files (cardio + maha databases)
│   └── mysql.sock, mysqld.pid
│
└── logs\                               DIAGNOSTICS
    ├── launcher.log                    every launcher decision + errors
    ├── mysql.log                       mysqld's own error log
    └── php-error.log                   PHP runtime errors
```

---

## 3. First run vs. every later run

| Step | First run | Later runs |
|---|---|---|
| Ports | chosen free (3306+, 8080+) → `data\pos.ini` | reused from pos.ini |
| Database files | `--initialize-insecure` creates them (~30 s) | reused as-is |
| Tables | created from schema.sql / schema_maha.sql | only missing ones created |
| **Rows** | **none — empty by design** | persists until *you* delete `data\` |
| Servers | spawned hidden | spawned hidden (or detected already-up) |
| Browser | opened automatically | opened automatically |

## 4. Data & independence guarantees

- **Independent per install**: each install's `data\mysql` is its own server.
- **Empty start**: schema files contain 0 INSERTs (verified: cardio 7 tables / 0 rows,
  maha 6 tables / 0 rows).
- **Persists until you delete it**: the uninstaller deliberately keeps `data\`.
- **Any OS access**: the app itself is plain HTML/PHP in the browser; only the
  bundled servers need Windows.

## 5. Past symptoms → which link was broken

| Symptom you saw | Broken link | Status |
|---|---|---|
| Shortcut "not opening" (nothing at all) | spawn hidden without COM → launcher returned failure silently; icon didn't wait | **Fixed** (cscript fallback + icon waits & shows error) |
| "something is missing" popup / `80070570` corrupt file | bundled VC++2013 repair file was corrupt (Microsoft killed the source) | **Fixed** — VC++2013 no longer needed (MySQL 8.0); only valid VC++2022 redist ships |
| `ERROR: Could not start the database process` | PHP COM class unavailable → hidden spawn of mysqld returned failure *before launching it* | **Fixed** (cscript fallback; DB itself already worked — init had succeeded) |
| (latent) icon script could fail to parse | broken quote sequence on its launch line | **Fixed** (rebuilt with unambiguous quoting) |

## 6. Proof-of-alignment checks (run anytime)

```
powershell -File packaging\build.ps1        # CI equivalent: stages everything,
                                             # verifies 22 required paths, exits non-zero
                                             # if ANY link is missing
php bin\launcher.php selftest                # 15 checks on the launcher's own wiring
php bin\launcher.php status                  # shows ports + DB/web state
```

CI additionally proves: `php.exe` and `mysqld.exe` exist in the package, all VC++
DLLs are staged next to the exes that need them, and every required application
file (index.htm → menu.php → pages → dbcommon → ConnectionManager) is present.
