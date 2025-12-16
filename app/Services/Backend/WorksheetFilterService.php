<?php

namespace App\Services\Backend;

use App\Models\Worksheet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorksheetFilterService
{
    public function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->has('search') && trim($request->search) !== '') {
            $search = trim($request->search);
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('user_id') && trim($request->user_id) !== '') {
            $userId = trim($request->user_id);
            if (is_numeric($userId)) {
                $query->where('user_id', (int)$userId);
            }
        }

        if ($request->has('status') && trim($request->status) !== '') {
            $status = trim($request->status);
            if (in_array($status, ['active', 'completed'])) {
                $query->where('status', $status);
            }
        }

        return $query;
    }

    public function applySorting(Builder $query, Request $request): Builder
    {
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedSorts = ['id', 'title', 'status', 'total_sum', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        return $query->orderBy($sort, $direction);
    }

    public function getFilteredWorksheets(Request $request, int $perPage = 15)
    {
        $query = Worksheet::with(['user', 'items']);

        $query = $this->applyFilters($query, $request);
        $query = $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }
}

