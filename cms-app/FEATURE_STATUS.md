# Feature status

Status definitions: **Implemented, unverified** means source code exists but has not been executed; **Partial** means only part of the requested workflow exists; **Not implemented** means no working module is present.

## Implemented in source, not runtime-tested

- PHP 8.3 / MySQL 8 Composer project foundation and private storage layout.
- Singleton administrator schema and CLI-only initial account creation.
- Login/logout route, password verification, session rotation/idle timeout, CSRF, and basic login throttling.
- Database-backed article counts and list/edit/save endpoints.
- Markdown and visual editor modes with server-side sanitization; Markdown import/export; sandboxed preview.
- Private autosave table and autosave client workflow.
- Draft, immediate publish, and scheduled state transitions; CLI scheduled publisher.
- Six manually ordered featured slots restricted to published articles.
- Additive, duplicate-aware static article importer.
- Initial PHP tests for article sanitization.

## Partial

- Existing HTML articles can be imported, but structured CVE metadata and all non-article portfolio information are not migrated.
- Revisions are recorded but cannot yet be browsed/restored.
- Security event schema exists but logging coverage and security-center UI are incomplete.
- Public article/list pages exist but do not yet use the existing website's design or preserve all current URLs.
- Basic admin dashboard/editor UI exists; full dashboard modules are not present.

## Not implemented

- Dynamic conversion of the current homepage and portfolio sections to PHP/database templates.
- CVE manager, categories/tags, full article lifecycle (archive/trash/restore/unpublish), revision restore.
- Cover/image uploads, media library, signature validation, resizing, private media.
- Portfolio/profile/experience/education/certification/Hall-of-Fame/projects/services manager.
- Analytics, SEO/settings management, RSS/sitemap generation.
- TOTP/2FA, password-change/recovery UI, active session controls, detailed login/activity history.
- Backup/restore system, full DB/media export, retention/integrity workflow.
- Production-grade deployment validation and responsive visual regression.

## Optional or future

- Password recovery email (requires configured SMTP).
- Automated dependency vulnerability scanning and cross-browser testing.

This application must not replace the existing public website until the incomplete items are addressed and the required tests pass.
