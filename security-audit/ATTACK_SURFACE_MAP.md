# Attack Surface Map

Scope: `project_inventaris_v2`

## Architecture

- Backend: PHP 8.3, Laravel 13.17, Blade/Livewire 4.
- Frontend: Vite 8, Tailwind CSS 4, Alpine.js, Chart.js, html5-qrcode, signature_pad.
- Data: MySQL/MariaDB target; SQLite available for tests; database-backed session/cache/queue in local example and Redis in Docker defaults.
- Authorization: Laravel session auth plus Spatie Permission role/permission middleware, role checks, model scopes, and service-level checks.
- Storage: local private disk for reports, signatures, damage evidence, BAST, write-offs; public disk for item/institution images.
- Deployment: multi-stage Docker image, PHP-FPM + Nginx, Traefik labels, migration/queue/scheduler services.

## Authentication boundary

Public routes:

- `GET /login`
- `POST /login`
- `GET /manifest.json`
- `GET /sw.js`
- `GET /logo-institusi`
- `GET /up`

Authenticated auth-management routes:

- profile completion, password confirmation/update, logout.
- Password update has `throttle:6,1`.
- Login uses per-email+IP rate limiting at five attempts before lockout behavior.
- Session is regenerated after successful login and invalidated on logout.
- `AuthenticateSession` and active-account middleware are appended to web middleware.

## Authorization boundary

The main authenticated route group uses `auth` and `profile.completed`. Operational routes additionally use `inventory.access` and Spatie permission middleware. Sensitive admin routes use explicit `role:SUPER_ADMIN` or `role:ADMIN` plus permission checks.

Important boundaries:

- Super Admin is blocked from operational inventory routes by backend middleware.
- Admin has broad operational scope.
- Editor/Validator is limited to laboratory data.
- Operator is limited to assigned rooms.
- Member/borrower is limited to own loan context.
- Secure files perform path checks plus record/cScope checks.

## Endpoint inventory

`php artisan route:list --except-vendor --json` reported 127 routes, 124 named routes. Functional groups:

- Auth/profile/password: login, logout, profile, password confirmation/update.
- Dashboard/live data: dashboard, live-version.
- Files: `/files` protected secure-file endpoint.
- Notifications: list/read/read-all.
- Catalog/unit/item: view, edit, labels, scan, movement.
- Loans: create/view/cancel, approvals/rejections, handover, documents, return.
- Events: CRUD and BAST download.
- Reports: view/export/generate/delete/import preview/confirm.
- Master data: major, building, room, category CRUD.
- Procurement: create, submit, validate, approve, receive, record.
- Damage reports: create/view/update.
- Write-offs: create, pending, approve/reject.
- Administration: settings, roles/permissions, users/status.

Full route source is `routes/web.php` and `routes/auth.php`.

## External/infrastructure boundaries

- Browser -> Traefik -> Nginx/PHP-FPM.
- PHP -> MySQL/MariaDB.
- PHP -> Redis when Docker environment uses Redis.
- PHP -> Chrome/Edge headless for PDF rendering.
- PHP -> local storage volume and public storage symlink.
- Optional mail/log/integration configuration exists in `config/mail.php` and `config/services.php`.

## High-risk areas

1. Docker fallback secrets and seeding configuration.
2. Trusted proxy boundary.
3. Headless browser process and `--no-sandbox`.
4. Public storage classification for item photos.
5. Report import and file parsing; input validation is present, but Composer audit and full test suite were not completed.
6. Role/permission mutation and audit observability.
