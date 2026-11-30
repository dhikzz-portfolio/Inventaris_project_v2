# Updated Security Checklist

## Authentication

- PASS — password hashing, session regeneration, logout invalidation, login throttling, and active-account checks remain covered.
- PARTIAL — password reset and enumeration behavior not live-tested.

## Authorization

- PASS — route role/permission middleware and model/service scope checks preserved.
- PASS — selected tests cover Super Admin boundary, role restrictions, business approvals, and cross-jurisdiction access.
- PARTIAL — full BOLA/BFLA dynamic matrix not run.

## Input and injection

- PASS — reviewed SQL uses bindings/constants; upload validation remains in place.
- PASS — secure file path checks remain in place.
- PARTIAL — no fuzz/property test campaign.

## Configuration and infrastructure

- PASS — known credential fallbacks removed; required deployment variables added.
- PASS — trusted proxies are explicit and empty means no trusted proxy.
- PASS — PDF renderer no longer requests `--no-sandbox`.
- PARTIAL — HSTS and Permissions-Policy added; CSP pending staging compatibility test.
- NOT TESTED — actual network port exposure and proxy spoofing.

## Storage

- PASS — private evidence/report/signature flows remain protected.
- NOT FIXED — item/institution image public/private classification unresolved.

## Dependencies

- PASS — npm audit reports zero vulnerabilities.
- CANNOT VERIFY — Composer audit blocked by local Composer launcher.
- NOT TESTED — container image/SBOM/provenance scan.

## Logging and audit

- PASS — activity immutability remains covered.
- PASS — permission update duplicate event removed and regression assertion added.
- PARTIAL — external tamper-resistant log sink and alerting not verified.

## Verification status

- PASS — focused PHPUnit: 32 tests, 142 assertions.
- PASS — Pint.
- PASS — frontend build.
- PASS — diff check and targeted secret/unsafe-flag scan.
- NOT TESTED — full PHPUnit completion; previous full run timed out.
