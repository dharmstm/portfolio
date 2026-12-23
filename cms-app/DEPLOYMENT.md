# Deployment notes

## General requirements

The CMS requires a PHP/MySQL host. GitHub Pages is static-only and cannot run this backend. Keep GitHub as a source repository if desired, but never commit `.env`, production database credentials, backups, logs, private drafts, or `vendor/`. Deploy with HTTPS and set the document root specifically to `cms-app/public`; `app/`, `bootstrap/`, `config/`, `database/`, `scripts/`, `storage/`, and `vendor/` must not be web-accessible.

## cPanel / shared Apache hosting

1. Create a MySQL 8 database and a dedicated database account; grant it access only to that database.
2. Upload the application outside `public_html` where the account permits it.
3. Point the site's document root to the application's `public/` directory. If the plan does not permit a custom document root, do not place secrets/storage under the public tree; use an explicit host-approved private path and access controls before deploying.
4. Install dependencies with Composer on the host or deploy a reviewed `vendor/` tree built for the target PHP version.
5. Configure `.env` privately, run migrations and initial-admin creation via CLI, and disable production error display.
6. Enable HTTPS and configure a cron entry to run `php /private/path/cms-app/cron/publish-scheduled.php` every minute.

## Apache

Enable `mod_rewrite`, `mod_headers`, and PHP-FPM or the host's supported PHP handler. The included `public/.htaccess` supplies the front-controller rewrite and basic response headers. Confirm the host honors these rules and that `public/` is the only document root.

## Nginx

Use the equivalent front-controller rule and deny hidden files. Example core routing:

```nginx
root /srv/portfolio-cms/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}

location ~ /\.(?!well-known).* {
    deny all;
}
```

Adjust the PHP-FPM socket and TLS configuration for the actual host. This example has not been tested against a specific server.

## Production checklist

- Set `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, a strong random `APP_KEY`, and least-privilege DB credentials.
- Keep writable `storage/` outside the web root; deny public access to it at the filesystem and server layers.
- Verify PHP-FPM and MySQL versions/extensions, Composer dependencies, permissions, backup location, and cron execution.
- Run migrations and import review on a staging database first.
- The current CMS is not yet ready to replace the existing portfolio. Review [FEATURE_STATUS.md](FEATURE_STATUS.md) before deployment.
