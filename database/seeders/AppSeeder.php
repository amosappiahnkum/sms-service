<?php

namespace Database\Seeders;

use App\Models\App;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apps = [
            [
                'uuid' => Str::uuid()->toString(),
                'name' => 'TTU Biometric',
                'api_key' => Str::random(100),
            ]
        ];

        foreach ($apps as $app) {
            App::updateOrCreate([
                'name' => $app['name']
            ], [
                'uuid' => $app['uuid'],
                'name' => $app['name'],
                'api_key' => $app['api_key'],
            ]);
        }
    }
}
