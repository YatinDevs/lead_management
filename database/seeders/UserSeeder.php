<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@crm.com',
                'password' => Hash::make('password'),
                'role_id' => 1, // admin
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@crm.com',
                'password' => Hash::make('password'),
                'role_id' => 2, // manager
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sales Agent 1',
                'email' => 'agent1@crm.com',
                'password' => Hash::make('password'),
                'role_id' => 3, // agent
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sales Agent 2',
                'email' => 'agent2@crm.com',
                'password' => Hash::make('password'),
                'role_id' => 3, // agent
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}