<?php

namespace App\Services\Backend;

use App\Models\Currency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CurrencyFilterService
{
    public function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->has('search') && trim($request->search) !== '') {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('symbol', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function applySorting(Builder $query, Request $request): Builder
    {
        $sort = $request->get('sort', 'code');
        $direction = $request->get('direction', 'asc');

        $allowedSorts = ['id', 'code', 'name', 'symbol', 'decimal_places', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'code';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        return $query->orderBy($sort, $direction);
    }

    public function getFilteredCurrencies(Request $request, int $perPage = 10)
    {
        $query = Currency::query();

        $query = $this->applyFilters($query, $request);
        $query = $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }
}

