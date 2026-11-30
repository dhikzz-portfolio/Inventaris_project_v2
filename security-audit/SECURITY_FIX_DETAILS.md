# Security Fix Details

## SEC-001 — Default credentials

Root cause: konfigurasi menggunakan fallback password literal pada Compose, auth config, dan contoh environment.

Fix: fallback password dihapus. Compose memakai required interpolation (`:?`). Seeder hanya membuat akun baru bila password tersedia; jika tidak, seeder melempar `RuntimeException`. Contoh environment sekarang kosong untuk secret.

Evidence: pattern scan tidak lagi menemukan `superadmin123`, `secret123`, atau password contoh pada scope source/config yang diperbaiki.

Verification: `DatabaseSeederTest::test_super_admin_seeder_gagal_tanpa_password_saat_akun_belum_ada` PASS. Deployment staging tanpa secret belum dijalankan.

## SEC-002 — Wildcard trusted proxies

Root cause: `trustProxies(at: '*')` dan pembacaan header forwarded langsung.

Fix: trusted proxy hanya berasal dari `TRUSTED_PROXIES`, dipisahkan koma dan di-trim. Jika kosong, Laravel tidak mempercayai proxy. `AppServiceProvider` memakai `request()->isSecure()` setelah middleware proxy memproses sumber yang trusted.

Verification: source inspection dan pattern scan PASS. Spoofing header melalui staging/network belum diuji.

## SEC-003 — Browser sandbox disabled

Root cause: Chrome command selalu menambahkan `--no-sandbox`.

Fix: flag dihapus. Renderer tetap memakai temporary profile UUID dan array arguments.

Verification: source scan memastikan flag hilang. PDF test existing tetap PASS dalam selected regression suite, tetapi test tersebut dapat memakai fallback renderer; eksekusi Chrome sandbox spesifik belum dapat dipastikan pada host ini.

## SEC-005 — Duplicate audit event

Root cause: RoleController menulis dua activity event identik setelah update permission.

Fix: satu event lengkap dengan reason, before, dan after dipertahankan.

Verification: RolePermissionTest PASS dan memastikan tepat satu event.

## SEC-006 — Security headers

Root cause: konfigurasi Nginx hanya memiliki header dasar.

Fix: `Permissions-Policy` ditambahkan. HSTS memakai map berdasarkan `X-Forwarded-Proto`, sehingga hanya keluar saat request HTTPS menurut boundary proxy. CSP belum ditambahkan karena perlu nonce/hash dan pengujian Livewire/Vite.

Verification: konfigurasi source diperiksa. Nginx staging lint/live header check belum tersedia.

## Temuan yang belum diperbaiki

SEC-004 tetap terbuka sampai pemilik sistem menentukan apakah foto item boleh publik. SEC-007 tidak dapat diverifikasi tanpa Composer CLI yang berfungsi.
