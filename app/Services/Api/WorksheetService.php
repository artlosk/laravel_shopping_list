<?php

namespace App\Services\Api;

use App\Repositories\Api\WorksheetRepository;
use App\Repositories\Api\WorksheetItemRepository;
use App\Models\Worksheet;
use App\Models\WorksheetItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class WorksheetService
{
    public function __construct(
        private WorksheetRepository     $worksheetRepository,
        private WorksheetItemRepository $itemRepository
    )
    {
    }

    public function getUserWorksheets(int $userId): Collection
    {
        return $this->worksheetRepository->getUserWorksheets($userId);
    }

    public function getUserWorksheetsPaginated(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Worksheet::where('user_id', $userId)
            ->with(['items']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getActiveWorksheets(int $userId): Collection
    {
        return $this->worksheetRepository->getActiveWorksheets($userId);
    }

    public function getCompletedWorksheets(int $userId): Collection
    {
        return $this->worksheetRepository->getCompletedWorksheets($userId);
    }

    public function createWorksheet(array $data, int $userId): Worksheet
    {
        return DB::transaction(function () use ($data, $userId) {
            $worksheet = $this->worksheetRepository->createWorksheet($data, $userId);

            return $worksheet->load(['items']);
        });
    }

    public function updateWorksheet(Worksheet $worksheet, array $data, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            abort(403, 'Доступ запрещен.');
        }

        return DB::transaction(function () use ($worksheet, $data) {
            $updatedWorksheet = $this->worksheetRepository->updateWorksheet($worksheet, $data);

            if (isset($data['status']) || isset($data['total_sum'])) {
                $this->worksheetRepository->recalculateTotalSum($updatedWorksheet);
            }

            return $updatedWorksheet->fresh(['items', 'user']);
        });
    }

    public function deleteWorksheet(Worksheet $worksheet, int $userId): bool
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            abort(403, 'Доступ запрещен.');
        }

        return DB::transaction(function () use ($worksheet) {
            $worksheet->items()->delete();

            return $this->worksheetRepository->deleteWorksheet($worksheet);
        });
    }

    public function addItemToWorksheet(Worksheet $worksheet, array $itemData, int $userId): WorksheetItem
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            throw new \Exception('Доступ запрещен');
        }

        $this->validateItemData($itemData);

        $item = $this->itemRepository->addItem($itemData, $userId);

        $this->worksheetRepository->recalculateTotalSum($worksheet);

        return $item;
    }

    public function recalculateTotalSum(Worksheet $worksheet, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            throw new \Exception('Доступ запрещен');
        }

        return $this->worksheetRepository->recalculateTotalSum($worksheet);
    }

    public function saveManualTotalSum(Worksheet $worksheet, float $totalSum, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            throw new \Exception('Доступ запрещен');
        }

        if ($totalSum < 0) {
            throw new \Exception('Сумма не может быть отрицательной');
        }

        return $this->worksheetRepository->saveManualTotalSum($worksheet, $totalSum);
    }

    public function markAsCompleted(Worksheet $worksheet, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            abort(403, 'Доступ запрещен.');
        }

        $this->worksheetRepository->recalculateTotalSum($worksheet);

        $worksheet = $this->worksheetRepository->markAsCompleted($worksheet);
        return $worksheet->fresh(['items']);
    }

    public function markAsActive(Worksheet $worksheet, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            abort(403, 'Доступ запрещен.');
        }

        $worksheet = $this->worksheetRepository->markAsActive($worksheet);
        return $worksheet->fresh(['items']);
    }

    public function getWorksheetById(Worksheet $worksheet, int $userId): Worksheet
    {
        if (!$this->worksheetRepository->belongsToUser($worksheet, $userId)) {
            abort(403, 'Доступ запрещен.');
        }

        return $this->worksheetRepository->getWorksheetWithItems($worksheet);
    }

    private function validateItemData(array $data): void
    {
        if (empty($data['name'])) {
            throw new \Exception('Название товара обязательно');
        }

        if (empty($data['quantity'])) {
            throw new \Exception('Количество товара обязательно');
        }

        if (isset($data['price']) && $data['price'] < 0) {
            throw new \Exception('Цена не может быть отрицательной');
        }
    }
}
