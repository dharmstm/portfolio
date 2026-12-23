# Local installation

## Requirements

- PHP 8.3 or newer, with `pdo_mysql`, `mbstring`, `dom`, and `json`.
- Composer 2.
- MySQL 8.0.16 or newer (the schema uses enforced `CHECK` constraints).
- Apache with `mod_rewrite`, or an equivalent Nginx front-controller configuration.

## Setup

From `cms-app/`:

```sh
composer install
cp .env.example .env
```

Set a unique random `APP_KEY` of at least 64 characters. Keep `.env` private. Create a dedicated MySQL database and user with only the permissions needed to create/use this application's tables. Set `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`; do not commit credentials.

Generate a key with `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`, then copy the output into `APP_KEY`.

Run the schema migrations:

```sh
php scripts/migrate.php
```

Create the one administrator from a private CLI environment. Do not put the password in command arguments or source control. For PowerShell, set `CMS_ADMIN_EMAIL` and `CMS_ADMIN_PASSWORD` in the current process environment, run the command, then remove both variables:

```powershell
$env:CMS_ADMIN_EMAIL = 'your-admin-email@example.invalid'
$env:CMS_ADMIN_PASSWORD = Read-Host 'Enter a unique password of at least 15 characters'
php scripts/create-admin.php
Remove-Item Env:CMS_ADMIN_EMAIL, Env:CMS_ADMIN_PASSWORD
```

`Read-Host` input is visible in the terminal. Use a protected terminal/secret manager appropriate to the host. The CLI command refuses to create a second administrator.

Set the web server document root to `public/`. For a local PHP development server, run `php -S 127.0.0.1:8080 -t public public/index.php` from the application directory. Do not use this development server for production.

## Content import

After migrations and administrator setup, review the legacy files and run:

```sh
php scripts/migrate-static-content.php
```

It imports existing CVE HTML pages and the three root-level educational article pages without deleting or modifying the source files. Existing slug/source-path entries are skipped on subsequent runs. Articles without a verified publication date are assigned the import timestamp; inspect those records before relying on chronology. The importer has not been executed in this environment.

## Tests

```sh
composer test
```

The included tests cover inert Markdown examples and HTML sanitization. Database integration, migration/import, and browser tests still need to be run on a configured PHP/MySQL host.
