<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramSeeder extends Seeder
{
    public function run()
    {
        DB::table('programs')->insert([
            [
                'id' => 1,
                'program_title' => 'Bachelor of Science',
                'duration' => '4 years',
                'department_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'program_title' => 'Master of Science',
                'duration' => '2 years',
                'department_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'program_title' => 'Bachelor of Engineering',
                'duration' => '4 years',
                'department_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}