<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCurrencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currencyId = $this->route('currency')->id ?? null;

        return [
            'code' => [
                'required',
                'string',
                'max:3',
                Rule::unique('currencies', 'code')->ignore($currencyId),
            ],
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'decimal_places' => 'required|integer|min:0|max:4',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Код валюты обязателен для заполнения.',
            'code.string' => 'Код валюты должен быть строкой.',
            'code.max' => 'Код валюты не должен превышать 3 символа.',
            'code.unique' => 'Валюта с таким кодом уже существует.',
            'name.required' => 'Название валюты обязательно для заполнения.',
            'name.string' => 'Название валюты должно быть строкой.',
            'name.max' => 'Название валюты не должно превышать 255 символов.',
            'symbol.required' => 'Символ валюты обязателен для заполнения.',
            'symbol.string' => 'Символ валюты должен быть строкой.',
            'symbol.max' => 'Символ валюты не должен превышать 10 символов.',
            'decimal_places.required' => 'Количество знаков после запятой обязательно для заполнения.',
            'decimal_places.integer' => 'Количество знаков после запятой должно быть целым числом.',
            'decimal_places.min' => 'Количество знаков после запятой не может быть отрицательным.',
            'decimal_places.max' => 'Количество знаков после запятой не может превышать 4.',
        ];
    }
}

