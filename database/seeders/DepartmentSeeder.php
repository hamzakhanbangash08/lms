<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        DB::table('departments')->insert([
            [
                'program_id'       => 1,
                'department_name'  => 'Computer Science',
                'hod_id'           => null,
                'profile_picture'  => null,
                'email'            => 'cs@demo.com',
                'mobile'           => '03001111222',
                'status'           => 'Active',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'program_id'       => 1,
                'department_name'  => 'Electrical Engineering',
                'hod_id'           => null,
                'profile_picture'  => null,
                'email'            => 'ee@demo.com',
                'mobile'           => '03003334455',
                'status'           => 'Active',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'program_id'       => 2,
                'department_name'  => 'Management Sciences',
                'hod_id'           => null,
                'profile_picture'  => null,
                'email'            => 'ms@demo.com',
                'mobile'           => '03005556677',
                'status'           => 'Inactive',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'program_id'       => 3,
                'department_name'  => 'Software Engineering',
                'hod_id'           => null,
                'profile_picture'  => null,
                'email'            => 'se@demo.com',
                'mobile'           => '03007778899',
                'status'           => 'Active',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'program_id'       => 2,
                'department_name'  => 'Civil Engineering',
                'hod_id'           => null,
                'profile_picture'  => null,
                'email'            => 'ce@demo.com',
                'mobile'           => '03009990011',
                'status'           => 'Active',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }
}
