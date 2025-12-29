<?php

namespace App\Actions;

use App\Models\Semester;
use Illuminate\Support\Collection;

class GetSemestersAction
{
    public function handle(array $filters = []): Collection
    {
        $query = Semester::query();

        if (!empty($filters['department'])) {
            $query->whereHas('department', function($q) use ($filters) {
                $q->where('department_name', 'like', "%{$filters['department']}%");
            });
        }

        if (!empty($filters['program'])) {
            $query->whereHas('program', function($q) use ($filters) {
                $q->where('program_title', 'like', "%{$filters['program']}%");
            });
        }

        if (!empty($filters['batch'])) {
            $query->whereHas('batch', function($q) use ($filters) {
                $q->where('batch_name', 'like', "%{$filters['batch']}%");
            });
        }

        if (!empty($filters['semester'])) {
            $query->where('semester_name', 'like', "%{$filters['semester']}%");
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}