<?php

namespace App\Services\Api;

use App\Models\WorksheetItem;
use App\Models\Worksheet;
use App\Repositories\Api\WorksheetRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WorksheetItemApiService
{
    protected $worksheetRepository;

    public function __construct(WorksheetRepository $worksheetRepository)
    {
        $this->worksheetRepository = $worksheetRepository;
    }

    public function getUserItems(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = WorksheetItem::where('user_id', $userId)
            ->with(['worksheet']);

        if (isset($filters['worksheet_id'])) {
            $query->where('worksheet_id', $filters['worksheet_id']);
        }

        if (isset($filters['is_buy'])) {
            $query->where('is_buy', (bool)$filters['is_buy']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function createItem(int $userId, array $data): WorksheetItem
    {
        return DB::transaction(function () use ($userId, $data) {
            $worksheet = Worksheet::where('id', $data['worksheet_id'])
                ->where('user_id', $userId)
                ->firstOrFail();

            return WorksheetItem::create([
                'user_id' => $userId,
                'worksheet_id' => $data['worksheet_id'],
                'name' => $data['name'],
                'quantity' => $data['quantity'],
                'is_buy' => $data['is_buy'] ?? false,
                'price' => $data['price'] ?? null,
            ]);
        });
    }

    public function updateItem(WorksheetItem $worksheetItem, int $userId, array $data): WorksheetItem
    {
        if ($worksheetItem->user_id !== $userId) {
            abort(403, 'Доступ запрещен.');
        }

        return DB::transaction(function () use ($worksheetItem, $data) {
            $worksheetItem->update($data);
            return $worksheetItem->fresh(['worksheet', 'user']);
        });
    }

    public function deleteItem(WorksheetItem $worksheetItem, int $userId): bool
    {
        if ($worksheetItem->user_id !== $userId) {
            abort(403, 'Доступ запрещен.');
        }

        return DB::transaction(function () use ($worksheetItem) {
            return $worksheetItem->delete();
        });
    }

    public function markAsBought(WorksheetItem $worksheetItem, int $userId): WorksheetItem
    {
        if ($worksheetItem->user_id !== $userId) {
            abort(403, 'Доступ запрещен.');
        }

        $worksheetItem->markAsBought();
        return $worksheetItem->fresh();
    }

    public function markAsNotBought(WorksheetItem $worksheetItem, int $userId): WorksheetItem
    {
        if ($worksheetItem->user_id !== $userId) {
            abort(403, 'Доступ запрещен.');
        }

        $worksheetItem->markAsNotBought();
        return $worksheetItem->fresh();
    }

    public function getAllUserItems(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return WorksheetItem::where('user_id', $userId)
            ->with(['worksheet'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function deleteByWorksheet(Worksheet $worksheet, int $userId): int
    {
        if ($worksheet->user_id !== $userId) {
            abort(403, 'Доступ запрещен.');
        }

        return DB::transaction(function () use ($worksheet) {
            $deletedCount = WorksheetItem::where('worksheet_id', $worksheet->id)->delete();

            // Автоматически пересчитываем totalSum для worksheet
            // если режим не ручной (is_manual_total = false)
            if ($deletedCount > 0 && !$worksheet->is_manual_total) {
                $this->worksheetRepository->recalculateTotalSum($worksheet);
            }

            return $deletedCount;
        });
    }

    public function batchUpdateItems(int $userId, array $items): array
    {
        return DB::transaction(function () use ($userId, $items) {
            $updatedItems = [];
            $affectedWorksheetIds = [];

            foreach ($items as $itemData) {
                $itemId = $itemData['id'];
                $item = WorksheetItem::findOrFail($itemId);

                if ($item->user_id !== $userId) {
                    abort(403, "Доступ запрещен для товара ID: {$itemId}.");
                }

                $updateData = [];
                if (isset($itemData['name'])) {
                    $updateData['name'] = $itemData['name'];
                }
                if (isset($itemData['quantity'])) {
                    $updateData['quantity'] = (string)$itemData['quantity'];
                }
                if (isset($itemData['is_buy'])) {
                    $updateData['is_buy'] = (bool)$itemData['is_buy'];
                }
                if (isset($itemData['price'])) {
                    $updateData['price'] = $itemData['price'] ?: null;
                }

                if (!empty($updateData)) {
                    $item->update($updateData);
                    $updatedItems[] = $item->fresh(['worksheet', 'user']);

                    // Сохраняем ID worksheet для автоматического пересчета totalSum
                    if (!in_array($item->worksheet_id, $affectedWorksheetIds)) {
                        $affectedWorksheetIds[] = $item->worksheet_id;
                    }
                }
            }

            // Автоматически пересчитываем totalSum для всех affected worksheets
            // если режим не ручной (is_manual_total = false)
            foreach ($affectedWorksheetIds as $worksheetId) {
                $worksheet = Worksheet::find($worksheetId);
                if ($worksheet && !$worksheet->is_manual_total) {
                    $this->worksheetRepository->recalculateTotalSum($worksheet);
                }
            }

            return $updatedItems;
        });
    }
}
