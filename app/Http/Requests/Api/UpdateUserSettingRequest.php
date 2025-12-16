<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseUserSettingRequest;

class UpdateUserSettingRequest extends BaseUserSettingRequest
{
    public function rules(): array
    {
        $rules = $this->baseRules();

        $rules['currency_code'] = 'sometimes|required|exists:currencies,code';
        $rules['language_code'] = 'sometimes|required|string|max:5';
        $rules['theme_mode'] = 'sometimes|required|in:light,dark,system';
        $rules['notifications_enabled'] = 'sometimes|boolean';
        $rules['scan_count'] = 'sometimes|integer|min:0';
        $rules['last_scan_date'] = 'sometimes|nullable|date';

        return $rules;
    }

    public function messages(): array
    {
        return $this->baseMessages();
    }
}

