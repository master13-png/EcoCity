<?php

namespace App;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function rules()
    {
        return ['decision' => 'required|in:yes,no', 'reason' => 'exclude_unless:decision,no|required|string|min:10|max:2000'];
    }
}
