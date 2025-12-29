<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminType = UserType::firstOrCreate([
            'user_type' => 'Admin',
        ]);

        // Create dummy admin user
        User::firstOrCreate(
            ['up_mail' => 'originaladmin@up.edu.ph'], 
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('MyStrongPassword123'),
                'user_status' => 'Active',
                'user_type_id' => $adminType->id,
            ]
        );
    }
}