<?php

namespace App\Http\Requests;

use App\Models\Client;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Request para la actualización del perfil del usuario.
 */
class ProfileUpdateRequest extends FormRequest
{
    /**
     *  Obtiene las reglas de validación que se aplican a la solicitud.
     *  
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique($user->getTable())->ignore($user->getKey()),
            ],
        ];

        if ($user instanceof Client) {
            $rules += [
                'last_name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'digits:9'],
                'address' => ['nullable', 'string', 'max:255'],
            ];
        }

        return $rules;
    }
}
