<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseWorksheetRequest;

class UpdateWorksheetRequest extends BaseWorksheetRequest
{
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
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
        if ($this->has('isManualTotal')) {
            $this->merge([
                'is_manual_total' => (bool)$this->input('isManualTotal'),
            ]);
        }

        if ($this->has('totalSum')) {
            $this->merge([
                'total_sum' => $this->input('totalSum'),
            ]);
        }
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        $dbData = [];

        if (isset($data['title'])) {
            $dbData['title'] = $data['title'];
        }

        if (isset($data['status'])) {
            $dbData['status'] = $data['status'];
        }

        if (isset($data['totalSum'])) {
            $dbData['total_sum'] = $data['totalSum'];
        }

        if (isset($data['isManualTotal'])) {
            $dbData['is_manual_total'] = (bool)$data['isManualTotal'];
        }

        return $key ? ($dbData[$key] ?? $default) : $dbData;
    }
}

