<?php

namespace App\Repositories\Api;

use App\Models\WorksheetItem;
use App\Models\Worksheet;
use Illuminate\Database\Eloquent\Collection;

class WorksheetItemRepository
{
    public function getItemsForWorksheet(int $worksheetId): Collection
    {
        return WorksheetItem::where('worksheet_id', $worksheetId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getBoughtItemsForWorksheet(int $worksheetId): Collection
    {
        return WorksheetItem::where('worksheet_id', $worksheetId)
            ->where('is_buy', true)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getNotBoughtItemsForWorksheet(int $worksheetId): Collection
    {
        return WorksheetItem::where('worksheet_id', $worksheetId)
            ->where('is_buy', false)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function addItem(array $data, int $userId): WorksheetItem
    {
        return WorksheetItem::create([
            'worksheet_id' => $data['worksheet_id'],
            'user_id' => $userId,
            'name' => $data['name'],
            'quantity' => $data['quantity'],
            'price' => $data['price'] ?? null,
            'is_buy' => $data['is_buy'] ?? false,
        ]);
    }

    public function updateItem(WorksheetItem $item, array $data): WorksheetItem
    {
        $item->update($data);
        return $item->fresh();
    }

    public function deleteItem(WorksheetItem $item): bool
    {
        return $item->delete();
    }

    public function markAsBought(WorksheetItem $item): WorksheetItem
    {
        $item->markAsBought();
        return $item->fresh();
    }

    public function markAsNotBought(WorksheetItem $item): WorksheetItem
    {
        $item->markAsNotBought();
        return $item->fresh();
    }

    public function deleteItemsByWorksheetId(int $worksheetId): int
    {
        return WorksheetItem::where('worksheet_id', $worksheetId)->delete();
    }

    public function belongsToUser(WorksheetItem $item, int $userId): bool
    {
        return $item->user_id === $userId;
    }

    public function getTotalPriceForWorksheet(int $worksheetId): float
    {
        return WorksheetItem::where('worksheet_id', $worksheetId)
            ->where('is_buy', true)
            ->whereNotNull('price')
            ->sum(\DB::raw('price * CAST(quantity AS DECIMAL(10,2))'));
    }

    public function getItemWithWorksheet(WorksheetItem $item): WorksheetItem
    {
        return $item->load(['worksheet', 'user']);
    }
}
