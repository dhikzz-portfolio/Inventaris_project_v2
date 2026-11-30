# Security Regression Tests

## Tests added or updated

### Seeder fail-closed

File: `tests/Feature/DatabaseSeederTest.php`

Test: `test_super_admin_seeder_gagal_tanpa_password_saat_akun_belum_ada`

Expectation: seeder melempar `RuntimeException` dengan pesan `SUPER_ADMIN_PASSWORD wajib diisi` ketika akun target belum ada dan password kosong.

Coverage: SEC-001.

### Permission audit uniqueness

File: `tests/Feature/RolePermissionTest.php`

Test yang diperbarui: `test_halaman_role_hanya_untuk_super_admin_dan_perubahan_diaudit`

Expectation: satu update permission menghasilkan satu `PermissionChangeLog` serta satu activity event dengan before/after.

Coverage: SEC-005.

## Existing security-relevant tests rerun

Command:

`vendor/bin/phpunit tests/Feature/DatabaseSeederTest.php tests/Feature/RolePermissionTest.php tests/Feature/Auth/AuthenticationTest.php tests/Feature/CriticalBusinessRulesTest.php --testdox`

Result: PASS — 32 tests, 142 assertions.

Covered areas include authentication/logout, role separation, endpoint denial, business approval rules, cross-jurisdiction restriction, immutable audit log, idempotent seeding, and secure permission boundaries.

## Other verification

- `vendor/bin/pint --dirty --format agent`: PASS.
- `npm run build`: PASS.
- `npm audit --json`: PASS, zero vulnerabilities.
- `git diff --check`: PASS.

## Not yet covered by automated tests

- Live Docker Compose startup with missing required secrets.
- Trusted proxy spoofing from trusted/untrusted network sources.
- Chrome sandbox execution on production-like Linux container.
- Nginx header response inspection over HTTPS.
- Public/private item photo access after a data-classification decision.
- Composer dependency audit.
- Full PHPUnit suite completion; the previous full run timed out after 420 seconds.
