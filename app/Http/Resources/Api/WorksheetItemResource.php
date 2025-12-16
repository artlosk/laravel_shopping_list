<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorksheetItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string)$this->id,
            'worksheetId' => (string)$this->worksheet_id,
            'userId' => (string)$this->user_id,
            'name' => $this->name ?? '',
            'quantity' => (string)($this->quantity ?? '1.0'),
            'isBuy' => (bool)($this->is_buy ?? false),
            'price' => $this->price !== null ? (float)$this->price : null,
        ];
    }
}

