# Administrator guide (current phase)

## Initial sign-in

Run the one-time `scripts/create-admin.php` CLI command described in [INSTALLATION.md](INSTALLATION.md), then visit `/admin/login`. There is no public registration or additional-account workflow. Sign out using the dashboard form.

## Write and save

Open **Write article**. Enter a title and summary, then use the Markdown source or Visual editor modes. Visual formatting buttons cover common headings, emphasis, quotations, lists, and code blocks. Preview uses sanitized content in a sandboxed frame. Drafts autosave privately; press **Save article** to save an intentional draft or publish.

Markdown files can be imported and exported from the editor. Source files are limited to 1 MB. Existing content is stored in MySQL after migration.

## Publish and schedule

Choose **Draft**, **Publish now**, or **Schedule**. Scheduled times are interpreted as UTC. Configure the `cron/publish-scheduled.php` CLI task before selecting Schedule; web visits do not trigger publication.

## Featured cards

Choose **Featured articles** and select up to six unique, currently published articles in card order. This database-backed selection is implemented, but connecting it to the preserved portfolio homepage is still pending.

## Not yet available

Media uploads, cover-image management, CVE-specific fields, revision restore, categories/tags, portfolio profile editing, analytics, backup/restore UI, 2FA, password-change UI, session management, and full public-template conversion are not implemented yet. Do not treat this guide as instructions for unavailable controls.
