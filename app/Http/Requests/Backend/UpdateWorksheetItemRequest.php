<?php

namespace App\Http\Requests\Backend;

use App\Http\Requests\Common\BaseWorksheetItemRequest;

class UpdateWorksheetItemRequest extends BaseWorksheetItemRequest
{
    public function rules(): array
    {
        return array_merge(
            [
                'worksheet_id' => 'required|exists:worksheets,id',
                'user_id' => 'required|exists:users,id',
            ],
            $this->baseRules()
        );
    }

    public function messages(): array
    {
        return array_merge(
            [
                'worksheet_id.required' => 'Необходимо выбрать список покупок.',
                'worksheet_id.exists' => 'Выбранный список покупок не существует.',
                'user_id.required' => 'Необходимо выбрать пользователя.',
                'user_id.exists' => 'Выбранный пользователь не существует.',
            ],
            $this->baseMessages()
        );
    }
}

