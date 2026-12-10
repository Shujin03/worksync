<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $adminData = [
            'name'     => 'Store Admin',
            'email'    => 'admin@worksync.test',
            'password' => $password,
        ];

        if (Schema::hasColumn('users', 'email_verified_at')) {
            $adminData['email_verified_at'] = now();
        }
        if (Schema::hasColumn('users', 'role')) {
            $adminData['role'] = 'admin';
        }
        if (Schema::hasColumn('users', 'status')) {
            $adminData['status'] = 'approved';
        }
        if (Schema::hasColumn('users', 'position')) {
            $adminData['position'] = 'Store Administrator';
        }
        if (Schema::hasColumn('users', 'department')) {
            $adminData['department'] = 'Operations';
        }
        if (Schema::hasColumn('users', 'branch')) {
            $adminData['branch'] = 'JB Lapu Lapu';
        }

        User::updateOrCreate(
            ['email' => 'admin@worksync.test'],
            $adminData
        );
    }
}