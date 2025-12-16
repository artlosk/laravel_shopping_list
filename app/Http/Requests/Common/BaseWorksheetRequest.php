<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseWorksheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function baseRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'status' => 'required|in:active,completed',
            'total_sum' => 'nullable|numeric|min:0',
            'is_manual_total' => 'boolean',
        ];
    }

    protected function baseMessages(): array
    {
        return [
            'title.required' => 'Название списка покупок обязательно для заполнения.',
            'title.string' => 'Название списка покупок должно быть строкой.',
            'title.max' => 'Название списка покупок не должно превышать 255 символов.',
            'status.required' => 'Статус обязателен для заполнения.',
            'status.in' => 'Статус должен быть одним из: active, completed.',
            'total_sum.numeric' => 'Общая сумма должна быть числом.',
            'total_sum.min' => 'Общая сумма не может быть отрицательной.',
            'is_manual_total.boolean' => 'Ручной ввод суммы должен быть логическим значением.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_manual_total' => $this->has('is_manual_total') && $this->input('is_manual_total') == '1',
        ]);
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        if (isset($data['is_manual_total'])) {
            $data['is_manual_total'] = (bool)$data['is_manual_total'];
        }

        return $key ? ($data[$key] ?? $default) : $data;
    }
}

