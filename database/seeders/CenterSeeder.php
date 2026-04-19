<?php

namespace Database\Seeders;

use App\Models\Center;
use Illuminate\Database\Seeder;

class CenterSeeder extends Seeder
{
    public function run(): void
    {
        $centers = [
            ['name' => 'South Delhi Pet Clinic', 'city' => 'Delhi', 'discount' => 10.00],
            ['name' => 'Mumbai Central Vet', 'city' => 'Mumbai', 'discount' => 5.50],
            ['name' => 'Bangalore Pet Care', 'city' => 'Bengaluru', 'discount' => null],
        ];

        foreach ($centers as $center) {
            Center::updateOrCreate(
                ['name' => $center['name']], // Unique check
                $center
            );
        }
    }
}

