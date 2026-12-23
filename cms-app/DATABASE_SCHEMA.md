# Database schema

The MySQL migration in `database/migrations/001_initial_schema.sql` creates:

- `administrator`: singleton key constrained to `id = 1`, unique email, password hash.
- `login_attempts`: keyed HMACs of identity and remote IP plus timestamp, for rate limiting without storing raw values.
- `posts`: unique slug, Markdown and sanitized HTML, publication state/times, optional source-file identity, and indexes for public listing/scheduling.
- `post_revisions`: prior article content on explicit saves.
- `post_autosaves`: private uncommitted content separated from public/published article state.
- `featured_posts`: slots 1 through 6 with unique post selection and foreign-key cleanup.
- `admin_audit_log`: schema for administrative events; event coverage is not yet complete.
- `schema_migrations`: migration version/checksum ledger.

All tables use InnoDB and `utf8mb4`. Migrations are filename-versioned, checksum-checked, and serialized with a MySQL advisory lock. MySQL DDL is not transactionally rolled back; take a database backup before applying future structural changes.

See the SQL migration as the authoritative schema. No production database has been provisioned or migrated in this environment.
