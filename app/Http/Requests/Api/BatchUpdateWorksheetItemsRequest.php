<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class BatchUpdateWorksheetItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1|max:100',
            'items.*.id' => 'required|exists:worksheet_items,id',
            'items.*.name' => 'sometimes|string|max:255',
            'items.*.quantity' => 'sometimes',
            'items.*.isBuy' => 'sometimes|boolean',
            'items.*.price' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Список товаров обязателен для заполнения.',
            'items.array' => 'Список товаров должен быть массивом.',
            'items.min' => 'Минимум один товар должен быть указан.',
            'items.max' => 'Максимум 100 товаров за раз.',
            'items.*.id.required' => 'ID товара обязателен.',
            'items.*.id.exists' => 'Товар не найден.',
            'items.*.name.string' => 'Название товара должно быть строкой.',
            'items.*.name.max' => 'Название товара не должно превышать 255 символов.',
            'items.*.quantity.required' => 'Количество товара обязательно.',
            'items.*.isBuy.boolean' => 'Статус покупки должен быть булевым значением.',
            'items.*.price.numeric' => 'Цена должна быть числом.',
            'items.*.price.min' => 'Цена не может быть отрицательной.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('items')) {
            $items = $this->input('items', []);
            foreach ($items as $key => $item) {
                if (isset($item['isBuy'])) {
                    $items[$key]['is_buy'] = (bool)$item['isBuy'];
                }
            }
            $this->merge(['items' => $items]);
        }
    }
}

