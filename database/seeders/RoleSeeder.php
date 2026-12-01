<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'PUSAKA' => [
                ['name' => 'Administrator', 'slug' => 'administrator'],
                ['name' => 'IT', 'slug' => 'it'],
                ['name' => 'Mudir', 'slug' => 'mudir'],
            ],

            'HRM' => [
                ['name' => 'Administrator HRM', 'slug' => 'administrator-hrm'],
                ['name' => 'Staf HRM', 'slug' => 'staf-hrm'],
            ],

            'TARBIYAH' => [
                ['name' => 'Administrator Tarbiyah', 'slug' => 'administrator-tarbiyah'],
                ['name' => 'Ustadz', 'slug' => 'ustadz'],
            ],

            'PENGASUHAN' => [
                ['name' => 'Administrator Pengasuhan', 'slug' => 'administrator-pengasuhan'],
                ['name' => 'Musyrif', 'slug' => 'musyrif'],
            ],
        ];

        foreach ($roles as $applicationCode => $applicationRoles) {
            $application = Application::where('code', $applicationCode)
                ->firstOrFail();

            foreach ($applicationRoles as $role) {
                Role::updateOrCreate(
                    [
                        'application_id' => $application->id,
                        'slug' => $role['slug'],
                    ],
                    [
                        'name' => $role['name'],
                    ]
                );
            }
        }
    }
}
