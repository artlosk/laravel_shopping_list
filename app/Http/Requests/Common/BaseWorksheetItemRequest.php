<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseWorksheetItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function baseRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'quantity' => 'required|string',
            'is_buy' => 'boolean',
            'price' => 'nullable|numeric|min:0',
        ];
    }

    protected function baseMessages(): array
    {
        return [
            'name.required' => 'Название товара обязательно для заполнения.',
            'name.string' => 'Название товара должно быть строкой.',
            'name.max' => 'Название товара не должно превышать 255 символов.',
            'quantity.required' => 'Количество обязательно для заполнения.',
            'quantity.string' => 'Количество должно быть строкой.',
            'is_buy.boolean' => 'Статус покупки должен быть логическим значением.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_buy' => $this->has('is_buy') && $this->input('is_buy') == '1',
        ]);
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        if (isset($data['is_buy'])) {
            $data['is_buy'] = (bool)$data['is_buy'];
        }

        return $key ? ($data[$key] ?? $default) : $data;
    }
}

