<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update a single admin user
        User::updateOrCreate(
            ['email' => 'priyaguru567@gmail.com'], // look for existing user by email
            [
                'name' => 'Priya Guru',
                'password' => Hash::make('gurupriya@456'), // secure hashed password
                'role' => 'admin', // assign admin role
            ]
        );

        // Optional: console message
        $this->command->info('Admin user Priya Guru created successfully.');
    }
}
