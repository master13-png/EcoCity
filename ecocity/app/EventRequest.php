<?php

namespace App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class EventRequest extends FormRequest
{
    public function rules()
    {
        $date = 'required|date_format:Y-m-d\TH:i';

        return [
            'name' => 'required|string|min:5|max:150',
            'description' => 'required|string|min:50|max:10000',
            'address' => 'required|string|max:255',
            'direction_id' => 'required|integer|exists:directions,id',
            'capacity' => 'required|integer|min:'.config('ecocity.min_team_size').'|max:1000',
            'starts' => $date,
            'ends' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts', function ($key, $value, $fail) {
                if (strtotime($value) - strtotime((string) $this->starts) > 43200) {
                    $fail('Не более 12 часов.');
                }
            }],
            'opens' => $date, 'closes' => $date.'|after_or_equal:opens|before_or_equal:starts',
            'image' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:2048|dimensions:min_width=800,min_height=450',
            'version' => 'required|integer',
        ];
    }

    public function eventData()
    {
        $data = $this->safe()->except(['image', 'version']);
        foreach (['starts', 'ends', 'opens', 'closes'] as $key) {
            $data[$key] = Carbon::parse($data[$key], 'Asia/Almaty')->utc()->toDateTimeString();
        }

        return $data;
    }
}
