<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create default roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $hodRole = Role::firstOrCreate(['name' => 'HOD', 'guard_name' => 'web']);
        $deanRole = Role::firstOrCreate(['name' => 'Dean', 'guard_name' => 'web']);
        $facultyRole = Role::firstOrCreate(['name' => 'Faculty', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'Student', 'guard_name' => 'web']);

        // Assign roles to users based on their type
        $users = User::all();
        foreach ($users as $user) {
            if ($user->type === 'Faculty') {
                $user->assignRole('Faculty');
            } elseif ($user->type === 'Student') {
                $user->assignRole('Student');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove all role assignments
        User::all()->each(function ($user) {
            $user->syncRoles([]);
        });
    }
};
