<?php

namespace App\Services\Api;

use App\Models\Worksheet;
use App\Models\WorksheetItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    public function getExpenseReport(int $userId, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = Worksheet::where('user_id', $userId)
            ->whereNotNull('total_sum');

        if ($startDate) {
            $query->where('updated_at', '>=', $startDate->startOfDay());
        }
        if ($endDate) {
            $query->where('updated_at', '<=', $endDate->endOfDay());
        }

        $worksheets = $query->orderBy('updated_at', 'desc')->get();

        $totalExpenses = $worksheets->sum('total_sum');

        return [
            'worksheets' => $worksheets,
            'totalExpenses' => $totalExpenses,
            'count' => $worksheets->count(),
            'startDate' => $startDate?->toIso8601String(),
            'endDate' => $endDate?->toIso8601String(),
        ];
    }

    public function getPurchaseStats(?int $userId = null, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        }

        $query = Worksheet::whereNotNull('total_sum');

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        if ($startDate) {
            $query->where('updated_at', '>=', $startDate->startOfDay());
        }
        if ($endDate) {
            $query->where('updated_at', '<=', $endDate->endOfDay());
        }

        $worksheets = $query->orderBy('updated_at', 'desc')->get();

        $totalPurchases = $worksheets->count();
        $totalAmount = $worksheets->sum('total_sum');
        $averageCheck = $totalPurchases > 0 ? $totalAmount / $totalPurchases : 0;
        $maxCheck = $worksheets->max('total_sum') ?? 0;

        $activityPeriod = 'Нет данных';
        if ($worksheets->isNotEmpty()) {
            $firstDate = $worksheets->min('updated_at');
            $lastDate = $worksheets->max('updated_at');
            if ($firstDate && $lastDate) {
                $activityPeriod = $firstDate->format('d.m.Y') . ' - ' . $lastDate->format('d.m.Y');
            }
        }

        return [
            'totalPurchases' => $totalPurchases,
            'totalAmount' => $totalAmount,
            'averageCheck' => round($averageCheck, 2),
            'maxCheck' => $maxCheck,
            'activityPeriod' => $activityPeriod,
            'startDate' => $startDate?->toIso8601String(),
            'endDate' => $endDate?->toIso8601String(),
        ];
    }

    public function getTopProducts(?int $userId = null, ?Carbon $startDate = null, ?Carbon $endDate = null, int $limit = 10): array
    {
        $worksheetIds = null;
        if ($startDate || $endDate) {
            $worksheetQuery = Worksheet::query();

            if ($userId !== null) {
                $worksheetQuery->where('user_id', $userId);
            }

            if ($startDate) {
                $worksheetQuery->where('created_at', '>=', $startDate->startOfDay());
            }
            if ($endDate) {
                $worksheetQuery->where('created_at', '<=', $endDate->endOfDay());
            }

            $worksheetIds = $worksheetQuery->pluck('id')->toArray();

            if (empty($worksheetIds)) {
                return [];
            }
        }

        $query = WorksheetItem::query()->where('is_buy', true);

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        if ($worksheetIds) {
            $query->whereIn('worksheet_id', $worksheetIds);
        }

        $items = $query->get();

        $productMap = [];

        foreach ($items as $item) {
            $name = strtolower(trim($item->name));
            $quantity = (float)$item->quantity;
            $price = $item->price ?? 0;

            if (!isset($productMap[$name])) {
                $productMap[$name] = [
                    'name' => $item->name,
                    'totalQuantity' => 0,
                    'purchaseCount' => 0,
                    'totalSpent' => 0,
                ];
            }

            $productMap[$name]['totalQuantity'] += $quantity;
            $productMap[$name]['purchaseCount'] += 1;
            $productMap[$name]['totalSpent'] += $price * $quantity;
        }

        usort($productMap, function ($a, $b) {
            return $b['totalQuantity'] <=> $a['totalQuantity'];
        });

        return array_slice($productMap, 0, $limit);
    }
}

