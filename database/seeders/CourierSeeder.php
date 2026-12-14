<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Courier::firstOrCreate(
            ['phone' => '081234567890'],
            [
                'name' => 'Budiono Hadi Agung',
                'email' => 'budiono@example.com',
                'level' => 3,
                'vehicle_type' => 'motor',
                'license_plate' => 'B 1234 XYZ',
                'is_active' => true,
            ]
        );

        Courier::factory()->count(20)->create();
    }
}
