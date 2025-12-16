<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorksheetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string)$this->id,
            'userId' => (string)$this->user_id,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
            'status' => $this->status ?? 'active',
            'title' => $this->title ?? '',
            'totalSum' => $this->total_sum !== null ? (float)$this->total_sum : null,
            'isManualTotal' => (bool)($this->is_manual_total ?? false),
        ];
    }
}

