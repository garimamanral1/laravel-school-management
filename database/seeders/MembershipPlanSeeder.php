<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use App\Models\AnimalType;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        // Get an existing Animal Type ID (e.g., Dog)
        $dogType = AnimalType::where('name', 'Dog')->first();

        MembershipPlan::updateOrCreate(
            ['name' => 'Basic Dog Plan'], 
            [
                'price'           => 30.00,
                'animal_type_id'  => $dogType->id ?? 1,
                'is_active'       => true,
                'interval'        => 'Monthly',
                'description'     => 'Essential monthly check-up notifications for dogs.',
            ]
        );

        MembershipPlan::updateOrCreate(
            ['name' => 'Premium Dog Plan'],
            [
                'price'           => 250.00,
                'animal_type_id'  => $dogType->id ?? 1,
                'is_active'       => true,
                'interval'        => 'Monthly',
                'description'     => 'Includes vaccinations and priority support.',
            ]
        );
    }
}
