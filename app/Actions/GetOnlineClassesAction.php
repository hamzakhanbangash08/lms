<?php

namespace App\Actions;

use App\Models\OnlineClass;
use Illuminate\Support\Collection;

class GetOnlineClassesAction
{
    public function handle(array $filters = []): Collection
    {
        $query = OnlineClass::with(['program', 'department', 'batch', 'semester', 'course']);

        if (!empty($filters['program'])) {
            $query->whereHas('program', function($q) use ($filters) {
                $q->where('program_title', 'like', "%{$filters['program']}%");
            });
        }

        if (!empty($filters['department'])) {
            $query->whereHas('department', function($q) use ($filters) {
                $q->where('department_name', 'like', "%{$filters['department']}%");
            });
        }

        if (!empty($filters['batch'])) {
            $query->whereHas('batch', function($q) use ($filters) {
                $q->where('batch_name', 'like', "%{$filters['batch']}%");
            });
        }

        if (!empty($filters['semester'])) {
            $query->whereHas('semester', function($q) use ($filters) {
                $q->where('semester_name', 'like', "%{$filters['semester']}%");
            });
        }

        if (!empty($filters['course'])) {
            $query->whereHas('course', function($q) use ($filters) {
                $q->where('course_name', 'like', "%{$filters['course']}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', 'like', "%{$filters['status']}%");
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}