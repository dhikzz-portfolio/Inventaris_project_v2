# Remediation Plan

No source or deployment fix was applied during this audit. The existing user changes in `package.json` and `package-lock.json` were not modified.

## P0 — Before production exposure

### 1. Remove credential fallbacks

- Files: `docker-compose.yaml`, `config/auth.php`, `.env.example`, `.env.docker.example`.
- Change: require secrets from environment/secret manager; reject known placeholders; do not use public fallback passwords.
- Impact: first deployment must provide explicit secrets; bootstrap may fail until configured.
- Verification: staging startup with missing secrets fails; startup with random secrets succeeds; login works only with configured credentials; scan repository for known placeholders.
- Finding: SEC-001.

### 2. Constrain trusted proxies

- File: `bootstrap/app.php`.
- Change: replace wildcard trust with exact proxy IP/CIDR configuration appropriate to infrastructure.
- Impact: staging/proxy topology must be documented; direct local development may need a separate local setting.
- Verification: spoofed forwarded headers from an untrusted source do not alter scheme/client IP; trusted proxy headers still work.
- Finding: SEC-002.

### 3. Restore renderer isolation

- File: `app/Services/ReportService.php`.
- Change: remove `--no-sandbox` where possible. If unavoidable, isolate renderer in a separate non-root, restricted container with read-only filesystem, no network, temporary profile, and resource limits.
- Impact: PDF generation environment may require Chrome/container changes.
- Verification: generate representative PDFs and confirm process policy and output validity.
- Finding: SEC-003.

## P1 — Security hardening

### 4. Classify public files

- Files: `config/filesystems.php`, `docker/nginx.conf`, item/setting controllers.
- Change: keep only intentionally public branding on public disk; move internal asset photos to private disk and authorized controller.
- Verification: unauthenticated request cannot retrieve internal photo; authorized role can retrieve permitted file only.
- Finding: SEC-004.

### 5. Add security headers

- File: `docker/nginx.conf` or trusted edge configuration.
- Change: HSTS on HTTPS-only production, CSP compatible with Livewire/Vite, Permissions-Policy, and optionally `Cross-Origin-Resource-Policy` after testing.
- Verification: inspect headers through staging HTTPS and run UI smoke tests.
- Finding: SEC-006.

### 6. Fix duplicate role audit event

- File: `app/Http/Controllers/RoleController.php`.
- Change: retain one complete activity event or distinguish the events intentionally.
- Verification: one permission update produces one expected audit record and preserves before/after data.
- Finding: SEC-005.

## P2 — Verification and process

1. Repair Composer CLI and run `composer audit --format=json`.
2. Run the complete PHPUnit suite with a bounded CI timeout and investigate why the local full command exceeded 420 seconds.
3. Add security regression tests for secret fail-closed behavior, private file authorization, trusted proxy behavior, and cross-role object authorization.
4. Run staging dynamic tests with dummy accounts for Admin, Editor/Validator, Operator, and Member.
5. Add CI gates for secret scanning, npm audit, Composer audit, and route authorization review.
