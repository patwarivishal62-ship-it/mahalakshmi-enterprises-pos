# Runtime environment (how this app is served in the sandbox)

The original stack was XAMPP (Apache + MySQL 5.7 + PHP 5-era). Neither apt nor
release binaries are reachable here, so the runtime is reconstructed from
npm-distributed binaries. Everything below is **runtime infrastructure only** —
application behaviour matches the original (see `docs/TECHNICAL_SPEC.md` §9).

## MySQL 5.7

- Binary: npm package `mysql-server-5.7-lin-x64` extracted to `/tmp/package/server`
  (re-fetch: `cd /tmp && npm pack mysql-server-5.7-lin-x64 && tar xzf …`).
- `libaio.so.1` was compiled to `/home/user/lib` (no distro packages available).
- Data dir: `/home/user/mysql/data`, socket/pid/log under `/home/user/mysql/`.
- Databases: `cardio` (main app, 7 tables) and `maha` (dc sub-app, 6 tables) —
  structure: `runtime/schema.sql` + `runtime/schema_maha.sql`; optional sample
  rows: `runtime/seed.sql` + `runtime/seed_maha.sql` (the dev sandbox was seeded
  manually; product first-run stays empty).

```sh
export LD_LIBRARY_PATH=/home/user/lib
exec /tmp/package/server/mysqld \
  --datadir=/home/user/mysql/data --basedir=/tmp/package/server \
  --tmpdir=/home/user/mysql/tmp \
  --port=3306 --bind-address=127.0.0.1 \
  --socket=/home/user/mysql/mysql.sock \
  --pid-file=/home/user/mysql/mysqld.pid \
  --log-error=/home/user/mysql/error.log \
  --secure-file-priv= \
  --innodb-use-native-aio=0        # REQUIRED: native AIO dies with
                                   # "Unexpected ret_code[-1] from io_getevents()"
                                   # in this sandbox (InnoDB assertion -> signal 6)
```

## PHP (Web)

- Engine: `@php-wasm/cli` + `@php-wasm/node` (PHP **8.5.13**, mysqli/pdo_mysql/
  openssl/mbstring/xml/zip) installed in `/tmp/phptest`.
- Serve the repo with PHP's built-in server + a router that reproduces Apache's
  DirectoryIndex (the app's entry is `index.htm`, which meta-refreshes to
  `menu.php`):

```sh
cd /tmp/phptest
exec node_modules/.bin/php-wasm-cli \
  -d auto_prepend_file=<repo>/runtime/php85_compat.php \
  -d error_reporting="E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED" \
  -d output_buffering=4096 \        # XAMPP default; lets header() redirects work
  -d log_errors=1 -d error_log=/home/user/php-error.log \
  -S 0.0.0.0:8080 -t <repo> <repo>/runtime/router.php
```

### Runtime files (committed)

| File | Purpose |
| --- | --- |
| `runtime/php85_compat.php` | auto_prepend shim: `mysql_*`/`MYSQL_*` (removed ext/mysql), `mysqli_report(OFF)` (PHP 8.1+ exception mode breaks the app's ignorable failed UPDATEs), `each()`/`create_function()`/magic-quotes stubs |
| `runtime/router.php` | DirectoryIndex for `php -S`: serves `index.htm` at `/` |
| `runtime/schema.sql` | `cardio` DDL, structure only — no rows (spec §4) |
| `runtime/schema_maha.sql` | `maha` DDL for the dc sub-app (6 tables), structure only |
| `runtime/seed.sql`, `runtime/seed_maha.sql` | optional sample rows — **manual load only**, never auto-run |

App-source PHP 8 compatibility edits (PHP 5 semantics preserved) are listed in
the commit messages on this branch; known original defects remain **unfixed**
per spec §9.

> **Distributing to end-user PCs:** see `packaging/README.md` — `build.ps1`
> produces a Windows Setup.exe + portable zip (bundled PHP + MySQL + launcher).
> This file documents the *sandbox development* runtime only.
