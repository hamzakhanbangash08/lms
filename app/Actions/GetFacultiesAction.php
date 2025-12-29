<?php

namespace App\Actions;

use App\Models\Faculty;
use Illuminate\Support\Collection;

class GetFacultiesAction
{
    public function handle(array $filters = []): Collection
    {
        $query = Faculty::with(['user', 'department']);

        if (!empty($filters['search'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%")
                  ->orWhere('phone_number', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['department'])) {
            $query->where('department_id', $filters['department']);
        }

        if (!empty($filters['designation'])) {
            $query->where('designation_id', 'like', "%{$filters['designation']}%");
        }

        if (!empty($filters['status'])) {
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('status', $filters['status']);
            });
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}