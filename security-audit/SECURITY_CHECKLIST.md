# Security Checklist

Status meanings: PASS = evidence supports control; FAIL = material issue found; PARTIAL = some evidence but incomplete; NOT TESTED = no reliable execution evidence; N/A = not applicable.

## Authentication

- PASS — password hashing via User cast / Hash::make.
- PASS — session regeneration after login.
- PASS — logout invalidates session and regenerates CSRF token.
- PASS — login rate limiter keyed by email and IP.
- PASS — inactive account is rejected and active sessions are logged out.
- PARTIAL — password reset routes exist through Laravel Breeze, but live token/expiry testing not performed.
- NOT TESTED — MFA.
- NOT TESTED — live account-enumeration response comparison.

## Authorization and access control

- PASS — route-level role/permission middleware is broadly applied.
- PASS — Super Admin operational boundary enforced in backend middleware.
- PASS — loan/unit/file model/service scope methods inspected.
- PASS — critical cross-jurisdiction laboran behavior covered by selected test.
- PASS — critical approval and audit-log rules covered by selected tests.
- PARTIAL — complete BOLA/BFLA dynamic matrix not run.
- PARTIAL — policy coverage is not uniformly represented by dedicated policy classes; controller/service checks are used.

## Input validation and injection

- PASS — reviewed raw SQL expressions use bindings/constants.
- PASS — uploads have image/file MIME and size validation in reviewed paths.
- PASS — secure file endpoint rejects empty, absolute, and traversal-like paths.
- PASS — report import uses file/mode validation and session-bound preview token.
- PARTIAL — no fuzz/property testing performed.
- NOT TESTED — live XSS/CSRF payload matrix.
- NOT TESTED — race-condition testing.

## API and endpoint security

- PASS — route inventory completed.
- PASS — mutating web routes are inside authenticated web route stack where expected.
- PARTIAL — no separate public API route file was found; live endpoint probing not performed.
- PARTIAL — response data exposure review was source-based, not browser/API-based.
- NOT TESTED — live CORS, rate-limit, pagination-abuse, and HTTP-method tests.

## Database security

- PASS — Eloquent/query builder patterns dominate reviewed source.
- PASS — migrations and model relationships were inspected.
- PARTIAL — database least-privilege grants not verified from deployment database.
- NOT TESTED — encryption at rest, backup access, network exposure, and production DB permissions.

## File upload and storage

- PASS — evidence/signature/report files use private local disk in reviewed paths.
- PASS — secure file endpoint checks record ownership/scope for several private categories.
- PARTIAL — item/institution images use public storage by design; classification must be confirmed.
- PASS — upload size/MIME rules found in reviewed controllers.
- NOT TESTED — polyglot and content-disposition browser tests.

## Configuration and infrastructure

- FAIL — known password fallbacks in Docker/auth configuration (SEC-001).
- FAIL — wildcard trusted proxies (SEC-002).
- PARTIAL — HTTPS forcing logic exists, but deployment path was not live-tested.
- PASS — Nginx blocks dotfiles except `.well-known`.
- PARTIAL — baseline security headers exist; HSTS/CSP/Permissions-Policy absent (SEC-006).
- FAIL — Chrome renderer disables sandbox (SEC-003).
- NOT TESTED — network port exposure and firewall rules.

## Dependency and supply chain

- PASS — npm audit reports zero vulnerabilities.
- NOT TESTED — Composer audit blocked by local Composer launcher.
- PARTIAL — lockfiles are present; package lock has pre-existing uncommitted changes and was not altered by this audit.
- NOT TESTED — image scanning, SBOM, provenance/signature verification.

## Logging, monitoring, and audit

- PASS — activity log immutability hooks found.
- PASS — sensitive business operations create activity records in reviewed paths.
- PARTIAL — duplicate permission activity event reduces clarity (SEC-005).
- NOT TESTED — alerting, retention, tamper-resistant external log sink.

## Business logic

- PASS — selected tests cover nine critical business rules documented in `CLAUDE.md`.
- PASS — high-value approval and write-off approval paths have dedicated tests.
- PASS — return shortage and room movement rules have dedicated tests.
- PARTIAL — full concurrency and duplicate-request testing not performed.
