<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'permissions' => json_encode([
                    'view_clients', 'create_clients', 'edit_clients', 'delete_clients',
                    'view_cold_calls', 'create_cold_calls', 'edit_cold_calls',
                    'view_follow_ups', 'create_follow_ups', 'edit_follow_ups',
                    'view_kyc', 'create_kyc', 'edit_kyc',
                    'view_invoices', 'create_invoices', 'edit_invoices',
                    'view_reports', 'manage_users'
                ])
            ],
            [
                'name' => 'data_entry',
                'permissions' => json_encode([
                    'view_clients', 'create_clients', 'edit_clients'
                ])
            ],
            [
                'name' => 'cold_caller',
                'permissions' => json_encode([
                    'view_clients', 'view_cold_calls', 'create_cold_calls', 'edit_cold_calls'
                ])
            ],
            [
                'name' => 'account_manager',
                'permissions' => json_encode([
                    'view_clients', 'view_follow_ups', 'create_follow_ups', 'edit_follow_ups',
                    'view_kyc', 'create_kyc', 'edit_kyc'
                ])
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}