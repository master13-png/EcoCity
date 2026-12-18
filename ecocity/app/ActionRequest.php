<?php

namespace App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActionRequest extends FormRequest
{
    public function rules()
    {
        return match ($this->route('action')) {
            'status' => [
                'status' => ['required', Rule::enum(Phase::class)],
                'reason' => 'required_if:status,cancelled|nullable|string|min:10|max:2000',
            ],
            'remove','block' => ['reason' => 'required|string|max:2000'],
            'attendance' => ['present' => 'array', 'present.*' => 'integer'],
            default => []
        };
    }
}
