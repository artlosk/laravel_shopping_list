<?php

namespace App\Services\Backend;

use App\Models\WorksheetItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorksheetItemFilterService
{
    public function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->has('search') && trim($request->search) !== '') {
            $search = trim($request->search);
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->has('worksheet_id') && trim($request->worksheet_id) !== '') {
            $worksheetId = trim($request->worksheet_id);
            if (is_numeric($worksheetId)) {
                $query->where('worksheet_id', (int)$worksheetId);
            }
        }

        if ($request->has('user_id') && trim($request->user_id) !== '') {
            $userId = trim($request->user_id);
            if (is_numeric($userId)) {
                $query->where('user_id', (int)$userId);
            }
        }

        if ($request->has('status') && trim($request->status) !== '') {
            $status = trim($request->status);
            if ($status === 'bought') {
                $query->where('is_buy', true);
            } elseif ($status === 'not_bought') {
                $query->where('is_buy', false);
            }
        }

        if ($request->has('has_price') && trim($request->has_price) !== '') {
            $hasPrice = trim($request->has_price);
            if ($hasPrice === 'yes') {
                $query->whereNotNull('price')->where('price', '>', 0);
            } elseif ($hasPrice === 'no') {
                $query->where(function ($q) {
                    $q->whereNull('price')->orWhere('price', '<=', 0);
                });
            }
        }

        if ($request->has('min_price') && trim($request->min_price) !== '') {
            $minPrice = trim($request->min_price);
            if (is_numeric($minPrice)) {
                $minPrice = (float)$minPrice;
                if ($minPrice > 0) {
                    $query->whereNotNull('price')->where('price', '>=', $minPrice);
                }
            }
        }

        if ($request->has('max_price') && trim($request->max_price) !== '') {
            $maxPrice = trim($request->max_price);
            if (is_numeric($maxPrice)) {
                $maxPrice = (float)$maxPrice;
                if ($maxPrice > 0) {
                    $query->whereNotNull('price')->where('price', '<=', $maxPrice);
                }
            }
        }

        return $query;
    }

    public function applySorting(Builder $query, Request $request): Builder
    {
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedSorts = ['id', 'name', 'quantity', 'price', 'is_buy', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        return $query->orderBy($sort, $direction);
    }

    public function getFilteredItems(Request $request, int $perPage = 15)
    {
        $query = WorksheetItem::with(['worksheet', 'user']);

        $query = $this->applyFilters($query, $request);
        $query = $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }
}

