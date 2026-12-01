<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;

class PersonSeeder extends Seeder
{
    public function run(): void
    {
        Person::updateOrCreate(
            ['identity_number' => '0000000000000000'],
            [
                'full_name' => 'Administrator PUSAKA',
                'birth_date' => null,
                'gender' => null,
            ]
        );
    }
}
