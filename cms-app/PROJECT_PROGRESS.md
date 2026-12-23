# Project progress

## Snapshot

- **Current phase:** Phase 1 — Core Foundation, in progress.
- **Safe source preservation:** Existing static portfolio remains unchanged; its previously generated ZIP snapshot was retained.
- **Current milestone:** Isolated PHP/MySQL application foundation and core authoring source created under `cms-app/`.
- **Validation blocker:** PHP, Composer, MySQL, Node.js, and Docker are not installed/available in this environment. A hash-verified temporary PHP binary and native PHP parser were blocked by Windows Application Control, so no backend/runtime or syntax tests have been run.

## Completed source milestones (unverified)

- Project structure, Composer dependencies, `.env.example`, private storage conventions, and public document-root rules.
- Initial MySQL schema and checksum/advisory-lock migration runner.
- Single-administrator CLI setup, login/logout source, session controls, CSRF, and basic login throttling.
- Article drafts, publish/schedule handling, revision records, private autosaves, visual/Markdown editor source, Markdown import/export, and sanitized preview.
- Six ordered featured article slots, static article importer, and CLI scheduled publisher.
- Initial installation/deployment/security/QA/feature documentation and sanitization unit tests.

## Next steps (resume here)

1. Install/use PHP 8.3, Composer, and MySQL 8 in a controlled local environment; resolve dependencies and run PHP syntax checks and PHPUnit.
2. Fix any runtime failures before adding features; test migrations and importer on a disposable database.
3. Verify auth/CSRF/rate-limit/session behavior and editor sanitization with browser automation.
4. Build a verified content migration for structured CVEs and portfolio sections; connect the existing frontend templates and preserve URL paths/design.
5. Continue remaining media/CVE/portfolio/SEO/analytics/security/backup modules and mark QA results accurately.

Do not deploy the CMS as the replacement public site yet. Do not delete the existing portfolio or its snapshot.
