<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Account
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@worksync.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'position' => 'Store Administrator',
            'department' => 'Management',
            'branch' => 'North Branch',
        ]);

        // Manager Account
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@worksync.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'position' => 'Shift Manager',
            'department' => 'Operations',
            'branch' => 'North Branch',
        ]);

        // Employee Account
        User::create([
            'name' => 'Dunzel Lastimosa',
            'email' => 'employee@worksync.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'position' => 'Dining Staff',
            'department' => 'Dining Operations',
            'branch' => 'North Branch',
        ]);
    }
}