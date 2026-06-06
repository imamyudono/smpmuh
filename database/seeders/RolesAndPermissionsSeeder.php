<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage_users',
            'manage_settings',
            'manage_academic',
            'manage_cms',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Create Roles and assign created permissions

        // 1. Superadmin (gets all permissions via Gate in AuthServiceProvider, but let's give them anyway)
        $superAdminRole = Role::findOrCreate('superadmin');
        $superAdminRole->givePermissionTo(Permission::all());

        // 2. Kepala Sekolah (Read access to most, no exact delete access, but for simplicity let's give academic and cms)
        $kepalaSekolahRole = Role::findOrCreate('kepala_sekolah');
        $kepalaSekolahRole->givePermissionTo(['manage_academic', 'manage_cms']);

        // 3. Guru
        $guruRole = Role::findOrCreate('guru');
        $guruRole->givePermissionTo(['manage_academic']); // specific scopes can be added later

        // 4. Siswa
        $siswaRole = Role::findOrCreate('siswa');
        // students have basic view access handled elsewhere

        // --- Create Dummy Users ---
        $this->createDummyUser('superadmin', 'Super Admin', 'superadmin@smp.test', $superAdminRole);
        $this->createDummyUser('kepsek', 'Kepala Sekolah', 'kepsek@smp.test', $kepalaSekolahRole);
        $this->createDummyUser('guru', 'Guru Budi', 'guru@smp.test', $guruRole);
        $this->createDummyUser('siswa', 'Siswa Andi', 'siswa@smp.test', $siswaRole);
    }

    private function createDummyUser($username, $name, $email, $role)
    {
        $user = User::firstOrCreate([
            'email' => $email
        ], [
            'name' => $name,
            'password' => Hash::make('password'), // password is 'password'
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        
        $user->assignRole($role);
    }
}
