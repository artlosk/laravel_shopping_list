<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Common\BaseUserSettingRequest;

class StoreUserSettingRequest extends BaseUserSettingRequest
{
    public function rules(): array
    {
        $rules = $this->baseRules();

        $rules['notifications_enabled'] = 'sometimes|boolean';
        $rules['scan_count'] = 'sometimes|integer|min:0';

        return $rules;
    }

    public function messages(): array
    {
        return $this->baseMessages();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notifications_enabled' => $this->has('notifications_enabled') ? (bool)$this->input('notifications_enabled') : true,
            'scan_count' => $this->has('scan_count') ? (int)$this->input('scan_count') : 0,
        ]);
    }
}

