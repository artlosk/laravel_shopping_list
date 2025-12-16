<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseWorksheetRequest;

class StoreWorksheetRequest extends BaseWorksheetRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'status' => 'sometimes|in:active,completed',
            'totalSum' => 'nullable|numeric|min:0',
            'isManualTotal' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return $this->baseMessages();
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'status' => $this->input('status', 'active'),
            'is_manual_total' => $this->has('isManualTotal') ? (bool)$this->input('isManualTotal') : false,
            'total_sum' => $this->input('totalSum'),
        ]);
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        $dbData = [
            'title' => $data['title'] ?? null,
            'status' => $data['status'] ?? 'active',
            'total_sum' => $data['totalSum'] ?? null,
            'is_manual_total' => $data['isManualTotal'] ?? false,
        ];

        return $key ? ($dbData[$key] ?? $default) : $dbData;
    }
}

