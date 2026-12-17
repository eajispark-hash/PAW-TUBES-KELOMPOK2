<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Customer Sejahtera',
                'email' => 'customer@donatsejahtera.com',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Admin Sejahtera',
                'email' => 'admin@donatsejahtera.com',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Owner Sejahtera',
                'email' => 'owner@donatsejahtera.com',
                'role' => User::ROLE_OWNER,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => $account['password'],
                ]
            );
        }
    }
}
