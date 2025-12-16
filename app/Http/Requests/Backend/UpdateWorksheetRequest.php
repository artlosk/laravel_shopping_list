<?php

namespace App\Http\Requests\Backend;

use App\Http\Requests\Common\BaseWorksheetRequest;

class UpdateWorksheetRequest extends BaseWorksheetRequest
{
    public function rules(): array
    {
        return array_merge(
            [
                'user_id' => 'required|exists:users,id',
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
            ],
            $this->baseMessages()
        );
    }
}

