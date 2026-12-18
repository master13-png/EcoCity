<?php

namespace App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if ($this->has('name')) {
            $this->merge(['name' => Str::squish((string) $this->name)]);
        }
    }

    public function rules()
    {
        return match ($this->route('action')) {
            'transfer' => ['password' => 'required|current_password'],
            'reject' => ['reason' => 'nullable|string|max:255'],
            null => ['name' => ['required', 'min:3', 'max:50',
                Rule::unique('teams', 'active_name')->ignore((int) $this->route('id'))],
                'description' => 'nullable|string|max:2000'],
            default => []
        };
    }
}
