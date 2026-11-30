# API and Endpoint Security Verification

## Inventory

`php artisan route:list --except-vendor --json` reported 127 routes, 124 named routes. The application is primarily Blade/Livewire web routes rather than a separate public REST API. JSON endpoints reviewed include loan handover scan and live-data version; file and report download endpoints were also tested as HTTP resources.

Functional endpoint groups:

- Public: login, health, manifest/service worker, institution logo.
- Auth/profile: logout, profile completion, password confirmation/update.
- Files: `/files` secure-file controller.
- Inventory/catalog/unit: catalog, units, labels, movement, scan.
- Loans: create/view/cancel, approve/reject, handover, documents, returns.
- Reports: view/export/generate/import/preview/delete.
- Events: CRUD and BAST download.
- Procurement: create/submit/validate/approve/receive/record.
- Damage/write-off: create/view/update and approval flows.
- Administration: settings, users, roles, permissions.

## Control assessment

| Control | Assessment | Evidence |
|---|---|---|
| Authentication | PASS for reviewed routes | Protected groups use `auth`; focused auth tests pass |
| Authorization | PASS for reviewed route and resource paths | Spatie role/permission middleware, `canActOn`, `visibleTo`, secure-file checks |
| HTTP method restriction | PASS for listed write routes | Routes declare POST/PUT/PATCH/DELETE explicitly |
| CSRF | PASS for web write routes by framework middleware; live browser test not run | Laravel web group and passing feature tests |
| Input validation | PASS for tested loan/import/file flows | 93 business-flow tests pass; controllers/services reviewed |
| Response exposure | PASS for reviewed JSON response | Handover scan returns selected unit fields only; live-version returns version only |
| Rate limiting | PARTIAL | Phase 1 documented login/password throttling; no full route-wide abuse test |
| Error handling | PASS for tested invalid flows | invalid states return redirects/4xx in feature tests |
| CORS | NOT TESTED | no `config/cors.php` present and no live HTTP origin test |
| File authorization | PASS for tested private evidence | cross-role and traversal assertions pass |
| BOLA/IDOR | PASS for tested loan/file/resource scopes; not exhaustive | ownership/scope tests and business-flow suite |

## High-value route examples

- `loans.approve`, `loans.reject`, `loans.handover`: auth + profile + inventory access + permission middleware.
- `loans.close-shortage`: auth + profile + `role:ADMIN` + `loan.approve`.
- `users.*` and `roles.*`: auth + profile + `role:SUPER_ADMIN` + permission middleware.
- `reports.import.*`: auth + profile + inventory access + `report.import`.
- `files.show`: auth + profile; controller performs path and record/cScope checks.

No endpoint was changed during Phase 3. Full live endpoint fuzzing remains NOT TESTED.
