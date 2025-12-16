<?php

namespace App\Services\Backend;

use App\Models\Worksheet;
use Illuminate\Support\Facades\DB;

class WorksheetService
{
    public function createWorksheet(array $data): Worksheet
    {
        return DB::transaction(function () use ($data) {
            return Worksheet::create($data);
        });
    }

    public function updateWorksheet(Worksheet $worksheet, array $data): Worksheet
    {
        return DB::transaction(function () use ($worksheet, $data) {
            $worksheet->update($data);
            return $worksheet->fresh();
        });
    }

    public function deleteWorksheet(Worksheet $worksheet): bool
    {
        return DB::transaction(function () use ($worksheet) {
            $worksheet->items()->delete();

            return $worksheet->delete();
        });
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
}

