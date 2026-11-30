# Post-Remediation Security Assessment

Assessment basis: source diff review, focused PHPUnit suite, Pint, npm audit, frontend build, and targeted pattern scans. No production or third-party system was accessed.

## Finding status

| ID | Initial finding | Post-remediation status | Evidence / limitation |
|---|---|---|---|
| SEC-001 | Known fallback credentials | FIXED | Defaults removed; required Compose variables; fail-closed seeder test PASS. Live deployment not tested. |
| SEC-002 | Trust all proxies | FIXED in application config | Explicit `TRUSTED_PROXIES`; forwarded scheme handled through request security state. Network spoof test not run. |
| SEC-003 | Chromium `--no-sandbox` | FIXED in source | Flag removed. Production renderer isolation still needs runtime verification. |
| SEC-004 | Public item/institution images | NOT FIXED | Requires explicit product/data classification decision. |
| SEC-005 | Duplicate permission audit event | FIXED | Duplicate code removed; one-event regression assertion PASS. |
| SEC-006 | Missing hardening headers | PARTIALLY FIXED | HSTS conditional and Permissions-Policy added. CSP remains pending. |
| SEC-007 | Composer audit blocked | CANNOT VERIFY | Composer executable/path issue remains external to application source. |

## Functional impact

No role model, business status transition, database schema, or user data was changed. The only intentional behavior changes are:

- deployment fails early when required secrets/proxy configuration is missing;
- new Super Admin creation fails without an explicit password;
- PDF browser process retains its sandbox;
- permission changes produce one complete audit event;
- HSTS is emitted only for HTTPS requests.

## Residual risks

1. Deployment operators must populate `DB_PASSWORD`, `SUPER_ADMIN_PASSWORD`, and `TRUSTED_PROXIES` correctly.
2. The Docker app port must not be publicly reachable around the reverse proxy.
3. CSP is still absent.
4. Public image exposure remains a classification-dependent risk.
5. Composer package vulnerabilities remain unverified.
6. Full test suite and live staging checks remain incomplete.

## Final assessment

The implemented changes materially reduce the confirmed configuration and hardening weaknesses, but the application is not proven fully secure. Deployment validation and the unresolved storage/dependency items are required before declaring the remediation complete.
