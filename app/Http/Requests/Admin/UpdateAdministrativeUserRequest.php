<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdministrativeUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'email' => is_string($this->email) ? mb_strtolower(trim($this->email)) : $this->email,
        ];

        if ($this->has('active')) {
            $data['active'] = $this->boolean('active');
        }

        $this->merge($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'role' => ['required', 'string', Rule::in($this->allowedRoles())],
            'active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @param  \Illuminate\Validation\Validator  $validator
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            /** @var User|null $target */
            $target = $this->route('user');

            if ($target && $this->user()?->is($target) && $this->has('active') && ! $this->boolean('active')) {
                $validator->errors()->add('active', 'Você não pode inativar a própria conta.');
            }
        });
    }

    /**
     * @return list<string>
     */
    private function allowedRoles(): array
    {
        return [
            UserRole::Admin->value,
            UserRole::Manager->value,
            UserRole::Pcm->value,
        ];
    }
}
