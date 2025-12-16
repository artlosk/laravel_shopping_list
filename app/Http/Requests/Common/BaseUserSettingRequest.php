<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseUserSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function baseRules(): array
    {
        return [
            'currency_code' => 'required|exists:currencies,code',
            'language_code' => 'required|string|max:5',
            'theme_mode' => 'required|in:light,dark,system',
            'notifications_enabled' => 'boolean',
            'scan_count' => 'integer|min:0',
            'last_scan_date' => 'nullable|date',
        ];
    }

    protected function baseMessages(): array
    {
        return [
            'currency_code.required' => 'Необходимо выбрать валюту.',
            'currency_code.exists' => 'Выбранная валюта не существует.',
            'language_code.required' => 'Код языка обязателен для заполнения.',
            'language_code.string' => 'Код языка должен быть строкой.',
            'language_code.max' => 'Код языка не должен превышать 5 символов.',
            'theme_mode.required' => 'Режим темы обязателен для заполнения.',
            'theme_mode.in' => 'Режим темы должен быть одним из: light, dark, system.',
            'notifications_enabled.boolean' => 'Включение уведомлений должно быть логическим значением.',
            'scan_count.integer' => 'Количество сканирований должно быть целым числом.',
            'scan_count.min' => 'Количество сканирований не может быть отрицательным.',
            'last_scan_date.date' => 'Дата последнего сканирования должна быть корректной датой.',
        ];
    }
}

