# CMS QA report

## Environment

PHP, Composer, MySQL, Node.js, and Docker were not available in the working environment. A hash-verified temporary PHP binary and native PHP parser were blocked by Windows Application Control. Consequently, PHP syntax checks, Composer resolution, PHPUnit, database migration/import, HTTP/browser tests, and MySQL transaction/security tests are **Not Tested**. No production-readiness claim is made.

## Static implementation checks

- The application has a separate `public/` document root; secrets, source, migrations, scripts, and storage are outside it.
- The MySQL schema defines a single-admin constraint, article status indexes, foreign keys, and unique slugs/featured records.
- Admin write routes require a session and CSRF token. Public read queries filter to published and due articles.
- Article content passes through Markdown rendering and HTML Purifier; visual editor input is sanitized server-side.
- The CLI importer reads local files only with `LIBXML_NONET` and preserves source files.
- The scheduled publisher is CLI-only.

These are source inspections, not executed tests.

## Not tested

- Login, lockout, logout, session timeout, password hashing against a live database.
- Migrations, MySQL constraints, transaction rollback, content persistence, importer idempotency.
- Editor mode conversion, autosave recovery, preview rendering, publication, and cron scheduling.
- CSRF, XSS, SQL injection, access control, file uploads, or security headers in a running server.
- Desktop/mobile visual regression and preserved-frontend equivalence.

The current implementation is a development milestone only. See [FEATURE_STATUS.md](FEATURE_STATUS.md) for remaining work.
