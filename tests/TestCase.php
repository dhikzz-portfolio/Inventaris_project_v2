<?php

namespace Tests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Tests\Seeders\TestDatabaseSeeder;

abstract class TestCase extends BaseTestCase
{
    /** Menyiapkan data dasar aplikasi yang dibutuhkan oleh feature test. */
    public function seed($class = 'Database\\Seeders\\DatabaseSeeder'): void
    {
        if ($class !== 'Database\\Seeders\\DatabaseSeeder') {
            Artisan::call('db:seed', ['--class' => $class]);

            return;
        }

        Artisan::call('db:seed', ['--class' => TestDatabaseSeeder::class]);
    }

    /** Akun Super Admin tunggal untuk pengujian administrasi akun. */
    protected function accountAdministrator(): User
    {
        $user = User::where('email', 'superadmin@gmail.com')->firstOrFail();
        $user->syncRoles([Role::SUPER_ADMIN->value]);

        return $user;
    }

    /**
     * Berganti pengguna dalam satu tes tidak boleh menyisakan hash password
     * pengguna sebelumnya pada sesi (AuthenticateSession akan memutus sesi).
     */
    public function actingAs(Authenticatable $user, $guard = null)
    {
        // Pertahankan sesi bila masih pengguna yang sama (mis. alur pratinjau →
        // konfirmasi), tetapi putuskan sesi saat berganti akun agar hash password
        // pengguna sebelumnya tidak tersisa pada AuthenticateSession.
        if (auth()->id() !== $user->getAuthIdentifier()) {
            $this->flushSession();
        }

        return parent::actingAs($user, $guard);
    }
}
