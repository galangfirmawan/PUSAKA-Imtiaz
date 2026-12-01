<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $applications = [
            [
                'name' => 'PUSAKA',
                'code' => 'PUSAKA',
                'description' => 'Pusat pengelolaan master data dan integrasi aplikasi Ma’had Imtiaz.',
                'url' => null,
                'status' => 'active',
            ],
            [
                'name' => 'HRM',
                'code' => 'HRM',
                'description' => 'Sistem pengelolaan sumber daya manusia dan kepegawaian.',
                'url' => null,
                'status' => 'active',
            ],
            [
                'name' => 'Tarbiyah',
                'code' => 'TARBIYAH',
                'description' => 'Sistem pengelolaan kegiatan pendidikan dan tahfidz.',
                'url' => null,
                'status' => 'active',
            ],
            [
                'name' => 'Pengasuhan',
                'code' => 'PENGASUHAN',
                'description' => 'Sistem pengelolaan kegiatan dan pembinaan santri.',
                'url' => null,
                'status' => 'active',
            ],
        ];

        foreach ($applications as $application) {
            Application::updateOrCreate(
                ['code' => $application['code']],
                $application
            );
        }
    }
}
