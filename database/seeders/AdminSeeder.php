<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    // Super Admin
    User::updateOrCreate(
        ['email' => 'admin@netxperia.com'], // Only search by email
        [
            'name' => 'Super Admin',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'mobile_number'=>'7689056789'
        ]
    );

    // Center Admin
    User::updateOrCreate(
        ['email' => 'center@mail.com'], // Only search by email
        [
            'name' => 'Center Admin',
            'password' => Hash::make('12345678'),
            'role' => 'center_admin',
            'mobile_number'=>'7689056789'

        ]
    );

    // Customer
    User::updateOrCreate(
        ['email' => 'customer@mail.com'], // Only search by email
        [
            'name' => 'Customer',
            'password' => Hash::make('1234567'),
            'role' => 'customer',
            'mobile_number'=>'7689056789'

        ]
    );
}

}

