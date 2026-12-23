# Dharmendra Kumar Personal Cybersecurity CMS

This PHP/MySQL application is being developed alongside the existing static portfolio. The existing site has not been moved or overwritten. Deploy the CMS only on a PHP 8.3+ host with MySQL 8+, using `cms-app/public` as the document root; GitHub Pages cannot execute PHP or connect to MySQL.

## Current delivery phase

The initial implementation includes a single-administrator account, protected editor routes, Markdown and visual editing modes, HTML sanitization, private autosaves, article drafts/publication, a six-slot featured-post manager, scheduled-publication CLI, and a repeat-safe static-content importer. See [FEATURE_STATUS.md](FEATURE_STATUS.md) and [PROJECT_PROGRESS.md](PROJECT_PROGRESS.md) for what is and is not complete.

This is not yet a production replacement for the existing portfolio. The CMS source has not been run against PHP/MySQL in this environment, and public portfolio-template integration, media uploads, CVE management, and several other requested features remain incomplete.

## Start here

1. Follow [INSTALLATION.md](INSTALLATION.md) on a machine with PHP 8.3, Composer, and MySQL 8.
2. Read [SECURITY.md](SECURITY.md) before exposing any endpoint publicly.
3. Configure the web server to expose only `public/`.
4. Configure the scheduler before scheduling articles.

Do not commit `.env`, `vendor/`, or any contents of `storage/`.
