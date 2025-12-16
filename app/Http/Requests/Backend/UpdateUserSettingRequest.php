<?php

namespace App\Http\Requests\Backend;

use App\Http\Requests\Common\BaseUserSettingRequest;
use Illuminate\Validation\Rule;

class UpdateUserSettingRequest extends BaseUserSettingRequest
{
    public function rules(): array
    {
        $userSettingId = $this->route('userSetting')->id ?? null;

        return array_merge(
            [
                'user_id' => [
                    'required',
                    'exists:users,id',
                    Rule::unique('user_settings', 'user_id')->ignore($userSettingId),
                ],
            ],
            $this->baseRules()
        );
    }

    public function messages(): array
    {
        return array_merge(
            [
                'user_id.required' => 'Необходимо выбрать пользователя.',
                'user_id.exists' => 'Выбранный пользователь не существует.',
                'user_id.unique' => 'Настройки для этого пользователя уже существуют.',
            ],
            $this->baseMessages()
        );
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notifications_enabled' => $this->has('notifications_enabled') && $this->input('notifications_enabled') == '1',
        ]);
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated();

        $data['notifications_enabled'] = (bool)($data['notifications_enabled'] ?? false);

        return $key ? ($data[$key] ?? $default) : $data;
    }
}

