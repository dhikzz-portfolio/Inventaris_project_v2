# Remediation Summary

Scope: `project_inventaris_v2`

## Hasil

Phase 2 memperbaiki secara langsung lima area keamanan:

- SEC-001: fallback credential dihapus dari konfigurasi aplikasi/contoh deployment dan seeder dibuat fail-closed.
- SEC-002: wildcard trusted proxy diganti daftar proxy eksplisit dari `TRUSTED_PROXIES`.
- SEC-003: flag Chrome `--no-sandbox` dihapus.
- SEC-005: duplicate permission audit event dihapus.
- SEC-006: HSTS bersyarat HTTPS dan `Permissions-Policy` ditambahkan.

## Status temuan

| ID | Severity | Status |
|---|---|---|
| SEC-001 | MEDIUM | FIXED pada source/config; deployment staging belum diuji |
| SEC-002 | MEDIUM | FIXED pada konfigurasi aplikasi; jaringan proxy belum diuji |
| SEC-003 | MEDIUM | FIXED pada command line; PDF generation tanpa sandbox belum teruji pada host ini |
| SEC-004 | LOW | NOT FIXED — klasifikasi foto item belum diputuskan |
| SEC-005 | INFORMATIONAL | FIXED dan dikunci dengan test |
| SEC-006 | INFORMATIONAL | PARTIALLY FIXED — HSTS/Permissions-Policy ditambah; CSP belum ditambah karena kompatibilitas Livewire/Vite perlu staging |
| SEC-007 | INFORMATIONAL | CANNOT VERIFY — Composer CLI host rusak |

## Verifikasi

- PHPUnit terfokus: PASS, 32 tests, 142 assertions.
- `npm run build`: PASS.
- `npm audit --json`: 0 vulnerability.
- Laravel Pint: PASS.
- Secret/pattern scan untuk fallback password, `--no-sandbox`, dan wildcard proxy: tidak menemukan hasil pada scope remediation.
- `composer audit`: belum dapat dijalankan karena Composer mengarah ke phar yang tidak dapat dibuka.

## Risiko tersisa

- Foto item masih menggunakan public storage sampai klasifikasi data disetujui.
- CSP belum diterapkan.
- Trusted proxy dan header belum diverifikasi melalui deployment HTTPS/staging.
- Full PHPUnit suite sebelumnya timeout; suite penuh pasca-remediasi belum dijalankan sampai selesai.
- Audit dependency PHP belum tersedia.
