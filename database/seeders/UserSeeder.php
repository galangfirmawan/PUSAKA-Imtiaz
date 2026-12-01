<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $person = Person::where(
            'identity_number',
            '0000000000000000'
        )->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@imtiaz.or.id'],
            [
                'person_id' => $person->id,
                'name' => $person->full_name,
                'password' => 'password123',
            ]
        );
    }
}
