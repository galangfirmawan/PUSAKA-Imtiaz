<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $application = Application::where('code', 'PUSAKA')
            ->firstOrFail();

        $permissions = [
            ['name' => 'Melihat Dashboard', 'slug' => 'dashboard.view'],
            ['name' => 'Melihat Aplikasi', 'slug' => 'applications.view'],
            ['name' => 'Mengelola Aplikasi', 'slug' => 'applications.manage'],
            ['name' => 'Melihat Data Pegawai', 'slug' => 'employees.view'],
            ['name' => 'Mengelola Data Pegawai', 'slug' => 'employees.manage'],
            ['name' => 'Melihat Data Santri', 'slug' => 'students.view'],
            ['name' => 'Mengelola Data Santri', 'slug' => 'students.manage'],
            ['name' => 'Melihat Organisasi', 'slug' => 'organization.view'],
            ['name' => 'Mengelola Organisasi', 'slug' => 'organization.manage'],
            ['name' => 'Mengelola Pengguna', 'slug' => 'users.manage'],
            ['name' => 'Mengelola Hak Akses', 'slug' => 'access.manage'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                [
                    'application_id' => $application->id,
                    'slug' => $permission['slug'],
                ],
                [
                    'name' => $permission['name'],
                ]
            );
        }
    }
}
