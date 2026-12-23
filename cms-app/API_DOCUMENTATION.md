# HTTP routes

This phase uses server-rendered forms and a small authenticated editor JSON interface; it does not expose a general public REST API.

| Method | Path | Access | Purpose |
|---|---|---|---|
| GET/POST | `/admin/login` | Public sign-in only | Authenticate the single administrator |
| POST | `/admin/logout` | Administrator + CSRF | Destroy the session |
| GET | `/admin` | Administrator | Database-backed article counts |
| GET | `/admin/posts`, `/admin/posts/new` | Administrator | Article listing and editor |
| GET | `/admin/posts/{id}/edit` | Administrator | Edit article or recover private autosave |
| POST | `/admin/posts/save` | Administrator + CSRF | Save draft, publish, or schedule |
| POST | `/admin/posts/autosave` | Administrator + CSRF | Store private work-in-progress |
| POST | `/admin/editor/render` | Administrator + CSRF | Return sanitized HTML preview JSON |
| POST | `/admin/editor/convert` | Administrator + CSRF | Convert sanitized editor HTML to Markdown JSON |
| GET/POST | `/admin/featured` | Administrator; POST requires CSRF | Manage six featured slots |
| GET | `/research` | Public | Published articles only |
| GET | `/research/{slug}` | Public | One published article only |

Editor JSON responses are `application/json`, include no-store headers, and use standard 4xx responses for invalid inputs. All public queries filter by published status and due publication time. Draft preview pages require the administrator session and use `noindex`.

Routes for media, CVE management, analytics, portfolio settings, and backups do not exist yet.
