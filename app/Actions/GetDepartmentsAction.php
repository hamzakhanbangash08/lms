<?php

namespace App\Actions;

use App\Models\Department;
use Illuminate\Support\Collection;

class GetDepartmentsAction
{
    public function handle(array $filters = []): Collection
    {
        $query = Department::with(['program', 'headOfDepartment']);

        if (!empty($filters['program'])) {
            $query->whereHas('program', function($q) use ($filters) {
                $q->where('program_title', 'like', "%{$filters['program']}%");
            });
        }

        if (!empty($filters['department_name'])) {
            $query->where('department_name', 'like', "%{$filters['department_name']}%");
        }

        if (!empty($filters['hod'])) {
            $query->whereHas('headOfDepartment', function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['hod']}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}