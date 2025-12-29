<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DropdownGroup;
use App\Models\DropdownGroupList;

class DropdownGroupSeeder extends Seeder
{
    public function run()
    {
        // Create Sector Group
        $sectorGroup = DropdownGroup::create(['name' => 'Sector']);
        $sectorGroup->dropdownGroupLists()->createMany([
            ['name' => 'Technology', 'value' => 'TECH-'],
            ['name' => 'Healthcare', 'value' => 'HLTH-'],
        ]);

        // Create Field Group
        $fieldGroup = DropdownGroup::create(['name' => 'Field']);
        $fieldGroup->dropdownGroupLists()->createMany([
            ['name' => 'Software Development', 'value' => 'Crew & Equipment'],
            ['name' => 'Data Analysis', 'value' => 'Drilling & Field Testing'],
        ]);
    }
}