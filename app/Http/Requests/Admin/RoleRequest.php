<?php

namespace App\Http\Requests\Admin;

use App\Classes\Abilities;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class RoleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(Request $request): array
    {

        $rules=[
            'name' => [
                'required',
                Rule::unique('roles', 'name')->ignore($request->role?->id)
            ],

            'title' => [
                'nullable'
            ],
            'role_type'=>['nullable' ],
            'abilities.*' => [
                new Enum(Abilities::class)
            ]

        ];

        return $rules;
    }
}
