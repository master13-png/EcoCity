<?php

namespace App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $phone = preg_replace('/[ ()-]/', '', (string) $this->phone);
        $this->merge([
            'email' => Str::lower(trim((string) $this->email)),
            'phone' => preg_replace('/^(?:\\+?7|8)(\\d{10})$/', '+7$1', $phone),
            'team' => Str::squish((string) $this->team),
        ]);
    }

    public function rules()
    {
        $password = ['required', 'string', 'confirmed', 'min:8', 'max:72', 'regex:/\\pL/u', 'regex:/[0-9]/'];
        if ($this->is('login')) {
            return ['email' => 'required|email', 'password' => 'required|string'];
        }
        if ($this->is('profile/password')) {
            return [
                'current_password' => 'required|current_password', 'password' => $password,
            ];
        }
        $id = auth()->id();
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\\pL-]+(?: +[\\pL-]+)+$/u'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'phone' => ['required', 'regex:/^\\+7\\d{10}$/', Rule::unique('users')->ignore($id)],
        ];
        if ($this->is('register')) {
            $rules['password'] = $password;
        }
        if ($this->is('volunteer')) {
            if ($this->filled('website')) {
                return [];
            }
            $rules['email'][] = Rule::unique('applications')->where('status', 'pending');
            $rules += [
                'format' => 'required|in:solo,team',
                'team' => 'exclude_unless:format,team|required|string|max:50',
                'direction_id' => 'required|integer|exists:directions,id',
                'times' => 'required|array|min:1',
                'times.*' => 'in:Будние дни утром,Будние дни вечером,Выходные дни',
                'comment' => 'nullable|string|max:1000', 'consent' => 'accepted',
            ];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'email.unique' => rows('users')->where('email', $this->email)->exists()
            ? __('eco.email') : 'Заявка уже на рассмотрении.',
            'phone.unique' => 'Телефон уже используется.',
            'name.regex' => 'Укажите имя и фамилию через пробел.',
            'phone.regex' => 'Пример номера +7 (701) 123-45-67',
            'password.regex' => 'Добавьте букву и цифру.',
            'current_password' => 'Неверный текущий пароль.',
            'required' => 'Заполните поле.', 'email' => 'Проверьте адрес почты.',
            'confirmed' => 'Пароли не совпадают.', 'accepted' => 'Необходимо согласие.',
        ];
    }
}
