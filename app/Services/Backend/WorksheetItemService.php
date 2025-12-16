<?php

namespace App\Services\Backend;

use App\Models\WorksheetItem;
use Illuminate\Support\Facades\DB;

class WorksheetItemService
{
    public function createWorksheetItem(array $data): WorksheetItem
    {
        return DB::transaction(function () use ($data) {
            return WorksheetItem::create($data);
        });
    }

    public function updateWorksheetItem(WorksheetItem $worksheetItem, array $data): WorksheetItem
    {
        return DB::transaction(function () use ($worksheetItem, $data) {
            $worksheetItem->update($data);
            return $worksheetItem->fresh();
        });
    }

    public function deleteWorksheetItem(WorksheetItem $worksheetItem): bool
    {
        return DB::transaction(function () use ($worksheetItem) {
            return $worksheetItem->delete();
        });
    }

    public function deleteByWorksheetId(int $worksheetId): int
    {
        return DB::transaction(function () use ($worksheetId) {
            return WorksheetItem::where('worksheet_id', $worksheetId)->delete();
        });
    }
}

