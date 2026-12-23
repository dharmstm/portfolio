# Static content migration report

## Source preservation

The existing static portfolio remains in place and has not been deleted or rewritten. A previously generated portfolio ZIP was retained as the pre-CMS snapshot.

## Importer

`scripts/migrate-static-content.php` is an additive CLI importer for individual `research/cve-*.html` pages and the three root educational article pages. It parses local HTML with network loading disabled, keeps source files unchanged, sanitizes extracted HTML, derives a Markdown representation, uses the original filename as the slug, and skips existing source paths/slugs to avoid duplicate imports.

When a source page has no machine-readable publication date, the importer uses the import timestamp and reports the count. Those rows must be reviewed before date-based sorting is considered authoritative.

## Not yet migrated

No importer run has been completed because PHP, Composer, and MySQL are unavailable in this environment. CVE fields, portfolio profile/experience/education/certification/Hall-of-Fame/project/service data, featured-card order, and SEO settings are not yet represented as dedicated database records. The public homepage has not yet been converted to preserve its existing visual design while using database-backed content.
