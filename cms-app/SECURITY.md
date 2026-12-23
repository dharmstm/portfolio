# Security notes

## Implemented in source (runtime verification pending)

- One administrator row only; no registration or role system.
- Password hashes use Argon2id when available, otherwise PHP's default password algorithm.
- Session ID regeneration on sign-in, strict/HTTP-only cookie configuration, SameSite=Lax, idle expiry, and logout invalidation.
- Parameterized PDO queries with native prepares.
- CSRF token validation on state-changing web routes.
- Login attempt throttling by HMAC'd email and IP.
- Markdown raw HTML is stripped; rendered/editor HTML is sanitized with HTML Purifier; unsafe link schemes are rejected.
- Public content queries return only published items whose publication time is due.
- Private autosaves, sessions, logs, and backup directories are outside `public/`.
- Content preview runs in a sandboxed iframe; code examples are rendered as sanitized content.
- Basic security response headers and a same-origin CSP are set by the front controller.

## Not implemented or not verified

The application has not been run under PHP/MySQL here. No claim is made that it is secure or production-ready. Two-factor authentication, password/session management, complete audit-event coverage, upload validation/processing, backup integrity/restore, dependency auditing, operational rate limiting, and production CSP/server-header compatibility remain outstanding. Run security and integration testing before public deployment.

Use HTTPS, a least-privilege database user, private environment secrets, host-level request limits, and a protected document root. Never store uploaded PHP/HTML or untrusted executable content in the public directory.
