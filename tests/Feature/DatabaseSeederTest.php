<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AssetUnit;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Major;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_dapat_dijalankan_ulang_tanpa_duplikasi_dan_tanpa_reset_password(): void
    {
        $this->seed();

        $counts = [
            'majors' => Major::count(),
            'catalogs' => Item::count(),
            'units' => AssetUnit::count(),
            'users' => User::count(),
            'loans' => Loan::count(),
        ];
        $passwordHash = User::where('email', 'wakasek@gmail.com')->value('password');

        $this->seed();

        $this->assertSame($counts, [
            'majors' => Major::count(),
            'catalogs' => Item::count(),
            'units' => AssetUnit::count(),
            'users' => User::count(),
            'loans' => Loan::count(),
        ]);
        $this->assertSame($passwordHash, User::where('email', 'wakasek@gmail.com')->value('password'));
    }

    public function test_super_admin_seeder_gagal_tanpa_password_saat_akun_belum_ada(): void
    {
        $this->seed();
        Config::set('auth.super_admin.email', 'missing-password@example.test');
        Config::set('auth.super_admin.password', null);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('SUPER_ADMIN_PASSWORD wajib diisi');

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\SuperAdminSeeder']);
    }

    public function test_lima_jurusan_resmi_dan_role_final_tersedia(): void
    {
        $this->seed();

        $this->assertSame(
            ['DKV', 'KLN', 'RPL', 'TKP', 'TP'],
            Major::orderBy('code')->pluck('code')->all()
        );

        foreach (Role::cases() as $role) {
            $this->assertDatabaseHas('roles', ['name' => $role->value, 'guard_name' => 'web']);
        }
    }

    public function test_setiap_laboran_hanya_memiliki_cakupan_laboratorium_jurusannya(): void
    {
        $this->seed();

        $scopes = [
            'laboran.rpl' => ['H1-01', 'H1-02'],
            'laboran.dkv' => ['G2-01', 'G2-02', 'H2-02'],
            'laboran.kln' => ['H2-01'],
            'laboran.tp' => ['G1-01', 'G1-05'],
            'laboran.tkp' => ['H2-03', 'H2-04'],
        ];

        foreach ($scopes as $handle => $expectedCodes) {
            $user = User::where('email', $handle.'@gmail.com')->firstOrFail();
            $codes = $user->roomScopes()->join('rooms', 'rooms.id', '=', 'user_room_scopes.room_id')
                ->orderBy('rooms.code')
                ->pluck('rooms.code')
                ->all();

            $this->assertSame($expectedCodes, $codes);
            $this->assertTrue($user->isOperator());
        }
    }

    public function test_seeder_hanya_menjalankan_super_admin_dan_master_data_saat_production(): void
    {
        config(['app.env' => 'production']);
        config(['auth.seed_demo_data' => false]);
        config(['auth.super_admin.email' => 'superadmin.prod@gmail.com']);
        config(['auth.super_admin.name' => 'Super Admin Prod']);

        // Jalankan DatabaseSeeder asli agar perilaku production teruji
        // (TestCase::seed() dipakai untuk data demo pada tes lain).
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder']);

        $this->assertDatabaseHas('users', [
            'email' => 'superadmin.prod@gmail.com',
            'role' => Role::SUPER_ADMIN->value,
        ]);

        // Akun demo tidak di-seed
        $this->assertDatabaseMissing('users', [
            'email' => 'guru.budi@gmail.com',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'siswa.raka@gmail.com',
        ]);

        // Barang demo dan transaksi demo tidak di-seed
        $this->assertSame(0, Item::count());
        $this->assertSame(0, AssetUnit::count());
        $this->assertSame(0, Loan::count());
    }
}
