<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseWorksheetItemRequest;

class StoreWorksheetItemRequest extends BaseWorksheetItemRequest
{
    public function rules(): array
    {
        return [
            'worksheetId' => 'required|exists:worksheets,id',
            'name' => 'required|string|max:255',
            'quantity' => 'required',
            'isBuy' => 'sometimes|boolean',
            'price' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return array_merge(
            [
                'worksheetId.required' => 'ID списка покупок обязателен для заполнения.',
                'worksheetId.exists' => 'Список покупок не найден.',
            ],
            $this->baseMessages()
        );
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'worksheet_id' => $this->input('worksheetId'),
            'is_buy' => $this->has('isBuy') ? (bool)$this->input('isBuy') : false,
        ]);
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        $quantity = $this->input('quantity');
        if (is_numeric($quantity)) {
            $quantity = (string)$quantity;
        } elseif (empty($quantity)) {
            $quantity = '1.0';
        } else {
            $quantity = (string)$quantity;
        }

        $dbData = [
            'worksheet_id' => $data['worksheetId'] ?? $this->input('worksheetId'),
            'name' => $data['name'] ?? $this->input('name', ''),
            'quantity' => $quantity,
            'is_buy' => $data['isBuy'] ?? $this->input('isBuy', false),
            'price' => $data['price'] ?? $this->input('price'),
        ];

        return $key ? ($dbData[$key] ?? $default) : $dbData;
    }
}

