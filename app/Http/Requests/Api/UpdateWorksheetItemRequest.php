<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseWorksheetItemRequest;

class UpdateWorksheetItemRequest extends BaseWorksheetItemRequest
{
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'quantity' => 'sometimes|required',
            'isBuy' => 'sometimes|boolean',
            'price' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return $this->baseMessages();
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('isBuy')) {
            $this->merge([
                'is_buy' => (bool)$this->input('isBuy'),
            ]);
        }
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        $dbData = [];

        if ($this->has('name')) {
            $dbData['name'] = $data['name'] ?? $this->input('name');
        }

        if ($this->has('quantity')) {
            $quantity = $this->input('quantity');
            if ($quantity !== null) {
                if (is_numeric($quantity)) {
                    $quantity = (string)$quantity;
                } elseif (empty($quantity)) {
                    $quantity = '1.0';
                } else {
                    $quantity = (string)$quantity;
                }
                $dbData['quantity'] = $quantity;
            }
        }

        if ($this->has('isBuy')) {
            $dbData['is_buy'] = (bool)($data['isBuy'] ?? $this->input('isBuy', false));
        }

        if ($this->has('price')) {
            $dbData['price'] = $data['price'] ?? $this->input('price');
        }

        return $key ? ($dbData[$key] ?? $default) : $dbData;
    }
}

