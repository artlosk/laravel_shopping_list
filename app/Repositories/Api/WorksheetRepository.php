<?php

namespace App\Repositories\Api;

use App\Models\Worksheet;
use App\Models\WorksheetItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class WorksheetRepository
{
    public function getUserWorksheets(int $userId): Collection
    {
        return Worksheet::where('user_id', $userId)
            ->with(['items'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function getActiveWorksheets(int $userId): Collection
    {
        return Worksheet::where('user_id', $userId)
            ->where('status', 'active')
            ->with(['items'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function getCompletedWorksheets(int $userId): Collection
    {
        return Worksheet::where('user_id', $userId)
            ->where('status', 'completed')
            ->with(['items'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function createWorksheet(array $data, int $userId): Worksheet
    {
        return Worksheet::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'status' => $data['status'] ?? 'active',
            'total_sum' => $data['total_sum'] ?? null,
            'is_manual_total' => $data['is_manual_total'] ?? false,
        ]);
    }

    public function updateWorksheet(Worksheet $worksheet, array $data): Worksheet
    {
        $worksheet->update($data);
        return $worksheet->fresh();
    }

    public function deleteWorksheet(Worksheet $worksheet): bool
    {
        DB::transaction(function () use ($worksheet) {
            $worksheet->items()->delete();

            $worksheet->delete();
        });

        return true;
    }

    public function addItemToWorksheet(Worksheet $worksheet, array $itemData, int $userId): WorksheetItem
    {
        return $worksheet->items()->create([
            'user_id' => $userId,
            'name' => $itemData['name'],
            'quantity' => $itemData['quantity'],
            'price' => $itemData['price'] ?? null,
            'is_buy' => $itemData['is_buy'] ?? false,
        ]);
    }

    public function recalculateTotalSum(Worksheet $worksheet): Worksheet
    {
        if ($worksheet->is_manual_total) {
            return $worksheet;
        }

        // Получаем все купленные товары с ценой
        $items = $worksheet->items()
            ->where('is_buy', true)
            ->whereNotNull('price')
            ->get();

        // Вычисляем общую сумму: просто суммируем цены (цена уже указана за всё количество)
        $totalSum = $items->sum(function ($item) {
            return (float)$item->price;
        });

        $worksheet->update([
            'total_sum' => $totalSum > 0 ? $totalSum : null,
            'is_manual_total' => false,
            'updated_at' => now(),
        ]);

        return $worksheet->fresh();
    }

    public function saveManualTotalSum(Worksheet $worksheet, float $totalSum): Worksheet
    {
        $worksheet->update([
            'total_sum' => $totalSum,
            'is_manual_total' => true,
            'updated_at' => now(),
        ]);

        return $worksheet->fresh();
    }

    public function markAsCompleted(Worksheet $worksheet): Worksheet
    {
        $worksheet->markAsCompleted();
        return $worksheet->fresh();
    }

    public function markAsActive(Worksheet $worksheet): Worksheet
    {
        $worksheet->markAsActive();
        return $worksheet->fresh();
    }

    public function belongsToUser(Worksheet $worksheet, int $userId): bool
    {
        return $worksheet->user_id === $userId;
    }

    public function getWorksheetWithItems(Worksheet $worksheet): Worksheet
    {
        return $worksheet->fresh(['items', 'user']) ?? $worksheet;
    }
}
