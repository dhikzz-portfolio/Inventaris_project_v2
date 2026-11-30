# Security Test Results

Tanggal: 2026-11-30 UTC

## Phase 1 — Passive assessment

| Test | Result | Evidence |
|---|---|---|
| Repository and architecture inspection | PASS/PARTIAL | Source, routes, config, Docker, migrations, models, services, and tests inspected. |
| Route mapping | PASS | `php artisan route:list --except-vendor --json`: 127 routes, 124 named. |
| Static suspicious-call scan | PASS with observations | Parameterized `whereRaw/selectRaw` patterns found; no user interpolation into raw SQL found in reviewed results. Chrome `--no-sandbox` found. |
| Secret/default scan | FAIL | Known fallback passwords found in compose/auth/example configuration; see SEC-001. |
| Auth/session review | PASS | Login throttling, session regeneration, logout invalidation, active-account checks, and password hashing observed. |
| Authorization review | PASS/PARTIAL | Role/permission middleware and model/service scope checks observed. Full endpoint-by-endpoint exploit testing was not possible without dummy accounts/server. |
| File upload review | PASS/PARTIAL | Image/file MIME/size rules observed. Public vs private classification remains a risk; see SEC-004. |
| Configuration review | FAIL/PARTIAL | Wildcard trusted proxy and incomplete hardening headers; see SEC-002 and SEC-006. |
| Dependency audit | PARTIAL | npm audit passed; Composer audit blocked by local Composer launcher. |

## Phase 2 — Controlled dynamic testing

No external target was tested. No destructive request, production mutation, credential extraction, or privilege escalation was performed.

Dynamic application testing was limited to the local PHPUnit environment. Browser/API probing requiring running services and dummy accounts was not completed in this audit.

## Phase 3 — Regression/security tests

### Selected PHPUnit tests

Command:

`vendor/bin/phpunit tests/Feature/Auth/AuthenticationTest.php tests/Feature/AdminPagesAccessibilityTest.php tests/Feature/CriticalBusinessRulesTest.php --testdox`

Result: PASS — 19 tests, 118 assertions.

Covered evidence includes:

- Authentication and logout.
- Unauthorized admin page behavior.
- Critical return, movement, damage, conflict, label, high-value approval, write-off, cross-jurisdiction laboran, and immutable audit-log rules.

### Full PHPUnit suite

Command: `php artisan test --compact`

Result: TIMEOUT after 420 seconds. This is not a pass and no total result is claimed.

### Frontend build

Command: `npm run build`

Result: PASS. Vite produced the production manifest and assets. A chunk-size warning was emitted for a JavaScript chunk over 500 kB; it is a performance observation, not a confirmed security issue.

### npm dependency audit

Command: `npm audit --json`

Result: 0 vulnerabilities across info/low/moderate/high/critical.

### Composer dependency audit

Command: `composer audit --format=json`

Result: NOT TESTED. Local Composer command resolved to a missing/unopenable phar path. Run again with a functioning Composer CLI.

## Tests not performed

- Live login brute-force/rate-limit timing.
- Cross-role BOLA/IDOR requests with multiple dummy accounts.
- Live CSRF and cookie flag inspection over HTTPS.
- Live CORS and security-header inspection.
- Upload bypass attempts with polyglot/mismatched files.
- Race-condition testing around loan handover/return/write-off.
- Network reachability and direct-container-port testing.
- Production or third-party systems.
