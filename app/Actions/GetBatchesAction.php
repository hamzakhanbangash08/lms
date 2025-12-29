<?php

namespace App\Actions;

use App\Models\Batch;
use Illuminate\Support\Collection;

class GetBatchesAction
{
    public function handle(array $filters = []): Collection
    {
        $query = Batch::with(['program']);

        if (!empty($filters['program'])) {
            $query->whereHas('program', function($q) use ($filters) {
                $q->where('program_title', 'like', "%{$filters['program']}%");
            });
        }

        if (!empty($filters['session'])) {
            $query->where('session_year', 'like', "%{$filters['session']}%");
        }

        if (!empty($filters['batch_name'])) {
            $query->where('batch_name', 'like', "%{$filters['batch_name']}%");
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}