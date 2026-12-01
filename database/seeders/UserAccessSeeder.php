<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserAccessSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@imtiaz.or.id')
            ->firstOrFail();

        $application = Application::where('code', 'PUSAKA')
            ->firstOrFail();

        $role = Role::where('application_id', $application->id)
            ->where('slug', 'administrator')
            ->firstOrFail();

        // Memberikan akses aplikasi kepada user
        $user->applications()->syncWithoutDetaching([
            $application->id,
        ]);

        // Memberikan role Administrator kepada user
        $user->roles()->syncWithoutDetaching([
            $role->id,
        ]);
    }
}
