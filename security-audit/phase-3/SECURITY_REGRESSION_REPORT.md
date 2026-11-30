# Security Regression Report

## Executed suites

1. Focused security/access/authentication suite: PASS — 38 tests, 142 assertions.
2. Business and workflow suite: PASS — 93 tests, 467 assertions.
3. `npm audit --json`: PASS — 0 vulnerabilities.
4. Route inventory: PASS — 127 routes / 124 named routes generated.
5. Static pattern checks: PASS — no legacy fallback passwords, wildcard trusted proxy, or `--no-sandbox` found.
6. Composer audit: NOT TESTED — Composer phar unavailable on host.
7. Full `php artisan test --compact`: started with a 1,200-second controlled background limit; final completion status was not available at report generation and is therefore NOT CLAIMED as passed.

## Covered regression areas

- Authentication and password/session behavior.
- Role and permission boundaries.
- Secure file authorization and path traversal.
- Seeder fail-closed behavior.
- Permission audit event uniqueness.
- Loan approval, cancellation, handover, return, and shortage closure.
- Report import validation and HTML markup cleaning.
- Deletion safety and ownership restrictions.
- Activity/event authorization.

## Failures and gaps

No failed test was observed in the completed focused suites. Remaining gaps are environment/runtime verification, Composer SCA, full-suite completion, live headers/CORS/TLS, and concurrency testing.
