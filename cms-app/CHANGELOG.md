# Changelog

## 0.1.0 — initial CMS foundation (runtime validation pending)

- Added an isolated PHP 8.3/MySQL application directory without changing the existing static site.
- Added the initial MySQL schema, checksum-tracked migration runner, singleton administrator setup, and session/CSRF/login-throttling source.
- Added draft/publish/schedule article persistence, private autosaves, sanitized Markdown/visual editor, and six manual featured slots.
- Added a CLI scheduler, additive static article importer, initial sanitization tests, and current installation/security/feature documentation.
- Explicitly left production deployment blocked pending runtime validation and completion of the documented missing modules.
