<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        $application = Application::where('code', 'PUSAKA')
            ->firstOrFail();

        $roles = [
            'administrator' => [
                'dashboard.view',
                'applications.view',
                'applications.manage',
                'employees.view',
                'employees.manage',
                'students.view',
                'students.manage',
                'organization.view',
                'organization.manage',
                'users.manage',
                'access.manage',
            ],

            'it' => [
                'dashboard.view',
                'applications.view',
                'applications.manage',
                'employees.view',
                'employees.manage',
                'students.view',
                'students.manage',
                'organization.view',
                'organization.manage',
                'users.manage',
                'access.manage',
            ],

            'mudir' => [
                'dashboard.view',
                'applications.view',
                'employees.view',
                'students.view',
                'organization.view',
            ],
        ];

        foreach ($roles as $roleSlug => $permissionSlugs) {
            $role = Role::where('application_id', $application->id)
                ->where('slug', $roleSlug)
                ->firstOrFail();

            $permissionIds = Permission::where(
                'application_id',
                $application->id
            )
                ->whereIn('slug', $permissionSlugs)
                ->pluck('id');

            $role->permissions()->sync($permissionIds);
        }
    }
}
