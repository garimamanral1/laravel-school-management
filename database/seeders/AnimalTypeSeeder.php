<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AnimalType;

class AnimalTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Dog', 'description' => 'Canine companion'],
            ['name' => 'Cat', 'description' => 'Feline friend'],
            ['name' => 'Bird', 'description' => 'Winged pet'],
            ['name' => 'Rabbit', 'description' => 'Small herbivore'],
        ];

        foreach ($types as $type) {
            AnimalType::updateOrCreate(['name' => $type['name']], $type);
        }
    }
}
