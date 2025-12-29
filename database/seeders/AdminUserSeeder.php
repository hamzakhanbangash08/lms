<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'department' => 'Administration',
            'status' => 'Active',
        ]);
        $superAdmin->assignRole('Super Admin');

        // Create Dean
        $dean = User::create([
            'name' => 'John Dean',
            'email' => 'dean@lms.com',
            'password' => Hash::make('password'),
            'department' => 'Computer Science',
            'status' => 'Active',
        ]);
        $dean->assignRole('Dean');

        // Create HOD
        $hod = User::create([
            'name' => 'Jane HOD',
            'email' => 'hod@lms.com',
            'password' => Hash::make('password'),
            'department' => 'Mathematics',
            'status' => 'Active',
        ]);
        $hod->assignRole('HOD');
    }
}