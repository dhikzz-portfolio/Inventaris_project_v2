# Remediation Changelog

## Source and configuration changes

| File | Perubahan | Alasan | ID |
|---|---|---|---|
| `docker-compose.yaml` | `DB_PASSWORD`, `SUPER_ADMIN_PASSWORD`, dan `TRUSTED_PROXIES` wajib disediakan; fallback secret dihapus | Fail-closed pada deployment | SEC-001, SEC-002 |
| `config/auth.php` | `SUPER_ADMIN_PASSWORD` tidak memiliki default password | Mencegah akun admin dibuat dengan credential publik | SEC-001 |
| `database/seeders/SuperAdminSeeder.php` | Seeder melempar exception bila akun baru akan dibuat tanpa password | Mencegah bootstrap akun tanpa secret | SEC-001 |
| `.env.example` | Password/root secret dikosongkan; trusted proxy didokumentasikan | Contoh konfigurasi tidak lagi berisi credential siap pakai | SEC-001, SEC-002 |
| `.env.docker.example` | APP_KEY, DB password, admin password dikosongkan; trusted proxy ditambahkan | Mencegah penyalinan secret contoh ke production | SEC-001, SEC-002 |
| `bootstrap/app.php` | Trusted proxy dibaca sebagai daftar comma-separated eksplisit | Menghapus kepercayaan terhadap semua proxy | SEC-002 |
| `app/Providers/AppServiceProvider.php` | HTTPS forcing memakai `request()->isSecure()` | Tidak membaca forwarded header mentah di luar trusted-proxy middleware | SEC-002 |
| `app/Services/ReportService.php` | `--no-sandbox` dihapus | Memulihkan sandbox browser | SEC-003 |
| `app/Http/Controllers/RoleController.php` | Activity log kedua yang identik dihapus | Audit trail tidak duplikatif | SEC-005 |
| `docker/nginx.conf` | HSTS hanya bernilai saat forwarded protocol HTTPS; Permissions-Policy ditambahkan | Hardening header tanpa mengirim HSTS pada HTTP lokal | SEC-006 |
| `tests/Feature/DatabaseSeederTest.php` | Test fail-closed untuk seeder tanpa password | Regression coverage SEC-001 | SEC-001 |
| `tests/Feature/RolePermissionTest.php` | Test memastikan satu permission update menghasilkan satu activity event | Regression coverage SEC-005 |

## File yang sengaja tidak diubah

- Public item/institution storage tidak dipindahkan karena Phase 1 belum menetapkan apakah foto item bersifat publik atau internal. Ini tetap menjadi SEC-004.
- Dependency tidak di-upgrade massal; npm audit sudah bersih dan Composer audit terblokir oleh toolchain host.
- Perubahan pengguna pada `package.json` dan `package-lock.json` dipertahankan.
