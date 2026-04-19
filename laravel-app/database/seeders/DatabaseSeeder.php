<?php

namespace Database\Seeders;

use App\Models\PortDataset;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tilamuta.test'],
            [
                'name' => 'Administrator Sistem',
                'username' => 'admin',
                'role' => User::ROLE_ADMIN,
                'password' => 'admin12345',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@tilamuta.test'],
            [
                'name' => 'Pimpinan Pelabuhan',
                'username' => 'pimpinan',
                'role' => User::ROLE_PIMPINAN,
                'password' => 'pimpinan12345',
                'email_verified_at' => now(),
            ]
        );

        $admin = User::where('email', 'admin@tilamuta.test')->first();

        $datasets = [
            ['year' => 2024, 'month' => 1, 'vessels' => 9, 'weather' => 2, 'unloading' => 3300, 'loading' => 25073],
            ['year' => 2024, 'month' => 2, 'vessels' => 14, 'weather' => 3, 'unloading' => 9662, 'loading' => 26534],
            ['year' => 2024, 'month' => 3, 'vessels' => 16, 'weather' => 4, 'unloading' => 15346, 'loading' => 16523],
            ['year' => 2024, 'month' => 4, 'vessels' => 11, 'weather' => 3, 'unloading' => 11930, 'loading' => 14098],
            ['year' => 2024, 'month' => 5, 'vessels' => 9, 'weather' => 2, 'unloading' => 1650, 'loading' => 4607],
            ['year' => 2024, 'month' => 6, 'vessels' => 8, 'weather' => 3, 'unloading' => 12037, 'loading' => 21508],
            ['year' => 2024, 'month' => 7, 'vessels' => 13, 'weather' => 2, 'unloading' => 13650, 'loading' => 6606],
            ['year' => 2024, 'month' => 8, 'vessels' => 12, 'weather' => 1, 'unloading' => 230, 'loading' => 22011],
            ['year' => 2024, 'month' => 9, 'vessels' => 17, 'weather' => 4, 'unloading' => 18397, 'loading' => 27398],
            ['year' => 2024, 'month' => 10, 'vessels' => 15, 'weather' => 3, 'unloading' => 14027, 'loading' => 14864],
            ['year' => 2024, 'month' => 11, 'vessels' => 13, 'weather' => 3, 'unloading' => 16300, 'loading' => 14900],
            ['year' => 2024, 'month' => 12, 'vessels' => 9, 'weather' => 2, 'unloading' => 3300, 'loading' => 25073],
        ];

        foreach ($datasets as $dataset) {
            PortDataset::updateOrCreate(
                [
                    'period_year' => $dataset['year'],
                    'period_month' => $dataset['month'],
                ],
                [
                    'vessel_count' => $dataset['vessels'],
                    'weather_index' => $dataset['weather'],
                    'unloading_total' => $dataset['unloading'],
                    'loading_total' => $dataset['loading'],
                    'dataset_role' => $dataset['month'] <= 9 ? PortDataset::ROLE_TRAINING : PortDataset::ROLE_EVALUATION,
                    'notes' => $dataset['month'] <= 9
                        ? 'Data awal historis yang dipakai sebagai training model.'
                        : 'Data awal historis yang dipakai sebagai evaluasi model.',
                    'created_by' => $admin?->id,
                ]
            );
        }
    }
}
