<?php

namespace App\Services\Backend;

use App\Models\UserSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UserSettingFilterService
{
    public function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->has('user_id') && trim($request->user_id) !== '') {
            $userId = trim($request->user_id);
            if (is_numeric($userId)) {
                $query->where('user_id', (int)$userId);
            }
        }

        if ($request->has('currency_code') && trim($request->currency_code) !== '') {
            $query->where('currency_code', trim($request->currency_code));
        }

        if ($request->has('theme_mode') && trim($request->theme_mode) !== '') {
            $themeMode = trim($request->theme_mode);
            if (in_array($themeMode, ['light', 'dark', 'system'])) {
                $query->where('theme_mode', $themeMode);
            }
        }

        return $query;
    }

    public function applySorting(Builder $query, Request $request): Builder
    {
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedSorts = ['id', 'currency_code', 'theme_mode', 'language_code', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        return $query->orderBy($sort, $direction);
    }

    public function getFilteredUserSettings(Request $request, int $perPage = 15)
    {
        $query = UserSetting::with(['user', 'currency']);

        $query = $this->applyFilters($query, $request);
        $query = $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }
}

