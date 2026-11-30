# Residual Risk Register

| ID | Risk | Severity | Status | Mitigation / next action |
|---|---|---:|---|---|
| RR-001 | Item/institution photos use public storage; classification and intended visibility are unresolved | Medium | ACCEPTED RISK / PARTIALLY VERIFIED | Data owner must classify images. If confidential, move to private disk and authorize every download; add regression tests. |
| RR-002 | Composer dependency advisories cannot be verified | Medium | NOT TESTED | Repair Composer host and run locked audit before release. |
| RR-003 | `SESSION_SECURE_COOKIE` is not explicit in Docker example/runtime config | Low | NEW / PARTIALLY VERIFIED | Set true in HTTPS production deployment; add preflight/config test; retain local HTTP override only for local development. |
| RR-004 | Live HSTS, CSP, Permissions-Policy, TLS, and proxy behavior not tested | Low | NOT TESTED | Deploy to isolated staging and verify response headers through the real Traefik/Nginx chain. |
| RR-005 | Full test suite required a long execution window | Informational | VERIFIED RESOLVED | `php artisan test --compact` completed successfully: 483 tests, 2.737 assertions. Preserve this check in CI. |
| RR-006 | No concurrency/race-condition test for high-value transactions | Medium | NOT TESTED | Run isolated staging concurrency tests for loan approval, handover, return, and inventory receipt using dummy data. |
| RR-007 | No live CORS and browser security test | Low | NOT TESTED | Verify allowed origins and cookie behavior with a browser against staging. |

No residual Critical or High risk was confirmed by this Phase 3 scope. This register does not mean the listed risks are harmless; it records what remains unproven or unresolved.
